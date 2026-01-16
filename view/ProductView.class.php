<?php
class ProductView {
    
    public function __construct() {

    }

    public function display($template=NULL, $content=NULL) {
        include("view/menu/MainMenu.html");
        //include("view/menu/CategoryMenu.html");

        // Extract variables from content array if it's an associative array
        if (is_array($content) && isset($content['product']) && isset($content['categories'])) {
            $categories = $content['categories'];
            $content = $content['product'];
        }

        if (!empty($template)) {
            include($template);
        }
        
        include("view/formProduct/MessageForm.php");
    }    

}
