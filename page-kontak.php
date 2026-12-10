<?php
/**
 * Template Name: Contact
 * Description: Page template for Contact section
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="contact-page">
    <section class="contact-hero">
        <div class="container contact-hero__inner">
            <nav class="contact-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'fresh-consultant'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <h2><?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?></h2>
                    <?php if (trim(get_the_content())) : ?>
                        <div class="contact-info__description">
                            <?php the_content(); ?>
                        </div>
                    <?php else : ?>
                        <p><?php esc_html_e('Sampaikan pertanyaan tentang program pelatihan melalui formulir di samping. Tim kami akan menindaklanjuti pesan Anda.', 'fresh-consultant'); ?></p>
                    <?php endif; ?>

                    <div class="contact-tips">
                        <h3><?php esc_html_e('Tips agar kami cepat merespons', 'fresh-consultant'); ?></h3>
                        <ul>
                            <li><?php esc_html_e('Sebutkan bidang kerja dan kompetensi yang ingin diperkuat.', 'fresh-consultant'); ?></li>
                            <li><?php esc_html_e('Cantumkan perkiraan jumlah peserta.', 'fresh-consultant'); ?></li>
                            <li><?php esc_html_e('Tuliskan lokasi dan waktu yang direncanakan.', 'fresh-consultant'); ?></li>
                            <li><?php esc_html_e('Sebutkan program yang ditanyakan bila sudah ada di katalog.', 'fresh-consultant'); ?></li>
                        </ul>
                    </div>
                </div>

                <div class="contact-form-container">
                    <h2><?php esc_html_e('Kirim pesan', 'fresh-consultant'); ?></h2>
                    <p class="contact-form__subtitle"><?php esc_html_e('Isi formulir berikut, kami akan membalas melalui email atau nomor yang Anda cantumkan.', 'fresh-consultant'); ?></p>
                    <?php echo do_shortcode('[fc_contact_form]'); ?>
                    <p class="contact-form__privacy"><?php esc_html_e('Data yang Anda kirim hanya digunakan untuk menindaklanjuti pesan ini dan tidak dibagikan ke pihak lain.', 'fresh-consultant'); ?></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>