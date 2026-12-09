<?php
/**
 * Archive template for Custom Post Type: Pelatihan.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$archive_url = fresh_consultant_get_archive_url();
$filters     = fresh_consultant_get_active_archive_filters();
$sort_opts   = fresh_consultant_get_sort_options();

$filter_taxonomies = [
    'kategori' => [
        'taxonomy' => 'kategori_pelatihan',
        'label'    => __('Kategori', 'fresh-consultant'),
        'all_text' => __('Semua Kategori', 'fresh-consultant'),
    ],
    'metode' => [
        'taxonomy' => 'metode_pelatihan',
        'label'    => __('Metode Pelatihan', 'fresh-consultant'),
        'all_text' => __('Semua Metode', 'fresh-consultant'),
    ],
    'sertifikasi' => [
        'taxonomy' => 'sertifikasi_pelatihan',
        'label'    => __('Sertifikasi', 'fresh-consultant'),
        'all_text' => __('Semua Sertifikasi', 'fresh-consultant'),
    ],
    'lokasi' => [
        'taxonomy' => 'lokasi_pelatihan',
        'label'    => __('Lokasi', 'fresh-consultant'),
        'all_text' => __('Semua Lokasi', 'fresh-consultant'),
    ],
];

$has_active_filters = (
    $filters['keyword'] !== ''
    || $filters['kategori'] !== ''
    || $filters['metode'] !== ''
    || $filters['sertifikasi'] !== ''
    || $filters['lokasi'] !== ''
    || $filters['urutan'] !== 'terbaru'
);

global $wp_query;
$total_found = (int) $wp_query->found_posts;
?>

<main id="main-content" class="training-listing">
    <section class="training-hero">
        <div class="container">
            <span class="eyebrow">FRESH CONSULTANT</span>
            <h1><?php esc_html_e('Pelatihan yang relevan untuk kebutuhan tim Anda', 'fresh-consultant'); ?></h1>
            <p>
                <?php esc_html_e('Bandingkan topik, metode, jadwal, dan informasi program sebelum menentukan pilihan. Gunakan filter untuk mempersempit katalog.', 'fresh-consultant'); ?>
            </p>

            <form class="training-search" method="get" action="<?php echo esc_url($archive_url); ?>" role="search" aria-label="<?php esc_attr_e('Cari program pelatihan', 'fresh-consultant'); ?>">
                <label class="screen-reader-text" for="pelatihan-keyword-input">
                    <?php esc_html_e('Kata kunci pelatihan', 'fresh-consultant'); ?>
                </label>
                <input
                    id="pelatihan-keyword-input"
                    type="search"
                    name="keyword"
                    placeholder="<?php esc_attr_e('Cari judul atau topik pelatihan yang Anda inginkan...', 'fresh-consultant'); ?>"
                    value="<?php echo esc_attr($filters['keyword']); ?>"
                >
                <?php foreach (['kategori', 'metode', 'sertifikasi', 'lokasi'] as $keep_key) : ?>
                    <?php if ($filters[$keep_key] !== '') : ?>
                        <input type="hidden" name="<?php echo esc_attr($keep_key); ?>" value="<?php echo esc_attr($filters[$keep_key]); ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($filters['urutan'] !== 'terbaru') : ?>
                    <input type="hidden" name="urutan" value="<?php echo esc_attr($filters['urutan']); ?>">
                <?php endif; ?>
                <button type="submit"><?php esc_html_e('Cari Pelatihan', 'fresh-consultant'); ?></button>
            </form>
        </div>
    </section>

    <section class="training-content container">
        <div class="section-heading">
            <div>
                <span class="eyebrow"><?php esc_html_e('PROGRAM KAMI', 'fresh-consultant'); ?></span>
                <h2><?php esc_html_e('Daftar Pelatihan', 'fresh-consultant'); ?></h2>
                <p>
                    <?php
                    printf(
                        /* translators: %d: number of matching training programs */
                        esc_html__('Menampilkan %d program pelatihan sesuai kriteria Anda.', 'fresh-consultant'),
                        $total_found
                    );
                    ?>
                </p>
            </div>

            <button
                type="button"
                class="btn btn-outline filter-mobile-toggle"
                aria-expanded="false"
                aria-controls="training-filter-panel"
            >
                <?php esc_html_e('Filter & Urutkan', 'fresh-consultant'); ?>
            </button>
        </div>

        <form
            id="training-filter-panel"
            class="training-filter-bar"
            method="get"
            action="<?php echo esc_url($archive_url); ?>"
            aria-label="<?php esc_attr_e('Filter dan pengurutan pelatihan', 'fresh-consultant'); ?>"
        >
            <?php if ($filters['keyword'] !== '') : ?>
                <input type="hidden" name="keyword" value="<?php echo esc_attr($filters['keyword']); ?>">
            <?php endif; ?>

            <div class="training-filter-grid">
                <?php foreach ($filter_taxonomies as $param_name => $tax_config) :
                    $terms = get_terms([
                        'taxonomy'   => $tax_config['taxonomy'],
                        'hide_empty' => false,
                    ]);
                    $select_id = 'filter-' . $param_name;
                    ?>
                    <div class="filter-field">
                        <label for="<?php echo esc_attr($select_id); ?>">
                            <?php echo esc_html($tax_config['label']); ?>
                        </label>
                        <select id="<?php echo esc_attr($select_id); ?>" name="<?php echo esc_attr($param_name); ?>">
                            <option value=""><?php echo esc_html($tax_config['all_text']); ?></option>
                            <?php if (!is_wp_error($terms) && !empty($terms)) : ?>
                                <?php foreach ($terms as $term) : ?>
                                    <option
                                        value="<?php echo esc_attr($term->slug); ?>"
                                        <?php selected($filters[$param_name], $term->slug); ?>
                                    >
                                        <?php echo esc_html($term->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                <?php endforeach; ?>

                <div class="filter-field">
                    <label for="filter-urutan"><?php esc_html_e('Urutkan', 'fresh-consultant'); ?></label>
                    <select id="filter-urutan" name="urutan" data-auto-submit="true">
                        <?php foreach ($sort_opts as $sort_key => $sort_label) : ?>
                            <option value="<?php echo esc_attr($sort_key); ?>" <?php selected($filters['urutan'], $sort_key); ?>>
                                <?php echo esc_html($sort_label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="training-filter-actions">
                <button type="submit" class="btn btn-teal">
                    <?php esc_html_e('Terapkan Filter', 'fresh-consultant'); ?>
                </button>
                <?php if ($has_active_filters) : ?>
                    <a class="btn btn-outline" href="<?php echo esc_url($archive_url); ?>">
                        <?php esc_html_e('Reset Filter', 'fresh-consultant'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php
        $chips = [];
        $base_chip_args = [];
        foreach (['keyword', 'kategori', 'metode', 'sertifikasi', 'lokasi'] as $k) {
            if ($filters[$k] !== '') {
                $base_chip_args[$k] = $filters[$k];
            }
        }
        if ($filters['urutan'] !== 'terbaru') {
            $base_chip_args['urutan'] = $filters['urutan'];
        }

        if ($filters['keyword'] !== '') {
            $args_without = $base_chip_args;
            unset($args_without['keyword']);
            $chips[] = [
                'label' => __('Kata kunci: ', 'fresh-consultant') . $filters['keyword'],
                'url'   => add_query_arg($args_without, $archive_url),
            ];
        }

        foreach ($filter_taxonomies as $param_name => $tax_config) {
            if ($filters[$param_name] === '') {
                continue;
            }
            $active_term = get_term_by('slug', $filters[$param_name], $tax_config['taxonomy']);
            $term_label  = ($active_term && !is_wp_error($active_term)) ? $active_term->name : $filters[$param_name];
            $args_without = $base_chip_args;
            unset($args_without[$param_name]);
            $chips[] = [
                'label' => $tax_config['label'] . ': ' . $term_label,
                'url'   => add_query_arg($args_without, $archive_url),
            ];
        }

        if ($filters['urutan'] !== 'terbaru') {
            $args_without = $base_chip_args;
            unset($args_without['urutan']);
            $chips[] = [
                'label' => __('Urutan: ', 'fresh-consultant') . ($sort_opts[$filters['urutan']] ?? $filters['urutan']),
                'url'   => add_query_arg($args_without, $archive_url),
            ];
        }

        if (!empty($chips)) :
            ?>
            <div class="active-filters" aria-label="<?php esc_attr_e('Filter aktif', 'fresh-consultant'); ?>">
                <?php foreach ($chips as $chip) : ?>
                    <a class="filter-chip" href="<?php echo esc_url($chip['url']); ?>">
                        <span><?php echo esc_html($chip['label']); ?></span>
                        <span aria-hidden="true">&times;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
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
            if ($pagination) :
                ?>
                <div class="training-pagination">
                    <?php echo $pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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
</main>

<?php get_footer(); ?>
