<?php
/**
 * Contact form handler and pesan_kontak Custom Post Type.
 *
 * @package FreshConsultant
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Type: pesan_kontak (Private, admin-only access).
 */
function fresh_consultant_register_contact_post_type() {
    $labels = [
        'name'               => __('Pesan Masuk', 'fresh-consultant'),
        'singular_name'      => __('Pesan', 'fresh-consultant'),
        'menu_name'          => __('Pesan Kontak', 'fresh-consultant'),
        'edit_item'          => __('Detail Pesan', 'fresh-consultant'),
        'view_item'          => __('Lihat Pesan', 'fresh-consultant'),
        'search_items'       => __('Cari Pesan', 'fresh-consultant'),
        'not_found'          => __('Belum ada pesan masuk', 'fresh-consultant'),
        'not_found_in_trash' => __('Tidak ada pesan di sampah', 'fresh-consultant'),
    ];

    register_post_type('pesan_kontak', [
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false,
        'has_archive'         => false,
        'rewrite'             => false,
        'menu_icon'           => 'dashicons-email-alt',
        'supports'            => ['title', 'editor'],
        'capabilities'        => [
            'create_posts' => 'do_not_allow',
        ],
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'fresh_consultant_register_contact_post_type');

/**
 * Handle Contact Form Submission.
 */
function fresh_consultant_handle_contact_submit() {
    $redirect_to = isset($_POST['redirect_to']) ? esc_url_raw(wp_unslash($_POST['redirect_to'])) : home_url('/kontak/');
    $safe_redirect = wp_validate_redirect($redirect_to, home_url('/kontak/'));

    $nonce = isset($_POST['fresh_consultant_contact_nonce']) ? sanitize_text_field(wp_unslash($_POST['fresh_consultant_contact_nonce'])) : '';

    if (!wp_verify_nonce($nonce, 'fresh_consultant_contact_action')) {
        wp_safe_redirect(add_query_arg('contact_status', 'invalid_nonce', $safe_redirect));
        exit;
    }

    $nama    = isset($_POST['contact_nama']) ? sanitize_text_field(wp_unslash($_POST['contact_nama'])) : '';
    $email   = isset($_POST['contact_email']) ? sanitize_email(wp_unslash($_POST['contact_email'])) : '';
    $telepon = isset($_POST['contact_telepon']) ? sanitize_text_field(wp_unslash($_POST['contact_telepon'])) : '';
    $subjek  = isset($_POST['contact_subjek']) ? sanitize_text_field(wp_unslash($_POST['contact_subjek'])) : '';
    $pesan   = isset($_POST['contact_pesan']) ? sanitize_textarea_field(wp_unslash($_POST['contact_pesan'])) : '';

    if ($nama === '' || $email === '' || !is_email($email) || $pesan === '') {
        wp_safe_redirect(add_query_arg('contact_status', 'validation_error', $safe_redirect));
        exit;
    }

    $post_id = wp_insert_post([
        'post_type'    => 'pesan_kontak',
        'post_status'  => 'publish',
        'post_title'   => sprintf('Pesan dari %s (%s)', $nama, $subjek !== '' ? $subjek : 'Tanpa Subjek'),
        'post_content' => $pesan,
    ], true);

    if (is_wp_error($post_id)) {
        wp_safe_redirect(add_query_arg('contact_status', 'db_error', $safe_redirect));
        exit;
    }

    update_post_meta($post_id, '_contact_nama', $nama);
    update_post_meta($post_id, '_contact_email', $email);
    update_post_meta($post_id, '_contact_telepon', $telepon);
    update_post_meta($post_id, '_contact_subjek', $subjek);

    wp_safe_redirect(add_query_arg('contact_status', 'success', $safe_redirect));
    exit;
}
add_action('admin_post_nopriv_fresh_consultant_contact', 'fresh_consultant_handle_contact_submit');
add_action('admin_post_fresh_consultant_contact', 'fresh_consultant_handle_contact_submit');

/**
 * Render contact form shortcode.
 */
function fresh_consultant_contact_form_shortcode() {
    ob_start();
    
    $status = isset($_GET['contact_status']) ? sanitize_key($_GET['contact_status']) : '';
    $has_validation_error = ($status === 'validation_error');
    $invalid_attrs = $has_validation_error ? ' aria-invalid="true" aria-describedby="contact-form-error"' : '';
    ?>
    <div class="contact-form-wrap">
        <?php if ($status === 'success'): ?>
            <div class="reg-alert reg-alert--success" role="status">
                <p><?php esc_html_e('Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.', 'fresh-consultant'); ?></p>
            </div>
        <?php elseif ($status === 'validation_error'): ?>
            <div class="reg-alert reg-alert--error" role="alert" id="contact-form-error">
                <p><?php esc_html_e('Mohon lengkapi nama, alamat email yang valid, dan pesan Anda.', 'fresh-consultant'); ?></p>
            </div>
        <?php elseif ($status !== ''): ?>
            <div class="reg-alert reg-alert--error" role="alert">
                <p><?php esc_html_e('Terjadi kesalahan. Silakan coba beberapa saat lagi.', 'fresh-consultant'); ?></p>
            </div>
        <?php endif; ?>

        <form class="sidebar-reg-form contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('fresh_consultant_contact_action', 'fresh_consultant_contact_nonce'); ?>
            <input type="hidden" name="action" value="fresh_consultant_contact">
            <input type="hidden" name="redirect_to" value="<?php echo esc_url(home_url('/kontak/')); ?>">

            <div class="contact-form__row">
                <div class="form-group">
                    <label for="contact-nama"><?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="req">*</span></label>
                    <input id="contact-nama" type="text" name="contact_nama" required placeholder="<?php esc_attr_e('Nama Anda', 'fresh-consultant'); ?>"<?php echo $invalid_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string, no user input. ?>>
                </div>

                <div class="form-group">
                    <label for="contact-email"><?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="req">*</span></label>
                    <input id="contact-email" type="email" name="contact_email" required placeholder="nama@email.com"<?php echo $invalid_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string, no user input. ?>>
                </div>
            </div>

            <div class="contact-form__row">
                <div class="form-group">
                    <label for="contact-telepon"><?php esc_html_e('No. Telepon / WhatsApp', 'fresh-consultant'); ?></label>
                    <input id="contact-telepon" type="tel" name="contact_telepon" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label for="contact-subjek"><?php esc_html_e('Subjek', 'fresh-consultant'); ?></label>
                    <input id="contact-subjek" type="text" name="contact_subjek" placeholder="<?php esc_attr_e('Perihal pesan...', 'fresh-consultant'); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="contact-pesan"><?php esc_html_e('Pesan', 'fresh-consultant'); ?> <span class="req">*</span></label>
                <textarea id="contact-pesan" name="contact_pesan" rows="5" required placeholder="<?php esc_attr_e('Tuliskan pesan atau pertanyaan Anda...', 'fresh-consultant'); ?>"<?php echo $invalid_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string, no user input. ?>></textarea>
            </div>

            <button type="submit" class="btn btn-primary contact-form__submit" data-submit-label="<?php esc_attr_e('Kirim Pesan', 'fresh-consultant'); ?>">
                <?php esc_html_e('Kirim Pesan', 'fresh-consultant'); ?>
            </button>
        </form>
    </div>
    <script>
    (function () {
        var form = document.querySelector('.contact-form');
        if (!form) return;
        form.addEventListener('submit', function () {
            var btn = form.querySelector('.contact-form__submit');
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            btn.textContent = btn.getAttribute('data-submit-label') || btn.textContent;
            btn.classList.add('is-loading');
            btn.setAttribute('aria-busy', 'true');
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('fc_contact_form', 'fresh_consultant_contact_form_shortcode');