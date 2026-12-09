<?php
/**
 * Fresh Consultant functions and definitions.
 * 
 * @package FreshConsultant
 */
 
if (!defined('ABSPATH')) {
    exit;
}
 
/**
 * Theme setup.
 */
function fresh_consultant_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
 
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'fresh-consultant'),
        'footer'  => __('Footer Menu', 'fresh-consultant'),
    ]);
}

add_action('after_setup_theme', 'fresh_consultant_setup');

/**
 * Enqueue theme styles and scripts conditionally per template.
 */
function fresh_consultant_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'fresh-consultant-style',
        get_stylesheet_uri(),
        [],
        fresh_consultant_asset_version('style.css')
    );
    
    // Main CSS for all pages
    wp_enqueue_style(
        'fresh-consultant-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['fresh-consultant-style'],
        fresh_consultant_asset_version('assets/css/main.css')
    );

    
    // Main JS
    wp_enqueue_script(
        'fresh-consultant-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        fresh_consultant_asset_version('assets/js/main.js'),
        true
    );
 
    // Training card styles are also used by the homepage.
    $is_listing = is_post_type_archive('pelatihan')
        || is_tax(['kategori_pelatihan', 'metode_pelatihan', 'sertifikasi_pelatihan', 'lokasi_pelatihan'])
        || (is_search() && get_query_var('post_type') === 'pelatihan');

    if ($is_listing || is_front_page()) {
        wp_enqueue_style(
            'fresh-consultant-listing',
            get_template_directory_uri() . '/assets/css/listing.css',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/css/listing.css')
        );
    }

    if ($is_listing) {
        wp_enqueue_script(
            'fresh-consultant-listing',
            get_template_directory_uri() . '/assets/js/listing.js',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/js/listing.js'),
            true
        );
    }
    
    // Single pelatihan styles
    if (is_singular('pelatihan')) {
        wp_enqueue_style(
            'fresh-consultant-listing',
            get_template_directory_uri() . '/assets/css/listing.css',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/css/listing.css')
        );
        
        wp_enqueue_style(
            'fresh-consultant-detail',
            get_template_directory_uri() . '/assets/css/detail.css',
            ['fresh-consultant-main', 'fresh-consultant-listing'],
            fresh_consultant_asset_version('assets/css/detail.css')
        );
        
        wp_enqueue_script(
            'fresh-consultant-detail',
            get_template_directory_uri() . '/assets/js/detail.js',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/js/detail.js'),
            true
        );
    }
    
    $is_registration_page = is_page(['pendaftaran', 'pendaftaran-pelatihan']);
    $is_contact_or_about_page = is_page(['kontak', 'tentang-kami']);

    if ($is_registration_page || $is_contact_or_about_page) {
        wp_enqueue_style(
            'fresh-consultant-registration',
            get_template_directory_uri() . '/assets/css/registration.css',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/css/registration.css')
        );
    }

    if ($is_registration_page) {
        wp_enqueue_script(
            'fresh-consultant-registration',
            get_template_directory_uri() . '/assets/js/registration.js',
            ['fresh-consultant-main'],
            fresh_consultant_asset_version('assets/js/registration.js'),
            true
        );
    }
}
 
add_action('wp_enqueue_scripts', 'fresh_consultant_assets');

/**
 * Flush rewrite rules after theme activation so taxonomy archive URLs are available.
 */
function fresh_consultant_activate_theme() {
    flush_rewrite_rules();
}

add_action('after_switch_theme', 'fresh_consultant_activate_theme');
 
/**
 * Include theme modules.
 */
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/archive-filters.php';
require_once get_template_directory() . '/inc/contact-handler.php';
require_once get_template_directory() . '/inc/registration-handler.php';