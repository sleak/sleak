<?php

namespace App\Admin;

class Cleanup
{
    public function __construct()
    {
        if (! function_exists('add_action')) {
            return;
        }

        if (config('admin.remove_dashboard', false)) {
            $this->cleanupMenu();
        }

        if (config('admin.disable_comments', false)) {
            $this->disableComments();
        }
    }

    /**
     * Clean up admin menu by removing unnecessary items
     */
    private function cleanupMenu()
    {
        add_action('admin_menu', function () {
            remove_menu_page('index.php');  // Remove Dashboard
        });
    }

    /**
     * Close comments on the front end and in the admin.
     */
    public static function closeComments(): void
    {
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);
        add_filter('comments_array', '__return_empty_array', 10, 2);
    }

    /**
     * Disable WordPress comments system
     */
    private function disableComments()
    {
        self::closeComments();

        // Remove comments page in menu
        add_action('admin_menu', function () {
            remove_menu_page('edit-comments.php');
        });

        // Remove comments links from admin bar
        add_action('init', function () {
            if (is_admin_bar_showing()) {
                remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
            }
        });

        add_action('admin_init', function () {
            // Redirect any user trying to access comments page
            global $pagenow;

            if ($pagenow === 'edit-comments.php') {
                wp_redirect(admin_url());
                exit;
            }

            // Remove comments metabox from dashboard
            remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

            // Disable support for comments and trackbacks in post types
            foreach (get_post_types() as $post_type) {
                if (post_type_supports($post_type, 'comments')) {
                    remove_post_type_support($post_type, 'comments');
                    remove_post_type_support($post_type, 'trackbacks');
                }
            }
        });
    }
}
