<?php
/**
 * Template daftar Artikel (Blog Posts).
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
            <h1 class="inner-page-hero__title"><?php esc_html_e( 'Artikel & Edukasi K3', 'test-wordpress' ); ?></h1>
            <p class="inner-page-hero__sub"><?php esc_html_e( 'Wawasan terbaru seputar keselamatan kerja, sertifikasi, dan pengembangan kompetensi.', 'test-wordpress' ); ?></p>
        </div>
    </section>

    <section class="inner-page-content">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="article-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card reveal-on-scroll' ); ?>>
                            <a href="<?php the_permalink(); ?>" class="article-card__media">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
                                <?php else : ?>
                                    <div class="article-card__placeholder" aria-hidden="true">FRESH</div>
                                <?php endif; ?>
                            </a>
                            <div class="article-card__body">
                                <span class="article-card__date"><?php echo esc_html( get_the_date() ); ?></span>
                                <h2 class="article-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <p class="article-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
                                <a href="<?php the_permalink(); ?>" class="article-card__more">
                                    <?php esc_html_e( 'Baca Selengkapnya', 'test-wordpress' ); ?> &rarr;
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="catalog-pagination">
                    <?php
                    echo wp_kses_post(
                        paginate_links(
                            array(
                                'prev_text' => '&lsaquo;',
                                'next_text' => '&rsaquo;',
                            )
                        )
                    );
                    ?>
                </div>
            <?php else : ?>
                <div class="empty-state-box">
                    <h2><?php esc_html_e( 'Belum Ada Artikel', 'test-wordpress' ); ?></h2>
                    <p><?php esc_html_e( 'Artikel edukasi akan segera hadir. Silakan jelajahi program pelatihan kami.', 'test-wordpress' ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-pill">
                        <?php esc_html_e( 'Lihat Program Pelatihan', 'test-wordpress' ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
get_footer();