<?php
/**
 * Custom Meta Boxes for Pelatihan and Pendaftaran post types.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register meta boxes in WordPress admin.
 */
function fresh_consultant_add_meta_boxes() {
    add_meta_box(
        'fresh_consultant_pelatihan_details',
        __('Informasi & Detail Pelatihan', 'fresh-consultant'),
        'fresh_consultant_render_pelatihan_meta_box',
        'pelatihan',
        'normal',
        'high'
    );

    add_meta_box(
        'fresh_consultant_pendaftaran_details',
        __('Rincian Data Pendaftaran', 'fresh-consultant'),
        'fresh_consultant_render_pendaftaran_meta_box',
        'pendaftaran',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'fresh_consultant_add_meta_boxes');

/**
 * Define Pelatihan meta fields schema.
 *
 * @return array
 */
function fresh_consultant_get_pelatihan_meta_schema() {
    return [
        '_pelatihan_tanggal_mulai' => [
            'label'       => __('Tanggal Mulai', 'fresh-consultant'),
            'type'        => 'date',
            'description' => __('Tanggal mulai pelaksanaan pelatihan.', 'fresh-consultant'),
        ],
        '_pelatihan_tanggal_selesai' => [
            'label'       => __('Tanggal Selesai', 'fresh-consultant'),
            'type'        => 'date',
            'description' => __('Kosongkan jika hanya 1 hari.', 'fresh-consultant'),
        ],
        '_pelatihan_harga' => [
            'label'       => __('Investasi / Harga per Peserta (Rp)', 'fresh-consultant'),
            'type'        => 'number',
            'description' => __('Masukkan angka saja, contoh: 3500000.', 'fresh-consultant'),
        ],
        '_pelatihan_durasi' => [
            'label'       => __('Durasi Pelatihan', 'fresh-consultant'),
            'type'        => 'text',
            'description' => __('Contoh: 3 Hari (09.00 - 16.00 WIB).', 'fresh-consultant'),
        ],
        '_pelatihan_kuota' => [
            'label'       => __('Kuota Peserta', 'fresh-consultant'),
            'type'        => 'number',
            'description' => __('Jumlah maksimal peserta per kelas.', 'fresh-consultant'),
        ],
        '_pelatihan_lokasi_detail' => [
            'label'       => __('Alamat / Venue Pelaksanaan', 'fresh-consultant'),
            'type'        => 'text',
            'description' => __('Contoh: Hotel Harris Tebet, Jakarta Selatan / Zoom Meeting.', 'fresh-consultant'),
        ],
        '_pelatihan_jadwal_teks' => [
            'label'       => __('Ringkasan Waktu / Sesi', 'fresh-consultant'),
            'type'        => 'text',
            'description' => __('Contoh: Batch Januari 2027 • 09.00 - 16.30 WIB.', 'fresh-consultant'),
        ],
        '_pelatihan_modul' => [
            'label'       => __('Daftar Modul (Tab Modul)', 'fresh-consultant'),
            'type'        => 'textarea',
            'description' => __('Tulis 1 modul/materi per baris.', 'fresh-consultant'),
        ],
        '_pelatihan_persyaratan' => [
            'label'       => __('Persyaratan Peserta (Tab Persyaratan)', 'fresh-consultant'),
            'type'        => 'textarea',
            'description' => __('Tulis 1 persyaratan per baris.', 'fresh-consultant'),
        ],
        '_pelatihan_fasilitas' => [
            'label'       => __('Fasilitas Pelatihan (Tab Fasilitas)', 'fresh-consultant'),
            'type'        => 'textarea',
            'description' => __('Tulis 1 fasilitas per baris.', 'fresh-consultant'),
        ],
        '_pelatihan_metode_detail' => [
            'label'       => __('Penjelasan Metode Pelatihan (Tab Metode Pelatihan)', 'fresh-consultant'),
            'type'        => 'textarea',
            'description' => __('Jelaskan alur pembelajaran, praktik, atau evaluasi.', 'fresh-consultant'),
        ],
        '_pelatihan_jadwal_detail' => [
            'label'       => __('Rincian Jadwal & Agenda (Tab Jadwal)', 'fresh-consultant'),
            'type'        => 'textarea',
            'description' => __('Tulis 1 sesi atau hari agenda per baris.', 'fresh-consultant'),
        ],
    ];
}

/**
 * Render Pelatihan Meta Box HTML.
 *
 * @param WP_Post $post Current post object.
 */
function fresh_consultant_render_pelatihan_meta_box($post) {
    wp_nonce_field('fresh_consultant_save_pelatihan_meta', 'fresh_consultant_pelatihan_nonce');
    $schema = fresh_consultant_get_pelatihan_meta_schema();
    ?>
    <style>
        .fc-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 8px;
        }
        .fc-meta-field--full {
            grid-column: 1 / -1;
        }
        .fc-meta-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .fc-meta-field input,
        .fc-meta-field textarea {
            width: 100%;
        }
        .fc-meta-field .description {
            margin-top: 4px;
            color: #646970;
        }
        @media (max-width: 782px) {
            .fc-meta-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <div class="fc-meta-grid">
        <?php foreach ($schema as $meta_key => $field) :
            $value = get_post_meta($post->ID, $meta_key, true);
            $is_full = ($field['type'] === 'textarea');
            ?>
            <div class="fc-meta-field <?php echo $is_full ? 'fc-meta-field--full' : ''; ?>">
                <label for="<?php echo esc_attr($meta_key); ?>">
                    <?php echo esc_html($field['label']); ?>
                </label>
                <?php if ($field['type'] === 'textarea') : ?>
                    <textarea
                        id="<?php echo esc_attr($meta_key); ?>"
                        name="<?php echo esc_attr($meta_key); ?>"
                        rows="4"
                    ><?php echo esc_textarea($value); ?></textarea>
                <?php else : ?>
                    <input
                        type="<?php echo esc_attr($field['type']); ?>"
                        id="<?php echo esc_attr($meta_key); ?>"
                        name="<?php echo esc_attr($meta_key); ?>"
                        value="<?php echo esc_attr($value); ?>"
                        <?php echo $field['type'] === 'number' ? 'min="0" step="1"' : ''; ?>
                    >
                <?php endif; ?>
                <?php if (!empty($field['description'])) : ?>
                    <p class="description"><?php echo esc_html($field['description']); ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Save Pelatihan meta fields securely.
 *
 * @param int $post_id Post ID being saved.
 */
function fresh_consultant_save_pelatihan_meta($post_id) {
    if (!isset($_POST['fresh_consultant_pelatihan_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['fresh_consultant_pelatihan_nonce']));
    if (!wp_verify_nonce($nonce, 'fresh_consultant_save_pelatihan_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $schema = fresh_consultant_get_pelatihan_meta_schema();

    foreach ($schema as $meta_key => $field) {
        if (!isset($_POST[$meta_key])) {
            continue;
        }

        $raw = wp_unslash($_POST[$meta_key]);

        if ($field['type'] === 'number') {
            $value = ($raw === '') ? '' : absint($raw);
        } elseif ($field['type'] === 'textarea') {
            $value = sanitize_textarea_field($raw);
        } else {
            $value = sanitize_text_field($raw);
        }

        if ($value === '') {
            delete_post_meta($post_id, $meta_key);
        } else {
            update_post_meta($post_id, $meta_key, $value);
        }
    }
}

add_action('save_post_pelatihan', 'fresh_consultant_save_pelatihan_meta');

/**
 * Allowed status labels for Pendaftaran CPT.
 *
 * @return array
 */
function fresh_consultant_get_pendaftaran_statuses() {
    return [
        'baru'         => __('Baru', 'fresh-consultant'),
        'dikonfirmasi' => __('Dikonfirmasi', 'fresh-consultant'),
        'selesai'      => __('Selesai', 'fresh-consultant'),
        'dibatalkan'   => __('Dibatalkan', 'fresh-consultant'),
    ];
}

/**
 * Render Pendaftaran Meta Box in WP Admin.
 *
 * @param WP_Post $post Current post object.
 */
function fresh_consultant_render_pendaftaran_meta_box($post) {
    wp_nonce_field('fresh_consultant_save_pendaftaran_meta', 'fresh_consultant_pendaftaran_nonce');

    $statuses       = fresh_consultant_get_pendaftaran_statuses();
    $current_status = get_post_meta($post->ID, '_pendaftaran_status', true);
    if (!isset($statuses[$current_status])) {
        $current_status = 'baru';
    }

    $fields = [
        '_pendaftaran_kode'           => __('Kode Pendaftaran', 'fresh-consultant'),
        '_pendaftaran_pelatihan_nama' => __('Program Pelatihan', 'fresh-consultant'),
        '_pendaftaran_jadwal'         => __('Jadwal / Metode Pilihan', 'fresh-consultant'),
        '_pendaftaran_jumlah_peserta' => __('Jumlah Peserta', 'fresh-consultant'),
        '_pendaftaran_perusahaan'     => __('Nama Perusahaan / Instansi', 'fresh-consultant'),
        '_pendaftaran_pic_nama'       => __('Nama Kontak / PIC', 'fresh-consultant'),
        '_pendaftaran_pic_email'      => __('Email Kontak', 'fresh-consultant'),
        '_pendaftaran_pic_telepon'    => __('No. Telepon / WhatsApp', 'fresh-consultant'),
        '_pendaftaran_total_estimasi' => __('Estimasi Biaya', 'fresh-consultant'),
        '_pendaftaran_catatan'        => __('Catatan Tambahan', 'fresh-consultant'),
    ];

    echo '<table class="form-table"><tbody>';
    echo '<tr>';
    echo '<th scope="row"><label for="fc_pendaftaran_status">' . esc_html__('Status Pendaftaran', 'fresh-consultant') . '</label></th>';
    echo '<td><select id="fc_pendaftaran_status" name="_pendaftaran_status">';
    foreach ($statuses as $status_key => $status_label) {
        echo '<option value="' . esc_attr($status_key) . '" ' . selected($current_status, $status_key, false) . '>' . esc_html($status_label) . '</option>';
    }
    echo '</select></td>';
    echo '</tr>';

    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        if ($key === '_pendaftaran_total_estimasi' && $val !== '') {
            $val = fresh_consultant_format_rupiah($val);
        }
        echo '<tr>';
        echo '<th scope="row">' . esc_html($label) . '</th>';
        echo '<td>' . ($val !== '' ? nl2br(esc_html((string) $val)) : '<em>-</em>') . '</td>';
        echo '</tr>';
    }

    $participants = get_post_meta($post->ID, '_pendaftaran_peserta_list', true);
    echo '<tr><th scope="row">' . esc_html__('Daftar Peserta', 'fresh-consultant') . '</th><td>';
    if (is_array($participants) && !empty($participants)) {
        echo '<ol style="margin:0;padding-left:18px;">';
        foreach ($participants as $person) {
            $line = trim(
                ($person['nama'] ?? '') .
                (!empty($person['jabatan']) ? ' — ' . $person['jabatan'] : '') .
                (!empty($person['email']) ? ' (' . $person['email'] . ')' : '') .
                (!empty($person['telepon']) ? ' | ' . $person['telepon'] : '')
            );
            echo '<li>' . esc_html($line) . '</li>';
        }
        echo '</ol>';
    } else {
        echo '<em>-</em>';
    }
    echo '</td></tr>';
    echo '</tbody></table>';
}

/**
 * Save Pendaftaran status in WP Admin.
 *
 * @param int $post_id Post ID being saved.
 */
function fresh_consultant_save_pendaftaran_meta($post_id) {
    if (!isset($_POST['fresh_consultant_pendaftaran_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['fresh_consultant_pendaftaran_nonce']));
    if (!wp_verify_nonce($nonce, 'fresh_consultant_save_pendaftaran_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['_pendaftaran_status'])) {
        $status   = sanitize_key(wp_unslash($_POST['_pendaftaran_status']));
        $statuses = fresh_consultant_get_pendaftaran_statuses();
        if (isset($statuses[$status])) {
            update_post_meta($post_id, '_pendaftaran_status', $status);
        }
    }
}

add_action('save_post_pendaftaran', 'fresh_consultant_save_pendaftaran_meta');

/**
 * Customize WP Admin list columns for Pendaftaran CPT.
 *
 * @param array $columns Default columns.
 * @return array
 */
function fresh_consultant_pendaftaran_columns($columns) {
    return [
        'cb'         => $columns['cb'] ?? '<input type="checkbox" />',
        'kode'       => __('Kode', 'fresh-consultant'),
        'title'      => __('Ringkasan Pendaftaran', 'fresh-consultant'),
        'pelatihan'  => __('Pelatihan', 'fresh-consultant'),
        'perusahaan' => __('Perusahaan & PIC', 'fresh-consultant'),
        'peserta'    => __('Peserta', 'fresh-consultant'),
        'estimasi'   => __('Estimasi', 'fresh-consultant'),
        'status'     => __('Status', 'fresh-consultant'),
        'date'       => __('Tanggal', 'fresh-consultant'),
    ];
}

add_filter('manage_pendaftaran_posts_columns', 'fresh_consultant_pendaftaran_columns');

/**
 * Render custom column values for Pendaftaran CPT in WP Admin.
 *
 * @param string $column  Column key.
 * @param int    $post_id Pendaftaran post ID.
 */
function fresh_consultant_pendaftaran_column_content($column, $post_id) {
    switch ($column) {
        case 'kode':
            $kode = get_post_meta($post_id, '_pendaftaran_kode', true);
            echo '<strong>' . esc_html($kode ? $kode : '-') . '</strong>';
            break;

        case 'pelatihan':
            echo esc_html(get_post_meta($post_id, '_pendaftaran_pelatihan_nama', true) ?: '-');
            break;

        case 'perusahaan':
            $company = get_post_meta($post_id, '_pendaftaran_perusahaan', true);
            $pic     = get_post_meta($post_id, '_pendaftaran_pic_nama', true);
            $email   = get_post_meta($post_id, '_pendaftaran_pic_email', true);
            echo '<strong>' . esc_html($company ?: '-') . '</strong>';
            if ($pic || $email) {
                echo '<br><small>' . esc_html(trim($pic . ($email ? ' (' . $email . ')' : ''))) . '</small>';
            }
            break;

        case 'peserta':
            $qty = absint(get_post_meta($post_id, '_pendaftaran_jumlah_peserta', true));
            echo esc_html($qty > 0 ? sprintf(__('%d Orang', 'fresh-consultant'), $qty) : '-');
            break;

        case 'estimasi':
            $total = get_post_meta($post_id, '_pendaftaran_total_estimasi', true);
            echo esc_html($total !== '' ? fresh_consultant_format_rupiah($total) : '-');
            break;

        case 'status':
            $statuses = fresh_consultant_get_pendaftaran_statuses();
            $status   = get_post_meta($post_id, '_pendaftaran_status', true);
            $label    = $statuses[$status] ?? $statuses['baru'];
            $colors   = [
                'baru'         => '#087d78',
                'dikonfirmasi' => '#2271b1',
                'selesai'      => '#1f8f5b',
                'dibatalkan'   => '#b32d2e',
            ];
            $bg = $colors[$status] ?? '#087d78';
            printf(
                '<span style="display:inline-block;padding:3px 9px;border-radius:999px;background:%s;color:#fff;font-size:11px;font-weight:600;">%s</span>',
                esc_attr($bg),
                esc_html($label)
            );
            break;
    }
}

add_action('manage_pendaftaran_posts_custom_column', 'fresh_consultant_pendaftaran_column_content', 10, 2);
