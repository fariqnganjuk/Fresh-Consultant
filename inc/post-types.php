<?php
/**
 * Register Custom Post Types and Taxonomies.
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('fresh_consultant_register_post_types')) {
    /**
     * Register Custom Post Types: Pelatihan, Pendaftaran, dan Aktivitas.
     */
    function fresh_consultant_register_post_types() {
        $pelatihan_labels = [
            'name'               => __('Pelatihan', 'fresh-consultant'),
            'singular_name'      => __('Pelatihan', 'fresh-consultant'),
            'menu_name'          => __('Pelatihan', 'fresh-consultant'),
            'add_new'            => __('Tambah Pelatihan', 'fresh-consultant'),
            'add_new_item'       => __('Tambah Pelatihan Baru', 'fresh-consultant'),
            'edit_item'          => __('Edit Pelatihan', 'fresh-consultant'),
            'new_item'           => __('Pelatihan Baru', 'fresh-consultant'),
            'view_item'          => __('Lihat Pelatihan', 'fresh-consultant'),
            'search_items'       => __('Cari Pelatihan', 'fresh-consultant'),
            'not_found'          => __('Pelatihan tidak ditemukan', 'fresh-consultant'),
            'not_found_in_trash' => __('Tidak ada pelatihan di sampah', 'fresh-consultant'),
        ];

        register_post_type('pelatihan', [
            'labels'             => $pelatihan_labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'has_archive'        => true,
            'rewrite'            => [
                'slug'       => 'pelatihan',
                'with_front'   => false,
            ],
            'menu_icon'          => 'dashicons-welcome-learn-more',
            'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        ]);

        $pendaftaran_labels = [
            'name'               => __('Pendaftaran Pelatihan', 'fresh-consultant'),
            'singular_name'      => __('Pendaftaran', 'fresh-consultant'),
            'menu_name'          => __('Pendaftaran', 'fresh-consultant'),
            'edit_item'          => __('Detail Pendaftaran', 'fresh-consultant'),
            'view_item'          => __('Lihat Pendaftaran', 'fresh-consultant'),
            'search_items'       => __('Cari Pendaftaran', 'fresh-consultant'),
            'not_found'          => __('Belum ada pendaftaran', 'fresh-consultant'),
            'not_found_in_trash' => __('Tidak ada pendaftaran di sampah', 'fresh-consultant'),
        ];

        register_post_type('pendaftaran', [
            'labels'             => $pendaftaran_labels,
            'public'             => false,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => false,
            'has_archive'        => false,
            'rewrite'            => false,
            'menu_icon'          => 'dashicons-clipboard',
            'supports'           => ['title'],
            'capabilities'       => [
                'create_posts' => 'do_not_allow',
            ],
            'map_meta_cap'       => true,
        ]);

        $aktivitas_labels = [
            'name'               => __('Aktivitas', 'fresh-consultant'),
            'singular_name'      => __('Aktivitas', 'fresh-consultant'),
            'menu_name'          => __('Aktivitas', 'fresh-consultant'),
            'add_new'            => __('Tambah Aktivitas', 'fresh-consultant'),
            'add_new_item'       => __('Tambah Aktivitas Baru', 'fresh-consultant'),
            'edit_item'          => __('Edit Aktivitas', 'fresh-consultant'),
            'new_item'           => __('Aktivitas Baru', 'fresh-consultant'),
            'view_item'          => __('Lihat Aktivitas', 'fresh-consultant'),
            'search_items'       => __('Cari Aktivitas', 'fresh-consultant'),
            'not_found'          => __('Aktivitas tidak ditemukan', 'fresh-consultant'),
            'not_found_in_trash' => __('Tidak ada aktivitas di sampah', 'fresh-consultant'),
        ];

        register_post_type('aktivitas', [
            'labels'             => $aktivitas_labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'has_archive'        => false,
            'rewrite'            => [
                'slug'       => 'aktivitas',
                'with_front'   => false,
            ],
            'menu_icon'          => 'dashicons-format-gallery',
            'supports'           => ['title', 'editor', 'thumbnail', 'excerpt'],
        ]);

        register_taxonomy('sertifikasi_pelatihan', ['pelatihan'], [
            'labels' => [
                'name'              => __('Status Sertifikasi', 'fresh-consultant'),
                'singular_name'     => __('Status Sertifikasi', 'fresh-consultant'),
                'menu_name'         => __('Status Sertifikasi', 'fresh-consultant'),
                'all_items'         => __('Semua Status', 'fresh-consultant'),
                'edit_item'         => __('Edit Status Sertifikasi', 'fresh-consultant'),
                'update_item'       => __('Perbarui Status Sertifikasi', 'fresh-consultant'),
                'add_new_item'      => __('Tambah Status Sertifikasi', 'fresh-consultant'),
                'new_item_name'     => __('Nama Status Sertifikasi Baru', 'fresh-consultant'),
                'search_items'      => __('Cari Status Sertifikasi', 'fresh-consultant'),
                'not_found'         => __('Status sertifikasi tidak ditemukan', 'fresh-consultant'),
            ],
            'public'             => true,
            'hierarchical'       => false,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'show_in_rest'       => true,
            'rewrite'            => [
                'slug'       => 'sertifikasi-pelatihan',
                'with_front' => false,
            ],
        ]);

        $archive_taxonomies = [
            'kategori_pelatihan' => [
                'singular' => __('Kategori Pelatihan', 'fresh-consultant'),
                'plural'   => __('Kategori Pelatihan', 'fresh-consultant'),
                'slug'     => 'kategori-pelatihan',
            ],
            'metode_pelatihan' => [
                'singular' => __('Metode Pelatihan', 'fresh-consultant'),
                'plural'   => __('Metode Pelatihan', 'fresh-consultant'),
                'slug'     => 'metode-pelatihan',
            ],
            'lokasi_pelatihan' => [
                'singular' => __('Lokasi Pelatihan', 'fresh-consultant'),
                'plural'   => __('Lokasi Pelatihan', 'fresh-consultant'),
                'slug'     => 'lokasi-pelatihan',
            ],
        ];

        foreach ($archive_taxonomies as $taxonomy => $config) {
            register_taxonomy($taxonomy, ['pelatihan'], [
                'labels' => [
                    'name'          => $config['plural'],
                    'singular_name' => $config['singular'],
                    'menu_name'     => $config['plural'],
                    'all_items'     => sprintf(__('Semua %s', 'fresh-consultant'), $config['plural']),
                    'edit_item'     => sprintf(__('Edit %s', 'fresh-consultant'), $config['singular']),
                    'update_item'   => sprintf(__('Perbarui %s', 'fresh-consultant'), $config['singular']),
                    'add_new_item'  => sprintf(__('Tambah %s', 'fresh-consultant'), $config['singular']),
                    'new_item_name' => sprintf(__('Nama %s Baru', 'fresh-consultant'), $config['singular']),
                    'search_items'  => sprintf(__('Cari %s', 'fresh-consultant'), $config['plural']),
                    'not_found'     => sprintf(__('%s tidak ditemukan', 'fresh-consultant'), $config['plural']),
                ],
                'public'            => true,
                'hierarchical'      => true,
                'show_ui'           => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'rewrite'           => [
                    'slug'       => $config['slug'],
                    'with_front' => false,
                ],
            ]);
        }
    }

}

add_action('init', 'fresh_consultant_register_post_types');