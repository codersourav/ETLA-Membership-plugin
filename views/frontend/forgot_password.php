<section class="members_user_login">
    <form id="userforgotpsw" method="post">

        <?php if (!empty($notification_message)) : ?>
            <div class="notification-error">
                <?php echo $notification_message; ?>
            </div>
        <?php endif; ?>


        <input type="hidden" name="member_user_fpsw_nonce" value="<?php echo wp_create_nonce('member_fpsw_submit'); ?>">
        <div class="form-group">
            <label for="username"><?php _e('User Name / Email', 'etla-membership'); ?> <span class="red">*</span></label>
            <input type="text" id="username" name="username" required>
        </div>
        <button type="submit" name="user_login" class="btn-submit"><?php _e('Submit', 'etla-membership'); ?></button>
    </form>
    <a href="<?php echo home_url( '/login/' ) ?>" class="link"><?php _e('Already Have Account? Login', 'etla-membership'); ?></a>
</section>