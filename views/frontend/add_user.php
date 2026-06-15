<section class="etla_member_container">
    <div class="etla_add_user">
        <form id="adduser" method="post">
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

            <input type="hidden" name="etla_add_user_nonce" value="<?php echo wp_create_nonce('etla_add_user_submit'); ?>">
            <div class="form-group">
                <label for="firstname"><?php _e('First Name', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="text" id="firstname" name="firstname" required>
            </div>
            <div class="form-group">
                <label for="lastname"><?php _e('Last Name', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="text" id="lastname" name="lastname" required>
            </div>
            <div class="form-group">
                <label for="email"><?php _e('Email', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password"><?php _e('Password', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="user_submit" class="btn-submit"><?php _e('Register', 'etla-membership'); ?></button>
        </form>
		<a href="<?php echo home_url( '/login/' ) ?>" class="link"><?php _e('Already Have Account? Login', 'etla-membership'); ?></a>
    </div>
</section>