<?php
class Membership_Main {

    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);

        add_role( 'etla_member', // Unique slug for the role
                    __( 'ETLA Member', 'ETLA' ), // Display name for the role
                    array(
                        'read' => true, // Example capability: allows reading posts
                        'edit_posts' => true, // Example capability: allows editing their own posts
                        'upload_files' => true,
                    )
        );

        if (current_user_can('etla_member')) {
            add_filter('show_admin_bar', '__return_false');
        }
		
		add_filter('breadcrumb_trail_items', function($items) {

			foreach ($items as $key => $item) {

				// Remove only the "Blog" item (not category)
				if (stripos($item, '>Blog<') !== false) {
					unset($items[$key]);
				}
			}

			// Re-index array to avoid broken structure
			return array_values($items);

		});
		
		add_filter('widget_posts_args', function($args) {

			// Apply only on category pages
			if (is_category()) {
				$current_category = get_queried_object_id();

				$args['cat'] = $current_category;
				
				if (is_single()) {
					$args['post__not_in'] = [get_the_ID()];
				}

			}

			return $args;
		});
    

    }

    public function enqueue_admin_assets($hook) {

        // Admin CSS
        wp_enqueue_style(
            'members-admin-datatable-css',
            MEMBERSHIP_URL . 'assets/admin/css/dataTables.css',
            array(),
            MEMBERSHIP_VERSION
        );
        wp_enqueue_style(
            'members-admin-select-css',
            MEMBERSHIP_URL . 'assets/admin/css/select2.min.css',
            array(),
            MEMBERSHIP_VERSION
        );
        wp_enqueue_style(
            'members-admin-css',
            MEMBERSHIP_URL . 'assets/admin/css/membersadmin.css',
            array(),
            MEMBERSHIP_VERSION
        );

        // Admin JS
        wp_enqueue_script(
            'members-admin-datatable-js',
            MEMBERSHIP_URL . 'assets/admin/js/dataTables.js',
            array('jquery'),
            MEMBERSHIP_VERSION,
            true
        );
        wp_enqueue_script(
            'members-admin-select-js',
            MEMBERSHIP_URL . 'assets/admin/js/select2.min.js',
            array('jquery'),
            MEMBERSHIP_VERSION,
            true
        );
        wp_enqueue_script(
            'etla-validate-js',
            MEMBERSHIP_URL . 'assets/admin/js/jquery.validate.min.js',
            ['jquery'],
            MEMBERSHIP_VERSION,
            true
            );
        wp_enqueue_script(
            'etla-additional-validate-js',
            MEMBERSHIP_URL . 'assets/admin/js/additional-methods.min.js',
            ['jquery'],
            MEMBERSHIP_VERSION,
            true
        );
        wp_enqueue_script(
            'members-admin-js',
            MEMBERSHIP_URL . 'assets/admin/js/membersadmin.js',
            array('jquery'),
            MEMBERSHIP_VERSION,
            true
        );

    }

    public function enqueue_frontend_assets($hook) {

        wp_enqueue_style( 'etla_member_style',
                          MEMBERSHIP_URL . 'assets/frontend/css/etlamemberstyle.css',
                          [],
                          MEMBERSHIP_VERSION
                        );

        wp_enqueue_script('etla-validate-js',
                        MEMBERSHIP_URL . 'assets/frontend/js/jquery.validate.min.js',
                        ['jquery'],
                        MEMBERSHIP_VERSION,
                        true
                     );
        wp_enqueue_script('etla-additional-validate-js',
                     MEMBERSHIP_URL . 'assets/frontend/js/additional-methods.min.js',
                     ['jquery'],
                     MEMBERSHIP_VERSION,
                     true
                  );
        wp_enqueue_script('etla-member-js',
                           MEMBERSHIP_URL . 'assets/frontend/js/etlamember.js',
                           ['jquery'],
                           MEMBERSHIP_VERSION,
                           true
                        );

        wp_localize_script('etla-member-js', 'etlaMemberAjax', [
                            'ajax_url' => admin_url('admin-ajax.php'),
                            'nonce'    => wp_create_nonce('etla_member_nonce')
                        ]);
    }

}