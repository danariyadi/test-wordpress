<?php
/**
 * Template Detail Artikel standar WordPress.
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main inner-page">
    <?php while ( have_posts() ) : the_post(); ?>
        <section class="inner-page-hero">
            <div class="container container--narrow">
                <p class="breadcrumb-simple">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'test-wordpress' ); ?></a> /
                    <span><?php echo esc_html( get_the_date() ); ?></span>
                </p>
                <h1 class="inner-page-hero__title"><?php the_title(); ?></h1>
            </div>
        </section>

        <section class="inner-page-content">
            <div class="container container--narrow">
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="page-featured-media">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="detail-prose">
                        <?php the_content(); ?>
                    </div>
                </article>
            </div>
        </section>
    <?php endwhile; ?>
</main>

<?php
get_footer();