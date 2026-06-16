<?php
/**
 * Plugin Name: ETLA Membership Pro
 * Description: Membership and authentication for posts, events
 * Version: 5.1.1
 * Author: Developer SD
 */


if (!defined('ABSPATH')) exit;

define('MEMBERSHIP_PATH', plugin_dir_path(__FILE__));
define('MEMBERSHIP_URL', plugin_dir_url(__FILE__));

$_plugin_data = get_file_data(__FILE__, ['Version' => 'Version']);
define('MEMBERSHIP_VERSION', $_plugin_data['Version']);
unset($_plugin_data);

// Load classes
require_once MEMBERSHIP_PATH . 'includes/class-main-functions.php';
require_once MEMBERSHIP_PATH . 'includes/class-user-functions.php';
require_once MEMBERSHIP_PATH . 'includes/class-mail-functions.php';
require_once MEMBERSHIP_PATH . 'includes/class-admin-functions.php';
require_once MEMBERSHIP_PATH . 'includes/db.php';
/*require_once MEMBERSHIP_PATH . 'includes/ajax.php';*/

// Initialize plugin
add_action('plugins_loaded', function() {
    new Membership_Main();
    new Membership_Users();
    new Membership_Admin();
});

register_activation_hook( __FILE__, array( 'ETLA_membership_table', 'event_create_table' ) );

ETLA_membership_table::get_instance();

