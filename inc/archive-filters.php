<?php
/**
 * Archive filtering, sorting, and template routing for Pelatihan.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get allowed sorting options for the pelatihan archive.
 *
 * @return array
 */
function fresh_consultant_get_sort_options() {
    return [
        'terbaru'         => __('Terbaru Ditambahkan', 'fresh-consultant'),
        'terdekat'        => __('Jadwal Terdekat', 'fresh-consultant'),
        'judul_asc'       => __('Nama Pelatihan (A - Z)', 'fresh-consultant'),
        'judul_desc'      => __('Nama Pelatihan (Z - A)', 'fresh-consultant'),
        'harga_terendah'  => __('Investasi Terendah', 'fresh-consultant'),
        'harga_tertinggi' => __('Investasi Tertinggi', 'fresh-consultant'),
    ];
}

/**
 * Read and sanitize active filter values from GET request.
 *
 * @return array
 */
function fresh_consultant_get_active_archive_filters() {
    $keyword = '';
    if (isset($_GET['keyword'])) {
        $keyword = sanitize_text_field(wp_unslash($_GET['keyword']));
    } elseif (isset($_GET['s'])) {
        $keyword = sanitize_text_field(wp_unslash($_GET['s']));
    }

    $urutan = isset($_GET['urutan']) ? sanitize_key(wp_unslash($_GET['urutan'])) : 'terbaru';
    $allowed_sorts = array_keys(fresh_consultant_get_sort_options());
    if (!in_array($urutan, $allowed_sorts, true)) {
        $urutan = 'terbaru';
    }

    $filters = [
        'keyword'     => $keyword,
        'kategori'    => isset($_GET['kategori']) ? sanitize_title(wp_unslash($_GET['kategori'])) : '',
        'metode'      => isset($_GET['metode']) ? sanitize_title(wp_unslash($_GET['metode'])) : '',
        'sertifikasi' => isset($_GET['sertifikasi']) ? sanitize_title(wp_unslash($_GET['sertifikasi'])) : '',
        'lokasi'      => isset($_GET['lokasi']) ? sanitize_title(wp_unslash($_GET['lokasi'])) : '',
        'urutan'      => $urutan,
    ];

    // Pre-fill taxonomy filter when visiting a taxonomy archive directly.
    $queried = get_queried_object();
    if ($queried instanceof WP_Term) {
        $map = [
            'kategori_pelatihan'    => 'kategori',
            'metode_pelatihan'      => 'metode',
            'sertifikasi_pelatihan' => 'sertifikasi',
            'lokasi_pelatihan'      => 'lokasi',
        ];
        if (isset($map[$queried->taxonomy]) && $filters[$map[$queried->taxonomy]] === '') {
            $filters[$map[$queried->taxonomy]] = $queried->slug;
        }
    }

    return $filters;
}

/**
 * Check whether the current WP_Query targets the Pelatihan archive/listing.
 *
 * @param WP_Query $query Query object.
 * @return bool
 */
function fresh_consultant_is_pelatihan_listing_query($query) {
    return $query->is_post_type_archive('pelatihan')
        || $query->is_tax(['kategori_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan', 'lokasi_pelatihan'])
        || ($query->is_search() && $query->get('post_type') === 'pelatihan');
}

/**
 * Modify main WP_Query on Pelatihan archive and taxonomy pages for search, filters, and sorting.
 *
 * @param WP_Query $query Main query instance.
 */
