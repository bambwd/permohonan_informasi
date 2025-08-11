<?php
if (!defined('ABSPATH')) exit;

trait FTS_Activation
{
    /**
     * Dijalankan saat plugin diaktifkan
     */
    public function activate_plugin()
    {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $table_name_entries = $wpdb->prefix . 'form_tracking_entries';
        $sql_entries = "CREATE TABLE $table_name_entries (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            tracking_code varchar(20) NOT NULL,
            name varchar(100) NOT NULL,
            applicant_type varchar(50) DEFAULT '' NOT NULL,
            identity_number varchar(100) DEFAULT '' NOT NULL,
            address text DEFAULT '' NOT NULL,
            occupation varchar(100) DEFAULT '' NOT NULL,
            phone varchar(20) NOT NULL,
            email varchar(100) NOT NULL,
            detailed_information_needed text DEFAULT '' NOT NULL,
            purpose_of_information text DEFAULT '' NOT NULL,
            how_to_obtain_information varchar(255) DEFAULT '' NOT NULL,
            copy_type varchar(50) DEFAULT '' NOT NULL,
            copy_delivery_method varchar(100) DEFAULT '' NOT NULL,
            status varchar(50) NOT NULL DEFAULT 'Diterima',
            status_notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY tracking_code (tracking_code)
        ) $charset_collate;";

        $table_name_objections = $wpdb->prefix . 'form_objections';
        $sql_objections = "CREATE TABLE $table_name_objections (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            objection_tracking_code varchar(20) NOT NULL,
            original_tracking_code varchar(20) DEFAULT '' NOT NULL,
            purpose_of_information_use text DEFAULT '' NOT NULL,
            applicant_name varchar(100) DEFAULT '' NOT NULL,
            applicant_address text DEFAULT '' NOT NULL,
            applicant_occupation varchar(100) DEFAULT '' NOT NULL,
            applicant_phone varchar(20) DEFAULT '' NOT NULL,
            case_summary text DEFAULT '' NOT NULL,
            proxy_name varchar(100) DEFAULT NULL,
            proxy_address text DEFAULT NULL,
            proxy_phone varchar(20) DEFAULT NULL,
            objection_reason varchar(255) DEFAULT '' NOT NULL,
            status varchar(50) NOT NULL DEFAULT 'Diajukan', 
            status_notes text DEFAULT NULL, 
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY objection_tracking_code (objection_tracking_code)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_entries);
        dbDelta($sql_objections);
    }
}
