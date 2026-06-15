<?php
class Membership_Users {

    public function __construct() {
        add_shortcode( 'login', array( $this, 'user_login_func') );
        add_action( 'init', array( $this, 'handle_user_login' ) );

        add_shortcode( 'forgot-password', array( $this, 'forgot_password_func') );
        add_action( 'init', array( $this, 'handle_forgot_psw' ) );
        add_shortcode( 'reset-password', array( $this, 'reset_password_func') );
        add_action( 'init', array( $this, 'handle_reset_psw' ) );
		
		add_shortcode( 'add-user', array( $this, 'add_user_func') );
        add_action( 'init', array( $this, 'handle_add_user' ) );
        add_action( 'init', array( $this, 'handle_update_user' ) );
        

        add_shortcode( 'member-dashboard', array( $this, 'dashboard_func') );
        add_shortcode( 'member-content', array( $this, 'content_func') );
        add_shortcode( 'member-add-content', array( $this, 'add_content_func') );
        add_action( 'init', array( $this, 'handle_content_create' ) );
		
		add_shortcode( 'member-young-professional', array( $this, 'young_professional_func') );

        add_action('init', array( $this, 'etla_handle_email_verification') );
        add_action('wp_enqueue_scripts', array( $this, 'enable_wp_editor_on_frontend' ));
		add_filter('user_can_richedit', '__return_true');

        add_shortcode( 'events', array( $this, 'member_events_func') );

        add_action( 'etla_send_content_emails', array( $this,'etla_send_content_emails' ), 10, 1 );

        add_action( 'wp_ajax_delete_content', array( $this, 'handle_delete_content' ) );

        add_shortcode( 'contact-support', array( $this, 'add_contact_func') );
        add_action('init', array( $this, 'etla_handle_contact_submit') );

        
        add_action('template_redirect', array($this, 'redirect_logged_in_users'));

        add_filter('the_content', array( $this, 'add_agree_disagree_after_content'));

        add_action('wp_ajax_vote_action', array($this,'handle_vote'));
        add_action('wp_ajax_nopriv_vote_action', array($this,'handle_vote'));
		
		add_shortcode( 'member_login_url', array( $this, 'member_login_url_func') );
		add_shortcode( 'member_login_label', array( $this, 'member_login_label_func') );


    }
	
	function member_login_url_func(){
		if ( is_user_logged_in() ) {
			$url = home_url('/member-dashboard/');
		}else{
			$url = '/login/';
		}
		
		
		return $url;
	}
	
	function member_login_label_func(){
		if ( is_user_logged_in() ) {
			$label = 'Member Dashboard';
		}else{
			$label = 'Member Login';
		}
		
		
		return $label;
	}

    function handle_vote() {
        if ( ! isset($_POST['nonce']) || ! wp_verify_nonce( $_POST['nonce'], 'etla_member_nonce' ) ) {
            wp_send_json_error('Invalid nonce');
        }

        $post_id = intval($_POST['post_id']);
        $type = sanitize_key($_POST['type']);

        if ( ! in_array($type, ['agree', 'disagree'], true) ) {
            wp_send_json_error('Invalid vote type');
        }

        if ($type === 'agree') {
            $count = (int) get_post_meta($post_id, 'agree_count', true);
            update_post_meta($post_id, 'agree_count', $count + 1);
        } else {
            $count = (int) get_post_meta($post_id, 'disagree_count', true);
            update_post_meta($post_id, 'disagree_count', $count + 1);
        }

        wp_send_json_success();
    }

    function add_agree_disagree_after_content($content) {

        // Only for single post
        if (is_single() && is_main_query() && in_the_loop()) {
    
            $post_id = get_the_ID();
    
            $agree = get_post_meta($post_id, 'agree_count', true) ?: 0;
            $disagree = get_post_meta($post_id, 'disagree_count', true) ?: 0;
    
            $html = '
            <div class="agree-disagree-box">
                <button class="agree-btn" data-post="'.$post_id.'">👍 I Agree ('.$agree.')</button>
                <button class="disagree-btn" data-post="'.$post_id.'">👎 I Disagree ('.$disagree.')</button>
            </div>';
    
            return $content . $html;
        }
    
        return $content;
    }

