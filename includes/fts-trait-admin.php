<?php
if (!defined('ABSPATH')) exit;

trait FTS_Admin
{
    /**
     * Tambahkan menu admin dan submenu
     */
    public function add_admin_menus()
    {
        add_menu_page(
            'Sistem Pelacakan Form',
            'Form Tracking',
            'manage_options',
            'form-tracking',
            array($this, 'admin_page'),
            'dashicons-visibility',
            30
        );

        add_submenu_page(
            'form-tracking',
            'Data Permohonan Informasi',
            'Data Permohonan',
            'manage_options',
            'form-tracking',
            array($this, 'admin_page')
        );

        add_submenu_page(
            'form-tracking',
            'Data Pengajuan Keberatan',
            'Data Keberatan',
            'manage_options',
            'form-objections-admin',
            array($this, 'objections_admin_page')
        );
    }

    /**
     * Tampilkan halaman admin (Permohonan Informasi)
     */
    public function admin_page()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'form_tracking_entries';

        if (isset($_POST['update_status']) && isset($_POST['entry_id']) && isset($_POST['status_nonce']) && wp_verify_nonce($_POST['status_nonce'], 'update_status_action')) {
            $entry_id = intval($_POST['entry_id']);
            $new_status = sanitize_text_field($_POST['status']);
            $status_notes = sanitize_textarea_field($_POST['status_notes']);
            $wpdb->update($table_name, array('status' => $new_status, 'status_notes' => $status_notes), array('id' => $entry_id));
            echo '<div class="updated"><p>Status berhasil diperbarui!</p></div>';
        }

        $search_term = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';
        $sortable_columns = array('id', 'tracking_code', 'name', 'email', 'purpose_of_information', 'status', 'created_at', 'applicant_type');
        $orderby = 'created_at';
        if (isset($_GET['orderby']) && in_array($_GET['orderby'], $sortable_columns)) {
            $orderby = $_GET['orderby'];
        }
        $order = 'DESC';
        if (isset($_GET['order']) && in_array(strtoupper($_GET['order']), array('ASC', 'DESC'))) {
            $order = strtoupper($_GET['order']);
        }

        $per_page = 20;
        $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $offset = ($current_page - 1) * $per_page;

        $where_clauses = array();
        $query_params = array();
        if (!empty($search_term)) {
            $search_like = '%' . $wpdb->esc_like($search_term) . '%';
            $where_conditions = array(
                $wpdb->prepare("tracking_code LIKE %s", $search_like),
                $wpdb->prepare("name LIKE %s", $search_like),
                $wpdb->prepare("email LIKE %s", $search_like),
                $wpdb->prepare("purpose_of_information LIKE %s", $search_like),
                $wpdb->prepare("status LIKE %s", $search_like),
                $wpdb->prepare("applicant_type LIKE %s", $search_like),
                $wpdb->prepare("identity_number LIKE %s", $search_like)
            );
            $sql_where = " WHERE (" . implode(" OR ", $where_conditions) . ")";
        } else {
            $sql_where = "";
        }

        if (!empty($where_clauses)) {
            $sql_where = " WHERE " . implode(" AND ", $where_clauses);
        }

        $total_entries = $wpdb->get_var("SELECT COUNT(*) FROM $table_name" . $sql_where);
        $total_pages = ceil($total_entries / $per_page);

