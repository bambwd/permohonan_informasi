<?php
if (!defined('ABSPATH')) exit;

trait FTS_Shortcodes
{
    /**
     * Render form input (Permohonan Informasi)
     */
    public function render_form($atts)
    {
        if (isset($_GET['tracking_success']) && isset($_GET['tracking_code'])) {
            $tracking_code = sanitize_text_field($_GET['tracking_code']);
            $output = '<div class="tracking-success-message">';
            $output .= '<h3>Form Berhasil Disimpan!</h3>';
            $output .= '<p>Kode pelacakan Anda adalah: <strong>' . esc_html($tracking_code) . '</strong></p>';
            $output .= '<p>Simpan kode ini untuk melacak status permintaan Anda.</p>';
            $output .= '<p>Anda dapat menggunakan kode ini di halaman pelacakan untuk melihat progres.</p>';
            $output .= '</div>';
            return $output;
        }

        $nonce = wp_create_nonce('form_tracking_action');
        ob_start();
?>
        <div class="tracking-form-container">
            <h3>Form Permohonan Informasi Publik</h3>
            <form method="post" class="tracking-form">
                <div class="form-group">
                    <label for="name">Nama Pemohon <span class="required">*</span></label>
                    <input type="text" name="name" id="name" required>
                </div>

                <div class="form-group">
                    <label>Jenis Pemohon <span class="required">*</span></label>
                    <div>
                        <label class="radio-inline"><input type="radio" name="applicant_type" value="Pribadi" required> Pribadi</label>
                        <label class="radio-inline"><input type="radio" name="applicant_type" value="Badan Hukum"> Badan Hukum</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="identity_number">Nomor KTP / Nomor Akta Pengesahan (Badan Hukum) <span class="required">*</span></label>
                    <input type="text" name="identity_number" id="identity_number" required>
                </div>

                <div class="form-group">
                    <label for="address">Alamat <span class="required">*</span></label>
                    <textarea name="address" id="address" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label for="occupation">Pekerjaan <span class="required">*</span></label>
                    <input type="text" name="occupation" id="occupation" required>
                </div>

                <div class="form-group">
                    <label for="phone">No. HP <span class="required">*</span></label>
                    <input type="tel" name="phone" id="phone" required>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="form-group">
                    <label for="detailed_information_needed">Rincian Informasi yang dibutuhkan <span class="required">*</span></label>
                    <textarea name="detailed_information_needed" id="detailed_information_needed" rows="5" required></textarea>
                </div>

                <div class="form-group">
                    <label for="purpose_of_information">Tujuan Permohonan Informasi <span class="required">*</span></label>
                    <textarea name="purpose_of_information" id="purpose_of_information" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Cara Memperoleh Informasi <span class="required">*</span></label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="how_to_obtain_information[]" value="Melihat"> Melihat</label>
                        <label><input type="checkbox" name="how_to_obtain_information[]" value="Membaca"> Membaca</label>
                        <label><input type="checkbox" name="how_to_obtain_information[]" value="Mendengarkan"> Mendengarkan</label>
                        <label><input type="checkbox" name="how_to_obtain_information[]" value="Mencatat"> Mencatat</label>
                    </div>
                    <small>Pilih minimal satu.</small>
                </div>

                <div class="form-group">
                    <label>Mendapatkan Salinan Informasi?</label>
                    <div>
                        <label class="radio-inline"><input type="radio" name="get_copy" value="Ya" class="get-copy-radio"> Ya</label>
                        <label class="radio-inline"><input type="radio" name="get_copy" value="Tidak" class="get-copy-radio" checked> Tidak</label>
                    </div>
                </div>

                <div id="copy_options_section" style="display:none;">
                    <div class="form-group">
                        <label>Jenis Salinan <span class="required-conditional">*</span></label>
                        <div>
                            <label class="radio-inline"><input type="radio" name="copy_type" value="Softcopy" data-parent-required="get_copy_Ya"> Softcopy</label>
                            <label class="radio-inline"><input type="radio" name="copy_type" value="Hardcopy" data-parent-required="get_copy_Ya"> Hardcopy</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Cara Mendapatkan Salinan <span class="required-conditional">*</span></label>
                        <select name="copy_delivery_method" id="copy_delivery_method" data-parent-required="get_copy_Ya">
                            <option value="">-- Pilih Cara Pengiriman --</option>
                            <option value="Mengambil Langsung">Mengambil Langsung</option>
                            <option value="POS">POS</option>
                            <option value="Kurir">Kurir</option>
                            <option value="FAX">FAX</option>
                            <option value="Email">Email</option>
                            <option value="WhatsApp">WhatsApp</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" name="form_tracking_nonce" value="<?php echo $nonce; ?>">
                <button type="submit" name="form_tracking_submit" class="submit-button">Kirim Permohonan</button>
            </form>
        </div>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('input[name="get_copy"]').on('change', function() {
                    if ($(this).val() === 'Ya') {
                        $('#copy_options_section').slideDown();
                        $('#copy_options_section').find('[data-parent-required="get_copy_Ya"]').prop('required', true);
                    } else {
                        $('#copy_options_section').slideUp();
                        $('#copy_options_section').find('[data-parent-required="get_copy_Ya"]').prop('required', false).val('');
                        $('#copy_options_section').find('input[type="radio"]').prop('checked', false);
                    }
                });
                $('.tracking-form').on('submit', function(e) {
                    var howToObtainChecked = $('input[name="how_to_obtain_information[]"]:checked').length > 0;
                    $(this).find('input[name="how_to_obtain_information[]"]').closest('.form-group').find('.custom-error-message').remove(); // Hapus error lama
                    if (!howToObtainChecked) {
                        $('input[name="how_to_obtain_information[]"]').closest('.form-group').append('<p class="custom-error-message" style="color:red;">Cara Memperoleh Informasi harus dipilih minimal satu.</p>');
                        e.preventDefault();
                    }

                    if ($('input[name="get_copy"]:checked').val() === 'Ya') {
                        let copyTypeSelected = $('input[name="copy_type"]:checked').length > 0;
                        let deliveryMethodSelected = $('#copy_delivery_method').val() !== "";

                        $('input[name="copy_type"]').closest('.form-group').find('.custom-error-message').remove();
                        $('#copy_delivery_method').closest('.form-group').find('.custom-error-message').remove();

                        if (!copyTypeSelected) {
                            $('input[name="copy_type"]').closest('.form-group').append('<p class="custom-error-message" style="color:red;">Jenis Salinan harus dipilih.</p>');
                            e.preventDefault();
                        }
                        if (!deliveryMethodSelected) {
                            $('#copy_delivery_method').closest('.form-group').append('<p class="custom-error-message" style="color:red;">Cara Mendapatkan Salinan harus dipilih.</p>');
                            e.preventDefault();
                        }
                    } else {
                        $('input[name="copy_type"]').closest('.form-group').find('.custom-error-message').remove();
                        $('#copy_delivery_method').closest('.form-group').find('.custom-error-message').remove();
                    }
                });
            });
        </script>
    <?php
        return ob_get_clean();
    }

    /**
     * Render halaman pelacakan (Permohonan Informasi)
     */
    public function render_tracking_page($atts)
    {
        global $wpdb;
        $output = '<div class="tracking-page-container">';
        $nonce = wp_create_nonce('tracking_check_action');
        $output .= '<div class="tracking-check-form">';
        $output .= '<h3>Cek Status Permintaan</h3>';
        $output .= '<form method="post">';
        $output .= '<div class="form-group"><label for="tracking_code">Masukkan Kode Pelacakan</label><input type="text" name="tracking_code" id="tracking_code" placeholder="contoh: TRK-AB12CD34" required></div>';
        $output .= '<input type="hidden" name="tracking_check_nonce" value="' . $nonce . '">';
        $output .= '<button type="submit" name="tracking_check_submit" class="submit-button">Lacak Status</button>';
        $output .= '</form></div>';

        if (isset($_GET['tracking_code'])) {
            $tracking_code = sanitize_text_field($_GET['tracking_code']);
            $table_name = $wpdb->prefix . 'form_tracking_entries';
            $entry = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE tracking_code = %s", $tracking_code));

            if ($entry) {
                $output .= '<div class="tracking-result">';
                $output .= '<h3>Detail Status Permintaan</h3>';
                $output .= '<div class="tracking-details">';
                $output .= '<div class="tracking-detail-item"><strong>Kode Pelacakan:</strong> ' . esc_html($entry->tracking_code) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Nama Pemohon:</strong> ' . esc_html($entry->name) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Rincian Informasi:</strong> ' . esc_html($entry->detailed_information_needed) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Tanggal Dikirim:</strong> ' . esc_html(date('d-m-Y H:i', strtotime($entry->created_at))) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Terakhir Diperbarui:</strong> ' . esc_html(date('d-m-Y H:i', strtotime($entry->updated_at))) . '</div>';

                $linear_status_map = array(
                    'Diterima' => 1,
                    'Diproses' => 2,
                    'Selesai' => 3
                );
                $current_status_val = 0;
                $progress_percentage = 0;
                $is_linear_status = isset($linear_status_map[$entry->status]);

                if ($is_linear_status) {
                    $current_status_val = $linear_status_map[$entry->status];
                    $progress_percentage = ($current_status_val / count($linear_status_map)) * 100;
                } else if ($entry->status == 'Ditolak' || $entry->status == 'Sengketa') {
                    $progress_percentage = 0;
                }

                $output .= '<div class="tracking-status-container">';
                $output .= '<h4>Status Saat Ini: <span class="status-label status-' . sanitize_title($entry->status) . '">' . esc_html($entry->status) . '</span></h4>';

                if ($is_linear_status) {
                    $output .= '<div class="tracking-progress"><div class="progress-bar"><div class="progress-fill" style="width: ' . $progress_percentage . '%;"></div></div>';
                    $output .= '<div class="progress-steps">';
                    foreach ($linear_status_map as $status_text => $step) {
                        $active_class = ($is_linear_status && $step <= $current_status_val) ? 'active' : '';
                        $output .= '<div class="progress-step ' . $active_class . '"><div class="step-marker"></div><div class="step-label">' . esc_html($status_text) . '</div></div>';
                    }
                    $output .= '</div></div>';
                }

                $output .= '<div class="tracking-notes"><h4>Catatan Status:</h4><div class="status-notes">' . nl2br(esc_html($entry->status_notes)) . '</div></div>';
                $output .= '</div></div></div>';
            } else {
                $output .= '<div class="tracking-error"><p>Kode pelacakan <strong>' . esc_html($tracking_code) . '</strong> tidak ditemukan. Mohon pastikan kode yang Anda masukkan sudah benar.</p></div>';
            }
        }
        $output .= '</div>';
        return $output;
    }

    /**
     * Render dashboard statistik
     */
    public function render_dashboard_stats()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'form_tracking_entries';

        $total_ajuan = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");

        $status_counts_raw = $wpdb->get_results(
            "SELECT status, COUNT(*) as count FROM $table_name GROUP BY status",
            OBJECT_K
        );

        $counts = array(
            'Diterima' => 0,
            'Diproses' => 0,
            'Selesai' => 0,
            'Ditolak' => 0,
            'Sengketa' => 0
        );

        if ($status_counts_raw) {
            foreach ($status_counts_raw as $status_key => $row) {
                if (isset($counts[$status_key])) {
                    $counts[$status_key] = $row->count;
                }
            }
        }

        $total_diproses_dashboard = $counts['Diproses'];

        ob_start();
    ?>
        <div class="tracking-dashboard-container">
            <div class="tracking-dashboard-item">
                <span class="dashboard-count"><?php echo esc_html($total_ajuan ?: 0); ?></span>
                <span class="dashboard-label">Total Ajuan</span>
            </div>
            <div class="tracking-dashboard-item status-diproses-bg">
                <span class="dashboard-count"><?php echo esc_html($total_diproses_dashboard); ?></span>
                <span class="dashboard-label">Diproses</span>
            </div>
            <div class="tracking-dashboard-item status-selesai-bg">
                <span class="dashboard-count"><?php echo esc_html($counts['Selesai']); ?></span>
                <span class="dashboard-label">Selesai</span>
            </div>
            <div class="tracking-dashboard-item status-ditolak-bg">
                <span class="dashboard-count"><?php echo esc_html($counts['Ditolak']); ?></span>
                <span class="dashboard-label">Ditolak</span>
            </div>
            <div class="tracking-dashboard-item status-sengketa-bg">
                <span class="dashboard-count"><?php echo esc_html($counts['Sengketa']); ?></span>
                <span class="dashboard-label">Sengketa</span>
            </div>
        </div>
    <?php
        return ob_get_clean();
    }

    /**
     * Render Form Pengajuan Keberatan
     */
    public function render_objection_form()
    {
        if (isset($_GET['objection_success']) && isset($_GET['objection_code'])) {
            $objection_code = sanitize_text_field($_GET['objection_code']);
            $output = '<div class="tracking-success-message">';
            $output .= '<h3>Form Keberatan Berhasil Diajukan!</h3>';
            $output .= '<p>Kode pelacakan keberatan Anda adalah: <strong>' . esc_html($objection_code) . '</strong></p>';
            $output .= '<p>Simpan kode ini untuk melacak status keberatan Anda.</p>';
            $output .= '</div>';
            return $output;
        }

        $nonce = wp_create_nonce('form_objection_action');
        ob_start();
    ?>
        <div class="tracking-form-container objection-form-container">
            <h3>Form Pengajuan Keberatan atas Permohonan Informasi Publik</h3>
            <form method="post" class="tracking-form objection-form">
                <div class="form-group">
                    <label for="original_tracking_code">No. Permohonan Informasi (Kode Tracking Awal) <span class="required">*</span></label>
                    <input type="text" name="original_tracking_code" id="original_tracking_code" placeholder="Contoh: TRK-XXXXXX" required>
                </div>
                <div class="form-group">
                    <label for="obj_purpose_of_information_use">Tujuan Penggunaan Informasi (sesuai permohonan awal) <span class="required">*</span></label>
                    <textarea name="obj_purpose_of_information_use" id="obj_purpose_of_information_use" rows="3" required></textarea>
                </div>

                <h4>Identitas Pemohon Keberatan</h4>
                <div class="form-group">
                    <label for="obj_applicant_name">Nama <span class="required">*</span></label>
                    <input type="text" name="obj_applicant_name" id="obj_applicant_name" required>
                </div>
                <div class="form-group">
                    <label for="obj_applicant_address">Alamat <span class="required">*</span></label>
                    <textarea name="obj_applicant_address" id="obj_applicant_address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="obj_applicant_occupation">Pekerjaan <span class="required">*</span></label>
                    <input type="text" name="obj_applicant_occupation" id="obj_applicant_occupation" required>
                </div>
                <div class="form-group">
                    <label for="obj_applicant_phone">No. Telepon <span class="required">*</span></label>
                    <input type="tel" name="obj_applicant_phone" id="obj_applicant_phone" required>
                </div>

                <div class="form-group">
                    <label for="case_summary">Kasus Posisi (Ringkasan Kronologis Permasalahan) <span class="required">*</span></label>
                    <textarea name="case_summary" id="case_summary" rows="5" required></textarea>
                </div>

                <h4>Identitas Kuasa Pemohon (Jika dikuasakan)</h4>
                <div class="form-group">
                    <label for="proxy_name">Nama Kuasa</label>
                    <input type="text" name="proxy_name" id="proxy_name">
                </div>
                <div class="form-group">
                    <label for="proxy_address">Alamat Kuasa</label>
                    <textarea name="proxy_address" id="proxy_address" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="proxy_phone">No. Telepon Kuasa</label>
                    <input type="tel" name="proxy_phone" id="proxy_phone">
                </div>

                <div class="form-group">
                    <label>Alasan Pengajuan Keberatan <span class="required">*</span></label>
                    <div class="radio-group">
                        <?php
                        $objection_reasons = array(
                            "Permohonan informasi ditolak",
                            "Informasi berkala tidak disediakan",
                            "Permintaan informasi tidak ditanggapi",
                            "Permintaan informasi ditanggapi tidak sebagaimana yang diminta",
                            "Permintaan informasi tidak dipenuhi",
                            "Biaya yang dikenakan tidak wajar",
                            "Informasi disampaikan melebihi jangka waktu yang ditentukan"
                        );
                        foreach ($objection_reasons as $reason) {
                            echo '<label class="radio-block"><input type="radio" name="objection_reason" value="' . esc_attr($reason) . '" required> ' . esc_html($reason) . '</label>';
                        }
                        ?>
                    </div>
                </div>

                <input type="hidden" name="form_objection_nonce" value="<?php echo $nonce; ?>">
                <button type="submit" name="form_objection_submit" class="submit-button">Kirim Pengajuan Keberatan</button>
            </form>
        </div>
<?php
        return ob_get_clean();
    }

    /**
     * Render Halaman Lacak Status Keberatan
     */
    public function render_objection_tracking_page()
    {
        global $wpdb;
        $output = '<div class="tracking-page-container objection-tracking-page">';

        $output .= '<div class="tracking-check-form">';
        $output .= '<h3>Lacak Status Pengajuan Keberatan</h3>';
        $current_url = esc_url(remove_query_arg(array('objection_tracking_code', 'no_cache'))); // Hapus parameter lama untuk submit baru
        $output .= '<form method="get" action="' . $current_url . '">';

        foreach ($_GET as $key => $value) {
            if ($key !== 'objection_tracking_code') {
                $output .= '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr(stripslashes_deep($value)) . '" />';
            }
        }

        $output .= '<div class="form-group">';
        $output .= '<label for="objection_tracking_code_input">Masukkan Kode Pelacakan Keberatan</label>';
        $output .= '<input type="text" name="objection_tracking_code" id="objection_tracking_code_input" placeholder="Contoh: OBJ-XXXXXX" value="' . (isset($_GET['objection_tracking_code']) ? esc_attr($_GET['objection_tracking_code']) : '') . '" required>';
        $output .= '</div>';
        $output .= '<button type="submit" class="submit-button">Lacak Status Keberatan</button>';
        $output .= '</form>';
        $output .= '</div>';

        if (isset($_GET['objection_tracking_code']) && !empty(trim($_GET['objection_tracking_code']))) {
            $objection_tracking_code = sanitize_text_field(trim($_GET['objection_tracking_code']));
            $table_name = $wpdb->prefix . 'form_objections';

            $objection = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM $table_name WHERE objection_tracking_code = %s",
                $objection_tracking_code
            ));

            if ($objection) {
                $output .= '<div class="tracking-result">';
                $output .= '<h3>Detail Status Pengajuan Keberatan</h3>';
                $output .= '<div class="tracking-details">';
                $output .= '<div class="tracking-detail-item"><strong>Kode Pelacakan Keberatan:</strong> ' . esc_html($objection->objection_tracking_code) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>No. Permohonan Informasi Awal:</strong> ' . esc_html($objection->original_tracking_code) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Nama Pemohon:</strong> ' . esc_html($objection->applicant_name) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Alasan Keberatan:</strong> ' . esc_html($objection->objection_reason) . '</div>';
                $output .= '<div class="tracking-detail-item"><strong>Tanggal Diajukan:</strong> ' . esc_html(date('d M Y, H:i', strtotime($objection->created_at))) . '</div>';

                $output .= '<div class="tracking-status-container">';
                $output .= '<h4>Status Saat Ini: <span class="status-label status-' . sanitize_title($objection->status) . '">' . esc_html($objection->status) . '</span></h4>';
                if (!empty($objection->status_notes)) {
                    $output .= '<div class="tracking-notes">';
                    $output .= '<h4>Catatan Status Keberatan:</h4>';
                    $output .= '<div class="status-notes">' . nl2br(esc_html($objection->status_notes)) . '</div>';
                    $output .= '</div>';
                }
                $output .= '</div>';
                $output .= '</div>';
                $output .= '</div>';
            } else {
                $output .= '<div class="tracking-error">';
                $output .= '<p>Kode pelacakan keberatan <strong>' . esc_html($objection_tracking_code) . '</strong> tidak ditemukan.</p>';
                $output .= '</div>';
            }
        }
        $output .= '</div>';
        return $output;
    }
}
