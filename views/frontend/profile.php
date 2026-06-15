<section class="directory_container">
    <div class="sidebar">
        <?php require_once MEMBERSHIP_PATH . 'views/frontend/sidebar/menu.php'; ?>
    </div>
    <div class="rightarea">
    <form id="edituser" method="post">
            <?php
            // Retrieve any stored error message
            $error_message = get_transient('user_signup_error');

            // Delete it after showing, so it doesn’t persist
            if ($error_message) {
                delete_transient('user_signup_error');
            }
            ?>
            <?php if (!empty($error_message)) : ?>
                <div class="notification-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <?php
            // Get the current user object
            $current_user = wp_get_current_user();

            // Check if the user object is valid (safe usage)
            if ( !($current_user instanceof WP_User) ) {
                return;
            }

            // Access and display user information
            $first_name = $current_user->user_firstname;
            $last_name  = $current_user->user_lastname;
            $email      = $current_user->user_email;   
            ?>

            <input type="hidden" name="etla_update_user_nonce" value="<?php echo wp_create_nonce('etla_update_user_submit'); ?>">
            <div class="form-group">
                <label for="firstname"><?php _e('First Name', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="text" id="firstname" name="firstname" value="<?php echo $first_name ?>" required>
            </div>
            <div class="form-group">
                <label for="lastname"><?php _e('Last Name', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="text" id="lastname" name="lastname" value="<?php echo $last_name ?>" required>
            </div>
            <div class="form-group">
                <label for="email"><?php _e('Email', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="email" id="email" name="email" disabled value="<?php echo $email ?>" required>
            </div>
            <div class="form-group">
                <label for="password"><?php _e('Password', 'etla-membership'); ?></label>
                <input type="password" id="password" name="password">
            </div>
            <button type="submit" name="user_submit" class="btn-submit"><?php _e('Update', 'etla-membership'); ?></button>
        </form>
    </div>
</section>