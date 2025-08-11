<?php
if (!defined('ABSPATH')) exit;

trait FTS_Form_Handlers
{
    /**
     * Handle form submission (Permohonan Informasi)
     */
    public function handle_form_submission()
    {
        if (isset($_POST['form_tracking_submit']) && isset($_POST['form_tracking_nonce']) && wp_verify_nonce($_POST['form_tracking_nonce'], 'form_tracking_action')) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'form_tracking_entries';
            $tracking_code = $this->generate_tracking_code();

            $name = sanitize_text_field($_POST['name']);
            $applicant_type = sanitize_text_field($_POST['applicant_type']);
            $identity_number = sanitize_text_field($_POST['identity_number']);
            $address = sanitize_textarea_field($_POST['address']);
            $occupation = sanitize_text_field($_POST['occupation']);
            $phone = sanitize_text_field($_POST['phone']);
            $email = sanitize_email($_POST['email']);
            $detailed_information_needed = sanitize_textarea_field($_POST['detailed_information_needed']);
            $purpose_of_information = sanitize_textarea_field($_POST['purpose_of_information']);

            $how_to_obtain_arr = isset($_POST['how_to_obtain_information']) && is_array($_POST['how_to_obtain_information'])
                ? array_map('sanitize_text_field', $_POST['how_to_obtain_information'])
                : array();
            $how_to_obtain_information = implode(', ', $how_to_obtain_arr);

            $copy_type = isset($_POST['copy_type']) ? sanitize_text_field($_POST['copy_type']) : '';
            $copy_delivery_method = isset($_POST['copy_delivery_method']) ? sanitize_text_field($_POST['copy_delivery_method']) : '';

            $result = $wpdb->insert(
                $table_name,
                array(
                    'tracking_code' => $tracking_code,
                    'name' => $name,
                    'applicant_type' => $applicant_type,
                    'identity_number' => $identity_number,
                    'address' => $address,
                    'occupation' => $occupation,
                    'phone' => $phone,
                    'email' => $email,
                    'detailed_information_needed' => $detailed_information_needed,
                    'purpose_of_information' => $purpose_of_information,
                    'how_to_obtain_information' => $how_to_obtain_information,
                    'copy_type' => $copy_type,
                    'copy_delivery_method' => $copy_delivery_method,
                    'status' => 'Diterima',
                    'status_notes' => 'Permintaan baru diterima. Menunggu ditinjau.'
                )
            );

            if ($result) {
                $admin_email = get_option('admin_email');
                $email_subject_to_admin = "Permohonan Informasi Baru - Kode: $tracking_code";

                $body = "Permohonan informasi baru telah diterima dengan kode pelacakan: $tracking_code\n\n";
                $body .= "Nama Pemohon: $name\n";
                $body .= "Jenis Pemohon: $applicant_type\n";
                $body .= "No. Identitas: $identity_number\n";
                $body .= "Alamat: $address\n";
                $body .= "Pekerjaan: $occupation\n";
                $body .= "No. HP: $phone\n";
                $body .= "Email: $email\n";
                $body .= "Rincian Informasi: $detailed_information_needed\n";
                $body .= "Tujuan Permohonan: $purpose_of_information\n";
                $body .= "Cara Memperoleh Informasi: $how_to_obtain_information\n";
                if (!empty($copy_type)) {
                    $body .= "Jenis Salinan: $copy_type\n";
                    $body .= "Cara Pengiriman Salinan: $copy_delivery_method\n";
                }
                $body .= "\nAnda dapat mengelola permintaan ini dari panel admin WordPress.";

                wp_mail($admin_email, $email_subject_to_admin, $body);
                wp_redirect(add_query_arg(array('tracking_success' => '1', 'tracking_code' => $tracking_code), $_SERVER['REQUEST_URI']));
                exit;
            }
        }
    }

    /**
     * Handle permintaan pelacakan
     */
    public function handle_tracking_request()
    {
        if (isset($_POST['tracking_check_submit']) && isset($_POST['tracking_check_nonce']) && wp_verify_nonce($_POST['tracking_check_nonce'], 'tracking_check_action')) {
            $tracking_code = sanitize_text_field($_POST['tracking_code']);
            wp_redirect(add_query_arg(array('tracking_code' => $tracking_code), $_SERVER['REQUEST_URI']));
            exit;
        }
    }

    /**
     * Handle Form Pengajuan Keberatan
     */
    public function handle_objection_submission()
    {
        if (isset($_POST['form_objection_submit']) && isset($_POST['form_objection_nonce']) && wp_verify_nonce($_POST['form_objection_nonce'], 'form_objection_action')) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'form_objections';
            $objection_tracking_code = $this->generate_objection_tracking_code();

            $original_tracking_code = sanitize_text_field($_POST['original_tracking_code']);
            $purpose_of_information_use = sanitize_textarea_field($_POST['obj_purpose_of_information_use']);
            $applicant_name = sanitize_text_field($_POST['obj_applicant_name']);
            $applicant_address = sanitize_textarea_field($_POST['obj_applicant_address']);
            $applicant_occupation = sanitize_text_field($_POST['obj_applicant_occupation']);
            $applicant_phone = sanitize_text_field($_POST['obj_applicant_phone']);
            $case_summary = sanitize_textarea_field($_POST['case_summary']);
            $proxy_name = !empty($_POST['proxy_name']) ? sanitize_text_field($_POST['proxy_name']) : null;
            $proxy_address = !empty($_POST['proxy_address']) ? sanitize_textarea_field($_POST['proxy_address']) : null;
            $proxy_phone = !empty($_POST['proxy_phone']) ? sanitize_text_field($_POST['proxy_phone']) : null;
            $objection_reason = isset($_POST['objection_reason']) ? sanitize_text_field($_POST['objection_reason']) : '';

            $result = $wpdb->insert(
                $table_name,
                array(
                    'objection_tracking_code' => $objection_tracking_code,
                    'original_tracking_code' => $original_tracking_code,
                    'purpose_of_information_use' => $purpose_of_information_use,
                    'applicant_name' => $applicant_name,
                    'applicant_address' => $applicant_address,
                    'applicant_occupation' => $applicant_occupation,
                    'applicant_phone' => $applicant_phone,
                    'case_summary' => $case_summary,
                    'proxy_name' => $proxy_name,
                    'proxy_address' => $proxy_address,
                    'proxy_phone' => $proxy_phone,
                    'objection_reason' => $objection_reason,
                    'status' => 'Diajukan'
                )
            );

            if ($result) {
                $admin_email = get_option('admin_email');
                $email_subject = "Pengajuan Keberatan Baru - Kode: $objection_tracking_code";

                $body = "Pengajuan keberatan baru telah diterima:\n\n";
                $body .= "Kode Keberatan: $objection_tracking_code\n";
                $body .= "No. Permohonan Informasi Awal: $original_tracking_code\n";
                $body .= "Nama Pemohon Keberatan: $applicant_name\n";
                // ... (lanjutan isi email)
                $body .= "Alamat: $applicant_address\n";
                $body .= "No. Telepon: $applicant_phone\n";
                $body .= "Tujuan Penggunaan Informasi: $purpose_of_information_use\n";
                $body .= "Kasus Posisi: $case_summary\n";
                $body .= "Alasan Keberatan: $objection_reason\n";
                if ($proxy_name) {
                    $body .= "\nIdentitas Kuasa Pemohon:\n";
                    $body .= "Nama Kuasa: $proxy_name\n";
                    $body .= "Alamat Kuasa: $proxy_address\n";
                    $body .= "No. Telepon Kuasa: $proxy_phone\n";
                }
                $body .= "\nAnda dapat mengelola pengajuan keberatan ini dari panel admin WordPress.";


                wp_mail($admin_email, $email_subject, $body);

                wp_redirect(add_query_arg(array('objection_success' => '1', 'objection_code' => $objection_tracking_code), $_SERVER['REQUEST_URI']));
                exit;
            } else {
                wp_die('Terjadi kesalahan saat menyimpan data keberatan. Silakan coba lagi.');
            }
        }
    }
}
