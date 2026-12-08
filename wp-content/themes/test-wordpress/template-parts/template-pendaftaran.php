<?php
/**
 * Template Name: Halaman Pendaftaran Multi-Step
 * Description: Formulir pendaftaran pelatihan 3 langkah (Design 1.3).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main registration-page">
    <div class="container">
        <div class="multistep-card">
            <!-- PANEL KIRI: Banner Navy #01102D -->
            <div class="multistep-card__aside">
                <div class="multistep-aside__text">
                    <h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'test-wordpress' ); ?></h1>
                    <p><?php esc_html_e( 'Lengkapi data secara bertahap', 'test-wordpress' ); ?></p>
                </div>

                <div class="multistep-aside__visual" aria-hidden="true">
                    <?php if ( file_exists( THEME_DIR . '/assets/images/worker-tablet.png' ) ) : ?>
                        <img src="<?php echo esc_url( THEME_URI . '/assets/images/worker-tablet.png' ); ?>" alt="" loading="lazy">
                    <?php else : ?>
                        <div class="multistep-aside__rings"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PANEL KANAN: Form Multi-Step -->
            <div class="multistep-card__main">
                <h2 class="multistep-title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'test-wordpress' ); ?></h2>

                <!-- Progress Bar 3 Segmen -->
                <div class="step-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1">
                    <div class="step-progress__bars">
                        <span class="step-bar is-active" data-step-bar="1"></span>
                        <span class="step-bar" data-step-bar="2"></span>
                        <span class="step-bar" data-step-bar="3"></span>
                    </div>
                    <div class="step-progress__meta">
                        <span id="step-counter-text"><?php esc_html_e( 'Langkah 1 dari 3', 'test-wordpress' ); ?></span>
                        <span id="step-name-text"><?php esc_html_e( 'Kebutuhan Pelatihan', 'test-wordpress' ); ?></span>
                    </div>
                </div>

                <form id="multistep-registration-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
                    <input type="hidden" name="action" value="fc_submit_pendaftaran">
                    <input type="hidden" name="form_source" value="multistep">
                    <?php wp_nonce_field( 'fc_daftar_nonce_action', 'fc_daftar_nonce' ); ?>
                    <!-- Honeypot anti-spam -->
                    <div class="screen-reader-text" aria-hidden="true">
                        <label for="fc_ms_hp">Website</label>
                        <input type="text" id="fc_ms_hp" name="fc_website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- LANGKAH 1: Informasi Pelatihan (Sesuai Design 1.3) -->
                    <div class="form-step is-active" data-step="1" data-step-label="Kebutuhan Pelatihan">
                        <h3 class="multistep-section-heading"><?php esc_html_e( 'Informasi Pelatihan', 'test-wordpress' ); ?></h3>

                        <div class="form-row-2col">
                            <div class="form-group">
                                <label for="ms-judul"><?php esc_html_e( 'Judul Pelatihan', 'test-wordpress' ); ?></label>
                                <input type="text" id="ms-judul" name="judul_pelatihan" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'test-wordpress' ); ?>">
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="ms-peserta"><?php esc_html_e( 'Jumlah Peserta', 'test-wordpress' ); ?></label>
                                <input type="text" id="ms-peserta" name="jumlah_peserta" class="form-control-pill" placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'test-wordpress' ); ?>">
                                <span class="field-error" aria-live="polite"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="ms-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'test-wordpress' ); ?> <span class="req">*</span></label>
                            <input type="text" id="ms-perusahaan" name="nama_perusahaan" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'test-wordpress' ); ?>" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="multistep-actions multistep-actions--end">
                            <button type="button" class="btn btn-primary btn-pill btn-next-step" data-next="2">
                                <?php esc_html_e( 'Selanjutnya', 'test-wordpress' ); ?>
                                <svg class="btn-next-step__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 2: Data Kontak / PIC -->
                    <div class="form-step" data-step="2" data-step-label="Data Kontak PIC">
                        <h3 class="multistep-section-heading"><?php esc_html_e( 'Data Penanggung Jawab (PIC)', 'test-wordpress' ); ?></h3>

                        <div class="form-group">
                            <label for="ms-nama"><?php esc_html_e( 'Nama Lengkap', 'test-wordpress' ); ?> <span class="req">*</span></label>
                            <input type="text" id="ms-nama" name="nama_lengkap" class="form-control-pill" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'test-wordpress' ); ?>" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-row-2col">
                            <div class="form-group">
                                <label for="ms-email"><?php esc_html_e( 'Email', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="email" id="ms-email" name="email" class="form-control-pill" placeholder="<?php esc_attr_e( 'nama@perusahaan.com', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="form-group">
                                <label for="ms-hp"><?php esc_html_e( 'No HP / WhatsApp', 'test-wordpress' ); ?> <span class="req">*</span></label>
                                <input type="tel" id="ms-hp" name="no_hp" class="form-control-pill" placeholder="<?php esc_attr_e( '0812xxxxxxxx', 'test-wordpress' ); ?>" required>
                                <span class="field-error" aria-live="polite"></span>
                            </div>
                        </div>

                        <div class="multistep-actions">
                            <button type="button" class="btn btn-outline btn-pill btn-prev-step" data-prev="1">
                                <svg class="btn-prev-step__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                                <span><?php esc_html_e( 'Kembali', 'test-wordpress' ); ?></span>
                            </button>
                            <button type="button" class="btn btn-primary btn-pill btn-next-step" data-next="3">
                                <span><?php esc_html_e( 'Selanjutnya', 'test-wordpress' ); ?></span>
                                <svg class="btn-next-step__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- LANGKAH 3: Jadwal & Konfirmasi -->
                    <div class="form-step" data-step="3" data-step-label="Jadwal & Konfirmasi">
                        <h3 class="multistep-section-heading"><?php esc_html_e( 'Jadwal & Catatan Tambahan', 'test-wordpress' ); ?></h3>

                        <div class="form-row-2col">
                            <div class="form-group">
                                <label for="ms-metode"><?php esc_html_e( 'Metode Pelatihan', 'test-wordpress' ); ?></label>
                                <select id="ms-metode" name="metode" class="form-control-pill">
                                    <option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
                                    <option value="Online">Online</option>
                                    <option value="In-House Training">In-House Training</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="ms-tanggal"><?php esc_html_e( 'Rencana Tanggal', 'test-wordpress' ); ?></label>
                                <input type="date" id="ms-tanggal" name="rencana_tanggal" class="form-control-pill">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="ms-pesan"><?php esc_html_e( 'Catatan / Pesan Tambahan', 'test-wordpress' ); ?></label>
                            <textarea id="ms-pesan" name="pesan" rows="3" class="form-control-rounded" placeholder="<?php esc_attr_e( 'Tuliskan lokasi atau kebutuhan khusus perusahaan Anda...', 'test-wordpress' ); ?>"></textarea>
                        </div>

                        <div class="multistep-actions">
                            <button type="button" class="btn btn-outline btn-pill btn-prev-step" data-prev="2">
                                <svg class="btn-prev-step__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                                <span><?php esc_html_e( 'Kembali', 'test-wordpress' ); ?></span>
                            </button>
                            <button type="submit" class="btn btn-primary btn-pill">
                                <?php esc_html_e( 'Kirim Pendaftaran', 'test-wordpress' ); ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();