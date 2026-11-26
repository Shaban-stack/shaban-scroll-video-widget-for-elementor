<?php
/**
 * Admin dashboard page.
 *
 * @package Shaban_Scroll_Video_Widget
 */

namespace ESVW\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Static admin page renderer.
 */
final class Admin_Page {

	/**
	 * Render dashboard content.
	 */
	public static function render() {
		?>
		<div class="wrap esvw-admin-wrap">
			<h1><?php esc_html_e( 'Shaban Scroll Video Widget for Elementor', 'shaban-scroll-video-widget-for-elementor' ); ?></h1>
			<p class="esvw-lead">
				<?php esc_html_e( 'A lightweight Elementor widget for videos that play only while visible on screen and pause when the visitor scrolls away.', 'shaban-scroll-video-widget-for-elementor' ); ?>
			</p>

			<div class="esvw-admin-grid">
				<section class="esvw-card">
					<h2><?php esc_html_e( 'How to use', 'shaban-scroll-video-widget-for-elementor' ); ?></h2>
					<ol>
						<li><?php esc_html_e( 'Open any page with Elementor.', 'shaban-scroll-video-widget-for-elementor' ); ?></li>
						<li><?php esc_html_e( 'Search for the widget named Scroll Play Video.', 'shaban-scroll-video-widget-for-elementor' ); ?></li>
						<li><?php esc_html_e( 'Choose a video source: YouTube, Vimeo, Dailymotion, self-hosted, or a direct MP4 URL.', 'shaban-scroll-video-widget-for-elementor' ); ?></li>
						<li><?php esc_html_e( 'Keep Muted enabled if you want browser autoplay to work reliably.', 'shaban-scroll-video-widget-for-elementor' ); ?></li>
						<li><?php esc_html_e( 'Choose the aspect ratio, height, object-fit, poster image, controls, loop, and visibility threshold.', 'shaban-scroll-video-widget-for-elementor' ); ?></li>
					</ol>
				</section>

				<section class="esvw-card">
					<h2><?php esc_html_e( 'Recommended settings', 'shaban-scroll-video-widget-for-elementor' ); ?></h2>
					<table class="widefat striped">
						<tbody>
							<tr>
								<th scope="row"><?php esc_html_e( 'Social post section', 'shaban-scroll-video-widget-for-elementor' ); ?></th>
								<td><?php esc_html_e( 'Aspect Ratio: 4:5 Post, Object Fit: Cover, Muted: Yes, Loop: Yes.', 'shaban-scroll-video-widget-for-elementor' ); ?></td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Hero/background style', 'shaban-scroll-video-widget-for-elementor' ); ?></th>
								<td><?php esc_html_e( 'Aspect Ratio: Custom Height, Height: 80–100vh, Object Fit: Cover.', 'shaban-scroll-video-widget-for-elementor' ); ?></td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Reel/story style', 'shaban-scroll-video-widget-for-elementor' ); ?></th>
								<td><?php esc_html_e( 'Aspect Ratio: 9:16 Reel / Story, Object Fit: Cover.', 'shaban-scroll-video-widget-for-elementor' ); ?></td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Bandwidth saving', 'shaban-scroll-video-widget-for-elementor' ); ?></th>
								<td><?php esc_html_e( 'Preload: Metadata or None. Avoid Auto unless the video is small.', 'shaban-scroll-video-widget-for-elementor' ); ?></td>
							</tr>
						</tbody>
					</table>
				</section>

				<section class="esvw-card">
					<h2><?php esc_html_e( 'Video source notes', 'shaban-scroll-video-widget-for-elementor' ); ?></h2>
					<p><?php esc_html_e( 'YouTube, Vimeo, and Dailymotion are supported through each platform\'s own official player API, so playback is controlled the same way it is when embedding directly on their sites.', 'shaban-scroll-video-widget-for-elementor' ); ?></p>
					<p><?php esc_html_e( 'Self-hosted and direct MP4 URLs work best with WordPress Media Library videos, Cloudflare R2 public MP4 URLs, Bunny direct MP4 URLs, and other direct MP4 links. Poster image and preload settings apply to these two sources only.', 'shaban-scroll-video-widget-for-elementor' ); ?></p>
				</section>
			</div>
		</div>
		<?php
	}
}
