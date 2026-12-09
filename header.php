<?php
/**
 * Theme header template with dynamic menu support.
 * 
 * @package FreshConsultant
 */
 
if (!defined('ABSPATH')) {
    exit;
}
 
$archive_url = fresh_consultant_get_archive_url();
$registration_url = fresh_consultant_get_registration_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
 
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
 
<a class="skip-link" href="#main-content">
    <?php esc_html_e('Langsung ke konten utama', 'fresh-consultant'); ?>
</a>
 
<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php
                $custom_logo_id = get_theme_mod('custom_logo');
                echo wp_get_attachment_image($custom_logo_id, 'full', false, ['class' => 'site-brand__logo', 'alt' => get_bloginfo('name')]);
                ?>
            <?php else : ?>
                <span class="site-brand__badge" aria-hidden="true">FC</span>
                <span>Fresh Consultant</span>
            <?php endif; ?>
        </a>
 
        <button
            type="button"
            class="site-nav-toggle"
            aria-expanded="false"
            aria-controls="primary-navigation"
            aria-label="<?php esc_attr_e('Buka menu navigasi', 'fresh-consultant'); ?>"
        >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
 
        <nav id="primary-navigation" class="site-nav" aria-label="<?php esc_attr_e('Navigasi Utama', 'fresh-consultant'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-nav__list',
                    'depth'          => 2,
                ]);
            } else {
                ?>
                <ul class="site-nav__list">
                    <li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a>
                    </li>
                    <li class="<?php echo is_page('tentang-kami') ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url(home_url('/tentang-kami/')); ?>"><?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?></a>
                    </li>
                    <li class="<?php echo (is_post_type_archive('pelatihan') || is_singular('pelatihan')) ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('Semua Pelatihan', 'fresh-consultant'); ?></a></li>
                            <li><a href="<?php echo esc_url(add_query_arg(['sertifikasi' => 'sertifikasi'], $archive_url)); ?>"><?php esc_html_e('Pelatihan Sertifikasi', 'fresh-consultant'); ?></a></li>
                            <li><a href="<?php echo esc_url(add_query_arg(['sertifikasi' => 'non-sertifikasi'], $archive_url)); ?>"><?php esc_html_e('Pelatihan Non-Sertifikasi', 'fresh-consultant'); ?></a></li>
                        </ul>
                    </li>
                    <li class="<?php echo is_page('artikel') ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url(home_url('/artikel/')); ?>"><?php esc_html_e('Artikel', 'fresh-consultant'); ?></a>
                    </li>
                    <li class="<?php echo is_page('aktivitas') ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url(home_url('/aktivitas/')); ?>"><?php esc_html_e('Aktivitas', 'fresh-consultant'); ?></a>
                    </li>
                    <li class="<?php echo is_page('kontak') ? 'current-menu-item' : ''; ?>">
                        <a href="<?php echo esc_url(home_url('/kontak/')); ?>"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></a>
                    </li>
                </ul>
                <?php
            }
            ?>
            
            <div class="site-nav__cta">
                <a class="btn btn-primary" href="<?php echo esc_url($registration_url); ?>">
                    <?php esc_html_e('Daftar Pelatihan', 'fresh-consultant'); ?>
                </a>
                <a class="btn btn-outline" href="<?php echo esc_url(home_url('/kontak/')); ?>">
                    <?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?>
                </a>
            </div>
        </nav>
    </div>
</header>