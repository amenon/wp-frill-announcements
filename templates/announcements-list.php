<?php
/**
 * Template: Paginated announcements list.
 *
 * Variables available:
 *   $announcements array  List of announcement data arrays.
 *   $total         int    Total number of announcements (from API).
 *   $has_next      bool   Whether a next page exists.
 *   $next_url      string URL for the next page (empty if no next page).
 *   $prev_url      string URL for the previous page (empty if on first page).
 *   $is_first_page bool   Whether this is the first page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="frill-ann-wrap">

	<?php if ( empty( $announcements ) ) : ?>
		<p class="frill-ann-empty"><?php esc_html_e( 'No announcements found.', 'frill-announcements' ); ?></p>
	<?php else : ?>

		<div class="frill-ann-list">
			<?php foreach ( $announcements as $item ) :
				$name         = isset( $item['name'] ) ? $item['name'] : '';
				$content      = isset( $item['content_html'] ) ? $item['content_html'] : '';
				$categories   = isset( $item['categories'] ) && is_array( $item['categories'] ) ? $item['categories'] : [];
				$published    = isset( $item['published_at'] ) ? $item['published_at'] : '';
				$card_classes = '';
				$title_tag    = 'h2';
				$detail_url   = Frill_Shortcode::detail_url(
					isset( $item['slug'] ) ? $item['slug'] : '',
					isset( $item['idx'] ) ? $item['idx'] : ''
				);

				$date_display = '';
				if ( $published ) {
					$timestamp    = strtotime( $published );
					$date_display = $timestamp ? date_i18n( 'j M, Y', $timestamp ) : '';
				}

				include FRILL_ANN_DIR . 'templates/announcement-card.php';
			endforeach; ?>
		</div>

		<?php if ( $prev_url || $next_url ) : ?>
			<nav class="frill-ann-pagination" aria-label="<?php esc_attr_e( 'Announcements pagination', 'frill-announcements' ); ?>">

				<?php if ( $prev_url ) : ?>
					<a class="frill-ann-pagination__link frill-ann-pagination__link--prev"
					   href="<?php echo esc_url( $prev_url ); ?>"
					   rel="prev">
						&larr; <?php esc_html_e( 'Newer', 'frill-announcements' ); ?>
					</a>
				<?php else : ?>
					<span class="frill-ann-pagination__link frill-ann-pagination__link--prev frill-ann-pagination__link--disabled" aria-disabled="true">
						&larr; <?php esc_html_e( 'Newer', 'frill-announcements' ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $next_url ) : ?>
					<a class="frill-ann-pagination__link frill-ann-pagination__link--next"
					   href="<?php echo esc_url( $next_url ); ?>"
					   rel="next">
						<?php esc_html_e( 'Older', 'frill-announcements' ); ?> &rarr;
					</a>
				<?php else : ?>
					<span class="frill-ann-pagination__link frill-ann-pagination__link--next frill-ann-pagination__link--disabled" aria-disabled="true">
						<?php esc_html_e( 'Older', 'frill-announcements' ); ?> &rarr;
					</span>
				<?php endif; ?>

			</nav>
		<?php endif; ?>

	<?php endif; ?>

</div>
