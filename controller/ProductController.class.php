<?php
require_once "controller/ControllerInterface.php";
require_once "view/ProductView.class.php";
require_once "model/ProductModel.class.php";
require_once "model/CategoryModel.class.php";
require_once "model/Product.class.php";
require_once "util/ProductMessage.class.php";
require_once "util/ProductFormValidation.class.php";

class ProductController implements ControllerInterface {

    private $view;
    private $model;
    private $categoryModel;

    public function __construct() {
        // load the view
        $this->view = new ProductView();

        // load the data model
        $this->model = new ProductModel();
        
        // load category model
        $this->categoryModel = new CategoryModel();
    }

    // process the request
    public function processRequest() {
        
        $request = NULL;
        $_SESSION['info'] = array();
        $_SESSION['error'] = array();
        
        // get action from POST
        if (filter_has_var(INPUT_POST, 'action')) {
            $request = filter_input(INPUT_POST, 'action');
        }
        // get option from GET
        else {
            $request = filter_has_var(INPUT_GET, 'option') ? filter_input(INPUT_GET, 'option') : NULL;
        }
        
        switch ($request) {
            case "form_add":
                $this->formAdd();
                break;
            case "add":
                $this->add();
                break;
            case "form_modify":
                $this->formModify();
                break;
            case "modify":
                $this->modify();   
                break; 
            case "form_delete":
                $this->formDelete();
                break;
            case "delete":
                $this->delete();
                break;
            case "list_all":
                $this->listAll();
                break;
            case "search_by_id":
                $this->searchById();
                break;
            default:
                $this->view->display();
        }
    }

    // display add form
    public function formAdd() {
    $categories = $this->categoryModel->listAll();
    $this->view->display(
        "view/formProduct/ProductFormAdd.php",
        array(
            'product' => null,
            'categories' => $categories
        )
    );
}


    // insert product
    public function add() {
        $productValid = ProductFormValidation::checkData(ProductFormValidation::ADD_FIELDS);

        if (empty($_SESSION['error'])) {
            $product = $this->model->searchById($productValid->getId());

            if (is_null($product)) {
                $result = $this->model->add($productValid);

                if ($result === TRUE) {
                    $_SESSION['info'] = ProductMessage::INF_FORM['insert'];
                    $productValid = NULL;
                }
            } else {
                $_SESSION['error'] = ProductMessage::ERR_FORM['exists_id'];
            }
        }

        $categories = $this->categoryModel->listAll();
        $this->view->display("view/formProduct/ProductFormAdd.php", array('product' => $productValid, 'categories' => $categories));
    }

    // display modify form
    public function formModify() {
        $this->view->display("view/formProduct/ProductFormModify.php");
    }    

    // modify product
    public function modify() {
        $productValid = ProductFormValidation::checkData(ProductFormValidation::MODIFY_FIELDS);

        if (empty($_SESSION['error'])) {
            $product = $this->model->searchById($productValid->getId());

            if (!is_null($product)) {            
                $result = $this->model->modify($productValid);

                if ($result === TRUE) {
                    $_SESSION['info'] = ProductMessage::INF_FORM['update'];
                }
            } else {
                $_SESSION['error'] = ProductMessage::ERR_FORM['not_exists_id'];
            }
        }

        $this->view->display("view/formProduct/ProductFormModify.php", $productValid);
    }

    // display delete form
    public function formDelete() {
        $this->view->display("view/formProduct/ProductFormDelete.php");
    }

    // delete product
    public function delete() {
        $productValid = ProductFormValidation::checkData(ProductFormValidation::DELETE_FIELDS);

        if (empty($_SESSION['error'])) {
            $product = $this->model->searchById($productValid->getId());

            if (!is_null($product)) {            
                $result = $this->model->delete($productValid->getId());

                if ($result === TRUE) {
                    $_SESSION['info'] = ProductMessage::INF_FORM['delete'];
                    $productValid = NULL;
                }
            } else {
                $_SESSION['error'] = ProductMessage::ERR_FORM['not_exists_id'];
            }
        }

        $this->view->display("view/formProduct/ProductFormModify.php", $productValid);
    }

    // list all products
    public function listAll() {
        $products = $this->model->listAll();

        if (!empty($products)) {
            $_SESSION['info'] = ProductMessage::INF_FORM['found'];
        } else {
            $_SESSION['error'] = ProductMessage::ERR_FORM['not_found'];
        }

        $this->view->display("view/formProduct/ProductList.php", $products);
    }

    // search product by Id
    public function searchById() {
        $productValid = ProductFormValidation::checkData(ProductFormValidation::SEARCH_FIELDS);

        if (empty($_SESSION['error'])) {
            $product = $this->model->searchById($productValid->getId());

            if (!is_null($product)) {
                $_SESSION['info'] = ProductMessage::INF_FORM['found'];
                $productValid = $product;
            } else {
                $_SESSION['error'] = ProductMessage::ERR_FORM['not_found'];
            }
        }

        $this->view->display("view/formProduct/ProductFormModify.php", $productValid);
    }
}
