<?php
/**
 * Template Name: Pelatihan Page
 * Description: Page template for Pelatihan section
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="pelatihan-page">
    <section class="hero-section">
        <div class="container">
            <h1><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></h1>
            <p><?php esc_html_e('Temukan pelatihan terbaik untuk meningkatkan kompetensi dan daya saing perusahaan Anda.', 'fresh-consultant'); ?></p>
        </div>
    </section>

    <?php
    $archive_url = fresh_consultant_get_archive_url();
    ?>

    <section class="content-container container">
        <div class="training-search">
            <form class="search-form" method="get" action="<?php echo esc_url($archive_url); ?>" role="search">
                <label for="pelatihan-keyword" class="screen-reader-text">
                    <?php esc_html_e('Kata kunci pelatihan', 'fresh-consultant'); ?>
                </label>
                <input type="search" id="pelatihan-keyword" name="keyword" placeholder="<?php esc_attr_e('Cari judul atau topik pelatihan', 'fresh-consultant'); ?>">
                <button type="submit" class="btn btn-teal"><?php esc_html_e('Cari Pelatihan', 'fresh-consultant'); ?></button>
            </form>
        </div>

        <?php
        $archive_url = fresh_consultant_get_archive_url();
        ?>
        
        <section class="training-listing">
            <div class="section-heading">
                <span class="eyebrow">PROGRAM KAMI</span>
                <h2>Daftar Pelatihan</h2>
            </div>
            
            <div class="training-grid">
                <?php
                $archive_url = fresh_consultant_get_archive_url();
                $filters = fresh_consultant_get_active_archive_filters();
                ?>
                
                <form id="training-filter" class="training-filter" method="get" action="<?php echo esc_url($archive_url); ?>" aria-label="<?php esc_html_e('Filter dan pengurutan pelatihan', 'fresh-consultant'); ?>">
                    <div class="filter-grid">
                        <div class="filter-field">
                            <label for="filter-kategori"><?php esc_html_e('Kategori', 'fresh-consultant'); ?></label>
                            <select id="filter-kategori" name="kategori">
                                <option value=""><?php esc_html_e('Semua Kategori', 'fresh-consultant'); ?></option>
                                <?php
                                $kategori_terms = get_terms([
                                    'taxonomy' => 'kategori_pelatihan',
                                    'hide_empty' => false,
                                ]);
                                foreach ($kategori_terms as $term) {
                                    if (!is_wp_error($term)) {
                                        ?>
                                        <option value="<?php echo esc_attr($term->slug); ?>" 
                                            <?php selected($filters['kategori'], $term->slug); ?>
                                        >
                                            <?php echo esc_html($term->name); ?>
                                        </option>
                                    <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="filter-field">
                            <label for="filter-metode"><?php esc_html_e('Metode', 'fresh-consultant'); ?></label>
                            <select id="filter-metode" name="metode">
                                <option value=""><?php esc_html_e('Semua Metode', 'fresh-consultant'); ?></option>
                                <?php
                                $metode_terms = get_terms([
                                    'taxonomy' => 'metode_pelatihan',
                                    'hide_empty' => false,
                                ]);
                                foreach ($metode_terms as $term) {
                                    if (!is_wp_error($term)) {
                                        ?>
                                        <option value="<?php echo esc_attr($term->slug); ?>" 
                                            <?php selected($filters['metode'], $term->slug); ?>
                                        >
                                            <?php echo esc_html($term->name); ?>
                                        </option>
                                    <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="filter-field">
                            <label for="filter-sertifikasi"><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></label>
                            <select id="filter-sertifikasi" name="sertifikasi">
                                <option value=""><?php esc_html_e('Semua Sertifikasi', 'fresh-consultant'); ?></option>
                                <?php
                                $sertifikasi_terms = get_terms([
                                    'taxonomy' => 'sertifikasi_pelatihan',
                                    'hide_empty' => false,
                                ]);
                                foreach ($sertifikasi_terms as $term) {
                                    if (!is_wp_error($term)) {
                                        ?>
                                        <option value="<?php echo esc_attr($term->slug); ?>" 
                                            <?php selected($filters['sertifikasi'], $term->slug); ?>
                                        >
                                            <?php echo esc_html($term->name); ?>
                                        </option>
                                    <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="filter-field">
                            <label for="filter-lokasi"><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></label>
                            <select id="filter-lokasi" name="lokasi">
                                <option value=""><?php esc_html_e('Semua Lokasi', 'fresh-consultant'); ?></option>
                                <?php
                                $lokasi_terms = get_terms([
                                    'taxonomy' => 'lokasi_pelatihan',
                                    'hide_empty' => false,
                                ]);
                                foreach ($lokasi_terms as $term) {
                                    if (!is_wp_error($term)) {
                                        ?>
                                        <option value="<?php echo esc_attr($term->slug); ?>" 
                                            <?php selected($filters['lokasi'], $term->slug); ?>
                                        >
                                            <?php echo esc_html($term->name); ?>
                                        </option>
                                    <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-teal"><?php esc_html_e('Terapkan Filter', 'fresh-consultant'); ?></button>
                        <?php if (!empty($filters['keyword']) || !empty($filters['kategori']) || !empty($filters['metode']) || !empty($filters['sertifikasi']) || !empty($filters['lokasi'])): ?>
                            <a class="btn btn-outline" href="<?php echo esc_url($archive_url); ?>">
                                <?php esc_html_e('Reset Filter', 'fresh-consultant'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <?php
            $total_found = (int) $wp_query->found_posts;
            if (have_posts()) : ?>
                <div class="training-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/card', 'pelatihan'); ?>
                    <?php endwhile; ?>
                </div>
                
                <?php
                $pagination = get_the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => __('&larr; Sebelumnya', 'fresh-consultant'),
                    'next_text' => __('Selanjutnya &rarr;', 'fresh-consultant'),
                ]);
                if ($pagination) : ?>
                    <div class="training-pagination">
                        <?php echo $pagination; ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div class="training-empty-state">
                    <h3><?php esc_html_e('Program pelatihan tidak ditemukan', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Coba ubah kata kunci pencarian atau reset filter untuk melihat program pelatihan lainnya.', 'fresh-consultant'); ?></p>
                    <a class="btn btn-teal" href="<?php echo esc_url($archive_url); ?>">
                        <?php esc_html_e('Tampilkan Semua Pelatihan', 'fresh-consultant'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </section>
    </section>
</main>

<?php get_footer(); ?>