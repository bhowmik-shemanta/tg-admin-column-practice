<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CustomColumn {

    public function __construct() {
        add_action( 'manage_posts_columns', [ $this, 'add_custom_column' ] );
        add_action( 'manage_posts_custom_column', [ $this, 'render_column' ], 10, 2 );
        add_filter( 'manage_edit-post_sortable_columns', [ $this, 'make_column_sortable' ]);
        add_action( 'pre_get_posts', [ $this, 'sort_column' ] );
    }

    public function add_custom_column( $column ) {
        $first_column = array_slice( $column, 0, 3, true );
        $last_column = array_slice( $column, 3, null, true );
        $first_column['price'] = __( 'Price', 'tg-admin-column-practice' );
        return array_merge( $first_column, $last_column );

        // $column['price'] = __( 'Price', 'tg-admin-column-practice' );
        // return $column;
    }

    public function render_column( $column_name, $column_id ) {
        // $screen = get_current_screen();
        // var_dump($screen->id);
        if ( 'price' === $column_name ) {
            $price = get_field( 'price', $column_id );
            if ( ! empty( $price ) ) {
                echo '$' . esc_html( $price );
            }
        }
    }

    public function make_column_sortable( $columns ) {
        $columns[ 'price' ] = 'price'; // url key
        return $columns;
    }

    public function sort_column( $query ) {
        if ( $query->get( 'orderby' ) === 'price' ) {
            $query->set( 'meta_key', 'price' ); // ACF meta key
            $query->set( 'orderby', 'meta_value_num' );
        }
    }

}