function fresh_consultant_filter_pelatihan_query($query) {
    if (is_admin() || !$query->is_main_query() || !fresh_consultant_is_pelatihan_listing_query($query)) {
        return;
    }

    $query->set('post_type', 'pelatihan');
    $query->set('posts_per_page', 9);

    $filters = fresh_consultant_get_active_archive_filters();

    if ($filters['keyword'] !== '') {
        $query->set('s', $filters['keyword']);
    }

    $tax_map = [
        'kategori'    => 'kategori_pelatihan',
        'metode'      => 'metode_pelatihan',
        'sertifikasi' => 'sertifikasi_pelatihan',
        'lokasi'      => 'lokasi_pelatihan',
    ];

    $tax_query = [];
    foreach ($tax_map as $param => $taxonomy) {
        if ($filters[$param] !== '') {
            $tax_query[] = [
                'taxonomy' => $taxonomy,
                'field'    => 'slug',
                'terms'    => $filters[$param],
            ];
        }
    }

    if (!empty($tax_query)) {
        if (count($tax_query) > 1) {
            $tax_query['relation'] = 'AND';
        }
        $query->set('tax_query', $tax_query);
    }

    $query->set('fc_sort', $filters['urutan']);

    switch ($filters['urutan']) {
        case 'judul_asc':
            $query->set('orderby', 'title');
            $query->set('order', 'ASC');
            break;

        case 'judul_desc':
            $query->set('orderby', 'title');
            $query->set('order', 'DESC');
            break;

        case 'terbaru':
        default:
            $query->set('orderby', 'date');
            $query->set('order', 'DESC');
            break;
    }
}

add_action('pre_get_posts', 'fresh_consultant_filter_pelatihan_query');

/**
 * Apply NULL-last SQL clauses for meta-based sorting (jadwal terdekat & harga).
 *
 * @param array    $clauses SQL query clauses.
 * @param WP_Query $query   Current query object.
 * @return array
 */
function fresh_consultant_pelatihan_sort_clauses($clauses, $query) {
    global $wpdb;

    if (is_admin() || !$query->is_main_query()) {
        return $clauses;
    }

    $sort = $query->get('fc_sort');
    if (!in_array($sort, ['terdekat', 'harga_terendah', 'harga_tertinggi'], true)) {
        return $clauses;
    }

    $meta_key = ($sort === 'terdekat') ? '_pelatihan_tanggal_mulai' : '_pelatihan_harga';
    $clauses['join'] .= $wpdb->prepare(
        " LEFT JOIN {$wpdb->postmeta} AS fc_sort_meta ON ({$wpdb->posts}.ID = fc_sort_meta.post_id AND fc_sort_meta.meta_key = %s)",
        $meta_key
    );

    if ($sort === 'terdekat') {
        $clauses['orderby'] = "(fc_sort_meta.meta_value IS NULL OR fc_sort_meta.meta_value = '') ASC, fc_sort_meta.meta_value ASC, {$wpdb->posts}.post_date DESC";
    } elseif ($sort === 'harga_terendah') {
        $clauses['orderby'] = "(fc_sort_meta.meta_value IS NULL OR fc_sort_meta.meta_value = '' OR CAST(fc_sort_meta.meta_value AS UNSIGNED) = 0) ASC, CAST(fc_sort_meta.meta_value AS UNSIGNED) ASC, {$wpdb->posts}.post_date DESC";
    } else {
        $clauses['orderby'] = "(fc_sort_meta.meta_value IS NULL OR fc_sort_meta.meta_value = '') ASC, CAST(fc_sort_meta.meta_value AS UNSIGNED) DESC, {$wpdb->posts}.post_date DESC";
    }

    return $clauses;
}

add_filter('posts_clauses', 'fresh_consultant_pelatihan_sort_clauses', 10, 2);

/**
 * Route Pelatihan search and taxonomy archives to archive-pelatihan.php consistently.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function fresh_consultant_pelatihan_template_include($template) {
    $is_pelatihan_tax    = is_tax(['kategori_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan', 'lokasi_pelatihan']);
    $is_pelatihan_search = is_search() && get_query_var('post_type') === 'pelatihan';

    if ($is_pelatihan_tax || $is_pelatihan_search) {
        $archive_template = locate_template('archive-pelatihan.php');
        if ($archive_template) {
            return $archive_template;
        }
    }

    return $template;
}

add_filter('template_include', 'fresh_consultant_pelatihan_template_include');
