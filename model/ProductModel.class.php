<?php
require_once "model/persist/ProductFileDAO.class.php";
require_once "model/persist/CategoryFileDAO.class.php";
//require_once "model/persist/ProductDbDAO.class.php"; // if using DB

class ProductModel {

    private $dataProduct;

    public function __construct() {
        // File
        $this->dataProduct = ProductFileDAO::getInstance();

        // Database
        // $this->dataProduct = ProductDbDAO::getInstance();
    }

    /**
     * insert a product
     * @param $product Product object to insert
     * @return TRUE or FALSE
     */
    public function add($product): bool {
        $result = $this->dataProduct->add($product);

        if ($result == FALSE) {
            $_SESSION['error'] = ProductMessage::ERR_DAO['insert'];
        }

        return $result;
    }

    /**
     * update a product
     * @param $product Product object to update
     * @return TRUE or FALSE
     */
    public function modify($product): bool {
        $result = $this->dataProduct->modify($product);

        if ($result == FALSE) {
            $_SESSION['error'] = ProductMessage::ERR_DAO['update'];
        }

        return $result;
    }

    /**
     * delete a product
     * @param $id string Product Id to delete
     * @return TRUE or FALSE
     */
    public function delete($id): bool {
        $result = $this->dataProduct->delete($id);

        if ($result == FALSE) {
            $_SESSION['error'] = ProductMessage::ERR_DAO['delete'];
        }

        return $result;
    }

    /**
     * select all products
     * @return array of Product objects or empty array
     */
    public function listAll(): array {
        $products = $this->dataProduct->listAll();
        return $products;
    }

    /**
     * select a product by Id
     * @param $id string Product Id
     * @return Product object or NULL
     */
    public function searchById($id) {
        $result = $this->dataProduct->searchById($id);

        if ($result == FALSE) {
            $_SESSION['error'] = ProductMessage::ERR_DAO['search'];
        }

        return $result;
    }
}
