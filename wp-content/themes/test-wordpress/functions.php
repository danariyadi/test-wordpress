<?php
/**
 * Fungsi utama dan konfigurasi tema Test WordPress.
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Keamanan: mencegah akses langsung ke file PHP melalui URL.
}

define( 'THEME_VERSION', '1.0.15' );
define( 'THEME_DIR', get_template_directory() );
define( 'THEME_URI', get_template_directory_uri() );

/**
 * 1. Pengaturan fitur tema WordPress (Theme Support & Menu).
 */
function test_wordpress_setup() {
    // Membiarkan WordPress mengatur tag <title> secara otomatis.
    add_theme_support( 'title-tag' );

    // Mengaktifkan Featured Image (Thumbnail) untuk postingan & pelatihan.
    add_theme_support( 'post-thumbnails' );

    // Mengaktifkan fitur Custom Logo agar logo bisa diganti dari Dashboard.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 48,
            'width'       => 180,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // Menggunakan markup HTML5 modern untuk form search, galeri, dll.
    add_theme_support(
        'html5',
        array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
    );

    // Mendaftarkan lokasi menu navigasi dinamis (Header & Footer).
    register_nav_menus(
        array(
            'primary' => esc_html__( 'Menu Utama (Header)', 'test-wordpress' ),
            'footer'  => esc_html__( 'Menu Navigasi (Footer)', 'test-wordpress' ),
        )
    );
}
add_action( 'after_setup_theme', 'test_wordpress_setup' );

/**
 * 2. Memuat CSS, Google Fonts, dan JavaScript secara aman.
 */
function test_wordpress_enqueue_assets() {
    // Memuat Google Font Plus Jakarta Sans sesuai referensi desain.
    wp_enqueue_style(
        'test-wordpress-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Memuat style.css utama.
    wp_enqueue_style(
        'test-wordpress-style',
        get_stylesheet_uri(),
        array(),
        THEME_VERSION
    );

    // Memuat CSS modular hanya jika filenya sudah ada (mencegah error 404).
    $css_files = array(
        'test-wordpress-main'       => '/assets/css/main.css',
        'test-wordpress-responsive' => '/assets/css/responsive.css',
        'test-wordpress-animations' => '/assets/css/animations.css',
    );

    foreach ( $css_files as $handle => $relative_path ) {
        if ( file_exists( THEME_DIR . $relative_path ) ) {
            wp_enqueue_style(
                $handle,
                THEME_URI . $relative_path,
                array( 'test-wordpress-style' ),
                THEME_VERSION
            );
        }
    }

    // Memuat JavaScript Vanilla di footer (parameter terakhir = true).
    if ( file_exists( THEME_DIR . '/assets/js/main.js' ) ) {
        wp_enqueue_script(
            'test-wordpress-main-js',
            THEME_URI . '/assets/js/main.js',
            array(),
            THEME_VERSION,
            true
        );
    }
    if ( file_exists( THEME_DIR . '/assets/js/form-validation.js' ) ) {
        wp_enqueue_script(
            'test-wordpress-form-js',
            THEME_URI . '/assets/js/form-validation.js',
            array(),
            THEME_VERSION,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'test_wordpress_enqueue_assets' );

/**
 * 3. Memuat Custom Post Type Pelatihan.
 */
require_once THEME_DIR . '/inc/cpt-pelatihan.php';

/**
 * 4. Pengaturan Customizer untuk Gambar Background Hero.
 */
function fc_customize_register( $wp_customize ) {
    $wp_customize->add_section(
        'fc_hero_section',
        array(
            'title'    => __( 'Hero Program Pelatihan', 'test-wordpress' ),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting(
        'fc_hero_bg_image',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'fc_hero_bg_image',
            array(
                'label'   => __( 'Upload Gambar Background Hero', 'test-wordpress' ),
                'section' => 'fc_hero_section',
            )
        )
    );
    // Section Footer & Logo Sertifikasi
    $wp_customize->add_section(
        'fc_footer_cert_section',
        array(
            'title'    => __( 'Footer & Logo Sertifikasi', 'test-wordpress' ),
            'priority' => 35,
        )
    );

    $cert_logos = array(
        'fc_logo_alpk3' => __( 'Logo ALPK3 Indonesia (Terdaftar di)', 'test-wordpress' ),
        'fc_logo_iso_1' => __( 'Logo ISO 1 (Tersertifikasi)', 'test-wordpress' ),
        'fc_logo_iso_2' => __( 'Logo ISO 2 (Tersertifikasi)', 'test-wordpress' ),
    );

    foreach ( $cert_logos as $setting_id => $label ) {
        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            )
        );
        $wp_customize->add_control(
            new WP_Customize_Image_Control(
                $wp_customize,
                $setting_id,
                array(
                    'label'   => $label,
                    'section' => 'fc_footer_cert_section',
                )
            )
        );
    }
}
add_action( 'customize_register', 'fc_customize_register' );

require_once THEME_DIR . '/inc/form-handler.php';