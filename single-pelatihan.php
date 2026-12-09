<?php
/**
 * Single template for Custom Post Type: Pelatihan.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $post_id          = get_the_ID();
    $meta             = fresh_consultant_get_pelatihan_meta($post_id);
    $archive_url      = fresh_consultant_get_archive_url();
    $registration_url = fresh_consultant_get_registration_url($post_id);
    $is_demo          = fresh_consultant_is_demo_pelatihan($post_id);

    $modul_items       = fresh_consultant_get_lines_array($meta['modul']);
    $persyaratan_items = fresh_consultant_get_lines_array($meta['persyaratan']);
    $fasilitas_items   = fresh_consultant_get_lines_array($meta['fasilitas']);
    $jadwal_items      = fresh_consultant_get_lines_array($meta['jadwal_detail']);

    $flash    = fresh_consultant_get_registration_flash('sidebar');
    $old      = ($flash && isset($flash['old']) && is_array($flash['old'])) ? $flash['old'] : [];
    $errors   = ($flash && isset($flash['errors']) && is_array($flash['errors'])) ? $flash['errors'] : [];
    $is_saved = ($flash && ($flash['status'] ?? '') === 'success');
    $summary  = ($is_saved && isset($flash['summary']) && is_array($flash['summary'])) ? $flash['summary'] : [];

    // Collect metode options from this training's terms or fallback to all metode_pelatihan terms.
    $metode_options = $meta['metode'];
    if (empty($metode_options)) {
        $all_metode_terms = get_terms([
            'taxonomy'   => 'metode_pelatihan',
            'hide_empty' => false,
        ]);
        if (!is_wp_error($all_metode_terms) && !empty($all_metode_terms)) {
            $metode_options = wp_list_pluck($all_metode_terms, 'name');
        }
    }

    // Build related recommendations (same category first, then latest other trainings).
    $related_ids  = [];
    $cat_terms    = get_the_terms($post_id, 'kategori_pelatihan');
    $cat_term_ids = (!empty($cat_terms) && !is_wp_error($cat_terms)) ? wp_list_pluck($cat_terms, 'term_id') : [];

    if (!empty($cat_term_ids)) {
        $same_cat_query = new WP_Query([
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => [$post_id],
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => '_fc_demo_pelatihan',
                    'compare' => 'NOT EXISTS',
                ],
            ],
            'tax_query'      => [
                [
                    'taxonomy' => 'kategori_pelatihan',
                    'field'    => 'term_id',
                    'terms'    => $cat_term_ids,
                ],
            ],
        ]);
        $related_ids = $same_cat_query->posts;
    }

    if (count($related_ids) < 3) {
        $fill_query = new WP_Query([
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 3 - count($related_ids),
            'post__not_in'   => array_merge([$post_id], $related_ids),
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'     => '_fc_demo_pelatihan',
                    'compare' => 'NOT EXISTS',
                ],
            ],
        ]);
        $related_ids = array_merge($related_ids, $fill_query->posts);
    }

    $recommended_query = !empty($related_ids)
        ? new WP_Query([
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'post__in'       => $related_ids,
            'orderby'        => 'post__in',
            'posts_per_page' => 3,
        ])
        : null;
    ?>

<main id="main-content" class="training-detail">
    <section class="detail-hero">
        <div class="container">
            <nav class="detail-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'fresh-consultant'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></a>
                <span aria-hidden="true">/</span>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>

            <div class="detail-hero__grid">
                <div class="detail-hero__content">
                    <div class="detail-badges">
                        <?php if (!empty($meta['kategori'])) : ?>
                            <?php foreach ($meta['kategori'] as $cat_name) : ?>
                                <span class="detail-badge detail-badge--soft"><?php echo esc_html($cat_name); ?></span>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <span class="detail-badge detail-badge--soft"><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></span>
                        <?php endif; ?>

                        <?php if (!empty($meta['sertifikasi'])) : ?>
                            <?php foreach ($meta['sertifikasi'] as $cert_name) : ?>
                                <span class="detail-badge detail-badge--gold"><?php echo esc_html($cert_name); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <h1><?php the_title(); ?></h1>

                    <?php if (has_excerpt()) : ?>
                        <p class="detail-hero__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>

                    <dl class="detail-highlights">
                        <div class="detail-highlight-item">
                            <dt><?php esc_html_e('Tanggal Pelaksanaan', 'fresh-consultant'); ?></dt>
                            <dd><?php echo esc_html($meta['tanggal_label']); ?></dd>
                        </div>
                        <div class="detail-highlight-item">
                            <dt><?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?></dt>
                            <dd><?php echo esc_html(!empty($meta['metode']) ? implode(', ', $meta['metode']) : ($is_demo ? __('Tidak tersedia untuk demo ini', 'fresh-consultant') : __('Sesuai Kebutuhan', 'fresh-consultant'))); ?></dd>
                        </div>
                        <div class="detail-highlight-item">
                            <dt><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></dt>
                            <dd>
                                <?php
                                $loc_parts = [];
                                if (!empty($meta['lokasi'])) {
                                    $loc_parts[] = implode(', ', $meta['lokasi']);
                                }
                                if (!empty($meta['lokasi_detail'])) {
                                    $loc_parts[] = $meta['lokasi_detail'];
                                }
                                echo esc_html(!empty($loc_parts) ? implode(' — ', $loc_parts) : ($is_demo ? __('Tidak tersedia untuk demo ini', 'fresh-consultant') : __('Tersedia Nasional & Online', 'fresh-consultant')));
                                ?>
                            </dd>
                        </div>
                        <?php if (!empty($meta['durasi'])) : ?>
                            <div class="detail-highlight-item">
                                <dt><?php esc_html_e('Durasi', 'fresh-consultant'); ?></dt>
                                <dd><?php echo esc_html($meta['durasi']); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>

                    <?php if ($is_demo) : ?>
                        <p class="detail-demo-notice"><?php esc_html_e('DEMO LOKAL: program ini hanya untuk menguji filter dan tidak menerima pendaftaran.', 'fresh-consultant'); ?></p>
                    <?php else : ?>
                        <div class="detail-hero__actions">
                            <a class="btn btn-primary" href="<?php echo esc_url($registration_url); ?>">
                                <?php esc_html_e('Daftar Pelatihan Ini', 'fresh-consultant'); ?>
                            </a>
                            <a class="btn btn-outline-light" href="#sidebar-pendaftaran">
                                <?php esc_html_e('Daftar Cepat di Sidebar', 'fresh-consultant'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-hero__media">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['class' => 'detail-hero__img']); ?>
                    <?php else : ?>
                        <div class="detail-hero__placeholder">
                            <span>FRESH CONSULTANT</span>
                            <strong><?php the_title(); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="detail-body container">
        <div class="detail-layout">
            <div class="detail-main">
                <div class="detail-tabs-card">
                    <div class="detail-tablist" role="tablist" aria-label="<?php esc_attr_e('Informasi Pelatihan', 'fresh-consultant'); ?>">
                        <button type="button" class="detail-tab is-active" role="tab" id="tab-btn-deskripsi" aria-selected="true" aria-controls="tab-panel-deskripsi">
                            <?php esc_html_e('Deskripsi', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="detail-tab" role="tab" id="tab-btn-modul" aria-selected="false" aria-controls="tab-panel-modul" tabindex="-1">
                            <?php esc_html_e('Modul', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="detail-tab" role="tab" id="tab-btn-persyaratan" aria-selected="false" aria-controls="tab-panel-persyaratan" tabindex="-1">
                            <?php esc_html_e('Persyaratan', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="detail-tab" role="tab" id="tab-btn-fasilitas" aria-selected="false" aria-controls="tab-panel-fasilitas" tabindex="-1">
                            <?php esc_html_e('Fasilitas', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="detail-tab" role="tab" id="tab-btn-metode" aria-selected="false" aria-controls="tab-panel-metode" tabindex="-1">
                            <?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="detail-tab" role="tab" id="tab-btn-jadwal" aria-selected="false" aria-controls="tab-panel-jadwal" tabindex="-1">
                            <?php esc_html_e('Jadwal', 'fresh-consultant'); ?>
                        </button>
                    </div>

                    <div id="tab-panel-deskripsi" class="detail-tabpanel is-active" role="tabpanel" aria-labelledby="tab-btn-deskripsi">
                        <h2><?php esc_html_e('Deskripsi Program', 'fresh-consultant'); ?></h2>
                        <div class="detail-prose">
                            <?php
                            $content = get_the_content();
                            if (trim($content) !== '') {
                                the_content();
                            } else {
                                echo '<p>' . esc_html__('Deskripsi lengkap program pelatihan belum ditambahkan.', 'fresh-consultant') . '</p>';
                            }
                            ?>
                        </div>
                    </div>

                    <div id="tab-panel-modul" class="detail-tabpanel" role="tabpanel" aria-labelledby="tab-btn-modul" hidden>
                        <h2><?php esc_html_e('Modul & Materi Pelatihan', 'fresh-consultant'); ?></h2>
                        <?php if (!empty($modul_items)) : ?>
                            <ol class="detail-ordered-list">
                                <?php foreach ($modul_items as $modul_line) : ?>
                                    <li><?php echo esc_html($modul_line); ?></li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else : ?>
                            <p class="detail-empty-note"><?php esc_html_e('Rincian modul materi belum ditambahkan pada program ini.', 'fresh-consultant'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div id="tab-panel-persyaratan" class="detail-tabpanel" role="tabpanel" aria-labelledby="tab-btn-persyaratan" hidden>
                        <h2><?php esc_html_e('Persyaratan Peserta', 'fresh-consultant'); ?></h2>
                        <?php if (!empty($persyaratan_items)) : ?>
                            <ul class="detail-check-list">
                                <?php foreach ($persyaratan_items as $req_line) : ?>
                                    <li><?php echo esc_html($req_line); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="detail-empty-note"><?php esc_html_e('Tidak ada persyaratan khusus yang tercatat untuk pelatihan ini.', 'fresh-consultant'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div id="tab-panel-fasilitas" class="detail-tabpanel" role="tabpanel" aria-labelledby="tab-btn-fasilitas" hidden>
                        <h2><?php esc_html_e('Fasilitas yang Diperoleh', 'fresh-consultant'); ?></h2>
                        <?php if (!empty($fasilitas_items)) : ?>
                            <ul class="detail-check-list">
                                <?php foreach ($fasilitas_items as $facility_line) : ?>
                                    <li><?php echo esc_html($facility_line); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="detail-empty-note"><?php esc_html_e('Informasi fasilitas peserta belum ditambahkan pada program ini.', 'fresh-consultant'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div id="tab-panel-metode" class="detail-tabpanel" role="tabpanel" aria-labelledby="tab-btn-metode" hidden>
                        <h2><?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?></h2>
                        <?php if (!empty($meta['metode'])) : ?>
                            <div class="detail-inline-tags">
                                <?php foreach ($meta['metode'] as $metode_name) : ?>
                                    <span class="detail-pill"><?php echo esc_html($metode_name); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($meta['metode_detail'])) : ?>
                            <div class="detail-prose">
                                <?php echo wpautop(esc_html($meta['metode_detail'])); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </div>
                        <?php elseif (empty($meta['metode'])) : ?>
                            <p class="detail-empty-note"><?php esc_html_e('Detail metode pelaksanaan belum ditambahkan pada program ini.', 'fresh-consultant'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div id="tab-panel-jadwal" class="detail-tabpanel" role="tabpanel" aria-labelledby="tab-btn-jadwal" hidden>
                        <h2><?php esc_html_e('Jadwal Pelaksanaan', 'fresh-consultant'); ?></h2>
                        <dl class="detail-schedule-summary">
                            <div>
                                <dt><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></dt>
                                <dd><?php echo esc_html($meta['tanggal_label']); ?></dd>
                            </div>
                            <?php if (!empty($meta['jadwal_teks'])) : ?>
                                <div>
                                    <dt><?php esc_html_e('Waktu / Sesi', 'fresh-consultant'); ?></dt>
                                    <dd><?php echo esc_html($meta['jadwal_teks']); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($meta['durasi'])) : ?>
                                <div>
                                    <dt><?php esc_html_e('Durasi', 'fresh-consultant'); ?></dt>
                                    <dd><?php echo esc_html($meta['durasi']); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if ($meta['kuota'] > 0) : ?>
                                <div>
                                    <dt><?php esc_html_e('Kuota Kelas', 'fresh-consultant'); ?></dt>
                                    <dd><?php echo esc_html(sprintf(__('%d Peserta', 'fresh-consultant'), $meta['kuota'])); ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>

                        <?php if (!empty($jadwal_items)) : ?>
                            <h3><?php esc_html_e('Agenda Sesi', 'fresh-consultant'); ?></h3>
                            <ul class="detail-check-list">
                                <?php foreach ($jadwal_items as $agenda_line) : ?>
                                    <li><?php echo esc_html($agenda_line); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside id="sidebar-pendaftaran" class="detail-sidebar" aria-label="<?php esc_attr_e('Formulir pendaftaran cepat', 'fresh-consultant'); ?>">
                <div class="sidebar-card">
                    <div class="sidebar-card__header">
                        <span class="sidebar-card__eyebrow"><?php echo $is_demo ? esc_html__('STATUS PROGRAM', 'fresh-consultant') : esc_html__('INVESTASI PELATIHAN', 'fresh-consultant'); ?></span>
                        <div class="sidebar-card__price" data-unit-price="<?php echo esc_attr((string) $meta['harga']); ?>">
                            <?php echo $is_demo ? esc_html__('DEMO lokal - tanpa harga', 'fresh-consultant') : esc_html($meta['harga_label']); ?>
                            <?php if (!$is_demo && $meta['harga'] > 0) : ?>
                                <small><?php esc_html_e('/ peserta', 'fresh-consultant'); ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($is_saved) : ?>
                        <div class="reg-alert reg-alert--success" role="status">
                            <h3><?php esc_html_e('Pendaftaran Berhasil Dikirim', 'fresh-consultant'); ?></h3>
                            <p>
                                <?php
                                printf(
                                    /* translators: %s: registration code */
                                    esc_html__('Kode pendaftaran Anda: %s', 'fresh-consultant'),
                                    '<strong>' . esc_html($summary['kode'] ?? '-') . '</strong>'
                                );
                                ?>
                            </p>
                            <p>
                                <?php
                                printf(
                                    /* translators: 1: company name, 2: participant count */
                                    esc_html__('Atas nama %1$s (%2$d peserta). Tim Fresh Consultant akan segera menghubungi Anda.', 'fresh-consultant'),
                                    esc_html($summary['nama_perusahaan'] ?? ''),
                                    absint($summary['jumlah_peserta'] ?? 1)
                                );
                                ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)) : ?>
                        <div class="reg-alert reg-alert--error" role="alert">
                            <strong><?php esc_html_e('Mohon periksa data berikut:', 'fresh-consultant'); ?></strong>
                            <ul>
                                <?php foreach ($errors as $error_msg) : ?>
                                    <li><?php echo esc_html($error_msg); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($is_demo) : ?>
                        <p class="detail-demo-notice detail-demo-notice--sidebar"><?php esc_html_e('Item demo ini tidak dapat didaftarkan.', 'fresh-consultant'); ?></p>
                    <?php else : ?>
                    <form class="sidebar-reg-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <?php wp_nonce_field('fresh_consultant_register_action', 'fresh_consultant_reg_nonce'); ?>
                        <input type="hidden" name="action" value="fresh_consultant_register">
                        <input type="hidden" name="form_scope" value="sidebar">
                        <input type="hidden" name="pelatihan_id" value="<?php echo esc_attr((string) $post_id); ?>">
                        <input type="hidden" name="redirect_to" value="<?php echo esc_url(get_permalink($post_id)); ?>">

                        <div class="form-group">
                            <label for="sb-jadwal"><?php esc_html_e('Jadwal Pelaksanaan', 'fresh-consultant'); ?></label>
                            <input
                                id="sb-jadwal"
                                type="text"
                                name="jadwal_pilihan"
                                value="<?php echo esc_attr($old['jadwal_pilihan'] ?? $meta['tanggal_label']); ?>"
                                placeholder="<?php esc_attr_e('Contoh: Batch Januari 2027', 'fresh-consultant'); ?>"
                            >
                        </div>

                        <?php if (!empty($metode_options)) : ?>
                            <div class="form-group">
                                <label for="sb-metode"><?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?></label>
                                <select id="sb-metode" name="metode_pilihan">
                                    <?php
                                    $selected_metode = $old['metode_pilihan'] ?? $metode_options[0];
                                    foreach ($metode_options as $metode_opt) :
                                        ?>
                                        <option value="<?php echo esc_attr($metode_opt); ?>" <?php selected($selected_metode, $metode_opt); ?>>
                                            <?php echo esc_html($metode_opt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="sb-jumlah-peserta"><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?> <span class="req">*</span></label>
                            <input
                                id="sb-jumlah-peserta"
                                type="number"
                                name="jumlah_peserta"
                                min="1"
                                max="100"
                                required
                                value="<?php echo esc_attr((string) ($old['jumlah_peserta'] ?? 1)); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="sb-perusahaan"><?php esc_html_e('Nama Perusahaan / Instansi', 'fresh-consultant'); ?> <span class="req">*</span></label>
                            <input
                                id="sb-perusahaan"
                                type="text"
                                name="nama_perusahaan"
                                required
                                value="<?php echo esc_attr($old['nama_perusahaan'] ?? ''); ?>"
                                placeholder="<?php esc_attr_e('PT / Instansi Anda', 'fresh-consultant'); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="sb-pic"><?php esc_html_e('Nama Lengkap / PIC', 'fresh-consultant'); ?> <span class="req">*</span></label>
                            <input
                                id="sb-pic"
                                type="text"
                                name="nama_pic"
                                required
                                value="<?php echo esc_attr($old['nama_pic'] ?? ''); ?>"
                                placeholder="<?php esc_attr_e('Nama penanggung jawab', 'fresh-consultant'); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="sb-email"><?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="req">*</span></label>
                            <input
                                id="sb-email"
                                type="email"
                                name="email_pic"
                                required
                                value="<?php echo esc_attr($old['email_pic'] ?? ''); ?>"
                                placeholder="nama@perusahaan.co.id"
                            >
                        </div>

                        <div class="form-group">
                            <label for="sb-telepon"><?php esc_html_e('No. Telepon / WhatsApp', 'fresh-consultant'); ?> <span class="req">*</span></label>
                            <input
                                id="sb-telepon"
                                type="tel"
                                name="telepon_pic"
                                required
                                value="<?php echo esc_attr($old['telepon_pic'] ?? ''); ?>"
                                placeholder="08xxxxxxxxxx"
                            >
                        </div>

                        <div class="form-group">
                            <label for="sb-catatan"><?php esc_html_e('Catatan (Opsional)', 'fresh-consultant'); ?></label>
                            <textarea
                                id="sb-catatan"
                                name="catatan"
                                rows="2"
                                placeholder="<?php esc_attr_e('Kebutuhan khusus atau pertanyaan...', 'fresh-consultant'); ?>"
                            ><?php echo esc_textarea($old['catatan'] ?? ''); ?></textarea>
                        </div>

                        <?php if ($meta['harga'] > 0) : ?>
                            <div class="sidebar-estimate" aria-live="polite">
                                <span><?php esc_html_e('Estimasi Total', 'fresh-consultant'); ?></span>
                                <strong id="sb-total-estimate">
                                    <?php
                                    $init_qty = max(1, absint($old['jumlah_peserta'] ?? 1));
                                    echo esc_html(fresh_consultant_format_rupiah($meta['harga'] * $init_qty));
                                    ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary btn-block">
                            <?php esc_html_e('Kirim Pendaftaran', 'fresh-consultant'); ?>
                        </button>

                        <a class="btn btn-outline btn-block sidebar-full-link" href="<?php echo esc_url($registration_url); ?>">
                            <?php esc_html_e('Daftar Banyak Peserta (Form 3 Tahap)', 'fresh-consultant'); ?>
                        </a>
                    </form>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </section>

    <?php if ($recommended_query && $recommended_query->have_posts()) : ?>
        <section class="detail-recommendations">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow"><?php esc_html_e('REKOMENDASI', 'fresh-consultant'); ?></span>
                        <h2><?php esc_html_e('Program Pelatihan Terkait Lainnya', 'fresh-consultant'); ?></h2>
                    </div>
                    <a class="btn btn-outline" href="<?php echo esc_url($archive_url); ?>">
                        <?php esc_html_e('Lihat Semua Pelatihan', 'fresh-consultant'); ?>
                    </a>
                </div>

                <div class="training-grid">
                    <?php while ($recommended_query->have_posts()) : $recommended_query->the_post(); ?>
                        <?php get_template_part('template-parts/card', 'pelatihan'); ?>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>
</main>

    <?php
endwhile;

get_footer();
