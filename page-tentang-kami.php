<?php
/**
 * Template Name: About Us
 * Description: Page template for About Us section
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="about-us-page">
    <section class="about-us-hero">
        <div class="container">
            <h1><?php the_title(); ?></h1>
        </div>
    </section>

    <section class="about-us-content container">
        <?php if (trim(get_the_content())) : ?>
            <div class="about-us-copy">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/kontak/')); ?>">
            Hubungi Kami Sekarang
        </a>
        <div class="contact-form-container">
            <?php echo do_shortcode('[fc_contact_form]'); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>