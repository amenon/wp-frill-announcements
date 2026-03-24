<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Frill_API {

	const BASE_URL = 'https://api.frill.co/v1/';

	private $api_key;
	private $cache_ttl;

	public function __construct() {
		$this->api_key   = get_option( 'frill_api_key', '' );
		$this->cache_ttl = (int) get_option( 'frill_cache_ttl', 15 );
	}

	/**
	 * Fetch a page of published announcements using cursor-based pagination.
	 *
	 * @param int    $per_page Items per page.
	 * @param string $after    Cursor returned by a previous response (empty = first page).
	 * @return array|WP_Error {
	 *     @type array  $data        Array of announcement objects.
	 *     @type int    $total       Total number of announcements.
	 *     @type bool   $has_next    Whether another page exists.
	 *     @type string $end_cursor  Cursor to pass as $after for the next page.
	 * }
	 */
	public function get_announcements( $per_page = 10, $after = '' ) {
		$cache_key = 'frill_announcements_' . md5( $per_page . '_' . $after );

		if ( $this->cache_ttl > 0 ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached ) {
				return $cached;
			}
		}

		$params = [ 'limit' => $per_page ];
		if ( $after ) {
			$params['after'] = $after;
		}

		$url      = add_query_arg( $params, self::BASE_URL . 'announcements' );
		$response = $this->request( $url );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$data       = isset( $response['data'] ) ? $response['data'] : [];
		$pagination = isset( $response['pagination'] ) ? $response['pagination'] : [];

		// Filter to only published announcements (API may return drafts).
		$data = array_filter( $data, function( $item ) {
			return ! empty( $item['is_published'] );
		} );
		$data = array_values( $data );

		$result = [
			'data'       => $data,
			'total'      => isset( $pagination['total'] ) ? (int) $pagination['total'] : count( $data ),
			'has_next'   => ! empty( $pagination['hasNextPage'] ),
			'end_cursor' => isset( $pagination['endCursor'] ) ? $pagination['endCursor'] : '',
		];

		if ( $this->cache_ttl > 0 ) {
			set_transient( $cache_key, $result, $this->cache_ttl * MINUTE_IN_SECONDS );
		}

		return $result;
	}

	/**
	 * Fetch a single announcement by its idx.
	 *
	 * @param string $idx The announcement idx.
	 * @return array|WP_Error Announcement data array, or WP_Error on failure.
	 */
	public function get_announcement( $idx ) {
		$cache_key = "frill_announcement_{$idx}";

		if ( $this->cache_ttl > 0 ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached ) {
				return $cached;
			}
		}

		$url      = self::BASE_URL . 'announcements/' . rawurlencode( $idx );
		$response = $this->request( $url );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$announcement = isset( $response['data'] ) ? $response['data'] : $response;

		if ( $this->cache_ttl > 0 ) {
			set_transient( $cache_key, $announcement, $this->cache_ttl * MINUTE_IN_SECONDS );
		}

		return $announcement;
	}

	/**
	 * Clear all cached announcement transients.
	 */
	public function flush_cache() {
		global $wpdb;
		$wpdb->query(
			"DELETE FROM {$wpdb->options}
			 WHERE option_name LIKE '_transient_frill_announcement%'
			    OR option_name LIKE '_transient_timeout_frill_announcement%'"
		);
	}

	/**
	 * Make an authenticated GET request to the Frill API.
	 *
	 * @param string $url Full URL to request.
	 * @return array|WP_Error Decoded JSON body, or WP_Error.
	 */
	private function request( $url ) {
		if ( empty( $this->api_key ) ) {
			return new WP_Error(
				'frill_no_api_key',
				__( 'Frill API key is not configured. Please set it in Settings > Frill Announcements.', 'frill-announcements' )
			);
		}

		$response = wp_remote_get(
			$url,
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $this->api_key,
					'Accept'        => 'application/json',
				],
				'timeout' => 15,
			]
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		$body        = wp_remote_retrieve_body( $response );

		if ( $status_code < 200 || $status_code >= 300 ) {
			return new WP_Error(
				'frill_api_error',
				sprintf(
					/* translators: %d: HTTP status code */
					__( 'Frill API returned status %d.', 'frill-announcements' ),
					$status_code
				)
			);
		}

		$decoded = json_decode( $body, true );

		if ( null === $decoded ) {
			return new WP_Error( 'frill_invalid_json', __( 'Frill API returned invalid JSON.', 'frill-announcements' ) );
		}

		return $decoded;
	}
}
