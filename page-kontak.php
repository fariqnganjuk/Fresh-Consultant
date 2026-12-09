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
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="contact-content container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2><?php esc_html_e('Informasi Kontak', 'fresh-consultant'); ?></h2>
                <?php if (trim(get_the_content())) : ?>
                    <div class="contact-info__description">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="contact-form-container">
                <?php echo do_shortcode('[fc_contact_form]'); ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>