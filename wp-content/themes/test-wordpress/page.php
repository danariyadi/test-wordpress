<?php
/**
 * Template untuk halaman statis WordPress (Tentang Kami, Aktivitas, Kontak).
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
            <div class="container">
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