    public function redirect_logged_in_users() {
        if ( is_page('login') && is_user_logged_in() ) {
            wp_redirect( home_url('/member-dashboard/') );
            exit;
        }
    }

    
    public function user_login_func() {
        /*if ( is_user_logged_in() ) {
            $current_user = wp_get_current_user();
            $user_roles = (array)$current_user->roles;
            
			 // Check if the user has a specific role and redirect accordingly
            if ( in_array( 'etla_member', $user_roles )) {
				// Redirect administrators to the dashboard
				wp_redirect( home_url('/member-dashboard') );
                exit();
            }*/

        if( isset($_REQUEST['status']) &&  ($_REQUEST['status'] == "email_invalid_token")){
            set_transient('user_login_error', '<h2>Email Verification Failed</h2>', 20); 
        }else if( isset($_REQUEST['status']) &&  ($_REQUEST['status'] == "email_verified")){
            if($_REQUEST['active'] == 0){
                set_transient('user_login_error', '<h2>Email Verified! ✅</h2>
Your profile is now under review and will be activated shortly. We will send you an email once activated.', 20); 
            }elseif($_REQUEST['active'] == 2){
				set_transient('user_login_error', '<h2>Email Already Verified! ✅</h2>
Your email is already verified', 20); 
			}else{
                set_transient('user_login_error', '<h2>Email Verified! ✅</h2>
Your profile is now activated. Please login and start posting', 20); 
            }
            
        }else if( isset($_REQUEST['reset'])){
            if($_REQUEST['reset'] == 'success'){
                set_transient('user_login_error', 'Password Reset Successfully, You can now login with new password', 20); 
            }else{
                set_transient('user_login_error', 'Password Reset failed for link expire, Try again', 20); 
            }
            
        }  

        // Retrieve any stored error message
        $error_message = get_transient('user_login_error');

        // Delete it after showing, so it doesn’t persist
        if ($error_message) {
            delete_transient('user_login_error');
        }

		ob_start();
		require_once MEMBERSHIP_PATH . 'views/frontend/user_login.php';
		return ob_get_clean();
	}

    public function handle_user_login() {

        if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) && wp_verify_nonce( $_POST['member_user_login_nonce'], 'member_user_login_submit' ) ) {

            if ( empty($_POST['username']) || empty($_POST['password']) ) {
                return new WP_Error('empty_fields', 'Email and password are required.');
            } 
            
            $email    = sanitize_email($_POST['username']);
            $password = $_POST['password'];

            // Get user by email
            $user = get_user_by('email', $email);

            if ( ! $user ) {
                set_transient('user_login_error', 'Invalid email or password', 20); 
                return true;
            }
            
            // Verify password
            if ( ! wp_check_password($password, $user->user_pass, $user->ID) ) {
                set_transient('user_login_error', 'Invalid email or password', 20); 
                return true;
            }

            // Check email verification meta
            $email_verified = get_user_meta($user->ID, 'email_verified', true);
            $active_status  = get_user_meta($user->ID, 'active', true);

            if( $email_verified != 1 ){  
                set_transient('user_login_error', 'Please verify your email address before logging in.', 20); 
                return true;    
            }

            if( $active_status != 1 ){
                set_transient('user_login_error', 'Your account is not active. Please contact support.', 20); 
                return true;               
            }

            $creds = array(
                'user_login'    => sanitize_email( $_POST['username'] ),
                'user_password' => $_POST['password'],
                'remember'      => isset( $_POST['rememberme'] ) ? true : false,
            );
        
            $user = wp_signon( $creds, false );
        
            if ( is_wp_error( $user ) ) {
                // Handle login error
                // Store the error message temporarily
                $error_message = $user->get_error_message();
                set_transient('user_login_error', $error_message, 20); 
            } else {
                // Successful login, redirect
                wp_redirect( home_url( '/member-dashboard/' ) );
                exit;
            }
        }
        
    }

    public function forgot_password_func(){
        ob_start();

        // Retrieve any stored error message
        $notification_message = get_transient('user_login_error');

        // Delete it after showing, so it doesn’t persist
        if ($notification_message) {
            delete_transient('user_login_error');
        }

		require_once MEMBERSHIP_PATH . 'views/frontend/forgot_password.php';
		return ob_get_clean();
    }

    public function handle_forgot_psw(){
        if ( isset( $_POST['username'] ) && wp_verify_nonce( $_POST['member_user_fpsw_nonce'], 'member_fpsw_submit' ) ) {

            $email      = $_POST['username'];
            $user = get_user_by('email', $email);

            if ( ! $user ) {
                $error_message = 'Given Email Id not registered';
                set_transient('user_login_error', $error_message, 20); 
                return true;
            }

            $token = wp_generate_password(32, false);
            update_user_meta($user->ID, 'reset_password_token', $token);
            update_user_meta($user->ID, 'reset_password_time', time());

            $mail_instance = new Mail();
            $mail_sent = $mail_instance->etla_member_forgot_password($user->ID, $token);

            $error_message = 'Password Reset Link have been sent to your registered email address';
            set_transient('user_login_error', $error_message, 20); 

            return;

        }
    }

    public function reset_password_func(){
        
        if ( isset( $_GET['reset_password'] ) && isset( $_GET['uid'] ) && isset( $_GET['token'] ) ) {
            ob_start();
            require_once MEMBERSHIP_PATH . 'views/frontend/reset_password.php';
		    return ob_get_clean();
        }else{
            wp_redirect( home_url( '/login/' ) );
            exit;
        }
    }

    public function handle_reset_psw(){
        if (
            !isset($_POST['member_user_resetpsw_nonce']) ||
            !wp_verify_nonce($_POST['member_user_resetpsw_nonce'], 'member_resetpsw_submit')
        ) {
            return;
        }
    
        
            $user_id = intval($_REQUEST['uid']);
            $token   = sanitize_text_field($_REQUEST['token']);
            $new_pass = $_POST['password'];
    
            $saved_token = get_user_meta($user_id, 'reset_password_token', true);
            $token_time  = get_user_meta($user_id, 'reset_password_time', true);
    
            // Token expiration (30 minutes)
            if (!$saved_token || $token !== $saved_token || (time() - $token_time) > 1800) {
                wp_safe_redirect(add_query_arg('reset', 'expired', home_url('/login/')));
                exit;
            }
    
            wp_set_password($new_pass, $user_id);
    
            delete_user_meta($user_id, 'reset_password_token');
            delete_user_meta($user_id, 'reset_password_time');
    
            wp_safe_redirect(add_query_arg('reset', 'success', home_url('/login/')));
            exit;
    }
	
	public function add_user_func() {
		ob_start();
		require_once MEMBERSHIP_PATH . 'views/frontend/add_user.php';
		return ob_get_clean();
	}
	
	public function handle_add_user() {
		if ( isset( $_POST['firstname'] ) && isset( $_POST['lastname'] ) && isset( $_POST['email'] ) && isset( $_POST['password'] ) && wp_verify_nonce( $_POST['etla_add_user_nonce'], 'etla_add_user_submit' ) ) {

            $first_name = sanitize_text_field($_POST['firstname']);
			$last_name  = sanitize_text_field($_POST['lastname']);
			$email      = sanitize_email($_POST['email']);
			$password   = sanitize_text_field($_POST['password']);
			$role       = 'etla_member'; // change if needed
			
			// Check Required Fields
			if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
				set_transient('user_signup_error', 'All fields are required.', 20); 
				return;
			}

			// Check if email exists
			if (email_exists($email)) {
				set_transient('user_signup_error', 'Email already exists. Please use another email.', 20); 
				return;
			}

			// Create the user
    		$user_id = wp_create_user($email, $password, $email);

        
            if (is_wp_error($user_id)) {
                // Handle login error
                // Store the error message temporarily
                $error_message = $user_id->get_error_message();
                set_transient('user_signup_error', $error_message, 20); 
            } else {
                // Update first & last name
				update_user_meta($user_id, 'first_name', $first_name);
				update_user_meta($user_id, 'last_name', $last_name);
                update_user_meta($user_id, 'email_verified', 0);
                update_user_meta($user_id, 'active', 0);

				// Update role
				$user_obj = new WP_User($user_id);
				$user_obj->set_role($role);
				set_transient('user_signup_error', 'You are successfully registered. Please check your email to verify your profile', 20); 

                $mail_instance = new Mail();
                $mail_sent = $mail_instance->etla_member_registartion($user_id);

                return;
            }
        }
	}

