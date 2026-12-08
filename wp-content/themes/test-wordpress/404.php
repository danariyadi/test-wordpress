<?php
/**
 * Template Halaman 404 (Not Found).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main inner-page">
    <section class="inner-page-content">
        <div class="container">
            <div class="empty-state-box error-404-box">
                <span class="error-404-code">404</span>
                <h1><?php esc_html_e( 'Halaman Tidak Ditemukan', 'test-wordpress' ); ?></h1>
                <p><?php esc_html_e( 'Maaf, halaman yang Anda cari mungkin telah dipindahkan atau alamat URL-nya kurang tepat.', 'test-wordpress' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-pill">
                    <?php esc_html_e( 'Kembali ke Beranda', 'test-wordpress' ); ?>
                </a>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();