<?php
class Membership_Admin {

    public function __construct() {
        add_action('admin_menu', array( $this, 'etla_members_admin_menu') );
        add_action('admin_init', array( $this, 'etla_handle_user_activation') );
        add_action( 'admin_init', array( $this, 'etla_handle_content_settings' ) );
        add_action('template_redirect', array( $this, 'restrict_specific_category_posts' ));
        add_action( 'admin_init', array( $this, 'etla_handle_add_event' ) );
        add_action( 'etla_send_event_emails', array( $this,'etla_send_event_emails' ), 10, 1 );

    }

    function etla_members_admin_menu(){

        // Main menu
        add_menu_page(
            'ETLA Members',          // Page title
            'ETLA Members',          // Menu title
            'manage_options',         // Capability
            'etla-members',          // Menu slug
            array( $this, 'etla_members_main_page_callback'), // Callback function
            'dashicons-list-view',    // Icon
            25                        // Position
        );

        // Submenu
        add_submenu_page(
            'etla-members',          // Parent slug
            'Users',           // Page title
            'Users',           // Submenu title
            'manage_options',         // Capability
            'etla-members-users',       // Submenu slug
            array( $this, 'etla_members_users_callback')
        );
        add_submenu_page(
            'etla-members',          // Parent slug
            'Contents Settings',           // Page title
            'Contents Settings',           // Submenu title
            'manage_options',         // Capability
            'etla-members-contents-settings',       // Submenu slug
            array( $this, 'etla_members_contents_settings_callback')
        );
        add_submenu_page(
            'etla-members',          // Parent slug
            'Events',           // Page title
            'Events',           // Submenu title
            'manage_options',         // Capability
            'etla-members-events',       // Submenu slug
            array( $this, 'etla_members_events_callback')
        );
        add_submenu_page(
            '',          // Parent slug
            'Add Event',           // Page title
            'Add Events',           // Submenu title
            'manage_options',         // Capability
            'etla-add-event',       // Submenu slug
            array( $this, 'etla_add_event_callback')
        );

    }

    public function etla_handle_user_activation(){

        if (
            ! isset($_GET['page'], $_GET['statusupdate'], $_GET['user_id'])
        ) {
            return;
        }
        $user_id = absint($_GET['user_id']);

        $user_status = get_user_meta($user_id, 'active', true);

        $update_status = ( $user_status == 0 ) ? 1 : 0;

        update_user_meta($user_id, 'active', $update_status);

        $mail_instance = new Mail();
        $mail_sent = $mail_instance->etla_member_activation($user_id, $update_status);

        return;

    }

    function etla_members_main_page_callback() {
        ob_start();
        require_once MEMBERSHIP_PATH . 'views/admin/landingpage.php';
        echo ob_get_clean();
    }

    public function etla_members_users_callback() {
        ob_start();
        require_once MEMBERSHIP_PATH . 'views/admin/users.php';
        echo ob_get_clean();
    }

    public function etla_members_contents_settings_callback() {
        ob_start();
        require_once MEMBERSHIP_PATH . 'views/admin/contents_settings.php';
        echo ob_get_clean();
    }

    public function etla_members_events_callback() {
        global $wpdb;
        $event_main_tbl = $wpdb->prefix . 'etla_event';
        $event_meta_tbl = $wpdb->prefix . 'etla_event_meta';
        $event_attendee_tbl = $wpdb->prefix . 'etla_event_attendees';

        if(isset($_GET['eventdetail'])){
            $eventdetail_id = absint($_GET['eventdetail']);
            $eventquerystr = $wpdb->prepare(
                "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_type
                FROM {$event_main_tbl} AS e WHERE e.id = %d",
                $eventdetail_id
            );
        } else {
            $eventquerystr = "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_type
                FROM {$event_main_tbl} AS e WHERE 1";
        }

        if(isset($_GET['eventdetail'])){
            $event = $wpdb->get_row($eventquerystr, OBJECT);

            $eventmeta = $wpdb->get_results(
                $wpdb->prepare( "SELECT * FROM {$event_meta_tbl} AS em WHERE event_id = %d", $event->id ),
                OBJECT
            );

        }elseif(isset($_GET['eventattaendees'])){
            $event = $wpdb->get_row($eventquerystr, OBJECT);

            $eventattendees = $wpdb->get_results(
                $wpdb->prepare( "SELECT * FROM {$event_attendee_tbl} AS em WHERE event_id = %d", $event->id ),
                OBJECT
            );

        }elseif(isset($_GET['eventatdelete'])){
            $eventatdelete_id = absint($_GET['eventatdelete']);
            $eventmeta = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT `event_value` FROM {$event_meta_tbl} AS em WHERE event_id = %d AND event_option = 'event_public_id'",
                    $eventatdelete_id
                ),
                OBJECT
            );

