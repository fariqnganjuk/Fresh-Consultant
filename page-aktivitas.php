<?php
/**
 * Template Name: Activity
 * Description: Page template for Activity section
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="activity-page">
    <section class="activity-hero">
        <div class="container">
            <span class="eyebrow"><?php esc_html_e('CATATAN KEGIATAN', 'fresh-consultant'); ?></span>
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php else : ?>
                <p><?php esc_html_e('Dokumentasi kegiatan dan pembaruan program Fresh Consultant.', 'fresh-consultant'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="activity-content container">
        <?php
        $activities = get_posts([
            'post_type'      => 'aktivitas',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        ?>

        <?php if (!empty($activities)): ?>
        <div class="activity-grid">
            <?php foreach ($activities as $activity): ?>
            <article class="activity-card">
                <?php if (has_post_thumbnail($activity->ID)): ?>
                    <?php echo get_the_post_thumbnail($activity->ID, 'large', ['class' => 'activity-card__img']); ?>
                <?php endif; ?>
                <div class="activity-card__content">
                    <span class="activity-card__date"><?php echo esc_html(get_the_date('', $activity)); ?></span>
                    <h3><a href="<?php echo esc_url(get_permalink($activity->ID)); ?>"><?php echo esc_html($activity->post_title); ?></a></h3>
                    <?php if (!empty($activity->post_excerpt)): ?>
                        <p class="activity-card__excerpt"><?php echo esc_html($activity->post_excerpt); ?></p>
                    <?php endif; ?>
                    <a class="btn btn-outline" href="<?php echo esc_url(get_permalink($activity->ID)); ?>">
                        <?php esc_html_e('Selengkapnya', 'fresh-consultant'); ?>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p><?php esc_html_e('Belum ada aktivitas yang dicatat.', 'fresh-consultant'); ?></p>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>