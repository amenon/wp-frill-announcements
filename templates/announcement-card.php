<?php
/**
 * Partial: Single announcement card.
 *
 * Variables expected (caller must set before including):
 *   $name         string  Announcement title.
 *   $content      string  Full HTML content.
 *   $categories   array   Category objects with 'name' and 'color' keys.
 *   $date_display string  Pre-formatted date string (e.g. "17 Mar, 2026").
 *   $published    string  Raw published_at value for the datetime attribute.
 *   $card_classes string  Optional extra CSS classes for the card wrapper.
 *   $title_tag    string  HTML tag to use for the title ('h1' or 'h2').
 *   $detail_url   string  Optional URL — wraps the title in a link when set.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card_classes = isset( $card_classes ) ? $card_classes : '';
$title_tag    = isset( $title_tag ) ? $title_tag : 'h2';
$detail_url   = isset( $detail_url ) ? $detail_url : '';
?>
<div class="frill-ann-card<?php echo $card_classes ? ' ' . esc_attr( $card_classes ) : ''; ?>">

	<div class="frill-ann-card__meta">
		<?php if ( ! empty( $date_display ) ) : ?>
			<time class="frill-ann-card__date" datetime="<?php echo esc_attr( $published ); ?>">
				<?php echo esc_html( $date_display ); ?>
			</time>
		<?php endif; ?>

		<?php foreach ( $categories as $cat ) : ?>
			<span class="frill-ann-badge" style="--badge-color: <?php echo esc_attr( isset( $cat['color'] ) ? $cat['color'] : '#6c757d' ); ?>">
				<?php echo esc_html( isset( $cat['name'] ) ? $cat['name'] : '' ); ?>
			</span>
		<?php endforeach; ?>
	</div>

	<?php if ( $name ) : ?>
		<<?php echo esc_attr( $title_tag ); ?> class="frill-ann-card__title">
			<?php if ( $detail_url ) : ?>
				<a href="<?php echo esc_url( $detail_url ); ?>"><?php echo esc_html( $name ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $name ); ?>
			<?php endif; ?>
		</<?php echo esc_attr( $title_tag ); ?>>
	<?php endif; ?>

	<?php if ( $content ) : ?>
		<div class="frill-ann-card__content">
			<?php echo wp_kses_post( $content ); ?>
		</div>
	<?php endif; ?>

</div>