            if ( get_post_status( $eventmeta->event_value ) !== 'trash' ) {
                wp_trash_post( $eventmeta->event_value );

            } 

            $wpdb->query( $wpdb->prepare( "DELETE FROM {$event_main_tbl} WHERE id = %d", $_GET['eventatdelete'] ) );
            $wpdb->query( $wpdb->prepare( "DELETE FROM {$event_meta_tbl} WHERE event_id = %d", $_GET['eventatdelete'] ) );
            $wpdb->query( $wpdb->prepare( "DELETE FROM {$event_attendee_tbl} WHERE event_id = %d", $_GET['eventatdelete'] ) );

            $event = $wpdb->get_results($eventquerystr, OBJECT);

        }else{
            $event = $wpdb->get_results($eventquerystr, OBJECT);
        }
        ob_start();
        if(isset($_GET['eventdetail'])){
            require_once MEMBERSHIP_PATH . 'views/admin/eventdetail.php';
        }elseif(isset($_GET['eventattaendees'])){
            require_once MEMBERSHIP_PATH . 'views/admin/eventattendees.php';
        }else{
            require_once MEMBERSHIP_PATH . 'views/admin/events.php';
        }
        echo ob_get_clean();
    }

    public function etla_add_event_callback() {
        ob_start();
        require_once MEMBERSHIP_PATH . 'views/admin/add_event.php';
        echo ob_get_clean();
    }

    public function etla_handle_content_settings() {
        if ( isset($_POST['member_content_settings_nonce']) && wp_verify_nonce( $_POST['member_content_settings_nonce'], 'member_content_settings_submit' ) ) {

            if(isset($_POST['member_categories'])){
                update_option('etla_member_categories', json_encode($_POST['member_categories']));
            }else{
                delete_option('etla_member_categories');
            }

            if(isset($_POST['publicaccess'])){
                update_option('etla_publicaccess', absint($_POST['publicaccess']));
            }else{
                update_option('etla_publicaccess', 0);
            }
        
        }
    }

    public function etla_handle_add_event() {
        if ( isset($_POST['member_add_event_nonce']) && wp_verify_nonce( $_POST['member_add_event_nonce'], 'member_add_event_submit' ) ) {

            global $wpdb;

            $event_main_tbl = $wpdb->prefix . 'etla_event';
            $event_meta_tbl = $wpdb->prefix . 'etla_event_meta';
            $event_attendee_tbl = $wpdb->prefix . 'etla_event_attendees';

            $current_user = wp_get_current_user();
            $title = sanitize_text_field($_POST['event_title']);
            $description = wp_kses_post($_POST['event_desc']);
            $event_date = sanitize_text_field($_POST['eventdatetime']);
            $eventdatetime = str_replace('T', ' ', $event_date) . ':00';
            $event_type = in_array($_POST['eventtype'], ['virtual', 'physical'], true) ? $_POST['eventtype'] : 'virtual';
            $event_url = esc_url_raw($_POST['eventurl']);
            $event_address = sanitize_text_field($_POST['streetaddress']).' '.sanitize_text_field($_POST['streetaddresstwo']).' '.sanitize_text_field($_POST['city']).' '.sanitize_text_field($_POST['state']).' '.sanitize_text_field($_POST['zip']);
            $contactperson = sanitize_text_field($_POST['contactperson']);
            $contactpersoncontact = sanitize_text_field($_POST['contactpersoncontact']);
            $locationmap = esc_url_raw($_POST['locationmap']);
            $addedusers = (isset($_POST['moreattendee']) && is_array($_POST['moreattendee'])) ? array_map('sanitize_email', $_POST['moreattendee']) : [];

           $wpdb->insert(
                $event_main_tbl,
                array(
                    'event_name' => $title,
                    'event_description' => $description,
                    'event_date' => $eventdatetime,
                    'event_type' => $event_type,
                    'status' => 1,
                    'publishedOn' => date('Y-m-d H:i:s'),
                )
            );
			
			$event_id = $wpdb->insert_id;

            $joining_code = md5($event_id . date('Y-m-d H:i:s') );

            $wpdb->update(
                $event_main_tbl,
                array(
                    'event_joining_link' => $joining_code
                ),
                array(
                    'id' => $event_id,
                )
            );

            if($event_type == 'virtual'){
                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'joining_link',
                        'event_value' => $event_url,
                    )
                );
            }else{
                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'location',
                        'event_value' => $event_address,
                    )
                );
                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'locationmap',
                        'event_value' => $locationmap,
                    )
                );
                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'contactperson',
                        'event_value' => $contactperson,
                    )
                );
                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'contactpersoncontact',
                        'event_value' => $contactpersoncontact,
                    )
                );
            }


            //Add Events in event post type
            // Define the new post details
            $event_post = array(
                'post_title'    => $title,
                'post_content'  => $description,
                'post_status'   => 'publish', // Set the post status to 'publish'
                'post_author'   => $current_user->ID , // Set the author ID (e.g., 1 for the admin user)
                'post_type'     => 'event', // Set the post type (e.g., 'post' or a custom post type slug)
            );

            // Insert the post into the database
            $event_post_id = wp_insert_post( $event_post );
            if ( !is_wp_error( $event_post_id ) ) {
                // Post creation successful
                $city_state = $_POST['city'].' '.$_POST['state'];
                update_field( 'custom_date', $eventdatetime, $event_post_id );
                //update_field( 'location', $city_state, $event_post_id );

                $wpdb->insert(
                    $event_meta_tbl,
                    array(
                        'event_id' => $event_id,
                        'event_option' => 'event_public_id',
                        'event_value' => $event_post_id,
                    )
                );


                // Handle the file upload
                if ( ! empty( $_FILES['featuredimage']['name'] ) ) {
                    require_once( ABSPATH . 'wp-admin/includes/file.php' );
                    require_once( ABSPATH . 'wp-admin/includes/media.php' );
                    require_once( ABSPATH . 'wp-admin/includes/image.php' );

                    $attachment_id = media_handle_upload( 'featuredimage', $event_post_id );

                    if ( is_wp_error( $attachment_id ) ) {
                        // Handle error
                       return;
                    } else {
                        // Set the uploaded image as the featured image
                        set_post_thumbnail( $event_post_id, $attachment_id );
                        // Optional: Redirect or display success message
                    }
                }

            }else{
                return;
            }
            // Event post type insetion end


            $args = array(
                'role__in'    => array('etla_member'), 
                'orderby' => 'display_name',
                'order'   => 'ASC',
                'meta_query' => array(
                    array(
                        'key'     => 'active', // your usermeta key
                        'value'   => '1',
                        'compare' => '='
                    ),
                ),
            );
            
            $etlausers = get_users( $args );

            $notify_users = array();
            foreach($etlausers as $eachuser){
                $user_meta = get_user_meta($eachuser->ID);
                $notify_users[] = $eachuser->data->user_email;
            }

            if(!empty($addedusers)){
                $notify_users = array_merge($notify_users,$addedusers);
            }

            if(!empty($notify_users)){
                foreach($notify_users as $eachnotifier){
                    $wpdb->insert(
                        $event_attendee_tbl,
                        array(
                            'event_id' => $event_id,
                            'user_email' => $eachnotifier,
                            'email_fired' => 0,
                            'email_response' => 0, //0 not response; 1 attend; 2 not attend
                            'joining_through' => 'email' //email or link
                        )
                    );
                }

                // Set cron to fire email in background
                if ( ! wp_next_scheduled( 'etla_send_event_emails', array( $event_id ) ) ) {
					
                    wp_schedule_single_event( time() + 10, 'etla_send_event_emails', array( $event_id ) );
					
                }
                
            }
            set_transient('content_notification', 'Event added successfully! Member will Notify shortly', 20);   

            
        }
    }

    public function etla_send_event_emails($event_id){
        global $wpdb;

        $event_attendee_tbl = $wpdb->prefix . 'etla_event_attendees';

        // The SQL query with a JOIN clause
        $querystr = $wpdb->prepare(
            "SELECT ea.id, ea.user_email
            FROM {$event_attendee_tbl} AS ea
            WHERE ea.event_id = %d",
            $event_id );

        // Execute the query and get results as an array of objects
        $memberEvents = $wpdb->get_results($querystr, OBJECT);

        foreach($memberEvents as $eachattendee){
			
            $mail_instance = new Mail();
            $mail_sent = $mail_instance->etla_event_register($event_id, $eachattendee->user_email, $eachattendee->id);

            sleep(5);

        }

        
    }

    function restrict_specific_category_posts() {

        if (!is_singular('post')) {
            return;
        }

        $member_category = get_option( 'etla_member_categories' );
        $etla_publicaccess = get_option( 'etla_publicaccess' );

        $selectedCat = array();
        $canAccess = 0;
        if(isset($member_category)){
            $selectedCat = json_decode($member_category);
        }
        if(isset($etla_publicaccess)){
            $canAccess = $etla_publicaccess;
        }

        if($canAccess == 0){
            return;
        }
    
        $restricted_categories = $selectedCat;
    
        if (has_category($restricted_categories)) {
    
            // Not logged in → redirect to login
            if (!is_user_logged_in()) {
                wp_redirect(home_url('/login/'));
                exit;
            }
    
            // Logged in but not allowed role
            if (
                !current_user_can('administrator') &&
                !current_user_can('etla_member') // change role if needed
            ) {
                wp_die('You do not have permission to access this content.');
            }
        }
    }

    
}