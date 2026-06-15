<section class="members_user_login">
    <form id="userresetpsw" method="post">

        <?php if (!empty($notification_message)) : ?>
            <div class="notification-error">
                <?php echo $notification_message; ?>
            </div>
        <?php endif; ?>


        <input type="hidden" name="member_user_resetpsw_nonce" value="<?php echo wp_create_nonce('member_resetpsw_submit'); ?>">
        <div class="form-group">
            <label for="password"><?php _e('Password', 'etla-membership'); ?> <span class="red">*</span></label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="cfmpassword"><?php _e('Confirm Password', 'etla-membership'); ?> <span class="red">*</span></label>
            <input type="password" id="cfmpassword" name="cfmpassword" required>
        </div>
        <button type="submit" name="user_login" class="btn-submit"><?php _e('Update Password', 'etla-membership'); ?></button>
    </form>
    <a href="<?php echo home_url( '/login/' ) ?>" class="link"><?php _e('Already Have Account? Login', 'etla-membership'); ?></a>
</section>