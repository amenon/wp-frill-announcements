<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Frill_Shortcode {

	private $api;

	public function __construct( Frill_API $api ) {
		$this->api = $api;
	}

	public function register() {
		add_shortcode( 'frill_announcements', [ $this, 'render' ] );
	}

	/**
	 * Render the shortcode output.
	 *
	 * Dispatches to a single-announcement view when ?slug=&idx= are present,
	 * otherwise renders the paginated list.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output.
	 */
	public function render( $atts ) {
		$atts = shortcode_atts(
			[ 'per_page' => (int) get_option( 'frill_per_page', 10 ) ],
			$atts,
			'frill_announcements'
		);

		$per_page = max( 1, min( 50, (int) $atts['per_page'] ) );

		// Detect detail view: both slug and idx must be present.
		$slug = isset( $_GET['slug'] ) ? sanitize_text_field( wp_unslash( $_GET['slug'] ) ) : '';
		$idx  = isset( $_GET['idx'] ) ? sanitize_text_field( wp_unslash( $_GET['idx'] ) ) : '';

		if ( $slug && $idx ) {
			return $this->render_single( $idx, $slug );
		}

		return $this->render_list( $per_page );
	}

	/**
	 * Render the paginated announcements list using cursor-based pagination.
	 *
	 * URL scheme:
	 *   First page : (no params)
	 *   Next page  : ?after=END_CURSOR&trail=PREV1,PREV2,...
	 *   Prev page  : ?after=TRAIL_LAST&trail=PREV1,...,TRAIL_PREV_LAST
	 *
	 * @param int $per_page Items per page.
	 * @return string HTML output.
	 */
	private function render_list( $per_page ) {
		// Current cursor (empty = first page).
		$after = isset( $_GET['after'] ) ? sanitize_text_field( wp_unslash( $_GET['after'] ) ) : '';

		// Trail = comma-separated list of cursors for pages we've already visited,
		// oldest first. Allows going backwards.
		$trail_raw = isset( $_GET['trail'] ) ? sanitize_text_field( wp_unslash( $_GET['trail'] ) ) : '';
		$trail     = array_filter( explode( ',', $trail_raw ) );

		$result = $this->api->get_announcements( $per_page, $after );

		if ( is_wp_error( $result ) ) {
			return $this->render_error( $result->get_error_message() );
		}

		$announcements = $result['data'];
		$total         = $result['total'];
		$has_next      = $result['has_next'];
		$end_cursor    = $result['end_cursor'];

		// Build next-page URL: add current cursor to trail, set after=end_cursor.
		$next_trail = $trail;
		if ( $after ) {
			$next_trail[] = $after;
		}
		$next_url = $has_next ? self::list_url( $end_cursor, $next_trail ) : '';

		// Build prev-page URL: pop the last cursor from trail and use it as after.
		$prev_url = '';
		if ( ! empty( $trail ) ) {
			$prev_trail  = $trail;
			$prev_cursor = array_pop( $prev_trail );
			$prev_url    = self::list_url( $prev_cursor, $prev_trail );
		} elseif ( $after ) {
			// We're on page 2 with no trail — previous is page 1.
			$prev_url = self::list_url( '', [] );
		}

		$is_first_page = empty( $after );

		ob_start();
		include FRILL_ANN_DIR . 'templates/announcements-list.php';
		return ob_get_clean();
	}

	/**
	 * Render a single announcement detail view.
	 *
	 * @param string $idx  The announcement idx used for the API call.
	 * @param string $slug The slug (used only for the back-link and display).
	 * @return string HTML output.
	 */
	private function render_single( $idx, $slug ) {
		$announcement = $this->api->get_announcement( $idx );

		if ( is_wp_error( $announcement ) ) {
			return $this->render_error( $announcement->get_error_message() );
		}

		if ( empty( $announcement ) ) {
			return $this->render_error( __( 'Announcement not found.', 'frill-announcements' ) );
		}

		ob_start();
		include FRILL_ANN_DIR . 'templates/announcement-single.php';
		return ob_get_clean();
	}

	/**
	 * Render an error notice.
	 *
	 * @param string $message Error message.
	 * @return string HTML output.
	 */
	private function render_error( $message ) {
		return '<div class="frill-ann-error" role="alert">' . esc_html( $message ) . '</div>';
	}

	/**
	 * Build a paginated list URL using cursor-based navigation.
	 *
	 * @param string $after  Cursor for the page to display (empty = first page).
	 * @param array  $trail  Ordered list of previously visited cursors (for going back).
	 * @return string URL.
	 */
	public static function list_url( $after = '', $trail = [] ) {
		$base   = remove_query_arg( [ 'slug', 'idx', 'after', 'trail' ] );
		$params = [];

		if ( $after ) {
			$params['after'] = $after;
		}

		$trail = array_filter( (array) $trail );
		if ( ! empty( $trail ) ) {
			$params['trail'] = implode( ',', $trail );
		}

		return $params ? add_query_arg( $params, $base ) : $base;
	}

	/**
	 * Build a URL for a single announcement detail page.
	 *
	 * @param string $slug The announcement slug.
	 * @param string $idx  The announcement idx.
	 * @return string URL.
	 */
	public static function detail_url( $slug, $idx ) {
		$base = remove_query_arg( [ 'after', 'trail', 'slug', 'idx' ] );
		return add_query_arg(
			[
				'slug' => $slug,
				'idx'  => $idx,
			],
			$base
		);
	}
}
