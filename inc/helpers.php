<?php
/**
 * Helper functions for Fresh Consultant theme.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get the registration page URL, supporting /pendaftaran-pelatihan/ and /pendaftaran/.
 *
 * @param int $pelatihan_id Optional pelatihan post ID to pre-select.
 * @return string
 */
function fresh_consultant_get_registration_url($pelatihan_id = 0) {
    $page = get_page_by_path('pendaftaran-pelatihan');

    if (!$page) {
        $page = get_page_by_path('pendaftaran');
    }

    $url = $page ? get_permalink($page) : home_url('/pendaftaran-pelatihan/');

    $pelatihan_id = absint($pelatihan_id);
    if ($pelatihan_id > 0) {
        $url = add_query_arg('pelatihan_id', $pelatihan_id, $url);
    }

    return $url;
}

/**
 * Get the pelatihan archive URL safely.
 *
 * @return string
 */
function fresh_consultant_get_archive_url() {
    $url = get_post_type_archive_link('pelatihan');
    return $url ? $url : home_url('/pelatihan/');
}

/**
 * Format integer amount as Indonesian Rupiah.
 *
 * @param int|string $amount Amount in IDR.
 * @return string
 */
function fresh_consultant_format_rupiah($amount) {
    $numeric = absint($amount);
    if ($numeric <= 0) {
        return __('Hubungi Kami', 'fresh-consultant');
    }

    return 'Rp ' . number_format($numeric, 0, ',', '.');
}

/**
 * Format a YYYY-MM-DD date string to Indonesian month format.
 *
 * @param string $date_string Date in Y-m-d format.
 * @return string
 */
function fresh_consultant_format_indonesian_date($date_string) {
    if (empty($date_string)) {
        return '';
    }

    $timestamp = strtotime($date_string);
    if (!$timestamp) {
        return $date_string;
    }

    $months = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $day   = (int) gmdate('j', $timestamp);
    $month = (int) gmdate('n', $timestamp);
    $year  = gmdate('Y', $timestamp);

    return sprintf('%d %s %s', $day, $months[$month] ?? '', $year);
}

/**
 * Format start and optional end date range for display.
 *
 * @param string $start_date Start date Y-m-d.
 * @param string $end_date   End date Y-m-d.
 * @return string
 */
function fresh_consultant_format_date_range($start_date, $end_date = '') {
    if (empty($start_date)) {
        return __('Jadwal belum ditentukan', 'fresh-consultant');
    }

    $start_ts = strtotime($start_date);
    if (!$start_ts) {
        return $start_date;
    }

    if (empty($end_date) || $end_date === $start_date) {
        return fresh_consultant_format_indonesian_date($start_date);
    }

    $end_ts = strtotime($end_date);
    if (!$end_ts || $end_ts < $start_ts) {
        return fresh_consultant_format_indonesian_date($start_date);
    }

    if (gmdate('Y-m', $start_ts) === gmdate('Y-m', $end_ts)) {
        return sprintf(
            '%d - %s',
            (int) gmdate('j', $start_ts),
            fresh_consultant_format_indonesian_date($end_date)
        );
    }

    return sprintf(
        '%s - %s',
        fresh_consultant_format_indonesian_date($start_date),
        fresh_consultant_format_indonesian_date($end_date)
    );
}

/**
 * Check whether a Pelatihan record is published only for local demonstration.
 *
 * @param int $post_id Pelatihan post ID.
 * @return bool
 */
function fresh_consultant_is_demo_pelatihan($post_id) {
    return get_post_meta(absint($post_id), '_fc_demo_pelatihan', true) === '1';
}

/**
 * Get a single pelatihan metadata summary from post meta and taxonomies.
 *
 * @param int $post_id Pelatihan post ID.
 * @return array
 */
function fresh_consultant_get_pelatihan_meta($post_id) {
    $post_id = absint($post_id);

    $start_date = get_post_meta($post_id, '_pelatihan_tanggal_mulai', true);
    $end_date   = get_post_meta($post_id, '_pelatihan_tanggal_selesai', true);

    $get_term_names = static function ($taxonomy) use ($post_id) {
        $terms = get_the_terms($post_id, $taxonomy);
        if (empty($terms) || is_wp_error($terms)) {
            return [];
        }
        return wp_list_pluck($terms, 'name');
    };

    return [
        'tanggal_mulai'   => $start_date,
        'tanggal_selesai' => $end_date,
        'tanggal_label'   => fresh_consultant_format_date_range($start_date, $end_date),
        'jadwal_teks'     => get_post_meta($post_id, '_pelatihan_jadwal_teks', true),
        'harga'           => absint(get_post_meta($post_id, '_pelatihan_harga', true)),
        'harga_label'     => fresh_consultant_format_rupiah(get_post_meta($post_id, '_pelatihan_harga', true)),
        'durasi'          => get_post_meta($post_id, '_pelatihan_durasi', true),
        'kuota'           => absint(get_post_meta($post_id, '_pelatihan_kuota', true)),
        'lokasi_detail'   => get_post_meta($post_id, '_pelatihan_lokasi_detail', true),
        'kategori'        => $get_term_names('kategori_pelatihan'),
        'metode'          => $get_term_names('metode_pelatihan'),
        'sertifikasi'     => $get_term_names('sertifikasi_pelatihan'),
        'lokasi'          => $get_term_names('lokasi_pelatihan'),
        'modul'           => get_post_meta($post_id, '_pelatihan_modul', true),
        'persyaratan'     => get_post_meta($post_id, '_pelatihan_persyaratan', true),
        'fasilitas'       => get_post_meta($post_id, '_pelatihan_fasilitas', true),
        'metode_detail'   => get_post_meta($post_id, '_pelatihan_metode_detail', true),
        'jadwal_detail'   => get_post_meta($post_id, '_pelatihan_jadwal_detail', true),
    ];
}

/**
 * Convert multiline text meta into an array of trimmed non-empty lines.
 *
 * @param string $text Raw multiline string.
 * @return array
 */
function fresh_consultant_get_lines_array($text) {
    if (!is_string($text) || trim($text) === '') {
        return [];
    }

    $lines = preg_split('/\r\n|\r|\n/', $text);
    $clean = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed !== '') {
            $clean[] = $trimmed;
        }
    }

    return $clean;
}

/**
 * Get asset file version using filemtime when available.
 *
 * @param string $relative_path Path relative to theme directory.
 * @return string
 */
function fresh_consultant_asset_version($relative_path) {
    $full_path = get_template_directory() . '/' . ltrim($relative_path, '/');
    return file_exists($full_path) ? (string) filemtime($full_path) : '1.0.0';
}
