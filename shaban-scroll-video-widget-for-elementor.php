<?php
/**
 * Plugin Name: Shaban Scroll Video Widget for Elementor
 * Plugin URI: https://wordpress.org/plugins/shaban-scroll-video-widget-for-elementor/
 * Description: Adds an Elementor video widget that plays only when visible on screen and pauses when out of view.
 * Version: 1.0.1
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Elementor tested up to: 4.4.0
 * Author: Shaban
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shaban-scroll-video-widget-for-elementor
 * Domain Path: /languages
 *
 * @package Shaban_Scroll_Video_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'ESVW_VERSION' ) ) {
	define( 'ESVW_VERSION', '1.0.1' );
}

if ( ! defined( 'ESVW_FILE' ) ) {
	define( 'ESVW_FILE', __FILE__ );
}

if ( ! defined( 'ESVW_PATH' ) ) {
	define( 'ESVW_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'ESVW_URL' ) ) {
	define( 'ESVW_URL', plugin_dir_url( __FILE__ ) );
}

/**
 * Main plugin bootstrap class.
 */
final class Shaban_Scroll_Video_Widget_Plugin {

	/** Minimum supported Elementor version. */
	const MINIMUM_ELEMENTOR_VERSION = '3.5.0';

	/** Minimum supported PHP version. */
	const MINIMUM_PHP_VERSION = '7.4';

	/** Plugin instance. */
	private static $instance = null;

	/**
	 * Get plugin instance.
	 *
	 * @return Shaban_Scroll_Video_Widget_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		add_action( 'admin_menu', array( $this, 'register_admin_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_filter( 'plugin_row_meta', array( $this, 'row_meta' ), 10, 2 );
	}

	/**
	 * Add a "Rate this plugin" link to this plugin's row on the Plugins screen.
	 *
	 * @param string[] $links Links shown under the plugin description.
	 * @param string   $file  Plugin file path relative to the plugins folder.
	 * @return string[]
	 */
	public function row_meta( $links, $file ) {
		if ( plugin_basename( ESVW_FILE ) === $file ) {
			$links[] = '<a href="' . esc_url( 'https://wordpress.org/support/plugin/shaban-scroll-video-widget-for-elementor/reviews/#new-post' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Rate this plugin', 'shaban-scroll-video-widget-for-elementor' ) . ' <span style="color:#ffb900" aria-hidden="true">★★★★★</span></a>';
		}

		return $links;
	}

	/**
	 * Initialize Elementor integration.
	 */
	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return;
		}

		if ( version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_elementor_version' ) );
			return;
		}

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_php_version' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );
	}

	/**
	 * Register frontend scripts.
	 */
	public function register_scripts() {
		wp_register_script(
			'esvw-scroll-video-widget',
			ESVW_URL . 'assets/js/scroll-video-widget.js',
			array(),
			ESVW_VERSION,
			true
		);
	}

	/**
	 * Register frontend styles.
	 */
	public function register_styles() {
		wp_register_style(
			'esvw-scroll-video-widget',
			ESVW_URL . 'assets/css/scroll-video-widget.css',
			array(),
			ESVW_VERSION
		);
	}

	/**
	 * Register Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once ESVW_PATH . 'includes/widgets/class-scroll-video-widget.php';
		$widgets_manager->register( new \ESVW\Widgets\Scroll_Video_Widget() );
	}

	/**
	 * Register admin instructions page.
	 */
	public function register_admin_page() {
		add_options_page(
			esc_html__( 'Scroll Video Widget', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html__( 'Scroll Video Widget', 'shaban-scroll-video-widget-for-elementor' ),
			'manage_options',
			'shaban-scroll-video-widget-settings',
			array( $this, 'render_admin_page' )
		);
	}

	/**
	 * Enqueue admin page CSS only on this plugin page.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( 'settings_page_shaban-scroll-video-widget-settings' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'esvw-admin',
			ESVW_URL . 'assets/css/admin.css',
			array(),
			ESVW_VERSION
		);
	}

	/**
	 * Render admin instructions dashboard.
	 */
	public function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		require ESVW_PATH . 'includes/admin/class-admin-page.php';
		\ESVW\Admin\Admin_Page::render();
	}

	/**
	 * Elementor missing notice.
	 */
	public function admin_notice_missing_elementor() {
		if ( isset( $_GET['activate'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			unset( $_GET['activate'] );
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p><strong>%1$s</strong> %2$s</p></div>',
			esc_html__( 'Shaban Scroll Video Widget for Elementor', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html__( 'requires Elementor to be installed and activated.', 'shaban-scroll-video-widget-for-elementor' )
		);
	}

	/**
	 * Elementor minimum version notice.
	 */
	public function admin_notice_minimum_elementor_version() {
		printf(
			'<div class="notice notice-warning is-dismissible"><p><strong>%1$s</strong> %2$s %3$s %4$s</p></div>',
			esc_html__( 'Shaban Scroll Video Widget for Elementor', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html__( 'requires Elementor version', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html( self::MINIMUM_ELEMENTOR_VERSION ),
			esc_html__( 'or higher.', 'shaban-scroll-video-widget-for-elementor' )
		);
	}

	/**
	 * PHP minimum version notice.
	 */
	public function admin_notice_minimum_php_version() {
		printf(
			'<div class="notice notice-warning is-dismissible"><p><strong>%1$s</strong> %2$s %3$s %4$s</p></div>',
			esc_html__( 'Shaban Scroll Video Widget for Elementor', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html__( 'requires PHP version', 'shaban-scroll-video-widget-for-elementor' ),
			esc_html( self::MINIMUM_PHP_VERSION ),
			esc_html__( 'or higher.', 'shaban-scroll-video-widget-for-elementor' )
		);
	}
}

Shaban_Scroll_Video_Widget_Plugin::instance();
