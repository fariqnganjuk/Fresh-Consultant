<?php
/**
 * Template Name: Homepage
 * Description: Homepage template for Fresh Consultant
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$archive_url = fresh_consultant_get_archive_url();
?>

<main id="main-content" class="homepage">
    <?php while (have_posts()) : the_post(); ?>
        <div class="homepage-editorial">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>

    <?php
    $featured_query = new WP_Query([
        'post_type'      => 'pelatihan',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
        'meta_query'     => [
            [
                'key'     => '_fc_demo_pelatihan',
                'compare' => 'NOT EXISTS',
            ],
        ],
    ]);
    ?>

    <?php if ($featured_query->have_posts()) : ?>
    <section class="featured-training container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">PROGRAM PILIHAN</span>
                <h2>Program yang tersedia</h2>
            </div>
            <a class="btn btn-outline" href="<?php echo esc_url($archive_url); ?>">
                Jelajahi katalog
            </a>
        </div>
        <div class="training-grid">
            <?php while ($featured_query->have_posts()) : $featured_query->the_post(); ?>
                <?php get_template_part('template-parts/card', 'pelatihan'); ?>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>

    <?php
    $articles_query = new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    ]);
    ?>

    <?php if ($articles_query->have_posts()) : ?>
    <section class="latest-articles container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">WAWASAN</span>
                <h2>Catatan untuk pengembangan tim</h2>
            </div>
            <a class="btn btn-outline" href="<?php echo esc_url(home_url('/artikel/')); ?>">
                Semua Artikel
            </a>
        </div>
        <div class="articles-grid">
            <?php while ($articles_query->have_posts()) : $articles_query->the_post(); ?>
            <article class="article-card">
                <?php if (has_post_thumbnail()): ?>
                    <a class="article-card__media" href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium', ['class' => 'article-card__img']); ?>
                    </a>
                <?php endif; ?>
                <div class="article-card__content">
                    <span class="article-card__date"><?php echo esc_html(get_the_date()); ?></span>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p class="article-card__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
</main>

<?php get_footer(); ?>