<?php

class ProductMessage {

    // Informational messages (success)
    const INF_FORM = array(
        'insert' => 'Product inserted successfully',
        'update' => 'Product updated successfully',
        'delete' => 'Product deleted successfully',
        'found'  => 'Product found',
        '' => ''
    );

    // Form validation errors
    const ERR_FORM = array(
        'empty_id'      => 'Id must be filled',
        'empty_name'    => 'Name must be filled',
        'empty_price'   => 'Price must be filled',
        'invalid_id'    => 'Id must be a positive integer',
        'invalid_name'  => 'Name must contain only letters',
        'invalid_price' => 'Price must be a positive number',
        'invalid_desc'  => 'Description must be alphanumeric',
        'exists_id'     => 'Id already exists',
        'not_exists_id' => 'Id does not exist',
        'not_found'     => 'No product found',
        '' => ''
    );

    // DAO operation errors
    const ERR_DAO = array(
        'insert' => 'Error inserting product',
        'update' => 'Error updating product',
        'delete' => 'Error deleting product',
        'used'   => 'No product deleted, category in use',
        'search' => 'Error searching product',
        '' => ''
    );

}
