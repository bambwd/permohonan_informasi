<?php
if (!defined('ABSPATH')) exit;

// AJAX handler untuk detail permohonan (GLOBAL)
if (!function_exists('get_entry_details_ajax')) { // Pastikan tidak re-declare jika plugin lain juga punya
    function get_entry_details_ajax()
    {
        check_ajax_referer('get_entry_details_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Anda tidak memiliki izin.');
            return;
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'form_tracking_entries';
        $entry_id = isset($_POST['entry_id']) ? intval($_POST['entry_id']) : 0;

        if ($entry_id === 0) {
            wp_send_json_error('ID Permohonan tidak valid.');
            return;
        }

        $entry = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $entry_id));
        if (!$entry) {
            wp_send_json_error('Data permohonan tidak ditemukan.');
            return;
        }

        $status_options = array(
            'Diterima' => 'Diterima',
            'Diproses' => 'Diproses',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
            'Sengketa' => 'Sengketa'
        );

        ob_start();
?>
        <div class="entry-details-view">
            <h2 class="entry-details-title">Detail Permohonan Informasi #<?php echo esc_html($entry->id); ?></h2>
            <p class="entry-tracking-code">Kode Pelacakan: <strong><?php echo esc_html($entry->tracking_code); ?></strong></p>

            <div class="detail-section-grid">
                <div class="detail-group">
                    <h4>Informasi Pemohon</h4>
                    <p><strong>Nama Pemohon:</strong> <?php echo esc_html($entry->name); ?></p>
                    <p><strong>Jenis Pemohon:</strong> <?php echo esc_html($entry->applicant_type); ?></p>
                    <p><strong>No. Identitas:</strong> <?php echo esc_html($entry->identity_number); ?></p>
                    <p><strong>Alamat:</strong><br><?php echo nl2br(esc_html($entry->address)); ?></p>
                    <p><strong>Pekerjaan:</strong> <?php echo esc_html($entry->occupation); ?></p>
                    <p><strong>No. HP:</strong> <?php echo esc_html($entry->phone); ?></p>
                    <p><strong>Email:</strong> <?php echo esc_html($entry->email); ?></p>
                </div>

                <div class="detail-group">
                    <h4>Rincian Permohonan</h4>
                    <p><strong>Rincian Informasi yang Dibutuhkan:</strong><br><?php echo nl2br(esc_html($entry->detailed_information_needed)); ?></p>
                    <p><strong>Tujuan Permohonan Informasi:</strong><br><?php echo nl2br(esc_html($entry->purpose_of_information)); ?></p>
                    <p><strong>Cara Memperoleh Informasi:</strong> <?php echo esc_html($entry->how_to_obtain_information); ?></p>
                    <?php if (!empty($entry->copy_type)): ?>
                        <p><strong>Jenis Salinan:</strong> <?php echo esc_html($entry->copy_type); ?></p>
                        <p><strong>Cara Pengiriman Salinan:</strong> <?php echo esc_html($entry->copy_delivery_method); ?></p>
                    <?php endif; ?>
                    <hr>
                    <p><strong>Tanggal Dibuat:</strong> <?php echo esc_html(date('d M Y, H:i', strtotime($entry->created_at))); ?></p>
                    <p><strong>Terakhir Diperbarui:</strong> <?php echo esc_html(date('d M Y, H:i', strtotime($entry->updated_at))); ?></p>
                </div>
            </div>

            <div class="detail-group status-update-section">
                <h4>Perbarui Status Permohonan</h4>
                <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=form-tracking&entry_id=' . $entry->id . (isset($_GET['paged']) ? '&paged=' . intval($_GET['paged']) : ''))); ?>">
                    <table class="form-table">
                        <tr>
                            <th><label for="status_update_field_entry">Status:</label></th>
                            <td>
                                <select name="status" id="status_update_field_entry">
                                    <?php foreach ($status_options as $value => $label): ?>
                                        <option value="<?php echo esc_attr($value); ?>" <?php selected($entry->status, $value); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="status_notes_update_field_entry">Catatan Status:</label></th>
                            <td>
                                <textarea name="status_notes" id="status_notes_update_field_entry" rows="6" style="width: 100%;"><?php echo esc_textarea($entry->status_notes); ?></textarea>
                                <p class="description">Catatan ini akan ditampilkan kepada pengguna saat melacak permintaan mereka.</p>
                            </td>
                        </tr>
                    </table>
                    <input type="hidden" name="entry_id" value="<?php echo esc_attr($entry->id); ?>">
                    <?php wp_nonce_field('update_status_action', 'status_nonce'); ?>
                    <p class="submit">
                        <button type="submit" name="update_status" class="button button-primary button-large">Perbarui Status</button>
                    </p>
                </form>
            </div>
        </div>
<?php
        // Menggunakan wp_send_json_success agar bisa dihandle dengan baik di sisi JS jika diperlukan
        // atau cukup echo ob_get_clean(); wp_die(); jika hanya HTML.
        // Untuk konsistensi dengan get_objection_details_ajax, gunakan wp_send_json_success
        wp_send_json_success(ob_get_clean());
    }
}
// Hook add_action('wp_ajax_get_entry_details', 'get_entry_details_ajax'); akan tetap di constructor kelas utama
// atau bisa juga diletakkan di sini jika Anda mau, tapi pastikan hanya dijalankan sekali.