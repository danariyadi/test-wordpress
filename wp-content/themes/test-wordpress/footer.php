<?php
/**
 * Footer template untuk tema Test WordPress (Fresh Consultant).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Kolom 1: Profil Perusahaan & Sertifikasi -->
            <div class="footer-col footer-col--brand">
                <div class="footer-logo">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                    <span class="brand-text-logo brand-text-logo--white">
                    <span class="brand-text-logo__top">FRESH</span>
                    <span class="brand-text-logo__bottom">Consultant</span>
                    </span>
                    <?php endif; ?>
                </div>

                <p class="footer-company-name">PT FRESH GALANG MANDIRI</p>
                <hr class="footer-divider">
                <p class="footer-address">
                    No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
                </p>
                <hr class="footer-divider">

                <?php
                $logo_alpk3 = get_theme_mod( 'fc_logo_alpk3' );
                $logo_iso_1 = get_theme_mod( 'fc_logo_iso_1' );
                $logo_iso_2 = get_theme_mod( 'fc_logo_iso_2' );
                ?>
                <div class="footer-certifications">
                    <div class="cert-group">
                        <span class="cert-label"><?php esc_html_e( 'Terdaftar di', 'test-wordpress' ); ?></span>
                        <div class="cert-badges">
                            <?php if ( $logo_alpk3 ) : ?>
                                <img src="<?php echo esc_url( $logo_alpk3 ); ?>" alt="ALPK3 Indonesia" class="cert-img-badge" loading="lazy">
                            <?php else : ?>
                                <span class="cert-pill">ALPK3 INDONESIA</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="cert-group">
                        <span class="cert-label"><?php esc_html_e( 'Tersertifikasi', 'test-wordpress' ); ?></span>
                        <div class="cert-badges">
                            <?php if ( $logo_iso_1 ) : ?>
                                <img src="<?php echo esc_url( $logo_iso_1 ); ?>" alt="Sertifikasi ISO 1" class="cert-img-badge cert-img-badge--round" loading="lazy">
                            <?php else : ?>
                                <span class="cert-circle">ISO 9001</span>
                            <?php endif; ?>

                            <?php if ( $logo_iso_2 ) : ?>
                                <img src="<?php echo esc_url( $logo_iso_2 ); ?>" alt="Sertifikasi ISO 2" class="cert-img-badge cert-img-badge--round" loading="lazy">
                            <?php else : ?>
                                <span class="cert-circle">ISO 45001</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: Navigasi -->
            <div class="footer-col footer-col--nav">
                <h3 class="footer-heading"><?php esc_html_e( 'Navigasi', 'test-wordpress' ); ?></h3>
                <?php
                if ( has_nav_menu( 'footer' ) ) {
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'container'      => false,
                        )
                    );
                } else {
                    ?>
                    <ul class="footer-menu">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'test-wordpress' ); ?></a></li>
                    </ul>
                    <?php
                }
                ?>
            </div>

            <!-- Kolom 3: Butuh Bantuan? -->
            <div class="footer-col footer-col--contact">
                <h3 class="footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'test-wordpress' ); ?></h3>
                <ul class="footer-contact-list">
                    <li>
                        <span class="contact-icon-circle" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                        <div>
                            <span class="contact-label"><?php esc_html_e( 'Kontak', 'test-wordpress' ); ?></span>
                            <a href="tel:+622744221986">(0274) 422-1986</a>
                        </div>
                    </li>
                    <li>
                        <span class="contact-icon-circle" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg>
                        </span>
                        <div>
                            <span class="contact-label"><?php esc_html_e( 'Email', 'test-wordpress' ); ?></span>
                            <a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">
                <?php echo esc_html( 'Copyright ' . gmdate( 'Y' ) . '. PT FRESH GALANG MANDIRI' ); ?>
            </p>
            <div class="footer-socials" aria-label="<?php esc_attr_e( 'Media Sosial', 'test-wordpress' ); ?>">
                <a href="#" aria-label="LinkedIn" class="social-circle">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M6.5 7H3v11h3.5V7ZM4.75 5.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM11 7H7.7v11H11v-5.8c0-1.53.29-3.01 2.18-3.01 1.87 0 1.89 1.74 1.89 3.11V18h3.3v-6.43c0-3.16-.68-5.59-4.37-5.59-1.77 0-2.96.97-3.45 1.89H11V7Z"/></svg>
                </a>
                <a href="#" aria-label="Instagram" class="social-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
                <a href="#" aria-label="Facebook" class="social-circle">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.2V10H8v3h2.4v8h3.1Z"/></svg>
                </a>
                <a href="#" aria-label="YouTube" class="social-circle">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 8a3 3 0 0 0-2.1-2.1C18 5.4 12 5.4 12 5.4s-6 0-7.9.5A3 3 0 0 0 2 8a31 31 0 0 0-.5 4 31 31 0 0 0 .5 4 3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5A3 3 0 0 0 22 16a31 31 0 0 0 .5-4 31 31 0 0 0-.5-4ZM10 15.5v-7l6 3.5-6 3.5Z"/></svg>
                </a>
                <a href="#" aria-label="TikTok" class="social-circle">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.6 7.4c-1.2-.1-2.3-.7-3.1-1.6-.6-.7-.9-1.5-1-2.4V3h-3.3v12.7c0 1.4-1.1 2.5-2.5 2.5s-2.5-1.1-2.5-2.5 1.1-2.5 2.5-2.5c.3 0 .6.1.9.2V10c-.3 0-.6-.1-.9-.1-3.2 0-5.8 2.6-5.8 5.8s2.6 5.8 5.8 5.8 5.8-2.6 5.8-5.8V9.2c1.2.9 2.6 1.5 4.1 1.6V7.5Z"/></svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<button type="button" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'test-wordpress' ); ?>">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M18 15l-6-6-6 6"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>