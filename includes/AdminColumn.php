<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AdminColumn {

    function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
        $this->initialize();
    }

    public function define_constants() {
        define( 'TGACP_PATH', plugin_dir_path( __DIR__ ) );
        define( 'TGACP_URL', plugin_dir_url( __DIR__ ) );
        define( 'TGACP_VERSION', '1.0.0' );
    }

    public function includes() {
        if ( file_exists( TGACP_PATH . 'includes/App/CustomColumn.php' ) ) {
            include_once TGACP_PATH . 'includes/App/CustomColumn.php';
        }
    }

    public function init_hooks() {
        load_plugin_textdomain( 'tg-admin-column-practice', false, TGACP_PATH . 'i18n/' );
    }

    public function initialize() {
        new CustomColumn();
    }

}