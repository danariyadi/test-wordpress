<?php
/**
 * Template cadangan utama (fallback)
 *
 * @package Test_WordPress
 */

get_header();
?>

<main id="primary" class="site-main container" style="padding: 4rem 1.5rem;">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e( 'Belum ada konten yang tersedia.', 'test-wordpress' ); ?></p>
    <?php endif; ?>
</main>

<?php
get_footer();