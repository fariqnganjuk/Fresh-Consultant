<?php
/**
 * Server-side registration handler for sidebar and full 3-step registration forms.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Retrieve flash state (errors, old input, or success data) from a transient token.
 *
 * @param string $scope Expected scope ('sidebar' or 'full').
 * @return array|null
 */
function fresh_consultant_get_registration_flash($scope = '') {
    if (!isset($_GET['fc_reg_token'])) {
        return null;
    }

    $token = sanitize_key(wp_unslash($_GET['fc_reg_token']));
    if ($token === '') {
        return null;
    }

    $data = get_transient('fc_reg_' . $token);
    if (!is_array($data)) {
        return null;
    }

    if ($scope !== '' && isset($data['scope']) && $data['scope'] !== $scope) {
        return null;
    }

    return $data;
}

/**
 * Store flash payload in a short-lived transient and return token.
 *
 * @param array $payload Data to persist across redirect.
 * @return string
 */
function fresh_consultant_store_registration_flash($payload) {
    $token = wp_generate_password(20, false, false);
    set_transient('fc_reg_' . $token, $payload, 10 * MINUTE_IN_SECONDS);
    return $token;
}

/**
 * Handle registration form submission via admin-post.php.
 */
function fresh_consultant_handle_registration_submit() {
    $redirect_to = isset($_POST['redirect_to'])
        ? esc_url_raw(wp_unslash($_POST['redirect_to']))
        : fresh_consultant_get_registration_url();

    // Ensure redirect stays on the same site.
    $safe_redirect = wp_validate_redirect($redirect_to, fresh_consultant_get_registration_url());
    $scope         = isset($_POST['form_scope']) ? sanitize_key(wp_unslash($_POST['form_scope'])) : 'sidebar';
    if (!in_array($scope, ['sidebar', 'full'], true)) {
        $scope = 'sidebar';
    }

    $nonce = isset($_POST['fresh_consultant_reg_nonce'])
        ? sanitize_text_field(wp_unslash($_POST['fresh_consultant_reg_nonce']))
        : '';

    if (!wp_verify_nonce($nonce, 'fresh_consultant_register_action')) {
        $token = fresh_consultant_store_registration_flash([
            'scope'  => $scope,
            'status' => 'error',
            'errors' => ['nonce' => __('Sesi formulir tidak valid atau sudah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.', 'fresh-consultant')],
            'old'    => [],
        ]);
        wp_safe_redirect(add_query_arg('fc_reg_token', $token, $safe_redirect));
        exit;
    }

    $pelatihan_id   = isset($_POST['pelatihan_id']) ? absint($_POST['pelatihan_id']) : 0;
    $jadwal_pilihan = isset($_POST['jadwal_pilihan']) ? sanitize_text_field(wp_unslash($_POST['jadwal_pilihan'])) : '';
    $metode_pilihan = isset($_POST['metode_pilihan']) ? sanitize_text_field(wp_unslash($_POST['metode_pilihan'])) : '';
    $jumlah_peserta = isset($_POST['jumlah_peserta']) ? absint($_POST['jumlah_peserta']) : 1;
    $nama_perusahaan = isset($_POST['nama_perusahaan']) ? sanitize_text_field(wp_unslash($_POST['nama_perusahaan'])) : '';
    $nama_pic       = isset($_POST['nama_pic']) ? sanitize_text_field(wp_unslash($_POST['nama_pic'])) : '';
    $email_pic      = isset($_POST['email_pic']) ? sanitize_email(wp_unslash($_POST['email_pic'])) : '';
    $telepon_pic    = isset($_POST['telepon_pic']) ? sanitize_text_field(wp_unslash($_POST['telepon_pic'])) : '';
    $catatan        = isset($_POST['catatan']) ? sanitize_textarea_field(wp_unslash($_POST['catatan'])) : '';

    // Parse multi-participant rows (used in full 3-step registration).
    $peserta_list = [];
    $raw_names    = isset($_POST['peserta_nama']) && is_array($_POST['peserta_nama']) ? wp_unslash($_POST['peserta_nama']) : [];
    $raw_roles    = isset($_POST['peserta_jabatan']) && is_array($_POST['peserta_jabatan']) ? wp_unslash($_POST['peserta_jabatan']) : [];
    $raw_emails   = isset($_POST['peserta_email']) && is_array($_POST['peserta_email']) ? wp_unslash($_POST['peserta_email']) : [];
    $raw_phones   = isset($_POST['peserta_telepon']) && is_array($_POST['peserta_telepon']) ? wp_unslash($_POST['peserta_telepon']) : [];

    $slot_count = ($scope === 'full')
        ? max(count($raw_names), min(100, max(1, $jumlah_peserta)))
        : count($raw_names);

    for ($idx = 0; $idx < $slot_count; $idx++) {
        $clean_name  = sanitize_text_field((string) ($raw_names[$idx] ?? ''));
        $clean_role  = sanitize_text_field((string) ($raw_roles[$idx] ?? ''));
        $clean_email = sanitize_email((string) ($raw_emails[$idx] ?? ''));
        $clean_phone = sanitize_text_field((string) ($raw_phones[$idx] ?? ''));

        if ($scope === 'full' || $clean_name !== '' || $clean_email !== '' || $clean_phone !== '') {
            $peserta_list[] = [
                'nama'    => $clean_name,
                'jabatan' => $clean_role,
                'email'   => $clean_email,
                'telepon' => $clean_phone,
            ];
        }
    }

    $errors = [];

    // Validate pelatihan post.
    $pelatihan_post = $pelatihan_id > 0 ? get_post($pelatihan_id) : null;
    if (!$pelatihan_post || $pelatihan_post->post_type !== 'pelatihan' || $pelatihan_post->post_status !== 'publish') {
        $errors['pelatihan_id'] = __('Silakan pilih program pelatihan yang valid.', 'fresh-consultant');
    } elseif (fresh_consultant_is_demo_pelatihan($pelatihan_id)) {
        $errors['pelatihan_id'] = __('Program DEMO lokal tidak dapat didaftarkan.', 'fresh-consultant');
    }

    if ($scope === 'full' && $jadwal_pilihan === '') {
        $errors['jadwal_pilihan'] = __('Jadwal atau batch pelaksanaan wajib diisi.', 'fresh-consultant');
    }

    if ($jumlah_peserta < 1 || $jumlah_peserta > 100) {
        $errors['jumlah_peserta'] = __('Jumlah peserta harus antara 1 hingga 100 orang.', 'fresh-consultant');
    }

    if ($nama_perusahaan === '') {
        $errors['nama_perusahaan'] = __('Nama perusahaan atau instansi wajib diisi.', 'fresh-consultant');
    }

    if ($nama_pic === '') {
        $errors['nama_pic'] = __('Nama lengkap penanggung jawab / pendaftar wajib diisi.', 'fresh-consultant');
    }

    if ($email_pic === '' || !is_email($email_pic)) {
        $errors['email_pic'] = __('Masukkan alamat email yang valid.', 'fresh-consultant');
    }

    $digits_only = preg_replace('/\D+/', '', $telepon_pic);
    if ($telepon_pic === '' || strlen((string) $digits_only) < 8 || strlen((string) $digits_only) > 16) {
        $errors['telepon_pic'] = __('Masukkan nomor telepon atau WhatsApp yang valid (8–16 digit).', 'fresh-consultant');
    }

    // Validate participant list when full mode is used.
    if ($scope === 'full') {
        if (count($peserta_list) < $jumlah_peserta) {
            $errors['peserta'] = __('Lengkapi data seluruh peserta sesuai jumlah peserta yang dipilih.', 'fresh-consultant');
        } else {
            foreach ($peserta_list as $index => $person) {
                if ($person['nama'] === '') {
                    $errors['peserta'] = sprintf(
                        /* translators: %d: participant number */
                        __('Nama peserta ke-%d wajib diisi.', 'fresh-consultant'),
                        $index + 1
                    );
                    break;
                }
                if ($person['email'] === '' || !is_email($person['email'])) {
                    $errors['peserta'] = sprintf(
                        /* translators: %d: participant number */
                        __('Email peserta ke-%d tidak valid.', 'fresh-consultant'),
                        $index + 1
                    );
                    break;
                }
                if ($person['telepon'] !== '') {
                    $p_digits = preg_replace('/\D+/', '', $person['telepon']);
                    if (strlen((string) $p_digits) < 8 || strlen((string) $p_digits) > 16) {
                        $errors['peserta'] = sprintf(
                            /* translators: %d: participant number */
                            __('Nomor telepon peserta ke-%d harus 8–16 digit.', 'fresh-consultant'),
                            $index + 1
                        );
                        break;
                    }
                }
            }
        }
    } elseif (empty($peserta_list) && $nama_pic !== '') {
        $peserta_list[] = [
            'nama'    => $nama_pic,
            'jabatan' => '',
            'email'   => $email_pic,
            'telepon' => $telepon_pic,
        ];
    }

    $old_input = [
        'pelatihan_id'    => $pelatihan_id,
        'jadwal_pilihan'  => $jadwal_pilihan,
        'metode_pilihan'  => $metode_pilihan,
        'jumlah_peserta'  => $jumlah_peserta,
        'nama_perusahaan' => $nama_perusahaan,
        'nama_pic'        => $nama_pic,
        'email_pic'       => $email_pic,
        'telepon_pic'     => $telepon_pic,
        'catatan'         => $catatan,
        'peserta_list'    => $peserta_list,
    ];

    if (!empty($errors)) {
        $token = fresh_consultant_store_registration_flash([
            'scope'  => $scope,
            'status' => 'error',
            'errors' => $errors,
            'old'    => $old_input,
        ]);
        $base_target = strtok($safe_redirect, '#');
        $target      = add_query_arg('fc_reg_token', $token, remove_query_arg('fc_reg_token', $base_target));
        if ($scope === 'sidebar') {
            $target .= '#sidebar-pendaftaran';
        }
        wp_safe_redirect($target);
        exit;
    }

    $pelatihan_meta  = fresh_consultant_get_pelatihan_meta($pelatihan_id);
    $pelatihan_title = get_the_title($pelatihan_post);
    $harga_satuan    = (int) $pelatihan_meta['harga'];
    $total_estimasi  = $harga_satuan * $jumlah_peserta;

    $jadwal_summary = trim(implode(' • ', array_filter([$jadwal_pilihan, $metode_pilihan])));
    if ($jadwal_summary === '') {
        $jadwal_summary = $pelatihan_meta['tanggal_label'];
    }

    $reg_post_id = wp_insert_post([
        'post_type'   => 'pendaftaran',
        'post_status' => 'publish',
        'post_title'  => sprintf('%s — %s (%d peserta)', $nama_perusahaan, $pelatihan_title, $jumlah_peserta),
    ], true);

    if (is_wp_error($reg_post_id)) {
        $token = fresh_consultant_store_registration_flash([
            'scope'  => $scope,
            'status' => 'error',
            'errors' => ['system' => __('Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.', 'fresh-consultant')],
            'old'    => $old_input,
        ]);
        wp_safe_redirect(add_query_arg('fc_reg_token', $token, $safe_redirect));
        exit;
    }

    $kode_pendaftaran = sprintf('FC-%s-%04d', wp_date('Ymd'), $reg_post_id);

    update_post_meta($reg_post_id, '_pendaftaran_kode', $kode_pendaftaran);
    update_post_meta($reg_post_id, '_pendaftaran_pelatihan_id', $pelatihan_id);
    update_post_meta($reg_post_id, '_pendaftaran_pelatihan_nama', $pelatihan_title);
    update_post_meta($reg_post_id, '_pendaftaran_jadwal', $jadwal_summary);
    update_post_meta($reg_post_id, '_pendaftaran_jumlah_peserta', $jumlah_peserta);
    update_post_meta($reg_post_id, '_pendaftaran_perusahaan', $nama_perusahaan);
    update_post_meta($reg_post_id, '_pendaftaran_pic_nama', $nama_pic);
    update_post_meta($reg_post_id, '_pendaftaran_pic_email', $email_pic);
    update_post_meta($reg_post_id, '_pendaftaran_pic_telepon', $telepon_pic);
    update_post_meta($reg_post_id, '_pendaftaran_total_estimasi', $total_estimasi);
    update_post_meta($reg_post_id, '_pendaftaran_catatan', $catatan);
    update_post_meta($reg_post_id, '_pendaftaran_peserta_list', $peserta_list);
    update_post_meta($reg_post_id, '_pendaftaran_status', 'baru');

    $token = fresh_consultant_store_registration_flash([
        'scope'   => $scope,
        'status'  => 'success',
        'summary' => [
            'kode'            => $kode_pendaftaran,
            'pelatihan_id'    => $pelatihan_id,
            'pelatihan_nama'  => $pelatihan_title,
            'jadwal'          => $jadwal_summary,
            'jumlah_peserta'  => $jumlah_peserta,
            'nama_perusahaan' => $nama_perusahaan,
            'nama_pic'        => $nama_pic,
            'email_pic'       => $email_pic,
            'telepon_pic'     => $telepon_pic,
            'total_estimasi'  => $total_estimasi,
        ],
    ]);

    $base_target = strtok($safe_redirect, '#');
    $target      = add_query_arg('fc_reg_token', $token, remove_query_arg('fc_reg_token', $base_target));
    if ($scope === 'sidebar') {
        $target .= '#sidebar-pendaftaran';
    }

    wp_safe_redirect($target);
    exit;
}

add_action('admin_post_nopriv_fresh_consultant_register', 'fresh_consultant_handle_registration_submit');
add_action('admin_post_fresh_consultant_register', 'fresh_consultant_handle_registration_submit');
