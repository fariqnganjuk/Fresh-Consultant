<?php
/**
 * Theme footer template.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

$archive_url      = fresh_consultant_get_archive_url();
$registration_url = fresh_consultant_get_registration_url();
?>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div>
                <p class="site-footer__brand">Fresh Consultant</p>
                <p class="site-footer__desc">
                    <?php esc_html_e('Program pelatihan profesional untuk membantu HR/HC dan pengambil keputusan meninjau kebutuhan kompetensi tim.', 'fresh-consultant'); ?>
                </p>
            </div>

            <div>
                <h2 class="site-footer__title"><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h2>
                <?php
                if (has_nav_menu('footer')) {
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'site-footer__menu',
                        'depth'          => 1,
                    ]);
                } else {
                    ?>
                    <ul class="site-footer__menu">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                        <li><a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('Daftar Pelatihan', 'fresh-consultant'); ?></a></li>
                        <li><a href="<?php echo esc_url($registration_url); ?>"><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></a></li>
                    </ul>
                    <?php
                }
                ?>
            </div>

            <div>
                <h2 class="site-footer__title"><?php esc_html_e('Program Unggulan', 'fresh-consultant'); ?></h2>
                <ul class="site-footer__menu">
                    <li><a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('Semua Program Pelatihan', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(add_query_arg('urutan', 'terdekat', $archive_url)); ?>"><?php esc_html_e('Jadwal Terdekat', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($registration_url); ?>"><?php esc_html_e('Formulir Pendaftaran', 'fresh-consultant'); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <span>&copy; <?php echo esc_html(wp_date('Y')); ?> Fresh Consultant. <?php esc_html_e('All rights reserved.', 'fresh-consultant'); ?></span>
            <span><?php esc_html_e('Training & Certification Platform', 'fresh-consultant'); ?></span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