        $entries_sql = "SELECT id, tracking_code, name, email, purpose_of_information, status, created_at, applicant_type FROM $table_name" . $sql_where . " ORDER BY " . esc_sql($orderby) . " " . esc_sql($order) . " LIMIT %d OFFSET %d";
        $entries_query_params = array_merge($query_params, array($per_page, $offset));
        $entries = $wpdb->get_results($wpdb->prepare($entries_sql, $entries_query_params));
?>
        <div class="wrap">
            <h1>Data Permohonan Informasi</h1>
            <form method="get">
                <input type="hidden" name="page" value="<?php echo esc_attr($_REQUEST['page']); ?>" />
                <?php if (isset($_GET['orderby'])) : ?><input type="hidden" name="orderby" value="<?php echo esc_attr($_GET['orderby']); ?>" /><?php endif; ?>
                <?php if (isset($_GET['order'])) : ?><input type="hidden" name="order" value="<?php echo esc_attr($_GET['order']); ?>" /><?php endif; ?>
                <p class="search-box" style="margin-bottom: 20px; display: flex; gap: 5px;">
                    <label class="screen-reader-text" for="fts-search-input">Cari Permohonan:</label>
                    <input type="search" id="fts-search-input" name="s" value="<?php echo esc_attr($search_term); ?>" />
                    <input type="submit" id="search-submit" class="button" value="Cari Permohonan" />
                </p>
            </form>
            <div style="margin-bottom: 20px;">
                <?php $csv_export_url = wp_nonce_url(admin_url('admin-post.php?action=export_tracking_csv'), 'export_tracking_csv_action', 'export_csv_nonce'); ?>
                <a href="<?php echo esc_url($csv_export_url); ?>" class="button button-primary">Ekspor Permohonan ke CSV</a>
            </div>
            <div class="tablenav top">
                <div class="tablenav-pages">
                    <?php if ($total_pages > 1) : ?>
                        <span class="pagination-links">
                            <?php
                            $paginate_base = add_query_arg(array('page' => $_REQUEST['page'], 's' => $search_term, 'orderby' => $orderby, 'order' => $order), admin_url('admin.php'));
                            $paginate_base = add_query_arg('paged', '%#%', $paginate_base);
                            echo paginate_links(array('base' => $paginate_base, 'format' => '', 'prev_text' => '&laquo;', 'next_text' => '&raquo;', 'total' => $total_pages, 'current' => $current_page, 'add_args' => false));
                            ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <?php
                        $columns = array(
                            'id' => 'ID',
                            'tracking_code' => 'Kode Pelacakan',
                            'name' => 'Nama Pemohon',
                            'applicant_type' => 'Jenis Pemohon',
                            'purpose_of_information' => 'Tujuan Permohonan',
                            'status' => 'Status',
                            'created_at' => 'Tanggal Dibuat'
                        );
                        foreach ($columns as $column_key => $column_display_name) {
                            $current_order_val = ($column_key == $orderby && $order == 'ASC') ? 'DESC' : 'ASC';
                            $sort_link = add_query_arg(array('orderby' => $column_key, 'order' => $current_order_val, 's' => $search_term));
                            $sort_indicator_html = '';
                            if ($column_key == $orderby) {
                                $icon_class = ($order == 'ASC') ? 'dashicons-arrow-up' : 'dashicons-arrow-down';
                                $sort_indicator_html = sprintf(' <span class="dashicons %s"></span>', esc_attr($icon_class));
                            }
                            echo '<th><a href="' . esc_url($sort_link) . '">' . esc_html($column_display_name) . $sort_indicator_html . '</a></th>';
                        }
                        ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($entries)) : ?>
                        <?php foreach ($entries as $entry) : ?>
                            <tr>
                                <td><?php echo esc_html($entry->id); ?></td>
                                <td><?php echo esc_html($entry->tracking_code); ?></td>
                                <td><?php echo esc_html($entry->name); ?></td>
                                <td><?php echo esc_html($entry->applicant_type); ?></td>
                                <td><?php echo esc_html(wp_trim_words($entry->purpose_of_information, 10, '...')); ?></td>
                                <td><span class="status-pill status-<?php echo sanitize_title($entry->status); ?>"><?php echo esc_html($entry->status); ?></span></td>
                                <td><?php echo esc_html(date('d-m-Y H:i', strtotime($entry->created_at))); ?></td>
                                <td><button class="button view-details" data-id="<?php echo esc_attr($entry->id); ?>" data-type="entry">Detail</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="<?php echo count($columns) + 1; ?>"><?php echo (!empty($search_term)) ? 'Tidak ada permohonan yang cocok.' : 'Belum ada form yang dikirimkan.'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div id="entry-details-modal" class="modal">
            <div class="modal-content-wrapper">
                <div class="modal-content"><span class="close">&times;</span>
                    <div id="entry-details-content"></div>
                </div>
            </div>
        </div>
        <script>
            jQuery(document).ready(function($) {
                // Untuk detail permohonan
                // For detail permohonan
                $('body').on('click', '.view-details[data-type="entry"]', function() {
                    var entryId = $(this).data('id');
                    $('#entry-details-content').html('<p>Loading details...</p>');
                    $('#entry-details-modal').show();
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'get_entry_details',
                            entry_id: entryId,
                            nonce: '<?php echo wp_create_nonce('get_entry_details_nonce'); ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#entry-details-content').html(response.data);
                            } else {
                                var errorMessage = response.data ? response.data : 'Gagal memuat detail atau format respons tidak dikenal.';
                                $('#entry-details-content').html('<p>Error: ' + errorMessage + '</p>');
                            }
                        },
                        error: function() {
                            $('#entry-details-content').html('<p>Gagal memuat detail. Silakan coba lagi.</p>');
                        }
                    });
                });

                // Untuk detail keberatan (event delegation karena tabel bisa di-refresh)
                $('body').on('click', '.view-objection-details', function() {
                    var objectionId = $(this).data('id');
                    $('#entry-details-content').html('<p>Loading objection details...</p>');
                    $('#entry-details-modal').show();
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'get_objection_details',
                            objection_id: objectionId,
                            nonce: '<?php echo wp_create_nonce('get_objection_details_nonce'); ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#entry-details-content').html(response.data);
                            } else {
                                $('#entry-details-content').html('<p>Error: ' + (response.data ? response.data : 'Unknown error') + '</p>');
                            }
                        },
                        error: function() {
                            $('#entry-details-content').html('<p>Gagal memuat detail keberatan. Silakan coba lagi.</p>');
                        }
                    });
                });


                $('#entry-details-modal').on('click', '.close', function() {
                    $('#entry-details-modal').hide();
                });
                $(window).click(function(e) {
                    if ($(e.target).hasClass('modal-content-wrapper')) {
                        $('#entry-details-modal').hide();
                    }
                });
            });
        </script>
        <style>
            .modal {
                display: none;
                position: fixed;
                z-index: 9999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, .4)
            }

            .modal-content-wrapper {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100%;
                padding: 20px;
            }

            .modal-content {
                background-color: #fefefe;
                margin: auto;
                padding: 25px;
                border: 1px solid #888;
                width: 90%;
                max-width: 900px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, .3);
                position: relative;
                max-height: 90vh;
                overflow-y: auto;
            }

            .close {
                color: #aaa;
                position: absolute;
                right: 15px;
                top: 10px;
                font-size: 32px;
                font-weight: bold;
                cursor: pointer
            }

            .close:hover,
            .close:focus {
                color: black;
                text-decoration: none;
            }

            .status-pill {
                display: inline-block;
                padding: 3px 10px;
                border-radius: 15px;
                font-size: 12px;
                font-weight: bold;
                color: white
            }

            .status-diterima {
                background-color: #3498db
            }

            .status-diproses {
                background-color: #f39c12
            }

            .status-selesai {
                background-color: #27ae60
            }

            .status-ditolak {
                background-color: #e74c3c;
            }

            .status-sengketa {
                background-color: #e67e22;
            }

            .status-diajukan {
                background-color: #5bc0de;
            }

            .status-dalam-proses {
                background-color: #f0ad4e;
            }

            .status-selesai-keberatan-diterima {
                background-color: #5cb85c;
            }

            .status-selesai-keberatan-ditolak {
                background-color: #d9534f;
            }

            .status-selesai-mediasi {
                background-color: #777;
            }

            .search-box input[type="search"] {
                margin-right: 5px;
            }

            .wp-list-table th a {
                text-decoration: none;
            }

            .wp-list-table th .dashicons {
                font-size: inherit;
                vertical-align: middle;
            }

            .required {
                color: red;
                margin-left: 2px;
            }

            .radio-inline,
            .checkbox-group label {
                margin-right: 15px;
                font-weight: normal;
            }

            .checkbox-group {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 5px;
            }

            .checkbox-group label {
                margin-right: 15px;
            }
        </style>
    <?php
        $this->output_admin_modal_assets();
    }

    /**
     * Tampilkan halaman admin untuk Data Keberatan
     */
    public function objections_admin_page()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'form_objections';

        if (isset($_POST['update_objection_status']) && isset($_POST['objection_id']) && isset($_POST['objection_status_nonce']) && wp_verify_nonce($_POST['objection_status_nonce'], 'update_objection_status_action')) {
            $objection_id = intval($_POST['objection_id']);
            $new_status = sanitize_text_field($_POST['objection_status']);
            $status_notes = sanitize_textarea_field($_POST['objection_status_notes']);

            $wpdb->update(
                $table_name,
                array('status' => $new_status, 'status_notes' => $status_notes),
                array('id' => $objection_id)
            );
            echo '<div class="updated"><p>Status keberatan berhasil diperbarui!</p></div>';
        }

        $search_term = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';
        $sortable_columns = array('id', 'objection_tracking_code', 'original_tracking_code', 'applicant_name', 'objection_reason', 'status', 'created_at');

        $orderby = 'created_at';
        if (isset($_GET['orderby']) && in_array($_GET['orderby'], $sortable_columns)) {
            $orderby = $_GET['orderby'];
        }
        $order = 'DESC';
        if (isset($_GET['order']) && in_array(strtoupper($_GET['order']), array('ASC', 'DESC'))) {
            $order = strtoupper($_GET['order']);
        }

        $per_page = 20;
        $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $offset = ($current_page - 1) * $per_page;

        $where_clauses = array();
        $query_params = array();
        if (!empty($search_term)) {
            $search_like = '%' . $wpdb->esc_like($search_term) . '%';
            $where_clauses[] = "(objection_tracking_code LIKE %s OR original_tracking_code LIKE %s OR applicant_name LIKE %s OR objection_reason LIKE %s OR status LIKE %s)";
            for ($i = 0; $i < 5; $i++) {
                $query_params[] = $search_like;
            }
        }
        $sql_where = "";
        if (!empty($where_clauses)) {
            $sql_where = " WHERE " . implode(" AND ", $where_clauses);
        }

        $total_objections_sql = "SELECT COUNT(*) FROM $table_name" . $sql_where;
        $total_objections = $wpdb->get_var($wpdb->prepare($total_objections_sql, $query_params));
        $total_pages = ceil($total_objections / $per_page);

        $objections_sql = "SELECT * FROM $table_name" . $sql_where . " ORDER BY " . esc_sql($orderby) . " " . esc_sql($order) . " LIMIT %d OFFSET %d";
        $objections_query_params = array_merge($query_params, array($per_page, $offset));
        $objections = $wpdb->get_results($wpdb->prepare($objections_sql, $objections_query_params));
    ?>
        <div class="wrap">
            <h1>Data Pengajuan Keberatan</h1>
            <form method="get">
                <input type="hidden" name="page" value="<?php echo esc_attr($_REQUEST['page']); ?>" />
                <?php if (isset($_GET['orderby'])) : ?><input type="hidden" name="orderby" value="<?php echo esc_attr($_GET['orderby']); ?>" /><?php endif; ?>
                <?php if (isset($_GET['order'])) : ?><input type="hidden" name="order" value="<?php echo esc_attr($_GET['order']); ?>" /><?php endif; ?>
                <p class="search-box" style="margin-bottom: 20px; display: flex; gap: 5px;">
                    <label class="screen-reader-text" for="fts-objection-search-input">Cari Keberatan:</label>
                    <input type="search" id="fts-objection-search-input" name="s" value="<?php echo esc_attr($search_term); ?>" />
                    <input type="submit" id="search-submit" class="button" value="Cari Keberatan" />
                </p>
            </form>

            <div class="tablenav top">
                <div class="tablenav-pages">
                    <?php if ($total_pages > 1) : ?>
                        <span class="pagination-links">
                            <?php
                            $paginate_base = add_query_arg(array('page' => $_REQUEST['page'], 's' => $search_term, 'orderby' => $orderby, 'order' => $order), admin_url('admin.php'));
                            $paginate_base = add_query_arg('paged', '%#%', $paginate_base);
                            echo paginate_links(array('base' => $paginate_base, 'format' => '', 'prev_text' => '&laquo;', 'next_text' => '&raquo;', 'total' => $total_pages, 'current' => $current_page, 'add_args' => false));
                            ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <?php
                        $columns = array(
                            'id' => 'ID',
                            'objection_tracking_code' => 'Kode Keberatan',
                            'original_tracking_code' => 'Kode Permohonan Awal',
                            'applicant_name' => 'Nama Pemohon',
                            'objection_reason' => 'Alasan Keberatan',
                            'status' => 'Status',
                            'created_at' => 'Tanggal Diajukan'
                        );
                        foreach ($columns as $column_key => $column_display_name) {
                            $current_order_val = ($column_key == $orderby && $order == 'ASC') ? 'DESC' : 'ASC';
                            $sort_link = add_query_arg(array('orderby' => $column_key, 'order' => $current_order_val, 's' => $search_term));
                            $sort_indicator_html = '';
                            if ($column_key == $orderby) {
                                $icon_class = ($order == 'ASC') ? 'dashicons-arrow-up' : 'dashicons-arrow-down';
                                $sort_indicator_html = sprintf(' <span class="dashicons %s"></span>', esc_attr($icon_class));
                            }
                            echo '<th><a href="' . esc_url($sort_link) . '">' . esc_html($column_display_name) . $sort_indicator_html . '</a></th>';
                        }
                        ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($objections)) : ?>
                        <?php foreach ($objections as $objection) : ?>
                            <tr>
                                <td><?php echo esc_html($objection->id); ?></td>
                                <td><?php echo esc_html($objection->objection_tracking_code); ?></td>
                                <td><?php echo esc_html($objection->original_tracking_code); ?></td>
                                <td><?php echo esc_html($objection->applicant_name); ?></td>
                                <td><?php echo esc_html(wp_trim_words($objection->objection_reason, 10, '...')); ?></td>
                                <td><span class="status-pill status-<?php echo sanitize_title($objection->status); ?>"><?php echo esc_html($objection->status); ?></span></td>
                                <td><?php echo esc_html(date('d-m-Y H:i', strtotime($objection->created_at))); ?></td>
                                <td><button class="button view-objection-details" data-id="<?php echo esc_attr($objection->id); ?>">Detail</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="<?php echo count($columns) + 1; ?>"><?php echo (!empty($search_term)) ? 'Tidak ada keberatan yang cocok.' : 'Belum ada keberatan yang diajukan.'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php
        $this->output_admin_modal_assets();
    }

    private function output_admin_modal_assets()
    {
        $entry_details_nonce = wp_create_nonce('get_entry_details_nonce');
        $objection_details_nonce = wp_create_nonce('get_objection_details_nonce');
    ?>
        <div id="entry-details-modal" class="modal">
            <div class="modal-content-wrapper">
                <div class="modal-content"><span class="close">&times;</span>
                    <div id="entry-details-content">
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                // Handler untuk tombol detail permohonan
                $('body').on('click', '.view-details[data-type="entry"]', function() {
                    var entryId = $(this).data('id');
                    $('#entry-details-content').html('<p>Loading details...</p>');
                    $('#entry-details-modal').show();
                    $.ajax({
                        url: ajaxurl, // Variabel global WordPress untuk URL AJAX
                        type: 'POST',
                        data: {
                            action: 'get_entry_details',
                            entry_id: entryId,
                            nonce: '<?php echo $entry_details_nonce; ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#entry-details-content').html(response.data);
                            } else {
                                var errorMessage = response.data ? response.data : 'Gagal memuat detail atau format respons tidak dikenal.';
                                $('#entry-details-content').html('<p style="color:red;">Error: ' + errorMessage + '</p>');
                            }
                        },
                        error: function() {
                            $('#entry-details-content').html('<p style="color:red;">Gagal memuat detail. Silakan coba lagi.</p>');
                        }
                    });
                });

                // Handler untuk tombol detail keberatan
                $('body').on('click', '.view-objection-details', function() {
                    var objectionId = $(this).data('id');
                    $('#entry-details-content').html('<p>Loading objection details...</p>');
                    $('#entry-details-modal').show();
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'get_objection_details',
                            objection_id: objectionId,
                            nonce: '<?php echo $objection_details_nonce; ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#entry-details-content').html(response.data);
                            } else {
                                var errorMessage = response.data ? response.data : 'Gagal memuat detail keberatan atau format respons tidak dikenal.';
                                $('#entry-details-content').html('<p style="color:red;">Error: ' + errorMessage + '</p>');
                            }
                        },
                        error: function() {
                            $('#entry-details-content').html('<p style="color:red;">Gagal memuat detail keberatan. Silakan coba lagi.</p>');
                        }
                    });
                });

                // Handler untuk tombol close (X) pada modal
                $('#entry-details-modal').on('click', '.close', function() {
                    $('#entry-details-modal').hide();
                });

                // Handler untuk menutup modal jika mengklik di luar area konten (backdrop)
                $(window).on('click', function(event) {
                    var modal = document.getElementById('entry-details-modal');
                    if (event.target == modal) { // Memeriksa apakah target klik adalah backdrop modal
                        $('#entry-details-modal').hide();
                    }
                });
            });
        </script>
        <style type="text/css">
            /* CSS dasar untuk modal (frame, posisi, dll.) */
            /* CSS lebih detail untuk konten modal sebaiknya ada di file tracking-form-css.css yang di-enqueue */
            .modal {
                display: none;
                position: fixed;
                z-index: 9999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0, 0, 0, 0.4);
            }

            .modal-content-wrapper {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100%;
                padding: 20px;
                box-sizing: border-box;
            }

            .modal-content {
                background-color: #fefefe;
                margin: auto;
                padding: 25px;
                border: 1px solid #888;
                width: 90%;
                max-width: 900px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, .3);
                position: relative;
                max-height: 90vh;
                overflow-y: auto;
            }

            .modal-content .close {
                color: #aaa;
                position: absolute;
                right: 15px;
                top: 10px;
                font-size: 32px;
                font-weight: bold;
                line-height: 1;
                cursor: pointer;
            }

            .modal-content .close:hover,
            .modal-content .close:focus {
                color: black;
                text-decoration: none;
            }

            /* Status Pill Styles - Sebaiknya ini juga bagian dari tracking-form-css.css yang di-enqueue */
            .status-pill {
                display: inline-block;
                padding: .25em .6em;
                font-size: .75em;
                font-weight: 700;
                line-height: 1;
                text-align: center;
                white-space: nowrap;
                vertical-align: baseline;
                border-radius: .25rem;
                color: white;
            }

            .status-diterima {
                background-color: #3498db;
            }

            .status-diproses {
                background-color: #f39c12;
            }

            .status-selesai {
                background-color: #27ae60;
            }

            .status-ditolak {
                background-color: #e74c3c;
            }

            .status-sengketa {
                background-color: #e67e22;
            }

            .status-diajukan {
                background-color: #5bc0de;
            }

            .status-dalam-proses {
                background-color: #f0ad4e;
            }

            /* Digunakan di admin juga */
            .status-selesai-keberatan-diterima {
                background-color: #5cb85c;
            }

            .status-selesai-keberatan-ditolak {
                background-color: #d9534f;
            }

            .status-selesai-mediasi {
                background-color: #777;
            }
        </style>
