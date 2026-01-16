<?php
require_once "model/ModelInterface.class.php";
require_once "model/persist/ConnectFile.class.php";
require_once "model/Product.class.php";
require_once "model/Category.class.php";
require_once "model/persist/CategoryFileDAO.class.php";

class ProductFileDAO implements ModelInterface {

    private static $instance = NULL;
    private $connect;

    const FILE = "model/resource/products.txt";

    public function __construct() {
        $this->connect = new ConnectFile(self::FILE);
    }

    // Singleton
    public static function getInstance(): ProductFileDAO {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * insert a product in file
     * @param $product Product object
     * @return TRUE or FALSE
     */
    public function add($product): bool {
        $result = FALSE;

        if ($this->connect->openFile("a+")) {
            fputs($this->connect->getHandle(), $product->__toString());
            $this->connect->closeFile();
            $result = TRUE;
        }

        return $result;
    }

    /**
     * update a product in file
     * @param $product Product object
     * @return TRUE or FALSE
     */
    public function modify($product): bool {
        $result = FALSE;
        $lines = [];

        if ($this->connect->openFile("r")) {
            while (!feof($this->connect->getHandle())) {
                $line = trim(fgets($this->connect->getHandle()));
                if ($line != "") {
                    $fields = explode(";", $line);

                    if ($fields[0] == $product->getId()) {
                        // replace line
                        $lines[] = trim($product->__toString());
                        $result = TRUE;
                    } else {
                        $lines[] = $line;
                    }
                }
            }
            $this->connect->closeFile();
        }

        if ($result && $this->connect->openFile("w")) {
            foreach ($lines as $l) {
                fwrite($this->connect->getHandle(), $l . PHP_EOL);
            }
            $this->connect->closeFile();
        }

        return $result;
    }

    /**
     * delete a product in file
     * @param $id string Product Id
     * @return TRUE or FALSE
     */
    public function delete($id): bool {
        $result = FALSE;
        $lines = [];

        if ($this->connect->openFile("r")) {
            while (!feof($this->connect->getHandle())) {
                $line = trim(fgets($this->connect->getHandle()));
                if ($line != "") {
                    $fields = explode(";", $line);

                    if ($fields[0] == $id) {
                        $result = TRUE;
                        continue;
                    }
                    $lines[] = $line;
                }
            }
            $this->connect->closeFile();
        }

        if ($result && $this->connect->openFile("w")) {
            foreach ($lines as $l) {
                fwrite($this->connect->getHandle(), $l . PHP_EOL);
            }
            $this->connect->closeFile();
        }

        return $result;
    }

    /**
     * select all products from file
     * @return array of Product objects
     */
    public function listAll(): array {
        $result = [];

        if ($this->connect->openFile("r")) {
            while (!feof($this->connect->getHandle())) {
                $line = trim(fgets($this->connect->getHandle()));
                if ($line != "") {
                    $fields = explode(";", $line);

                    // Check if we have at least 5 fields and category is not empty
                    $category = NULL;
                    if (count($fields) >= 5 && !empty($fields[4])) {
                        $category = CategoryFileDAO::getInstance()
                            ->searchById($fields[4]);
                    }

                    $product = new Product(
                        $fields[0],
                        $fields[1],
                        $fields[2],
                        isset($fields[3]) ? $fields[3] : '',
                        $category
                    );

                    array_push($result, $product);
                }
            }
            $this->connect->closeFile();
        }

        return $result;
    }

    /**
     * select a product by Id
     * @param $id string Product Id
     * @return Product object or NULL
     */
    public function searchById($id) {
        $result = NULL;

        if ($this->connect->openFile("r")) {
            while (!feof($this->connect->getHandle())) {
                $line = trim(fgets($this->connect->getHandle()));
                if ($line != "") {
                    $fields = explode(";", $line);

                    if ($fields[0] == $id) {
                        $category = CategoryFileDAO::getInstance()
                            ->searchById($fields[4]);

                        $result = new Product(
                            $fields[0],
                            $fields[1],
                            $fields[2],
                            $fields[3],
                            $category
                        );
                        break;
                    }
                }
            }
            $this->connect->closeFile();
        }

        return $result;
    }

    /**
     * check if product exists by Id
     * @param $id string
     * @return bool
     */
    public function exists($id): bool {
        return $this->searchById($id) !== NULL;
    }
}
