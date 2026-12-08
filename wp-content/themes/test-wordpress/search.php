<?php
/**
 * Template Hasil Pencarian Global (Search Overlay).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main inner-page">
    <section class="inner-page-hero">
        <div class="container">
            <h1 class="inner-page-hero__title">
                <?php
                printf(
                    /* translators: %s: kata kunci pencarian */
                    esc_html__( 'Hasil Pencarian: "%s"', 'test-wordpress' ),
                    esc_html( get_search_query() )
                );
                ?>
            </h1>
        </div>
    </section>

    <section class="inner-page-content">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="training-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php
                        get_template_part(
                            'template-parts/card-pelatihan',
                            null,
                            array(
                                'title'    => get_the_title(),
                                'url'      => get_permalink(),
                                'badge'    => get_post_meta( get_the_ID(), '_fc_metode', true ) ?: ( 'pelatihan' === get_post_type() ? 'Online' : 'Artikel' ),
                                'category' => ( 'pelatihan' === get_post_type() ) ? 'K3 & Safety' : 'Artikel',
                                'location' => get_post_meta( get_the_ID(), '_fc_lokasi', true ) ?: 'Yogyakarta',
                                'date'     => get_post_meta( get_the_ID(), '_fc_tanggal', true ) ?: get_the_date(),
                                'image'    => get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ?: '',
                            )
                        );
                        ?>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <div class="empty-state-box">
                    <h2><?php esc_html_e( 'Data Tidak Ditemukan', 'test-wordpress' ); ?></h2>
                    <p><?php esc_html_e( 'Maaf, tidak ada pelatihan atau artikel yang cocok dengan kata kunci tersebut. Coba kata kunci lain seperti "K3" atau "Sertifikasi".', 'test-wordpress' ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-pill">
                        <?php esc_html_e( 'Kembali ke Program Pelatihan', 'test-wordpress' ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();