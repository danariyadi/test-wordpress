<?php
/**
 * Komponen kartu pelatihan reusable (Design 1.1 & Design 1.2).
 *
 * @package Test_WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Menerima data dari pemanggil (get_template_part args) atau fallback default.
$card_title    = $args['title'] ?? get_the_title();
$card_url      = $args['url'] ?? get_permalink();
$card_badge    = $args['badge'] ?? 'Online';
$card_badge    = 'Tatap Muka (Offline)' === $card_badge ? 'Offline' : $card_badge;
$card_category = $args['category'] ?? 'K3 & Safety';
$card_location = $args['location'] ?? 'Yogyakarta';
$card_date     = $args['date'] ?? '12 September 2026';
$card_image    = $args['image'] ?? '';
?>

<article class="training-card reveal-on-scroll">
    <a href="<?php echo esc_url( $card_url ); ?>" class="training-card__link">
        <div class="training-card__media">
            <span class="training-card__badge"><?php echo esc_html( $card_badge ); ?></span>
            <?php if ( ! empty( $card_image ) ) : ?>
                <img src="<?php echo esc_url( $card_image ); ?>" alt="<?php echo esc_attr( $card_title ); ?>" loading="lazy" width="112" height="96">
            <?php elseif ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
            <?php else : ?>
                <div class="training-card__placeholder" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
            <?php endif; ?>
        </div>

        <div class="training-card__body">
            <h3 class="training-card__title"><?php echo esc_html( $card_title ); ?></h3>
            <p class="training-card__meta">
                <?php echo esc_html( $card_category . ' | ' . $card_location ); ?>
            </p>
            <p class="training-card__date">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span><?php echo esc_html( $card_date ); ?></span>
            </p>
        </div>
    </a>
</article>