    public function handle_update_user() {
		if ( isset($_POST['etla_update_user_nonce']) && wp_verify_nonce( $_POST['etla_update_user_nonce'], 'etla_update_user_submit' ) ) {

            $first_name = sanitize_text_field($_POST['firstname']);
			$last_name  = sanitize_text_field($_POST['lastname']);
			$password   = sanitize_text_field($_POST['password']);
			
			// Check Required Fields
			if (empty($first_name) || empty($last_name)) {
				set_transient('user_signup_error', 'All fields are required.', 20); 
				return;
			}

			// Create the user
    		$current_user = wp_get_current_user();

            // Access the user ID from the object
            $user_id = $current_user->ID;


        
            // Update first & last name
            update_user_meta($user_id, 'first_name', $first_name);
            update_user_meta($user_id, 'last_name', $last_name);

            if(!empty($password)){
                wp_set_password( $password, $user_id );
            }

				
				set_transient('user_signup_error', 'Profile updated successfully', 20); 

                return;
            
        }
	}

    public function etla_handle_email_verification(){

        if (
            ! isset($_GET['verify_email'], $_GET['uid'], $_GET['token']) ||
            $_GET['verify_email'] != 1
        ) {
            return;
        }

        $user_id = absint($_GET['uid']);
        $token   = sanitize_text_field($_GET['token']);

        $saved_token = get_user_meta($user_id, 'email_verification_token', true);
		$email_verified = get_user_meta($user_id, 'email_verified', true);

        if( isset($email_verified) && ($email_verified == 1)){
			wp_redirect( home_url( '/login/?status=email_verified&active=2' ) );
            exit;
		}elseif ( empty($saved_token) || ! hash_equals($saved_token, $token) ) {
            wp_redirect( home_url( '/login/?status=email_invalid_token' ) );
            exit;
        }else{

            $active_status = get_user_meta($user_id, 'active', true);

            update_user_meta($user_id, 'email_verified', 1);
            // Remove token so it can't be reused
            delete_user_meta($user_id, 'email_verification_token');

            $mail_instance = new Mail();
            $mail_sent = $mail_instance->etla_member_email_verified($user_id);

            wp_redirect( home_url( '/login/?status=email_verified&active='.$active_status ) );
            exit;
        }
    
    
    }

