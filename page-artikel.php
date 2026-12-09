<?php
/**
 * Template Name: Articles
 * Description: Page template for Articles section
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="articles-page">
    <section class="articles-hero">
        <div class="container">
            <span class="eyebrow"><?php esc_html_e('WAWASAN & PANDUAN', 'fresh-consultant'); ?></span>
            <h1><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php else : ?>
                <p><?php esc_html_e('Gagasan praktis untuk membantu HR/HC dan pengambil keputusan merencanakan pengembangan kompetensi tim.', 'fresh-consultant'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="articles-content container">
        <?php
        $raw_search = isset($_GET['search']) ? wp_unslash($_GET['search']) : '';
        $raw_category = isset($_GET['kategori']) ? wp_unslash($_GET['kategori']) : '';
        $search = is_string($raw_search) ? sanitize_text_field($raw_search) : '';
        $selected_category = is_string($raw_category) ? sanitize_title($raw_category) : '';
        $categories = get_categories([
            'taxonomy'   => 'category',
            'hide_empty' => true,
        ]);
        ?>

        <form class="articles-filter" method="get" action="<?php echo esc_url(get_permalink()); ?>" role="search">
            <div class="filter-group articles-filter__search">
                <label for="artikel-search"><?php esc_html_e('Cari artikel', 'fresh-consultant'); ?></label>
                <input
                    id="artikel-search"
                    type="search"
                    name="search"
                    value="<?php echo esc_attr($search); ?>"
                    placeholder="<?php esc_attr_e('Masukkan topik atau kata kunci', 'fresh-consultant'); ?>"
                >
            </div>
            <div class="filter-group articles-filter__category">
                <label for="artikel-kategori">
                    <?php esc_html_e('Kategori', 'fresh-consultant'); ?>
                </label>
                <select id="artikel-kategori" name="kategori">
                    <option value=""><?php esc_html_e('Semua Kategori', 'fresh-consultant'); ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected($selected_category, $cat->slug); ?>>
                            <?php echo esc_html($cat->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary articles-filter__submit" type="submit">
                <?php esc_html_e('Terapkan', 'fresh-consultant'); ?>
            </button>
            <?php if ($search !== '' || $selected_category !== '') : ?>
                <a class="articles-filter__reset" href="<?php echo esc_url(get_permalink()); ?>">
                    <?php esc_html_e('Hapus filter', 'fresh-consultant'); ?>
                </a>
            <?php endif; ?>
        </form>

        <?php
        $paged = max(1, absint(get_query_var('paged')));
        $args = [
            'post_type'      => 'post',
            'posts_per_page' => 10,
            'paged'          => $paged,
            's'              => $search,
        ];

        if ($selected_category !== '') {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => $selected_category,
                ],
            ];
        }
        $query = new WP_Query($args);
        ?>

        <?php if ($query->have_posts()): ?>
        <div class="articles-grid">
            <?php while ($query->have_posts()): $query->the_post(); ?>
            <article class="article-card">
                <?php if (has_post_thumbnail()): ?>
                    <a class="article-card__media" href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium', ['class' => 'article-card__img']); ?>
                    </a>
                <?php endif; ?>
                <div class="article-card__content">
                    <div class="article-card__meta">
                        <span class="article-card__category"><?php the_category(', '); ?></span>
                        <span class="article-card__date"><?php echo esc_html(get_the_date()); ?></span>
                    </div>
                    <h3 class="article-card__title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="article-card__excerpt"><?php the_excerpt(); ?></div>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
            <p class="articles-empty-state"><?php esc_html_e('Belum ada artikel yang cocok dengan pilihan Anda. Coba kata kunci atau kategori lain.', 'fresh-consultant'); ?></p>
        <?php endif; ?>

        <?php if ($query->max_num_pages > 1) : ?>
            <nav class="articles-pagination" aria-label="<?php esc_attr_e('Navigasi artikel', 'fresh-consultant'); ?>">
                <?php
                echo wp_kses_post(paginate_links([
                    'total'     => $query->max_num_pages,
                    'current'   => $paged,
                    'add_args'  => array_filter([
                        'search'  => $search,
                        'kategori' => $selected_category,
                    ]),
                    'prev_text' => __('Sebelumnya', 'fresh-consultant'),
                    'next_text' => __('Berikutnya', 'fresh-consultant'),
                ]));
                ?>
            </nav>
        <?php endif; ?>
        
        <?php wp_reset_postdata(); ?>
    </section>
</main>

<?php get_footer(); ?>