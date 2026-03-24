<?php
/**
 * Template: Single announcement detail view.
 *
 * Variables available:
 *   $announcement array  The announcement data array.
 *   $slug         string The announcement slug (from URL param).
 *   $idx          string The announcement idx (from URL param).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name         = isset( $announcement['name'] ) ? $announcement['name'] : '';
$content      = isset( $announcement['content_html'] ) ? $announcement['content_html'] : '';
$categories   = isset( $announcement['categories'] ) && is_array( $announcement['categories'] ) ? $announcement['categories'] : [];
$published    = isset( $announcement['published_at'] ) ? $announcement['published_at'] : '';
$card_classes = 'frill-ann-card--single';
$title_tag    = 'h1';
$back_url     = Frill_Shortcode::list_url();

$date_display = '';
if ( $published ) {
	$timestamp    = strtotime( $published );
	$date_display = $timestamp ? date_i18n( 'j M, Y', $timestamp ) : '';
}
?>

<div class="frill-ann-wrap frill-ann-single">

	<a class="frill-ann-back" href="<?php echo esc_url( $back_url ); ?>">
		&larr; <?php esc_html_e( 'Back to all announcements', 'frill-announcements' ); ?>
	</a>

	<?php include FRILL_ANN_DIR . 'templates/announcement-card.php'; ?>

</div>
