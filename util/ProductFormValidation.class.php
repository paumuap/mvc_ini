<?php
// require_once "ProductMessage.class.php";
// require_once "model/Product.class.php";
// require_once "model/persist/ProductDbDAO.class.php";

class ProductFormValidation {

    const ADD_FIELDS = array('id','name','price','description','category');
    const MODIFY_FIELDS = array('id','name','price','description','category');
    const DELETE_FIELDS = array('id');
    const SEARCH_FIELDS = array('id');

    const NUMERIC = "/[^0-9]/";
    const ALPHABETIC = "/[^a-zA-Z ]/";
    const DECIMAL = "/[^0-9.]/";
    const ALPHANUMERIC = "/[^a-zA-Z0-9 ]/";

    public static function checkData($fields) {
        $id = NULL;
        $name = NULL;
        $price = NULL;
        $description = NULL;
        $category = NULL;

        foreach ($fields as $field) {
            switch ($field) {
                case 'id':
                    $id = trim(filter_input(INPUT_POST, 'id'));
                    $idValid = !preg_match(self::NUMERIC, $id);
                    if (empty($id)) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['empty_id']);
                    } elseif ($idValid === FALSE) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['invalid_id']);
                    }
                    break;

                case 'name':
                    $name = trim(filter_input(INPUT_POST, 'name'));
                    $nameValid = !preg_match(self::ALPHABETIC, $name);
                    if (empty($name)) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['empty_name']);
                    } elseif ($nameValid === FALSE) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['invalid_name']);
                    }
                    break;

                case 'price':
                    $price = trim(filter_input(INPUT_POST, 'price'));
                    $priceValid = !preg_match(self::DECIMAL, $price);
                    if (empty($price)) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['empty_price']);
                    } elseif ($priceValid === FALSE || (float)$price <= 0) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['invalid_price']);
                    }
                    break;

                case 'description':
                    $description = trim(filter_input(INPUT_POST, 'description'));
                    if (!empty($description) && preg_match(self::ALPHANUMERIC, $description) === FALSE) {
                        array_push($_SESSION['error'], ProductMessage::ERR_FORM['invalid_desc']);
                    }
                    break;

                case 'category':
                    $categoryId = trim(filter_input(INPUT_POST, 'category'));
                    if (!empty($categoryId)) {
                        $category = CategoryFileDAO::getInstance()->searchById($categoryId);
                        if ($category === NULL) {
                            array_push($_SESSION['error'], "Category does not exist");
                        }
                    }
                    break;
            }
        }

        return new Product($id, $name, $price, $description, $category);
    }
}
