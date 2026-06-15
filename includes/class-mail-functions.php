<?php
class Mail { 

    function etla_member_registartion($userId){

        $user = get_userdata($userId);

        if ( ! $user ) {
            return;
        }

        // Generate verification token
        $token = wp_generate_password(32, false);
        update_user_meta($userId, 'email_verification_token', $token);

        // Verification link
        $verification_link = add_query_arg(
            array(
                'verify_email' => '1',
                'uid' => $userId,
                'token' => $token
            ),
            site_url('/verify-email')
        );

        $activation_link = add_query_arg(
            array(
                'statusupdate' => '1',
                'user_id' => $userId,
                'token' => $token
            ),
            site_url('/wp-admin/admin.php?page=etla-members-users')
        );

        // Email data
        $to = $user->user_email;

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_registration.html');

        $site_title = get_bloginfo('name');
        $placeholders = ['{{first_name}}', '{{verification_link}}', '{{site_name}}'];
        $dynamic_values = [$user->first_name, $verification_link, $site_title];

        $subject = 'Verify your email for '.$site_title;
        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );
    
        wp_mail($to, $subject, $email_body, $headers);

        //Email Send to Admin
    
        $to = 'info@etla-trade.eu';

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_registration_admin.html');

        $site_title = get_bloginfo('name');
        $placeholders = ['{{first_name}}', '{{last_name}}', '{{user_email}}', '{{user_reg_date}}', '{{user_activation_link}}', '{{site_name}}'];
        $dynamic_values = [$user->first_name, $user->last_name, $user->user_email, date('d M Y, h:i A', strtotime($user->user_registered)), $activation_link, $site_title];

