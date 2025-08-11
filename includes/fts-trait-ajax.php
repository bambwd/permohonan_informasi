<?php
if (!defined('ABSPATH')) exit;

trait FTS_Ajax
{
    /**
     * AJAX Handler untuk Detail Keberatan
     */
    public function get_objection_details_ajax()
    {
        check_ajax_referer('get_objection_details_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Anda tidak memiliki izin.');
            return;
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'form_objections';
        $objection_id = isset($_POST['objection_id']) ? intval($_POST['objection_id']) : 0;

        if ($objection_id === 0) {
            wp_send_json_error('ID Keberatan tidak valid.');
            return;
        }

        $objection = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $objection_id));

        if (!$objection) {
            wp_send_json_error('Data keberatan tidak ditemukan.');
            return;
        }

        $objection_status_options = array(
            'Diajukan' => 'Diajukan',
            'Dalam Proses' => 'Dalam Proses',
            'Selesai - Keberatan Diterima' => 'Selesai - Keberatan Diterima',
            'Selesai - Keberatan Ditolak' => 'Selesai - Keberatan Ditolak',
            'Selesai - Mediasi' => 'Selesai - Mediasi'
        );

        ob_start();
?>
        <div class="entry-details-view objection-details-view">
            <h2 class="entry-details-title">Detail Pengajuan Keberatan #<?php echo esc_html($objection->id); ?></h2>
            <p class="entry-tracking-code">Kode Keberatan: <strong><?php echo esc_html($objection->objection_tracking_code); ?></strong></p>
            <p>Kode Permohonan Awal: <strong><?php echo esc_html($objection->original_tracking_code); ?></strong></p>

            <div class="detail-section-grid">
                <div class="detail-group">
                    <h4>Informasi Pemohon Keberatan</h4>
                    <p><strong>Nama:</strong> <?php echo esc_html($objection->applicant_name); ?></p>
                    <p><strong>Alamat:</strong><br><?php echo nl2br(esc_html($objection->applicant_address)); ?></p>
                    <p><strong>Pekerjaan:</strong> <?php echo esc_html($objection->applicant_occupation); ?></p>
                    <p><strong>No. Telepon:</strong> <?php echo esc_html($objection->applicant_phone); ?></p>
                </div>

                <div class="detail-group">
                    <h4>Rincian Keberatan</h4>
                    <p><strong>Tujuan Penggunaan Informasi (Permohonan Awal):</strong><br><?php echo nl2br(esc_html($objection->purpose_of_information_use)); ?></p>
                    <p><strong>Kasus Posisi:</strong><br><?php echo nl2br(esc_html($objection->case_summary)); ?></p>
                    <p><strong>Alasan Keberatan:</strong> <?php echo esc_html($objection->objection_reason); ?></p>
                </div>
            </div>
            <div class="detail-section-grid">
                <div class="detail-group">
                    <p><strong>Tanggal Diajukan:</strong> <?php echo esc_html(date('d M Y, H:i', strtotime($objection->created_at))); ?></p>
                </div>
                <div class="detail-group">
                    <p><strong>Terakhir Diperbarui:</strong> <?php echo esc_html(date('d M Y, H:i', strtotime($objection->updated_at))); ?></p>
                </div>
            </div>

            <?php if ($objection->proxy_name): ?>
                <div class="detail-group">
                    <h4>Identitas Kuasa Pemohon</h4>
                    <p><strong>Nama Kuasa:</strong> <?php echo esc_html($objection->proxy_name); ?></p>
                    <p><strong>Alamat Kuasa:</strong><br><?php echo nl2br(esc_html($objection->proxy_address)); ?></p>
                    <p><strong>No. Telepon Kuasa:</strong> <?php echo esc_html($objection->proxy_phone); ?></p>
                </div>
            <?php endif; ?>

            <hr>
            <?php if (!empty($objection->status_notes)): ?>
                <div class="detail-group">
                    <h4>Catatan Status Keberatan:</h4>
                    <p><?php echo nl2br(esc_html($objection->status_notes)); ?></p>
                </div>
            <?php endif; ?>

            <div class="detail-group status-update-section">
                <h4>Perbarui Status Keberatan</h4>
                <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=form-objections-admin&objection_id=' . $objection->id . (isset($_GET['paged']) ? '&paged=' . intval($_GET['paged']) : ''))); ?>">
                    <table class="form-table">
                        <tr>
                            <th><label for="objection_status_update">Status:</label></th>
                            <td>
                                <select name="objection_status" id="objection_status_update">
                                    <?php foreach ($objection_status_options as $value => $label): ?>
                                        <option value="<?php echo esc_attr($value); ?>" <?php selected($objection->status, $value); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="objection_status_notes_update">Catatan Status:</label></th>
                            <td>
                                <textarea name="objection_status_notes" id="objection_status_notes_update" rows="6" style="width: 100%;"><?php echo esc_textarea($objection->status_notes); ?></textarea>
                            </td>
                        </tr>
                    </table>
                    <input type="hidden" name="objection_id" value="<?php echo esc_attr($objection->id); ?>">
                    <?php wp_nonce_field('update_objection_status_action', 'objection_status_nonce'); ?>
                    <p class="submit">
                        <button type="submit" name="update_objection_status" class="button button-primary button-large">Perbarui Status Keberatan</button>
                    </p>
                </form>
            </div>
        </div>
<?php
        wp_send_json_success(ob_get_clean());
    }
}
