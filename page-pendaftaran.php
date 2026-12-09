<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Page template for /pendaftaran/ and /pendaftaran-pelatihan/.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$archive_url      = fresh_consultant_get_archive_url();
$registration_url = fresh_consultant_get_registration_url();

$flash    = fresh_consultant_get_registration_flash('full');
$old      = ($flash && isset($flash['old']) && is_array($flash['old'])) ? $flash['old'] : [];
$errors   = ($flash && isset($flash['errors']) && is_array($flash['errors'])) ? $flash['errors'] : [];
$is_saved = ($flash && ($flash['status'] ?? '') === 'success');
$summary  = ($is_saved && isset($flash['summary']) && is_array($flash['summary'])) ? $flash['summary'] : [];

// Load all published pelatihan dynamically from WordPress DB.
$pelatihan_posts = get_posts([
    'post_type'      => 'pelatihan',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
    'meta_query'     => [
        [
            'key'     => '_fc_demo_pelatihan',
            'compare' => 'NOT EXISTS',
        ],
    ],
]);

$all_metode_terms = get_terms([
    'taxonomy'   => 'metode_pelatihan',
    'hide_empty' => false,
]);

$preselected_id = 0;
if (isset($old['pelatihan_id'])) {
    $preselected_id = absint($old['pelatihan_id']);
} elseif (isset($_GET['pelatihan_id'])) {
    $preselected_id = absint($_GET['pelatihan_id']);
}

if ($preselected_id > 0) {
    $pre_post = get_post($preselected_id);
    if (!$pre_post || $pre_post->post_type !== 'pelatihan' || $pre_post->post_status !== 'publish' || fresh_consultant_is_demo_pelatihan($pre_post->ID)) {
        $preselected_id = 0;
    }
}

$selected_meta = $preselected_id > 0 ? fresh_consultant_get_pelatihan_meta($preselected_id) : null;
$init_qty      = isset($old['jumlah_peserta']) ? max(1, min(100, absint($old['jumlah_peserta']))) : 1;
$init_jadwal   = $old['jadwal_pilihan'] ?? ($selected_meta['tanggal_label'] ?? '');
$init_metode   = $old['metode_pilihan'] ?? (!empty($selected_meta['metode']) ? $selected_meta['metode'][0] : '');

$old_participants = isset($old['peserta_list']) && is_array($old['peserta_list']) ? $old['peserta_list'] : [];
while (count($old_participants) < $init_qty) {
    $old_participants[] = [
        'nama'    => '',
        'jabatan' => '',
        'email'   => '',
        'telepon' => '',
    ];
}

$initial_step = 1;
if (!empty($errors)) {
    if (isset($errors['nama_perusahaan']) || isset($errors['nama_pic']) || isset($errors['email_pic']) || isset($errors['telepon_pic']) || isset($errors['peserta'])) {
        $initial_step = 2;
    }
}
?>

