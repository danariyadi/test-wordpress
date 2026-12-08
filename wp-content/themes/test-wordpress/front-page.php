<?php
/**
 * Template Halaman Utama: Program Pelatihan (Design 1.1).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Menangkap parameter pencarian/filter dari URL dengan aman (sanitized).
$search_keyword = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$filter_kat     = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
$filter_metode  = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
$filter_sertifikasi = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$filter_lokasi  = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
$filter_urutkan = isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : '';

$filter_kat = in_array( $filter_kat, array( 'k3-safety', 'manajemen' ), true ) ? $filter_kat : '';
$filter_metode = in_array( $filter_metode, array( 'online', 'offline' ), true ) ? $filter_metode : '';
$filter_sertifikasi = in_array( $filter_sertifikasi, array( 'sertifikasi', 'non-sertifikasi' ), true ) ? $filter_sertifikasi : '';
$filter_lokasi = in_array( $filter_lokasi, array( 'yogyakarta', 'jakarta' ), true ) ? $filter_lokasi : '';
$filter_urutkan = in_array( $filter_urutkan, array( 'terbaru', 'az' ), true ) ? $filter_urutkan : '';
$has_active_filters = '' !== trim( $search_keyword )
    || '' !== $filter_kat
    || '' !== $filter_metode
    || '' !== $filter_sertifikasi
    || '' !== $filter_lokasi
    || '' !== $filter_urutkan;

$custom_hero_url = get_theme_mod( 'fc_hero_bg_image' );
$default_hero    = file_exists( THEME_DIR . '/assets/images/hero-pelatihan.jpg' )
    ? THEME_URI . '/assets/images/hero-pelatihan.jpg'
    : '';
$final_hero_url  = $custom_hero_url ?: $default_hero;
$hero_bg_style   = $final_hero_url ? 'background-image: url(' . esc_url( $final_hero_url ) . ');' : '';
?>

<main id="primary" class="site-main">
    <!-- 1. HERO BANNER -->
    <section class="hero-catalog" style="<?php echo esc_attr( $hero_bg_style ); ?>">
        <div class="hero-catalog__overlay"></div>
        <div class="container hero-catalog__inner">
            <span class="hero-catalog__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'test-wordpress' ); ?></span>
            <h1 class="hero-catalog__title">
                <?php esc_html_e( 'Kembangkan Kompetensi, Siapkan', 'test-wordpress' ); ?><br>
                <?php esc_html_e( 'Diri untuk Tantangan Profesional', 'test-wordpress' ); ?>
            </h1>
        </div>
    </section>

    <!-- 2. SEARCH & FILTER BAR -->
    <section class="catalog-filter-section">
        <div class="container">
            <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="catalog-filter-form">
                <div class="catalog-search-row">
                    <div class="catalog-search-input-wrap">
                        <svg class="catalog-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                        <input
                            type="text"
                            name="q"
                            class="catalog-search-input"
                            value="<?php echo esc_attr( $search_keyword ); ?>"
                            placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'test-wordpress' ); ?>"
                            aria-label="<?php esc_attr_e( 'Cari pelatihan atau kompetensi', 'test-wordpress' ); ?>"
                        >
                        <button
                            type="button"
                            class="catalog-search-clear"
                            aria-label="<?php esc_attr_e( 'Hapus kata pencarian', 'test-wordpress' ); ?>"
                            <?php if ( '' === trim( $search_keyword ) ) : ?>
                                hidden
                            <?php endif; ?>
                        ><span aria-hidden="true">&times;</span></button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-pill catalog-search-btn">
                        <?php esc_html_e( 'Cari Pelatihan', 'test-wordpress' ); ?>
                    </button>
                </div>

                <div class="catalog-dropdowns-row">
                    <select name="kategori" class="filter-pill-select" aria-label="<?php esc_attr_e( 'Filter Kategori', 'test-wordpress' ); ?>">
                        <option value=""><?php esc_html_e( 'Kategori', 'test-wordpress' ); ?></option>
                        <option value="k3-safety" <?php selected( $filter_kat, 'k3-safety' ); ?>>K3 &amp; Safety</option>
                        <option value="manajemen" <?php selected( $filter_kat, 'manajemen' ); ?>>Manajemen</option>
                    </select>

                    <select name="metode" class="filter-pill-select" aria-label="<?php esc_attr_e( 'Filter Metode', 'test-wordpress' ); ?>">
                        <option value=""><?php esc_html_e( 'Metode', 'test-wordpress' ); ?></option>
                        <option value="online" <?php selected( $filter_metode, 'online' ); ?>>Online</option>
                        <option value="offline" <?php selected( $filter_metode, 'offline' ); ?>>Tatap Muka (Offline)</option>
                    </select>

                    <select name="sertifikasi" class="filter-pill-select" aria-label="<?php esc_attr_e( 'Filter Sertifikasi', 'test-wordpress' ); ?>">
                        <option value=""><?php esc_html_e( 'Sertifikasi', 'test-wordpress' ); ?></option>
                        <option value="sertifikasi" <?php selected( $filter_sertifikasi, 'sertifikasi' ); ?>>Sertifikasi</option>
                        <option value="non-sertifikasi" <?php selected( $filter_sertifikasi, 'non-sertifikasi' ); ?>>Non Sertifikasi</option>
                    </select>

                    <select name="lokasi" class="filter-pill-select" aria-label="<?php esc_attr_e( 'Filter Lokasi', 'test-wordpress' ); ?>">
                        <option value=""><?php esc_html_e( 'Lokasi', 'test-wordpress' ); ?></option>
                        <option value="yogyakarta" <?php selected( $filter_lokasi, 'yogyakarta' ); ?>>Yogyakarta</option>
                        <option value="jakarta" <?php selected( $filter_lokasi, 'jakarta' ); ?>>Jakarta</option>
                    </select>

                    <select name="urutkan" class="filter-pill-select" aria-label="<?php esc_attr_e( 'Urutkan', 'test-wordpress' ); ?>">
                        <option value=""><?php esc_html_e( 'Urutkan', 'test-wordpress' ); ?></option>
                        <option value="terbaru" <?php selected( $filter_urutkan, 'terbaru' ); ?>>Terbaru</option>
                        <option value="az" <?php selected( $filter_urutkan, 'az' ); ?>>Judul A-Z</option>
                    </select>
                </div>
                <p class="catalog-filter-status" role="status" aria-live="polite" hidden></p>
            </form>
        </div>
    </section>

    <div class="catalog-loading-modal" id="catalog-loading-modal" aria-hidden="true">
        <div class="catalog-loading-modal__backdrop"></div>
        <div class="catalog-loading-modal__content" role="dialog" aria-modal="true" aria-labelledby="catalog-loading-title" tabindex="-1">
            <span class="catalog-loading-modal__spinner" aria-hidden="true"></span>
            <p class="catalog-loading-modal__text" id="catalog-loading-title"><?php esc_html_e( 'Memuat data pelatihan...', 'test-wordpress' ); ?></p>
        </div>
    </div>

    <?php
    /**
     * Helper lokal sementara untuk merender section Sertifikasi / Non Sertifikasi.
     * Di Milestone 4, ini akan otomatis membaca Custom Post Type 'pelatihan' dari MySQL.
     */
    $render_catalog_section = function( $section_id, $heading, $section_class, $jenis_slug ) use ( $search_keyword, $filter_kat, $filter_metode, $filter_sertifikasi, $filter_lokasi, $filter_urutkan, $has_active_filters ) {
        if ( '' !== $filter_sertifikasi && $filter_sertifikasi !== $jenis_slug ) {
            return;
        }

        $has_cpt = post_type_exists( 'pelatihan' );
        $posts_found = array();

        if ( $has_cpt ) {
            $tax_query = array(
                'relation' => 'AND',
                array(
                    'taxonomy' => 'jenis_sertifikasi',
                    'field'    => 'slug',
                    'terms'    => $jenis_slug,
                ),
            );
            if ( '' !== $filter_kat ) {
                $tax_query[] = array(
                    'taxonomy' => 'kategori_pelatihan',
                    'field'    => 'slug',
                    'terms'    => $filter_kat,
                );
            }

            $meta_query = array();
            if ( 'online' === $filter_metode ) {
                $meta_query[] = array(
                    'key'     => '_fc_metode',
                    'value'   => 'Online',
                    'compare' => '=',
                );
            } elseif ( 'offline' === $filter_metode ) {
                $meta_query[] = array(
                    'key'     => '_fc_metode',
                    'value'   => 'Tatap Muka (Offline)',
                    'compare' => '=',
                );
            }
            if ( '' !== $filter_lokasi ) {
                $meta_query[] = array(
                    'key'     => '_fc_lokasi',
                    'value'   => 'yogyakarta' === $filter_lokasi ? 'Yogyakarta' : 'Jakarta',
                    'compare' => 'LIKE',
                );
            }

            $query_args = array(
                'post_type'      => 'pelatihan',
                'posts_per_page' => 12,
                's'              => $search_keyword,
                'tax_query'      => $tax_query,
                'orderby'        => 'az' === $filter_urutkan ? 'title' : 'date',
                'order'          => 'az' === $filter_urutkan ? 'ASC' : 'DESC',
            );
            if ( ! empty( $meta_query ) ) {
                $query_args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $meta_query );
            }

            $wp_q = new WP_Query( $query_args );
            if ( $wp_q->have_posts() ) {
                $posts_found = $wp_q->posts;
            }
            wp_reset_postdata();
        }
        ?>
        <section id="<?php echo esc_attr( $section_id ); ?>" class="catalog-section <?php echo esc_attr( $section_class ); ?>">
            <div class="container">
                <h2 class="catalog-section__title"><?php echo esc_html( $heading ); ?></h2>

                <div class="training-grid">
                    <?php
                    if ( ! empty( $posts_found ) ) {
                        foreach ( $posts_found as $post_item ) {
                            setup_postdata( $post_item );
                            $thumb_url = get_the_post_thumbnail_url( $post_item->ID, 'medium' );
                            $category_terms = get_the_terms( $post_item->ID, 'kategori_pelatihan' );
                            $category_names = ! is_wp_error( $category_terms ) && ! empty( $category_terms )
                                ? wp_list_pluck( $category_terms, 'name' )
                                : array();
                            get_template_part(
                                'template-parts/card-pelatihan',
                                null,
                                array(
                                    'title'    => get_the_title( $post_item->ID ),
                                    'url'      => get_permalink( $post_item->ID ),
                                    'badge'    => get_post_meta( $post_item->ID, '_fc_metode', true ) ?: 'Online',
                                    'category' => ! empty( $category_names ) ? implode( ', ', $category_names ) : __( 'Tanpa kategori', 'test-wordpress' ),
                                    'location' => get_post_meta( $post_item->ID, '_fc_lokasi', true ) ?: 'Yogyakarta',
                                    'date'     => get_post_meta( $post_item->ID, '_fc_tanggal', true ) ?: '12 September 2026',
                                    'image'    => $thumb_url ?: '',
                                )
                            );
                        }
                        wp_reset_postdata();
                    } elseif ( ! $has_active_filters ) {
                        // Data tampilan awal sesuai Design1.1.png sebelum CPT diisi di WP Admin
                        for ( $i = 1; $i <= 12; $i++ ) {
                            $sample_title = ( 'sertifikasi' === $jenis_slug && 1 === $i )
                                ? 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi...'
                                : 'Pelatihan Ahli K3 Umum';

                            get_template_part(
                                'template-parts/card-pelatihan',
                                null,
                                array(
                                    'title'    => $sample_title,
                                    'url'      => home_url( '/pelatihan/tkbt-tingkat-2/' ),
                                    'badge'    => 'Online',
                                    'category' => 'K3 & Safety',
                                    'location' => 'Yogyakarta',
                                    'date'     => '12 September 2026',
                                    'image'    => '',
                                )
                            );
                        }
                    } else {
                        echo '<p class="catalog-empty-state">' . esc_html__( 'Tidak ada pelatihan yang sesuai dengan pencarian atau filter.', 'test-wordpress' ) . '</p>';
                    }
                    ?>
                </div>

                <!-- Pagination Bulat -->
                <nav class="catalog-pagination" aria-label="<?php echo esc_attr( 'Navigasi Halaman ' . $heading ); ?>">
                    <a href="#" class="page-circle" aria-label="Sebelumnya">&lsaquo;</a>
                    <span class="page-circle is-active" aria-current="page">1</span>
                    <a href="#" class="page-circle">2</a>
                    <a href="#" class="page-circle">3</a>
                    <a href="#" class="page-circle">4</a>
                    <a href="#" class="page-circle">5</a>
                    <a href="#" class="page-circle" aria-label="Berikutnya">&rsaquo;</a>
                </nav>
            </div>
        </section>
        <?php
    };

    // 3. SECTION SERTIFIKASI (Latar Putih)
    $render_catalog_section( 'sertifikasi', __( 'Sertifikasi', 'test-wordpress' ), 'catalog-section--white', 'sertifikasi' );

    // 4. SECTION NON SERTIFIKASI (Latar #E8EEF8)
    $render_catalog_section( 'non-sertifikasi', __( 'Non Sertifikasi', 'test-wordpress' ), 'catalog-section--soft', 'non-sertifikasi' );
    ?>
</main>

<?php
get_footer();