<?php
    }

    /**
     * Handle CSV Export (Permohonan Informasi)
     */
    public function handle_export_csv()
    {
        if (!is_user_logged_in()) {
            wp_die('Anda harus login untuk mengakses halaman ini.');
        }

        if (!current_user_can('manage_options')) {
            wp_die('Anda tidak memiliki izin untuk melakukan aksi ini.');
        }

        // Verify nonce
        if (!isset($_GET['export_csv_nonce']) || !wp_verify_nonce($_GET['export_csv_nonce'], 'export_tracking_csv_action')) {
            wp_die('Validasi keamanan gagal.');
        }
        global $wpdb;
        $table_name = $wpdb->prefix . 'form_tracking_entries';

        $entries = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC", ARRAY_A);
        if (empty($entries)) {
            wp_die('Tidak ada data permohonan untuk diekspor.');
        }
        $filename = 'form_submissions_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');

        fputcsv($output, array(
            'ID',
            'Kode Pelacakan',
            'Nama Pemohon',
            'Jenis Pemohon',
            'No. Identitas',
            'Alamat',
            'Pekerjaan',
            'No. HP',
            'Email',
            'Rincian Informasi',
            'Tujuan Permohonan',
            'Cara Memperoleh Informasi',
            'Jenis Salinan',
            'Cara Pengiriman Salinan',
            'Status',
            'Catatan Status',
            'Tanggal Dibuat',
            'Terakhir Diperbarui'
        ));
        foreach ($entries as $entry) {
            fputcsv($output, array(
                $entry['id'],
                $entry['tracking_code'],
                $entry['name'],
                $entry['applicant_type'],
                $entry['identity_number'],
                $entry['address'],
                $entry['occupation'],
                $entry['phone'],
                $entry['email'],
                $entry['detailed_information_needed'],
                $entry['purpose_of_information'],
                $entry['how_to_obtain_information'],
                $entry['copy_type'],
                $entry['copy_delivery_method'],
                $entry['status'],
                $entry['status_notes'],
                $entry['created_at'],
                $entry['updated_at']
            ));
        }
        fclose($output);
        exit;
    }
    // public function handle_export_objections_csv() { /* TODO */ }
}
