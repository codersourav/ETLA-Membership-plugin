<?php
class ETLA_membership_table {

    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function event_create_table() {

        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $etla_event_table_name = $wpdb->prefix . 'etla_event';
        $etla_event_sql = "CREATE TABLE {$etla_event_table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            event_name varchar(100) NULL,
            event_description varchar(255) NULL,
            event_date datetime NULL,
            event_type varchar(100) NULL,
            event_joining_link varchar(255) NULL,
            status int(10) NOT NULL,
            publishedOn datetime NULL,
            PRIMARY KEY  (id)
        ) {$charset_collate};";

        $etla_event_meta_table_name = $wpdb->prefix . 'etla_event_meta';
        $etla_event_meta_sql = "CREATE TABLE {$etla_event_meta_table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            event_id int(10) NOT NULL,
            event_option varchar(100) NULL,
            event_value varchar(100) NULL,
            PRIMARY KEY  (id)
        ) {$charset_collate};";
       
        $etla_event_attendees_table_name = $wpdb->prefix . 'etla_event_attendees';
        $etla_event_attendees_sql = "CREATE TABLE {$etla_event_attendees_table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            event_id int(10) NOT NULL,
            user_email varchar(100) NULL,
            email_fired int(10) NULL,
            email_response int(10) NULL,
            joining_through varchar(10) NULL,
            PRIMARY KEY  (id)
            ) {$charset_collate};"; 
        

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $etla_event_sql );
        dbDelta( $etla_event_meta_sql );
        dbDelta( $etla_event_attendees_sql );
    }

    private function __construct() {
        // plugin setup (hooks, etc.)
    }

}
