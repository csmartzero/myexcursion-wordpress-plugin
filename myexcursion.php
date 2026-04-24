<?php
/**
 * Plugin Name: MyExcursion
 * Plugin URI:  https://example.com/myexcursion
 * Description: A WordPress plugin for managing excursions.
 * Version:     1.0.0
 * Author:      CanariasSmart
 * License:     GPL2
 * Text Domain: myexcursion
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Plugin constants
define( 'MYEXCURSION_VERSION', '1.0.0' );
define( 'MYEXCURSION_PATH', plugin_dir_path( __FILE__ ) );
define( 'MYEXCURSION_URL', plugin_dir_url( __FILE__ ) );

// TODO: Initialize plugin
