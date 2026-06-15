<section class="directory_container">
    <div class="sidebar">
        <?php require_once MEMBERSHIP_PATH . 'views/frontend/sidebar/menu.php'; ?>
    </div>
    <div class="rightarea">
        <h2>Add Contact</h2>
        <?php if (!empty($notification_message)) : ?>
            <div class="notification-error">
                <?php echo $notification_message; ?>
            </div>
        <?php endif; ?>
        <?php
        $current_user = wp_get_current_user();
        if ( $current_user instanceof WP_User ) {
            $user_email = $current_user->user_email;
        }
        ?>
        <form id="contact" method="post">
            <input type="hidden" name="etla_add_contact_nonce" value="<?php echo wp_create_nonce('etla_add_contact_submit'); ?>">
            <div class="row">
                <label for="email"><?php _e('From', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="email" id="email" name="email" value="<?php echo $user_email; ?>" required readonly>
            </div>
            <div class="row">
                <label for="subject"><?php _e('Subject', 'etla-membership'); ?> <span class="red">*</span></label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="row">
                <label for="message"><?php _e('Message', 'etla-membership'); ?> <span class="red">*</span></label>
                <textarea name="message" rows="20" cols="20"></textarea>
            </div>
            <div class="row">
                <button type="submit" name="compose_message" class="btn-submit"><?php _e('Send', 'etla-membership'); ?></button>
            </div>
        </form>
    </div>
</section>