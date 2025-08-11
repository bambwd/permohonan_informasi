<?php
if (!defined('ABSPATH')) exit;

trait FTS_Assets
{
    /**
     * Daftarkan CSS dan JS
     */
    public function enqueue_assets()
    {
        wp_enqueue_style('form-tracking-style', plugin_dir_url(__FILE__) . '../assets/tracking-form-css.css', array(), '1.7');
        wp_enqueue_script('form-tracking-script', plugin_dir_url(__FILE__) . '../assets/tracking-form-script.js', array('jquery'), '1.7', true);
    }

    public function enqueue_admin_assets($hook_suffix)
    {
        // You can restrict loading to your plugin's specific pages if desired
        // For example, by checking $hook_suffix against your admin page slugs:
        // $allowed_hooks = array('toplevel_page_form-tracking', 'form-tracking_page_form-objections-admin');
        // if (!in_array($hook_suffix, $allowed_hooks)) {
        // return;
        // }

        wp_enqueue_style(
            'form-tracking-admin-styles',
            plugin_dir_url(__FILE__) . '../assets/tracking-form-css.css',
            array(),
            '1.7'
        );
    }
}