        $subject = 'Action Required: New User Waiting Approval';
        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);
    
        wp_mail($to, $subject, $email_body, $headers);

    }

    function etla_member_email_verified($userId){

        $user = get_userdata($userId);

        if ( ! $user ) {
            return;
        }

        // Email data
        $to = $user->user_email;
        $active_status = get_user_meta($userId, 'active', true);

        if(isset($active_status) && ($active_status == '1')){
            $status_message = 'Your account is now fully active.';
        }else{
            $status_message = 'Your account is now under review and will be activated shortly. We will send you an email once activated.';
        }

        $login_link = site_url('/login');
        $support_email = 'info@etla-trade.eu';

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_email_verified.html');

        $site_title = get_bloginfo('name');
        $placeholders = ['{{first_name}}', '{{status_message}}', '{{email_address}}', '{{site_name}}', '{{login_link}}', '{{support_email}}'];
        $dynamic_values = [$user->first_name, $status_message, $user->user_email, $site_title, $login_link, $support_email ];

        $subject = 'Email Verified Successfully - Welcome to '.$site_title;
        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );
    
        wp_mail($to, $subject, $email_body, $headers);


        //Notify Admin 
        $to = 'info@etla-trade.eu';
        if(isset($active_status) && ($active_status == '1')){

            $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_email_verified_notified_admin.html');

            $site_title = get_bloginfo('name');
            $placeholders = ['{{email_address}}', '{{site_name}}'];
            $dynamic_values = [$user->user_email, $site_title ];

            $subject = 'User Email Verified: '.$user->user_email;
            $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);
        
            wp_mail($to, $subject, $email_body, $headers);

        }else{
            $token = wp_generate_password(32, false);
            $activation_link = add_query_arg(
                array(
                    'statusupdate' => '1',
                    'user_id' => $userId,
                    'token' => $token
                ),
                site_url('/wp-admin/admin.php?page=etla-members-users')
            );

            $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_email_verified_activated_admin.html');

            $site_title = get_bloginfo('name');
            $placeholders = ['{{first_name}}', '{{email_address}}', '{{user_activation_link}}', '{{site_name}}'];
            $dynamic_values = [$user->first_name, $user->user_email, $activation_link, $site_title ];

            $subject = 'User Verified Email - Account Activation Required: '.$user->user_email;
            $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);
        
            wp_mail($to, $subject, $email_body, $headers);

        }


    }

    function etla_member_forgot_password($userId, $token){

        $user = get_userdata($userId);

        if ( ! $user ) {
            return;
        }

        $reset_link = add_query_arg(array(
            'reset_password' => 1,
            'uid'   => $user->ID,
            'token' => $token
        ), site_url('/reset-password'));

        // Email data
        $site_title = get_bloginfo('name');
        $to = $user->user_email;
        $subject = 'Reset your '.$site_title.' password';


        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_reset_password.html');

        
        $placeholders = ['{{first_name}}', '{{reset_link}}', '{{site_name}}'];
        $dynamic_values = [$user->first_name, $reset_link, $site_title];

        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );
    
        wp_mail($to, $subject, $email_body, $headers);

    }

    function etla_member_activation($userId, $status){

        $user = get_userdata($userId);

        if ( ! $user ) {
            return;
        }

        $userstatus = ($status == 1 ) ? 'Active' : 'Inactive';

        // Email data
        $to = $user->user_email;

        $site_title = get_bloginfo('name');
        if($status == 1){

            $subject = 'Your '.$site_title.' Account is Now Active!';

            $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_status_active.html');

            $login_link = site_url('/login');

            $placeholders = ['{{first_name}}', '{{user_email}}', '{{login_link}}', '{{site_name}}', '{{support_email}}'];
            $dynamic_values = [$user->first_name, $user->user_email, $login_link, $site_title, 'info@etla-trade.eu'];

        }else{

            $subject = 'Important Update: Your '.$site_title.' Account Status';

            $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/user_status_inactive.html');

            $login_link = site_url('/login');

            $placeholders = ['{{first_name}}', '{{site_name}}'];
            $dynamic_values = [$user->first_name, $site_title];

        }
        

        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );
    
        wp_mail($to, $subject, $email_body, $headers);
    


    }

    function etla_event_register($eventId, $userEmail, $attendeeId){
		global $wpdb;
		
        $event_main_tbl = $wpdb->prefix . 'etla_event';
		$event_attendee_tbl = $wpdb->prefix . 'etla_event_attendees';
        
        // The SQL query with a JOIN clause
        $querystr = $wpdb->prepare(
            "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_type, e.event_joining_link
            FROM {$event_main_tbl} AS e
            WHERE e.id = %d",
            $eventId
        );

        // Execute the query and get results as an array of objects
        $memberEvents = $wpdb->get_row($querystr, OBJECT);

        // Email data
        $to = $userEmail;
        $subject = 'Event Invitaion : '.$memberEvents->event_name.' - '.$memberEvents->event_date;

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/event.html');

        /*if($memberEvents->event_type == 'virtual'){
            $meta = '<strong>Joining Link:</strong> '.Membership_Users::event_meta('joining_link',$eventId); 
        }else{
            $meta = '<strong>Location:</strong> '. Membership_Users::event_meta('location',$eachevent->id).'<br/>';
            $meta .= '<strong>Contact Person:</strong> '. Membership_Users::event_meta('contactperson',$eachevent->id).'<br/>';
            $meta .= '<strong>Contact Number:</strong> '. Membership_Users::event_meta('contactpersoncontact',$eachevent->id).'<br/>';

       }*/
		
		$meta = '';
		
		// Verification link
        $attendence_link = add_query_arg(
            array(
                'event_response' => '1',
                'attendeeId' => $attendeeId,
                'token' => $memberEvents->event_joining_link
            ),
            site_url('/events')
        );

        $site_title = get_bloginfo('name');
        $placeholders = ['{{event_name}}', '{{date}}', '{{event_meta}}', '{{description}}', '{{rsvp_link}}', '{{site_name}}'];
        $dynamic_values = [$memberEvents->event_name, $memberEvents->event_date, $meta, $memberEvents->event_description, $attendence_link, $site_title];

        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );
    
        if(wp_mail($to, $subject, $email_body, $headers)){
			
			$wpdb->update(
                    $event_attendee_tbl,
                    array(
                        'email_fired' => 1
                    ),
                    array(
                        'user_email' => $to,
						'event_id' => $eventId
                    )
                );
		}
    


    }

    function etla_new_content_notification($articleId, $userID){
		global $wpdb;
		
        $user = get_userdata($userID);

        if ( ! $user ) {
            return;
        }

        // Get the post object
        $post = get_post( $articleId );

        if ( ! $post ) {
            return;
        }

        // Get the title
        $title = $post->post_title;
        // Get the manually set excerpt
        $excerpt = $post->post_excerpt;
        // Get the categories
        $categories = get_the_category( $articleId ); 
        $categoryName = '';

        if ( ! empty( $categories ) ) {
            foreach ( $categories as $category ) {
                $categoryName .= esc_html($category->cat_name) . " ";
            }
        }

        $permalink = get_permalink( $articleId );
        

        // Get the author ID associated with the post ID
        $author_id = get_post_field( 'post_author', $articleId );

        // Get the author's first name using their author ID
        $author_first_name = get_the_author_meta( 'first_name', $author_id );

        //Member Name
        $user_first = get_user_meta( $userID, 'first_name', true ); 


        // Email data
        $to = $user->user_email;

        $subject = 'New Article Spotlight from '.$author_first_name;

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/content.html');
		
		$site_title = get_bloginfo('name');
        $placeholders = ['{{member_name}}', '{{author}}', '{{article_name}}', '{{article_link}}', '{{exceprt}}', '{{category_name}}', '{{site_name}}'];
        $dynamic_values = [$user_first, $author_first_name, $title, $permalink, $excerpt, $categoryName, $site_title];

        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );

        wp_mail($to, $subject, $email_body, $headers);
    


    }

    function etla_admin_contact($subject,$body){

        // Email data
        $current_user = wp_get_current_user();
        $to = 'info@etla-trade.eu';

        $subject = 'Contact form Member : '.$subject;

        $emailTemplate = file_get_contents(MEMBERSHIP_URL.'/email-template/contact.html');
		
		$site_title = get_bloginfo('name');
        $placeholders = ['{{first_name}}', '{{email_id}}', '{{body}}', '{{site_name}}'];
        $dynamic_values = [$current_user->user_firstname, $current_user->user_email, $body, $site_title];

        $email_body = str_replace($placeholders, $dynamic_values, $emailTemplate);

        $headers = array(
            'From: ETLA <info@etla-trade.eu>',
            'Content-Type: text/html; charset=UTF-8'
        );

        wp_mail($to, $subject, $email_body, $headers);

    }

}
?>