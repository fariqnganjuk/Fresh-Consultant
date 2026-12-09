<?php
/**
 * Reusable Pelatihan card template part.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

$post_id      = get_the_ID();
$meta         = fresh_consultant_get_pelatihan_meta($post_id);
$register_url = fresh_consultant_get_registration_url($post_id);
$excerpt      = get_the_excerpt();

if (empty($excerpt)) {
    $excerpt = wp_trim_words(wp_strip_all_tags(get_the_content()), 20);
}
?>
<article id="post-<?php echo esc_attr((string) $post_id); ?>" <?php post_class('training-card'); ?>>
    <a class="training-card-image" href="<?php the_permalink(); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium_large', ['loading' => 'lazy']); ?>
        <?php else : ?>
            <div class="training-placeholder">
                <span>FRESH CONSULTANT</span>
            </div>
        <?php endif; ?>

        <?php if (!empty($meta['sertifikasi'])) : ?>
            <span class="training-badge-cert">
                <?php echo esc_html($meta['sertifikasi'][0]); ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="training-card-body">
        <div class="training-card-tags">
            <?php if (!empty($meta['kategori'])) : ?>
                <span class="training-label"><?php echo esc_html(implode(' • ', $meta['kategori'])); ?></span>
            <?php else : ?>
                <span class="training-label"><?php esc_html_e('PROGRAM PELATIHAN', 'fresh-consultant'); ?></span>
            <?php endif; ?>
        </div>

        <h3>
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <ul class="training-card-meta">
            <li>
                <strong><?php esc_html_e('Jadwal:', 'fresh-consultant'); ?></strong>
                <span><?php echo esc_html($meta['tanggal_label']); ?></span>
            </li>
            <?php if (!empty($meta['metode'])) : ?>
                <li>
                    <strong><?php esc_html_e('Metode:', 'fresh-consultant'); ?></strong>
                    <span><?php echo esc_html(implode(', ', $meta['metode'])); ?></span>
                </li>
            <?php endif; ?>
            <?php if (!empty($meta['lokasi'])) : ?>
                <li>
                    <strong><?php esc_html_e('Lokasi:', 'fresh-consultant'); ?></strong>
                    <span><?php echo esc_html(implode(', ', $meta['lokasi'])); ?></span>
                </li>
            <?php endif; ?>
        </ul>

        <p class="training-card-excerpt">
            <?php echo esc_html(wp_trim_words(wp_strip_all_tags($excerpt), 18)); ?>
        </p>

        <div class="training-card-footer">
            <div class="training-card-price">
                <?php if (fresh_consultant_is_demo_pelatihan($post_id)) : ?>
                    <span class="price-caption"><?php esc_html_e('Status', 'fresh-consultant'); ?></span>
                    <strong class="price-value"><?php esc_html_e('DEMO lokal - tanpa harga', 'fresh-consultant'); ?></strong>
                <?php else : ?>
                    <span class="price-caption"><?php esc_html_e('Investasi', 'fresh-consultant'); ?></span>
                    <strong class="price-value"><?php echo esc_html($meta['harga_label']); ?></strong>
                <?php endif; ?>
            </div>

            <div class="training-card-actions">
                <a class="training-link" href="<?php the_permalink(); ?>">
                    <?php esc_html_e('Lihat Detail', 'fresh-consultant'); ?> <span aria-hidden="true">&rarr;</span>
                </a>
                <?php if (fresh_consultant_is_demo_pelatihan($post_id)) : ?>
                    <span class="training-demo-note"><?php esc_html_e('DEMO LOKAL · Pendaftaran nonaktif', 'fresh-consultant'); ?></span>
                <?php else : ?>
                    <a class="btn btn-primary btn-sm" href="<?php echo esc_url($register_url); ?>">
                        <?php esc_html_e('Daftar', 'fresh-consultant'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>