    public function enable_wp_editor_on_frontend(){
		if (!is_page()) {
			return;
		}

        global $post;

        if (has_shortcode($post->post_content, 'member-add-content')) {

            // Required for TinyMCE + Quicktags
            wp_enqueue_editor();

            // Required for media uploader
            wp_enqueue_media();

            // Ensure jQuery is loaded
            wp_enqueue_script('jquery');
        }


	}

    function dashboard_func(){

        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit;
        }

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/profile.php';
        return ob_get_clean();
    }

    function content_func(){
        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit;
        }

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/content.php';
        return ob_get_clean();
    }
	
	function young_professional_func(){
        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit;
        }

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/young_professional.php';
        return ob_get_clean();
    }

    function add_content_func(){
        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit();
        }

        // Retrieve any stored error message
        $notification_message = get_transient('content_notification');

        // Delete it after showing, so it doesn’t persist
        if ($notification_message) {
            delete_transient('content_notification');
        }

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/add_content.php';
        return ob_get_clean();
    }

    function handle_content_create(){
        if ( isset($_POST['member_add_content_nonce']) && wp_verify_nonce( $_POST['member_add_content_nonce'], 'member_add_content_submit' ) ) {


            $current_user = wp_get_current_user();
            $post_title = sanitize_text_field($_POST['post_title']);
            $post_content = wp_kses_post($_POST['content']);
            $post_content_id = absint($_POST['member_categories']);

            if ( $post_title ) {
                // Define the new post details
                $member_post = array(
                    'post_title'    => $post_title,
                    'post_content'  => $post_content,
                    'post_status'   => 'publish', // Set the post status to 'publish'
                    'post_author'   => $current_user->ID , // Set the author ID (e.g., 1 for the admin user)
                    'post_type'     => 'post', // Set the post type (e.g., 'post' or a custom post type slug)
                    'post_category' => array( $post_content_id ) // Array of category IDs
                );

                // Insert the post into the database
                $post_id = wp_insert_post( $member_post );

                if ( !is_wp_error( $post_id ) ) {
                    // Post creation successful

                    //Notification

                    // Set cron to fire email in background
                    if ( ! wp_next_scheduled( 'etla_send_content_emails', array( $post_id ) ) ) {
                        
                        wp_schedule_single_event( time() + 10, 'etla_send_content_emails', array( $post_id ) );
                        
                    }

                    // You can add further actions here, e.g., adding post meta
                    set_transient('content_notification', 'Content added successfully', 20); 
                }else{
                    return;
                }
            }

        }
    }

    function member_events_func(){
		global $wpdb;
        $event_main_tbl = $wpdb->prefix . 'etla_event';
        $event_attendee_tbl = $wpdb->prefix . 'etla_event_attendees';
		
		if(isset($_GET['event_response']) && ($_GET['event_response'] == 1)){
            $attendee_id = absint($_GET['attendeeId']);
            $token = sanitize_text_field($_GET['token']);

			$wpdb->update(
                $event_attendee_tbl,
                array( 'email_response' => 1 ),
                array( 'id' => $attendee_id ),
                array( '%d' ),
                array( '%d' )
            );

            // The SQL query with a JOIN clause
            $eventquerystr = $wpdb->prepare(
                "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_type
                FROM {$event_main_tbl} AS e
                INNER JOIN {$event_attendee_tbl} AS ea ON e.id = ea.event_id
                WHERE ea.id = %d
                AND e.event_joining_link = %s",
                $attendee_id,
                $token
            );

            // Execute the query and get results as an array of objects
            $event = $wpdb->get_row($eventquerystr, OBJECT);
			$joiningLink = Membership_Users::event_meta('joining_link',$event->id);
			$location = Membership_Users::event_meta('joining_link',$event->id);
			$contactPerson = Membership_Users::event_meta('contactperson',$eachevent->id);
			$contactNumber  = Membership_Users::event_meta('contactpersoncontact',$event->id);
			
            echo "<h2>You are Markes as attendee for this event</h2>";
            echo "<h4>Event Details :</h4>";
            echo "<strong>Event:</strong>$event->event_name<br/>";
            echo "<strong>Date Time:</strong>$event->event_date<br/>";
            if($event->event_type == 'virtual'){
                echo '<strong>Joining Link :</strong><a href="'.$joiningLink.'">'.$joiningLink.'</a><br/>';
            }else{
                echo "<strong>Location :</strong>$location<br/>";
                echo "<strong>Contact Person :</strong>$contactPerson<br/>";
                echo "<strong>Contact Number :</strong>$contactNumber<br/>";
            }
            return;
        }
        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit;
        }

        $current_user = wp_get_current_user();
        $user_id = $current_user->ID;

        // The SQL query with a JOIN clause
        $querystr = $wpdb->prepare(
            "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_type
            FROM {$event_main_tbl} AS e
            INNER JOIN {$event_attendee_tbl} AS ea ON e.id = ea.event_id
            WHERE ea.email_response = 1
            AND ea.user_email = %s
            AND e.event_date >= %s
            ORDER BY e.event_date ASC",
            $current_user->user_email,
            current_time( 'Y-m-d 00:00:00' )
        );

        // Execute the query and get results as an array of objects
        $memberEvents = $wpdb->get_results($querystr, OBJECT);

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/member_events.php';
        return ob_get_clean();
    }

    public function event_meta($metaname, $eventid){
        global $wpdb;
        $event_meta_tbl = $wpdb->prefix . 'etla_event_meta';
        $querystr = $wpdb->prepare(
            "SELECT em.event_value
            FROM {$event_meta_tbl} AS em
            WHERE em.event_id = %d
            AND em.event_option = %s",
            $eventid,
            $metaname
        );

        // Execute the query and get results as an array of objects
        $eventsMeta = $wpdb->get_row($querystr, OBJECT);

        return $eventsMeta->event_value;
    }

    public function etla_send_content_emails($post_id){
        global $wpdb;

        $args = array(
            'role__in'    => array('etla_member','administrator'), 
            'orderby' => 'display_name',
            'order'   => 'ASC',
			/*'include'  => array(5), */
            'meta_query' => array(
                array(
                    'key'     => 'active', // your usermeta key
                    'value'   => '1',
                    'compare' => '='
                ),
            ),
        );
        
        $etlausers = get_users( $args );

        $mail_instance = new Mail();
        foreach($etlausers as $eachuser){
            
            $mail_sent = $mail_instance->etla_new_content_notification($post_id, $eachuser->ID);

            sleep(5);

        }

        
    }

    public function handle_delete_content(){
        if ( ! isset($_POST['nonce']) || ! wp_verify_nonce( $_POST['nonce'], 'etla_member_nonce' ) ) {
            wp_send_json_error('Invalid nonce');
        }

        $post_id = absint($_POST['contentId']);
        $post = get_post($post_id);

        if ( $post && (int) $post->post_author === get_current_user_id() ) {
            wp_delete_post( $post_id, true );
        }

        exit();
    }

    function add_contact_func(){
        if( !is_user_logged_in() ){
            wp_redirect( home_url('/login/') );
            exit;
        }

        // Retrieve any stored error message
        $notification_message = get_transient('content_notification');

        // Delete it after showing, so it doesn’t persist
        if ($notification_message) {
            delete_transient('content_notification');
        }

        ob_start();
        require_once MEMBERSHIP_PATH . 'views/frontend/contact.php';
        return ob_get_clean();
    }

    public function etla_handle_contact_submit(){

        if ( isset($_POST['etla_add_contact_nonce']) && wp_verify_nonce( $_POST['etla_add_contact_nonce'], 'etla_add_contact_submit' ) ) {
           
            $subject = sanitize_text_field($_POST['subject']);
            $body = wp_kses_post($_POST['message']);

            $mail_instance = new Mail();
            $mail_sent = $mail_instance->etla_admin_contact($subject,$body);

            set_transient('content_notification', 'Notification mail sent to admin', 20); 

            return;
            

        }

        return true;
    }

    public function post_reaction_func(){
        ?>
        <div class="agree-disagree">
            <button class="agree-btn" data-post="<?php echo get_the_ID(); ?>">👍 I Agree</button>
            <button class="disagree-btn" data-post="<?php echo get_the_ID(); ?>">👎 I Disagree</button>

            <p>
                Agree: <span id="agree-count"><?php echo get_post_meta(get_the_ID(), 'agree_count', true) ?: 0; ?></span> |
                Disagree: <span id="disagree-count"><?php echo get_post_meta(get_the_ID(), 'disagree_count', true) ?: 0; ?></span>
            </p>
        </div>
        <?php
    }
}