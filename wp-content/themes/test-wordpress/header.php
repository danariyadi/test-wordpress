<?php
/**
 * Header template untuk tema Test WordPress (Fresh Consultant).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Halaman utama (Design 1.1) memakai header transparan; halaman lain memakai header putih.
$is_transparent_header = ( is_front_page() || is_post_type_archive( 'pelatihan' ) );
$header_class          = $is_transparent_header ? 'site-header site-header--transparent' : 'site-header site-header--solid';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Langsung ke konten', 'test-wordpress' ); ?>
</a>

<header id="masthead" class="<?php echo esc_attr( $header_class ); ?>">
    <div class="container header-inner">
        <!-- Logo -->
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-text-logo" rel="home">
                    <span class="brand-text-logo__top">FRESH</span>
                    <span class="brand-text-logo__bottom">Consultant</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Navigasi Desktop -->
        <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'test-wordpress' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'menu_class'     => 'nav-menu',
                        'container'      => false,
                    )
                );
            } else {
                ?>
                <ul id="primary-menu" class="nav-menu">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'test-wordpress' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'test-wordpress' ); ?></a></li>
                    <li class="menu-item-has-children">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php esc_html_e( 'Pelatihan', 'test-wordpress' ); ?>
                            <svg class="nav-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url( home_url( '/#sertifikasi' ) ); ?>"><?php esc_html_e( 'Program Sertifikasi', 'test-wordpress' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/#non-sertifikasi' ) ); ?>"><?php esc_html_e( 'Program Non Sertifikasi', 'test-wordpress' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/pendaftaran-pelatihan/' ) ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'test-wordpress' ); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'test-wordpress' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'test-wordpress' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'test-wordpress' ); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <!-- Aksi Kanan -->
        <div class="header-actions">
            <button type="button" class="btn-icon-search" id="open-search-overlay" aria-label="<?php esc_attr_e( 'Buka pencarian', 'test-wordpress' ); ?>" aria-expanded="false">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
            </button>

            <a href="<?php echo esc_url( home_url( '/pendaftaran-pelatihan/' ) ); ?>" class="btn btn-primary btn-pill header-cta">
                <?php esc_html_e( 'Hubungi Kami', 'test-wordpress' ); ?>
            </a>

            <button type="button" class="hamburger-btn" id="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Buka menu navigasi', 'test-wordpress' ); ?>" aria-expanded="false" aria-controls="mobile-drawer">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<?php get_template_part( 'template-parts/modal-notifikasi' ); ?>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer__backdrop" id="mobile-drawer-backdrop"></div>
    <div class="mobile-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu Mobile', 'test-wordpress' ); ?>">
        <div class="mobile-drawer__header">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-text-logo" rel="home">
                    <span class="brand-text-logo__top">FRESH</span>
                    <span class="brand-text-logo__bottom">Consultant</span>
                </a>
            <?php endif; ?>
            <button type="button" class="mobile-drawer__close" id="mobile-drawer-close" aria-label="<?php esc_attr_e( 'Tutup menu', 'test-wordpress' ); ?>">&times;</button>
        </div>
        <nav class="mobile-drawer__nav" aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'test-wordpress' ); ?>">
            <ul class="mobile-nav-list">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'test-wordpress' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'test-wordpress' ); ?></a></li>
                <li>
                    <button type="button" class="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-training-submenu">
                        <?php esc_html_e( 'Pelatihan', 'test-wordpress' ); ?>
                        <svg class="mobile-nav-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <ul id="mobile-training-submenu" class="mobile-nav-submenu" hidden>
                        <li><a href="<?php echo esc_url( home_url( '/#sertifikasi' ) ); ?>"><?php esc_html_e( 'Program Sertifikasi', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#non-sertifikasi' ) ); ?>"><?php esc_html_e( 'Program Non Sertifikasi', 'test-wordpress' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/pendaftaran-pelatihan/' ) ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'test-wordpress' ); ?></a></li>
                    </ul>
                </li>
                <li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'test-wordpress' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'test-wordpress' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'test-wordpress' ); ?></a></li>
            </ul>
            <a href="<?php echo esc_url( home_url( '/pendaftaran-pelatihan/' ) ); ?>" class="btn btn-primary btn-pill mobile-drawer__cta">
                <?php esc_html_e( 'Hubungi Kami', 'test-wordpress' ); ?>
            </a>
        </nav>
    </div>
</div>

<!-- Search Overlay -->
<div id="search-overlay" class="search-overlay" aria-hidden="true">
    <div class="search-overlay__backdrop" id="close-search-backdrop"></div>
    <div class="search-overlay__box" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pencarian Website', 'test-wordpress' ); ?>">
        <button type="button" class="search-overlay__close" id="close-search-overlay" aria-label="<?php esc_attr_e( 'Tutup pencarian', 'test-wordpress' ); ?>">&times;</button>
        <form role="search" method="get" class="search-overlay__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <label for="overlay-search-input" class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan atau artikel:', 'test-wordpress' ); ?></label>
            <input type="search" id="overlay-search-input" class="search-overlay__input" placeholder="<?php esc_attr_e( 'Ketik kata kunci pelatihan atau artikel...', 'test-wordpress' ); ?>" value="<?php echo get_search_query(); ?>" name="s" required>
            <button type="submit" class="btn btn-primary btn-pill"><?php esc_html_e( 'Cari', 'test-wordpress' ); ?></button>
        </form>
    </div>
</div>