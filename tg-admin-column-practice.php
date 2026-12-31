<?php

/**
 * TG Admin Column Practice
 *
 * @package           TG_Admin_Column_Practice
 * @author            Shemanta Bhowmik
 * @copyright         2019 Shemanta Bhowmik or Company Name
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       TG Admin Column Practice
 * Plugin URI:        https://wordpress.org/plugins/tg-admin-column-practice
 * Description:       A simple plugin to practice creating custom admin columns.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Shemanta Bhowmik
 * Author URI:        https://shemantabhowmik.com
 * Text Domain:       tg-admin-column-pt
 * License:           GPL v2 or later
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( file_exists( __FILE__ ) . 'includes/AdminColumn.php' ) {
    include plugin_dir_path( __FILE__ ) . 'includes/AdminColumn.php';
}

add_action( 'plugins_loaded', function() {
    new AdminColumn();
} );