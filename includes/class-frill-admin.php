<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Frill_Admin {

	const OPTION_GROUP = 'frill_announcements_settings';
	const OPTION_PAGE  = 'frill-announcements';

	public function register() {
		add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	public function add_menu_page() {
		add_options_page(
			__( 'Frill Announcements', 'frill-announcements' ),
			__( 'Frill Announcements', 'frill-announcements' ),
			'manage_options',
			self::OPTION_PAGE,
			[ $this, 'render_settings_page' ]
		);
	}

	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			'frill_api_key',
			[
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			]
		);

		register_setting(
			self::OPTION_GROUP,
			'frill_per_page',
			[
				'type'              => 'integer',
				'sanitize_callback' => [ $this, 'sanitize_per_page' ],
				'default'           => 10,
			]
		);

		register_setting(
			self::OPTION_GROUP,
			'frill_cache_ttl',
			[
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 15,
			]
		);

		add_settings_section(
			'frill_main_section',
			__( 'API Settings', 'frill-announcements' ),
			[ $this, 'render_section_description' ],
			self::OPTION_PAGE
		);

		add_settings_field(
			'frill_api_key',
			__( 'API Key', 'frill-announcements' ),
			[ $this, 'render_api_key_field' ],
			self::OPTION_PAGE,
			'frill_main_section'
		);

		add_settings_field(
			'frill_per_page',
			__( 'Announcements Per Page', 'frill-announcements' ),
			[ $this, 'render_per_page_field' ],
			self::OPTION_PAGE,
			'frill_main_section'
		);

		add_settings_field(
			'frill_cache_ttl',
			__( 'Cache Duration (minutes)', 'frill-announcements' ),
			[ $this, 'render_cache_ttl_field' ],
			self::OPTION_PAGE,
			'frill_main_section'
		);
	}

	public function render_section_description() {
		echo '<p>' . esc_html__( 'Configure your Frill API connection. Your API key can be found in your Frill account settings.', 'frill-announcements' ) . '</p>';
	}

	public function render_api_key_field() {
		$value = get_option( 'frill_api_key', '' );
		printf(
			'<input type="password" id="frill_api_key" name="frill_api_key" value="%s" class="regular-text" autocomplete="off" />',
			esc_attr( $value )
		);
		echo '<p class="description">' . esc_html__( 'Your Frill API key. Keep this secret.', 'frill-announcements' ) . '</p>';
	}

	public function render_per_page_field() {
		$value = (int) get_option( 'frill_per_page', 10 );
		printf(
			'<input type="number" id="frill_per_page" name="frill_per_page" value="%d" min="1" max="50" class="small-text" />',
			$value
		);
		echo '<p class="description">' . esc_html__( 'Number of announcements to show per page (1–50).', 'frill-announcements' ) . '</p>';
	}

	public function render_cache_ttl_field() {
		$value = (int) get_option( 'frill_cache_ttl', 15 );
		printf(
			'<input type="number" id="frill_cache_ttl" name="frill_cache_ttl" value="%d" min="0" class="small-text" />',
			$value
		);
		echo '<p class="description">' . esc_html__( 'How long to cache API responses (in minutes). Set to 0 to disable caching.', 'frill-announcements' ) . '</p>';
	}

	public function sanitize_per_page( $value ) {
		$value = absint( $value );
		return max( 1, min( 50, $value ) );
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php settings_errors( self::OPTION_GROUP ); ?>

			<form method="post" action="options.php">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::OPTION_PAGE );
				submit_button( __( 'Save Settings', 'frill-announcements' ) );
				?>
			</form>

			<hr />
			<h2><?php esc_html_e( 'Shortcode Usage', 'frill-announcements' ); ?></h2>
			<p><?php esc_html_e( 'Place the following shortcode on any page or post to display your announcements:', 'frill-announcements' ); ?></p>
			<code>[frill_announcements]</code>
			<p><?php esc_html_e( 'You can override the per-page count:', 'frill-announcements' ); ?></p>
			<code>[frill_announcements per_page="5"]</code>
		</div>
		<?php
	}
}
