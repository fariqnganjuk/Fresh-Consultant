<?php
/**
 * The main template file
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('content-entry'); ?>>
                    <header class="content-entry__header">
                        <h1 class="content-entry__title">
                            <?php if (is_singular()) : ?>
                                <?php the_title(); ?>
                            <?php else : ?>
                                <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
                            <?php endif; ?>
                        </h1>
                        <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                            <?php echo esc_html(get_the_date()); ?>
                        </time>
                    </header>

                    <?php if (is_singular()) : ?>
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', ['class' => 'content-entry__image']); ?>
                        <?php endif; ?>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    <?php else : ?>
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>

            <?php if (!is_singular()) : ?>
                <?php the_posts_pagination(); ?>
            <?php endif; ?>
        <?php else : ?>
            <p><?php esc_html_e('Konten tidak ditemukan.', 'fresh-consultant'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();