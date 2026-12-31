<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CustomColumn {

    public function __construct() {
        add_action( 'manage_posts_columns', [ $this, 'add_custom_column' ] );
    }

    public function add_custom_column( $column ) {
        $column['price'] = __( 'Price', 'tg-admin-column-practice' );
        return $column;
    }

}