<main id="main-content" class="registration-page">
    <section class="reg-hero">
        <div class="container">
            <span class="eyebrow">FRESH CONSULTANT</span>
            <h1><?php esc_html_e('Formulir Pendaftaran Pelatihan', 'fresh-consultant'); ?></h1>
            <p><?php esc_html_e('Lengkapi tiga tahap pendaftaran berikut untuk mendaftarkan tim atau peserta dari perusahaan Anda.', 'fresh-consultant'); ?></p>
        </div>
    </section>

    <section class="reg-content container">
        <?php if ($is_saved) : ?>
            <div class="reg-success-card" role="status">
                <div class="reg-success-icon" aria-hidden="true">&#10003;</div>
                <h2><?php esc_html_e('Pendaftaran Anda Berhasil Diterima!', 'fresh-consultant'); ?></h2>
                <p class="reg-success-lead">
                    <?php esc_html_e('Terima kasih telah mendaftar di Fresh Consultant. Tim kami akan menghubungi Anda untuk konfirmasi jadwal dan administrasi.', 'fresh-consultant'); ?>
                </p>

                <dl class="reg-success-summary">
                    <div>
                        <dt><?php esc_html_e('Kode Pendaftaran', 'fresh-consultant'); ?></dt>
                        <dd><strong><?php echo esc_html($summary['kode'] ?? '-'); ?></strong></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></dt>
                        <dd><?php echo esc_html($summary['pelatihan_nama'] ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Jadwal / Metode', 'fresh-consultant'); ?></dt>
                        <dd><?php echo esc_html($summary['jadwal'] ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Perusahaan / Instansi', 'fresh-consultant'); ?></dt>
                        <dd><?php echo esc_html($summary['nama_perusahaan'] ?? '-'); ?></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Penanggung Jawab (PIC)', 'fresh-consultant'); ?></dt>
                        <dd><?php echo esc_html(($summary['nama_pic'] ?? '-') . ' (' . ($summary['email_pic'] ?? '') . ')'); ?></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?></dt>
                        <dd><?php echo esc_html(sprintf(__('%d Orang', 'fresh-consultant'), absint($summary['jumlah_peserta'] ?? 1))); ?></dd>
                    </div>
                    <div>
                        <dt><?php esc_html_e('Estimasi Total Investasi', 'fresh-consultant'); ?></dt>
                        <dd><strong><?php echo esc_html(fresh_consultant_format_rupiah($summary['total_estimasi'] ?? 0)); ?></strong></dd>
                    </div>
                </dl>

                <div class="reg-success-actions">
                    <a class="btn btn-teal" href="<?php echo esc_url($archive_url); ?>">
                        <?php esc_html_e('Lihat Katalog Pelatihan', 'fresh-consultant'); ?>
                    </a>
                    <a class="btn btn-outline" href="<?php echo esc_url($registration_url); ?>">
                        <?php esc_html_e('Buat Pendaftaran Baru', 'fresh-consultant'); ?>
                    </a>
                </div>
            </div>

        <?php elseif (empty($pelatihan_posts)) : ?>
            <div class="reg-empty-notice">
                <h2><?php esc_html_e('Belum Ada Program Pelatihan Tersedia', 'fresh-consultant'); ?></h2>
                <p><?php esc_html_e('Saat ini belum ada program pelatihan yang dipublikasikan. Silakan tambahkan program pelatihan melalui WP Admin terlebih dahulu.', 'fresh-consultant'); ?></p>
                <a class="btn btn-teal" href="<?php echo esc_url($archive_url); ?>">
                    <?php esc_html_e('Kembali ke Daftar Pelatihan', 'fresh-consultant'); ?>
                </a>
            </div>

        <?php else : ?>
            <ol class="reg-stepper" aria-label="<?php esc_attr_e('Progres Pendaftaran', 'fresh-consultant'); ?>">
                <li class="reg-step-indicator <?php echo $initial_step === 1 ? 'is-active' : 'is-completed'; ?>" data-step-indicator="1" <?php echo $initial_step === 1 ? 'aria-current="step"' : ''; ?>>
                    <span class="reg-step-num">1</span>
                    <div class="reg-step-text">
                        <span class="reg-step-label"><?php esc_html_e('Tahap 1', 'fresh-consultant'); ?></span>
                        <strong><?php esc_html_e('Informasi Pelatihan', 'fresh-consultant'); ?></strong>
                    </div>
                </li>
                <li class="reg-step-indicator <?php echo $initial_step === 2 ? 'is-active' : ''; ?>" data-step-indicator="2" <?php echo $initial_step === 2 ? 'aria-current="step"' : ''; ?>>
                    <span class="reg-step-num">2</span>
                    <div class="reg-step-text">
                        <span class="reg-step-label"><?php esc_html_e('Tahap 2', 'fresh-consultant'); ?></span>
                        <strong><?php esc_html_e('Perusahaan & Peserta', 'fresh-consultant'); ?></strong>
                    </div>
                </li>
                <li class="reg-step-indicator" data-step-indicator="3">
                    <span class="reg-step-num">3</span>
                    <div class="reg-step-text">
                        <span class="reg-step-label"><?php esc_html_e('Tahap 3', 'fresh-consultant'); ?></span>
                        <strong><?php esc_html_e('Ringkasan Pendaftaran', 'fresh-consultant'); ?></strong>
                    </div>
                </li>
            </ol>

            <?php if (!empty($errors)) : ?>
                <div class="reg-alert reg-alert--error" role="alert">
                    <strong><?php esc_html_e('Mohon perbaiki kesalahan berikut sebelum melanjutkan:', 'fresh-consultant'); ?></strong>
                    <ul>
                        <?php foreach ($errors as $error_message) : ?>
                            <li><?php echo esc_html($error_message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="reg-layout">
                <form
                    id="full-registration-form"
                    class="reg-form-card"
                    method="post"
                    action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                    data-initial-step="<?php echo esc_attr((string) $initial_step); ?>"
                    novalidate
                >
                    <?php wp_nonce_field('fresh_consultant_register_action', 'fresh_consultant_reg_nonce'); ?>
                    <input type="hidden" name="action" value="fresh_consultant_register">
                    <input type="hidden" name="form_scope" value="full">
                    <input type="hidden" name="redirect_to" value="<?php echo esc_url($registration_url); ?>">

                    <!-- TAHAP 1: Informasi Pelatihan -->
                    <fieldset class="reg-step-panel <?php echo $initial_step === 1 ? 'is-active' : ''; ?>" data-step-panel="1" <?php echo $initial_step !== 1 ? 'hidden' : ''; ?>>
                        <legend class="reg-panel-title"><?php esc_html_e('1. Informasi Program Pelatihan', 'fresh-consultant'); ?></legend>
                        <p class="reg-panel-subtitle"><?php esc_html_e('Pilih program pelatihan, metode pelaksanaan, jadwal, dan jumlah peserta.', 'fresh-consultant'); ?></p>

                        <div class="reg-fields-grid">
                            <div class="form-group form-group--full">
                                <label for="reg-pelatihan-id"><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                <select id="reg-pelatihan-id" name="pelatihan_id" required>
                                    <option value=""><?php esc_html_e('-- Pilih Program Pelatihan --', 'fresh-consultant'); ?></option>
                                    <?php foreach ($pelatihan_posts as $p_item) :
                                        $p_meta = fresh_consultant_get_pelatihan_meta($p_item->ID);
                                        $p_loc  = !empty($p_meta['lokasi']) ? implode(', ', $p_meta['lokasi']) : __('Nasional / Online', 'fresh-consultant');
                                        $p_met  = !empty($p_meta['metode']) ? implode(', ', $p_meta['metode']) : '';
                                        ?>
                                        <option
                                            value="<?php echo esc_attr((string) $p_item->ID); ?>"
                                            data-title="<?php echo esc_attr(get_the_title($p_item)); ?>"
                                            data-harga="<?php echo esc_attr((string) $p_meta['harga']); ?>"
                                            data-harga-label="<?php echo esc_attr($p_meta['harga_label']); ?>"
                                            data-tanggal="<?php echo esc_attr($p_meta['tanggal_label']); ?>"
                                            data-metode="<?php echo esc_attr($p_met); ?>"
                                            data-lokasi="<?php echo esc_attr($p_loc); ?>"
                                            data-durasi="<?php echo esc_attr($p_meta['durasi']); ?>"
                                            <?php selected($preselected_id, $p_item->ID); ?>
                                        >
                                            <?php echo esc_html(get_the_title($p_item) . ' — ' . $p_meta['harga_label']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="field-error" data-error-for="reg-pelatihan-id" role="alert"></span>
                            </div>

                            <div class="form-group">
                                <label for="reg-metode"><?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?></label>
                                <select id="reg-metode" name="metode_pilihan">
                                    <option value=""><?php esc_html_e('-- Sesuai Program --', 'fresh-consultant'); ?></option>
                                    <?php if (!is_wp_error($all_metode_terms) && !empty($all_metode_terms)) : ?>
                                        <?php foreach ($all_metode_terms as $m_term) : ?>
                                            <option value="<?php echo esc_attr($m_term->name); ?>" <?php selected($init_metode, $m_term->name); ?>>
                                                <?php echo esc_html($m_term->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="reg-jadwal"><?php esc_html_e('Jadwal / Batch Pilihan', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                <input
                                    id="reg-jadwal"
                                    type="text"
                                    name="jadwal_pilihan"
                                    required
                                    value="<?php echo esc_attr($init_jadwal); ?>"
                                    placeholder="<?php esc_attr_e('Contoh: 15 - 17 Januari 2027', 'fresh-consultant'); ?>"
                                >
                                <span class="field-error" data-error-for="reg-jadwal" role="alert"></span>
                            </div>

                            <div class="form-group">
                                <label for="reg-jumlah-peserta"><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                <div class="qty-control">
                                    <button type="button" class="qty-btn" data-qty-step="-1" aria-label="<?php esc_attr_e('Kurangi jumlah peserta', 'fresh-consultant'); ?>">&minus;</button>
                                    <input
                                        id="reg-jumlah-peserta"
                                        type="number"
                                        name="jumlah_peserta"
                                        min="1"
                                        max="100"
                                        required
                                        value="<?php echo esc_attr((string) $init_qty); ?>"
                                    >
                                    <button type="button" class="qty-btn" data-qty-step="1" aria-label="<?php esc_attr_e('Tambah jumlah peserta', 'fresh-consultant'); ?>">+</button>
                                </div>
                                <span class="field-error" data-error-for="reg-jumlah-peserta" role="alert"></span>
                            </div>
                        </div>

                        <div class="reg-panel-actions reg-panel-actions--end">
                            <button type="button" class="btn btn-primary" data-next-step="2">
                                <?php esc_html_e('Lanjut: Perusahaan & Peserta', 'fresh-consultant'); ?> &rarr;
                            </button>
                        </div>
                    </fieldset>

                    <!-- TAHAP 2: Perusahaan & Informasi Peserta -->
                    <fieldset class="reg-step-panel <?php echo $initial_step === 2 ? 'is-active' : ''; ?>" data-step-panel="2" <?php echo $initial_step !== 2 ? 'hidden' : ''; ?>>
                        <legend class="reg-panel-title"><?php esc_html_e('2. Data Perusahaan & Informasi Peserta', 'fresh-consultant'); ?></legend>
                        <p class="reg-panel-subtitle"><?php esc_html_e('Isi identitas perusahaan/instansi, penanggung jawab (PIC), dan daftar peserta.', 'fresh-consultant'); ?></p>

                        <div class="reg-subsection">
                            <h3><?php esc_html_e('Informasi Perusahaan & Penanggung Jawab (PIC)', 'fresh-consultant'); ?></h3>
                            <div class="reg-fields-grid">
                                <div class="form-group form-group--full">
                                    <label for="reg-perusahaan"><?php esc_html_e('Nama Perusahaan / Instansi', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                    <input
                                        id="reg-perusahaan"
                                        type="text"
                                        name="nama_perusahaan"
                                        required
                                        value="<?php echo esc_attr($old['nama_perusahaan'] ?? ''); ?>"
                                        placeholder="<?php esc_attr_e('Contoh: PT Arena Wisata Mandiri', 'fresh-consultant'); ?>"
                                    >
                                    <span class="field-error" data-error-for="reg-perusahaan" role="alert"></span>
                                </div>

                                <div class="form-group">
                                    <label for="reg-pic-nama"><?php esc_html_e('Nama Lengkap PIC', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                    <input
                                        id="reg-pic-nama"
                                        type="text"
                                        name="nama_pic"
                                        required
                                        value="<?php echo esc_attr($old['nama_pic'] ?? ''); ?>"
                                        placeholder="<?php esc_attr_e('Nama penanggung jawab', 'fresh-consultant'); ?>"
                                    >
                                    <span class="field-error" data-error-for="reg-pic-nama" role="alert"></span>
                                </div>

                                <div class="form-group">
                                    <label for="reg-pic-email"><?php esc_html_e('Email PIC', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                    <input
                                        id="reg-pic-email"
                                        type="email"
                                        name="email_pic"
                                        required
                                        value="<?php echo esc_attr($old['email_pic'] ?? ''); ?>"
                                        placeholder="nama@perusahaan.co.id"
                                    >
                                    <span class="field-error" data-error-for="reg-pic-email" role="alert"></span>
                                </div>

                                <div class="form-group">
                                    <label for="reg-pic-telepon"><?php esc_html_e('No. Telepon / WhatsApp PIC', 'fresh-consultant'); ?> <span class="req">*</span></label>
                                    <input
                                        id="reg-pic-telepon"
                                        type="tel"
                                        name="telepon_pic"
                                        required
                                        value="<?php echo esc_attr($old['telepon_pic'] ?? ''); ?>"
                                        placeholder="08xxxxxxxxxx"
                                    >
                                    <span class="field-error" data-error-for="reg-pic-telepon" role="alert"></span>
                                </div>

                                <div class="form-group form-group--full">
                                    <label for="reg-catatan"><?php esc_html_e('Catatan Tambahan (Opsional)', 'fresh-consultant'); ?></label>
                                    <textarea
                                        id="reg-catatan"
                                        name="catatan"
                                        rows="2"
                                        placeholder="<?php esc_attr_e('Kebutuhan khusus, invoice, atau catatan lainnya...', 'fresh-consultant'); ?>"
                                    ><?php echo esc_textarea($old['catatan'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="reg-subsection">
                            <div class="reg-subsection-head">
                                <h3><?php esc_html_e('Informasi Peserta Pelatihan', 'fresh-consultant'); ?></h3>
                                <button type="button" class="btn btn-outline btn-sm" id="copy-pic-to-first">
                                    <?php esc_html_e('Salin Data PIC ke Peserta 1', 'fresh-consultant'); ?>
                                </button>
                            </div>

                            <div id="reg-participants-list" class="reg-participants-list">
                                <?php foreach ($old_participants as $idx => $person) :
                                    $num = $idx + 1;
                                    ?>
                                    <div class="participant-card" data-participant-index="<?php echo esc_attr((string) $idx); ?>">
                                        <h4 class="participant-card__title">
                                            <?php echo esc_html(sprintf(__('Peserta #%d', 'fresh-consultant'), $num)); ?>
                                        </h4>
                                        <div class="reg-fields-grid">
                                            <div class="form-group">
                                                <label for="peserta-nama-<?php echo esc_attr((string) $num); ?>">
                                                    <?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="req">*</span>
                                                </label>
                                                <input
                                                    id="peserta-nama-<?php echo esc_attr((string) $num); ?>"
                                                    type="text"
                                                    name="peserta_nama[]"
                                                    required
                                                    value="<?php echo esc_attr($person['nama'] ?? ''); ?>"
                                                    placeholder="<?php esc_attr_e('Nama lengkap peserta', 'fresh-consultant'); ?>"
                                                >
                                                <span class="field-error" role="alert"></span>
                                            </div>
                                            <div class="form-group">
                                                <label for="peserta-jabatan-<?php echo esc_attr((string) $num); ?>">
                                                    <?php esc_html_e('Jabatan / Divisi', 'fresh-consultant'); ?>
                                                </label>
                                                <input
                                                    id="peserta-jabatan-<?php echo esc_attr((string) $num); ?>"
                                                    type="text"
                                                    name="peserta_jabatan[]"
                                                    value="<?php echo esc_attr($person['jabatan'] ?? ''); ?>"
                                                    placeholder="<?php esc_attr_e('Contoh: HSE Staff', 'fresh-consultant'); ?>"
                                                >
                                            </div>
                                            <div class="form-group">
                                                <label for="peserta-email-<?php echo esc_attr((string) $num); ?>">
                                                    <?php esc_html_e('Email Peserta', 'fresh-consultant'); ?> <span class="req">*</span>
                                                </label>
                                                <input
                                                    id="peserta-email-<?php echo esc_attr((string) $num); ?>"
                                                    type="email"
                                                    name="peserta_email[]"
                                                    required
                                                    value="<?php echo esc_attr($person['email'] ?? ''); ?>"
                                                    placeholder="peserta@perusahaan.co.id"
                                                >
                                                <span class="field-error" role="alert"></span>
                                            </div>
                                            <div class="form-group">
                                                <label for="peserta-telepon-<?php echo esc_attr((string) $num); ?>">
                                                    <?php esc_html_e('No. Telepon / WhatsApp', 'fresh-consultant'); ?>
                                                </label>
                                                <input
                                                    id="peserta-telepon-<?php echo esc_attr((string) $num); ?>"
                                                    type="tel"
                                                    name="peserta_telepon[]"
                                                    value="<?php echo esc_attr($person['telepon'] ?? ''); ?>"
                                                    placeholder="08xxxxxxxxxx"
                                                >
                                                <span class="field-error" role="alert"></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="reg-panel-actions">
                            <button type="button" class="btn btn-outline" data-prev-step="1">
                                &larr; <?php esc_html_e('Kembali', 'fresh-consultant'); ?>
                            </button>
                            <button type="button" class="btn btn-primary" data-next-step="3">
                                <?php esc_html_e('Lanjut: Ringkasan Pendaftaran', 'fresh-consultant'); ?> &rarr;
                            </button>
                        </div>
                    </fieldset>

                    <!-- TAHAP 3: Ringkasan Pendaftaran -->
                    <fieldset class="reg-step-panel" data-step-panel="3" hidden>
                        <legend class="reg-panel-title"><?php esc_html_e('3. Ringkasan & Konfirmasi Pendaftaran', 'fresh-consultant'); ?></legend>
                        <p class="reg-panel-subtitle"><?php esc_html_e('Periksa kembali seluruh data pendaftaran Anda sebelum dikirim.', 'fresh-consultant'); ?></p>

                        <div class="review-box">
                            <div class="review-section">
                                <h3><?php esc_html_e('Informasi Pelatihan', 'fresh-consultant'); ?></h3>
                                <dl class="review-dl">
                                    <div>
                                        <dt><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></dt>
                                        <dd id="review-pelatihan">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Jadwal Pilihan', 'fresh-consultant'); ?></dt>
                                        <dd id="review-jadwal">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Metode Pelatihan', 'fresh-consultant'); ?></dt>
                                        <dd id="review-metode">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></dt>
                                        <dd id="review-lokasi">-</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="review-section">
                                <h3><?php esc_html_e('Data Perusahaan & PIC', 'fresh-consultant'); ?></h3>
                                <dl class="review-dl">
                                    <div>
                                        <dt><?php esc_html_e('Perusahaan / Instansi', 'fresh-consultant'); ?></dt>
                                        <dd id="review-perusahaan">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Nama PIC', 'fresh-consultant'); ?></dt>
                                        <dd id="review-pic-nama">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Email PIC', 'fresh-consultant'); ?></dt>
                                        <dd id="review-pic-email">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('No. Telepon / WhatsApp', 'fresh-consultant'); ?></dt>
                                        <dd id="review-pic-telepon">-</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="review-section">
                                <h3><?php esc_html_e('Daftar Peserta', 'fresh-consultant'); ?> (<span id="review-jumlah-peserta">1</span> <?php esc_html_e('Orang', 'fresh-consultant'); ?>)</h3>
                                <ol id="review-peserta-list" class="review-participants-list"></ol>
                            </div>

                            <div class="review-total-bar">
                                <div>
                                    <span><?php esc_html_e('Estimasi Total Investasi', 'fresh-consultant'); ?></span>
                                    <small id="review-price-breakdown">-</small>
                                </div>
                                <strong id="review-total-harga">-</strong>
                            </div>
                        </div>

                        <div class="reg-consent">
                            <label class="consent-label" for="reg-consent-check">
                                <input id="reg-consent-check" type="checkbox" required>
                                <span><?php esc_html_e('Saya menyatakan data yang diisi sudah benar dan bersedia dihubungi oleh tim Fresh Consultant untuk proses konfirmasi.', 'fresh-consultant'); ?></span>
                            </label>
                            <span class="field-error" data-error-for="reg-consent-check" role="alert"></span>
                        </div>

                        <div class="reg-panel-actions">
                            <button type="button" class="btn btn-outline" data-prev-step="2">
                                &larr; <?php esc_html_e('Ubah Data', 'fresh-consultant'); ?>
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <?php esc_html_e('Kirim Pendaftaran Sekarang', 'fresh-consultant'); ?>
                            </button>
                        </div>
                    </fieldset>
                </form>

                <!-- Persistent Ringkasan Pendaftaran Sidebar -->
                <aside class="reg-summary-sidebar" aria-label="<?php esc_attr_e('Ringkasan pendaftaran sementara', 'fresh-consultant'); ?>">
                    <div class="summary-card">
                        <span class="summary-card__eyebrow"><?php esc_html_e('RINGKASAN PENDAFTARAN', 'fresh-consultant'); ?></span>
                        <h2 id="summary-title" class="summary-card__title">
                            <?php echo $preselected_id > 0 ? esc_html(get_the_title($preselected_id)) : esc_html__('Belum memilih pelatihan', 'fresh-consultant'); ?>
                        </h2>

                        <dl class="summary-card__meta">
                            <div>
                                <dt><?php esc_html_e('Jadwal', 'fresh-consultant'); ?></dt>
                                <dd id="summary-jadwal"><?php echo esc_html($init_jadwal !== '' ? $init_jadwal : '-'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Metode', 'fresh-consultant'); ?></dt>
                                <dd id="summary-metode"><?php echo esc_html($init_metode !== '' ? $init_metode : '-'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></dt>
                                <dd id="summary-lokasi"><?php echo esc_html(!empty($selected_meta['lokasi']) ? implode(', ', $selected_meta['lokasi']) : '-'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Perusahaan', 'fresh-consultant'); ?></dt>
                                <dd id="summary-perusahaan"><?php echo esc_html(!empty($old['nama_perusahaan']) ? $old['nama_perusahaan'] : '-'); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?></dt>
                                <dd id="summary-peserta"><?php echo esc_html(sprintf(__('%d Orang', 'fresh-consultant'), $init_qty)); ?></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e('Investasi / Peserta', 'fresh-consultant'); ?></dt>
                                <dd id="summary-unit-price"><?php echo esc_html($selected_meta ? $selected_meta['harga_label'] : '-'); ?></dd>
                            </div>
                        </dl>

                        <div class="summary-card__total" aria-live="polite">
                            <span><?php esc_html_e('Estimasi Total', 'fresh-consultant'); ?></span>
                            <strong id="summary-total-price">
                                <?php
                                if ($selected_meta && $selected_meta['harga'] > 0) {
                                    echo esc_html(fresh_consultant_format_rupiah($selected_meta['harga'] * $init_qty));
                                } else {
                                    echo esc_html($selected_meta ? $selected_meta['harga_label'] : '-');
                                }
                                ?>
                            </strong>
                        </div>

                        <p class="summary-card__note">
                            <?php esc_html_e('Butuh bantuan atau penawaran in-house training? Anda dapat mencantumkan kebutuhan khusus pada kolom catatan.', 'fresh-consultant'); ?>
                        </p>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
