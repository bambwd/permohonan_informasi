<?php

/**
 * Plugin Name: Form Tracking System
 * Description: Plugin form input dengan sistem kode pelacakan untuk melihat progress.
 * Version: 1.8
 * Author: PT. Hanjuan
 */

// Pastikan tidak ada akses langsung ke file
if (!defined('ABSPATH')) {
    exit;
}

// Definisikan konstanta path plugin untuk kemudahan
define('FTS_PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));
define('FTS_PLUGIN_DIR_URL', plugin_dir_url(__FILE__)); // Berguna untuk path aset di traits
define('FTS_MAIN_PLUGIN_FILE', __FILE__); // Berguna untuk register_activation_hook jika methodnya di trait

// Muat semua file Traits
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-activation.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-assets.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-shortcodes.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-form-handlers.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-admin.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-ajax.php';
require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-trait-utilities.php';

require_once FTS_PLUGIN_DIR_PATH . 'includes/fts-global-ajax-handlers.php';

class Form_Tracking_System
{

    use FTS_Activation,
        FTS_Assets,
        FTS_Shortcodes,
        FTS_Form_Handlers,
        FTS_Admin,
        FTS_Ajax,
        FTS_Utilities;

    public function __construct()
    {
        // Hook untuk aktivasi plugin
        register_activation_hook(FTS_MAIN_PLUGIN_FILE, array($this, 'activate_plugin'));

        // Daftarkan shortcode
        add_shortcode('tracking_form', array($this, 'render_form'));
        add_shortcode('tracking_status', array($this, 'render_tracking_page'));
        add_shortcode('tracking_dashboard', array($this, 'render_dashboard_stats'));
        add_shortcode('tracking_objection_form', array($this, 'render_objection_form'));
        add_shortcode('tracking_objection_status', array($this, 'render_objection_tracking_page'));

        // Hook untuk menangani form submit
        add_action('init', array($this, 'handle_form_submission'));
        add_action('init', array($this, 'handle_tracking_request'));
        add_action('init', array($this, 'handle_objection_submission'));

        // Daftarkan script dan style
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets')); // Add this line

        // Tambahkan menu admin
        add_action('admin_menu', array($this, 'add_admin_menus'));

        // Hook untuk menangani aksi ekspor
        add_action('admin_post_export_tracking_csv', array($this, 'handle_export_csv'));
        // TODO: add_action('admin_post_export_objections_csv', array($this, 'handle_export_objections_csv'));

        // AJAX handlers
        add_action('wp_ajax_get_entry_details', 'get_entry_details_ajax');
        add_action('wp_ajax_get_objection_details', array($this, 'get_objection_details_ajax'));
    }
} // End Class Form_Tracking_System

// Inisialisasi plugin
if (class_exists('Form_Tracking_System')) {
    $form_tracking_system = new Form_Tracking_System();
}
