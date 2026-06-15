<section class="members_user_login">
    <form id="userlogin" method="post">

        <?php if (!empty($error_message)) : ?>
            <div class="notification-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>


        <input type="hidden" name="member_user_login_nonce" value="<?php echo wp_create_nonce('member_user_login_submit'); ?>">
        <div class="form-group">
            <label for="username"><?php _e('User Name / Email', 'etla-membership'); ?> <span class="red">*</span></label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password"><?php _e('Password', 'etla-membership'); ?> <span class="red">*</span></label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <input type="checkbox" id="rememberme" name="rememberme"> <?php _e('Remember Me', 'etla-membership'); ?>
        </div>
        <button type="submit" name="user_login" class="btn-submit"><?php _e('Login', 'etla-membership'); ?></button>
    </form>
    <a class="createusrlink" href="<?php echo home_url( '/create-user/' ) ?>" class="link"><?php _e('Not have account Yet? Create Account', 'etla-membership'); ?></a>
    <br/><br/>
    <a class="fpwlink" href="<?php echo home_url( '/forgot-password/' ) ?>" class="link"><?php _e('Forgot Password? Click here', 'etla-membership'); ?></a>
</section>