<?php
namespace ESVW\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Utils;

class Scroll_Video_Widget extends Widget_Base {

    public function get_name() {
        return 'esvw_scroll_video';
    }

    public function get_title() {
        return esc_html__( 'Scroll Play Video', 'shaban-scroll-video-widget-for-elementor' );
    }

    public function get_icon() {
        return 'eicon-video-camera';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_keywords() {
        return [ 'video', 'scroll', 'autoplay', 'pause', 'viewport', 'mp4', 'background', 'youtube', 'vimeo', 'dailymotion' ];
    }

    public function get_script_depends() {
        return [ 'esvw-scroll-video-widget' ];
    }

    public function get_style_depends() {
        return [ 'esvw-scroll-video-widget' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_video',
            [ 'label' => esc_html__( 'Video', 'shaban-scroll-video-widget-for-elementor' ) ]
        );

        $this->add_control(
            'video_source',
            [
                'label'   => esc_html__( 'Source', 'shaban-scroll-video-widget-for-elementor' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'self_hosted',
                'options' => [
                    'youtube'      => esc_html__( 'YouTube', 'shaban-scroll-video-widget-for-elementor' ),
                    'vimeo'        => esc_html__( 'Vimeo', 'shaban-scroll-video-widget-for-elementor' ),
                    'dailymotion'  => esc_html__( 'Dailymotion', 'shaban-scroll-video-widget-for-elementor' ),
                    'self_hosted'  => esc_html__( 'Self Hosted', 'shaban-scroll-video-widget-for-elementor' ),
                    'external_url' => esc_html__( 'External MP4 URL', 'shaban-scroll-video-widget-for-elementor' ),
                ],
            ]
        );

        $this->add_control(
            'youtube_url',
            [
                'label'       => esc_html__( 'YouTube Link', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://www.youtube.com/watch?v=...', 'shaban-scroll-video-widget-for-elementor' ),
                'condition'   => [ 'video_source' => 'youtube' ],
                'dynamic'     => [ 'active' => true ],
                'options'     => false,
            ]
        );

        $this->add_control(
            'vimeo_url',
            [
                'label'       => esc_html__( 'Vimeo Link', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://vimeo.com/...', 'shaban-scroll-video-widget-for-elementor' ),
                'condition'   => [ 'video_source' => 'vimeo' ],
                'dynamic'     => [ 'active' => true ],
                'options'     => false,
            ]
        );

        $this->add_control(
            'dailymotion_url',
            [
                'label'       => esc_html__( 'Dailymotion Link', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://www.dailymotion.com/video/...', 'shaban-scroll-video-widget-for-elementor' ),
                'condition'   => [ 'video_source' => 'dailymotion' ],
                'dynamic'     => [ 'active' => true ],
                'options'     => false,
            ]
        );

        $this->add_control(
            'hosted_video',
            [
                'label'      => esc_html__( 'Choose Video', 'shaban-scroll-video-widget-for-elementor' ),
                'type'       => Controls_Manager::MEDIA,
                'media_types' => [ 'video' ],
                'condition'  => [ 'video_source' => 'self_hosted' ],
            ]
        );

        $this->add_control(
            'external_video_url',
            [
                'label'       => esc_html__( 'Video URL', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://example.com/video.mp4', 'shaban-scroll-video-widget-for-elementor' ),
                'condition'   => [ 'video_source' => 'external_url' ],
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'poster',
            [
                'label'     => esc_html__( 'Poster Image', 'shaban-scroll-video-widget-for-elementor' ),
                'type'      => Controls_Manager::MEDIA,
                'default'   => [ 'url' => Utils::get_placeholder_image_src() ],
                'condition' => [ 'video_source' => [ 'self_hosted', 'external_url' ] ],
            ]
        );

        $this->add_control(
            'show_controls',
            [
                'label'        => esc_html__( 'Player Controls', 'shaban-scroll-video-widget-for-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'shaban-scroll-video-widget-for-elementor' ),
                'label_off'    => esc_html__( 'Hide', 'shaban-scroll-video-widget-for-elementor' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'muted',
            [
                'label'        => esc_html__( 'Muted', 'shaban-scroll-video-widget-for-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'shaban-scroll-video-widget-for-elementor' ),
                'label_off'    => esc_html__( 'No', 'shaban-scroll-video-widget-for-elementor' ),
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => esc_html__( 'Keep this enabled if you want autoplay to work reliably in browsers.', 'shaban-scroll-video-widget-for-elementor' ),
            ]
        );

        $this->add_control(
            'loop',
            [
                'label'        => esc_html__( 'Loop', 'shaban-scroll-video-widget-for-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'shaban-scroll-video-widget-for-elementor' ),
                'label_off'    => esc_html__( 'No', 'shaban-scroll-video-widget-for-elementor' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'pause_outside',
            [
                'label'        => esc_html__( 'Pause When Out Of View', 'shaban-scroll-video-widget-for-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'shaban-scroll-video-widget-for-elementor' ),
                'label_off'    => esc_html__( 'No', 'shaban-scroll-video-widget-for-elementor' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'restart_on_enter',
            [
                'label'        => esc_html__( 'Restart Every Time Visible', 'shaban-scroll-video-widget-for-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'shaban-scroll-video-widget-for-elementor' ),
                'label_off'    => esc_html__( 'No', 'shaban-scroll-video-widget-for-elementor' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'preload',
            [
                'label'     => esc_html__( 'Preload', 'shaban-scroll-video-widget-for-elementor' ),
                'type'      => Controls_Manager::SELECT,
                'default'   => 'metadata',
                'options'   => [
                    'none'     => esc_html__( 'None', 'shaban-scroll-video-widget-for-elementor' ),
                    'metadata' => esc_html__( 'Metadata', 'shaban-scroll-video-widget-for-elementor' ),
                    'auto'     => esc_html__( 'Auto', 'shaban-scroll-video-widget-for-elementor' ),
                ],
                'condition' => [ 'video_source' => [ 'self_hosted', 'external_url' ] ],
            ]
        );

        $this->add_control(
            'threshold',
            [
                'label'       => esc_html__( 'Play When Visible', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::SLIDER,
                'size_units'  => [ '%' ],
                'range'       => [ '%' => [ 'min' => 1, 'max' => 100, 'step' => 1 ] ],
                'default'     => [ 'unit' => '%', 'size' => 40 ],
                'description' => esc_html__( 'Example: 40 means the video starts when 40% of it is visible.', 'shaban-scroll-video-widget-for-elementor' ),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_video',
            [
                'label' => esc_html__( 'Style', 'shaban-scroll-video-widget-for-elementor' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'aspect_ratio',
            [
                'label'       => esc_html__( 'Aspect Ratio', 'shaban-scroll-video-widget-for-elementor' ),
                'type'        => Controls_Manager::SELECT,
                'default'     => '',
                'options'     => [
                    ''       => esc_html__( 'Custom Height', 'shaban-scroll-video-widget-for-elementor' ),
                    '16 / 9' => esc_html__( '16:9 Landscape', 'shaban-scroll-video-widget-for-elementor' ),
                    '4 / 5'  => esc_html__( '4:5 Post', 'shaban-scroll-video-widget-for-elementor' ),
                    '1 / 1'  => esc_html__( '1:1 Square', 'shaban-scroll-video-widget-for-elementor' ),
                    '9 / 16' => esc_html__( '9:16 Reel / Story', 'shaban-scroll-video-widget-for-elementor' ),
                    '3 / 4'  => esc_html__( '3:4 Portrait', 'shaban-scroll-video-widget-for-elementor' ),
                    '21 / 9' => esc_html__( '21:9 Wide', 'shaban-scroll-video-widget-for-elementor' ),
                ],
                'selectors'   => [
                    '{{WRAPPER}} .esvw-video-wrapper' => 'aspect-ratio: {{VALUE}}; height: auto;',
                ],
                'description' => esc_html__( 'Choose Custom Height if you want a fixed section-style video height.', 'shaban-scroll-video-widget-for-elementor' ),
            ]
        );

        $this->add_responsive_control(
            'video_height',
            [
                'label'      => esc_html__( 'Height', 'shaban-scroll-video-widget-for-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', 'em', '%' ],
                'range'      => [
                    'px' => [ 'min' => 100, 'max' => 1200 ],
                    'vh' => [ 'min' => 10, 'max' => 100 ],
                    '%'  => [ 'min' => 10, 'max' => 100 ],
                ],
                'default'    => [ 'unit' => 'px', 'size' => 500 ],
                'condition'  => [ 'aspect_ratio' => '' ],
                'selectors'  => [
                    '{{WRAPPER}} .esvw-video-wrapper' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'video_width',
            [
                'label'      => esc_html__( 'Width', 'shaban-scroll-video-widget-for-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ '%', 'px' ],
                'range'      => [
                    '%'  => [ 'min' => 10, 'max' => 100 ],
                    'px' => [ 'min' => 100, 'max' => 2000 ],
                ],
                'default'    => [ 'unit' => '%', 'size' => 100 ],
                'selectors'  => [
                    '{{WRAPPER}} .esvw-video-wrapper' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'object_fit',
            [
                'label'   => esc_html__( 'Object Fit', 'shaban-scroll-video-widget-for-elementor' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover'   => esc_html__( 'Cover', 'shaban-scroll-video-widget-for-elementor' ),
                    'contain' => esc_html__( 'Contain', 'shaban-scroll-video-widget-for-elementor' ),
                    'fill'    => esc_html__( 'Fill', 'shaban-scroll-video-widget-for-elementor' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .esvw-scroll-video' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'shaban-scroll-video-widget-for-elementor' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors'  => [
                    '{{WRAPPER}} .esvw-video-wrapper, {{WRAPPER}} .esvw-scroll-video' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'video_border',
                'selector' => '{{WRAPPER}} .esvw-video-wrapper',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'video_box_shadow',
                'selector' => '{{WRAPPER}} .esvw-video-wrapper',
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'video_css_filters',
                'selector' => '{{WRAPPER}} .esvw-scroll-video',
            ]
        );

        $this->end_controls_section();
    }

    private function get_html5_video_url( $settings ) {
        if ( 'self_hosted' === $settings['video_source'] && ! empty( $settings['hosted_video']['url'] ) ) {
            return $settings['hosted_video']['url'];
        }

        if ( 'external_url' === $settings['video_source'] && ! empty( $settings['external_video_url']['url'] ) ) {
            return $settings['external_video_url']['url'];
        }

        return '';
    }

    private function get_youtube_id( $url ) {
        if ( empty( $url ) ) {
            return '';
        }

        $id = '';

        if ( preg_match( '#(?:youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|shorts/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})#i', $url, $matches ) ) {
            $id = $matches[1];
        } elseif ( preg_match( '/^[A-Za-z0-9_-]{11}$/', trim( $url ) ) ) {
            $id = trim( $url );
        }

        // Whitelist: YouTube IDs are always exactly this character set.
        return preg_replace( '/[^A-Za-z0-9_-]/', '', $id );
    }

    private function get_vimeo_data( $url ) {
        $data = [ 'id' => '', 'hash' => '' ];

        if ( empty( $url ) ) {
            return $data;
        }

        if ( preg_match( '#vimeo\.com/(?:video/)?(\d+)(?:/([a-zA-Z0-9]+))?#i', $url, $matches ) ) {
            $data['id']   = $matches[1];
            $data['hash'] = isset( $matches[2] ) ? $matches[2] : '';
        } elseif ( preg_match( '/^\d+$/', trim( $url ) ) ) {
            $data['id'] = trim( $url );
        }

        // Whitelist: Vimeo IDs are numeric; the optional privacy hash is alphanumeric.
        $data['id']   = preg_replace( '/[^0-9]/', '', $data['id'] );
        $data['hash'] = preg_replace( '/[^A-Za-z0-9]/', '', $data['hash'] );

        return $data;
    }

    private function get_dailymotion_id( $url ) {
        if ( empty( $url ) ) {
            return '';
        }

        $id = '';

        if ( preg_match( '#dailymotion\.com/(?:embed/)?video/([a-zA-Z0-9]+)#i', $url, $matches ) ) {
            $id = $matches[1];
        } elseif ( preg_match( '#dai\.ly/([a-zA-Z0-9]+)#i', $url, $matches ) ) {
            $id = $matches[1];
        } elseif ( preg_match( '/^[a-zA-Z0-9]+$/', trim( $url ) ) ) {
            $id = trim( $url );
        }

        // Whitelist: Dailymotion IDs are alphanumeric.
        return preg_replace( '/[^A-Za-z0-9]/', '', $id );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $source   = ! empty( $settings['video_source'] ) ? $settings['video_source'] : 'self_hosted';

        $threshold = isset( $settings['threshold']['size'] ) ? (float) $settings['threshold']['size'] / 100 : 0.4;
        $threshold = max( 0.01, min( 1, $threshold ) );

        $muted   = 'yes' === $settings['muted'];
        $loop    = 'yes' === $settings['loop'];
        $controls_on = 'yes' === $settings['show_controls'];

        $wrapper_attrs = [
            'data-esvw-threshold'     => esc_attr( $threshold ),
            'data-esvw-pause-outside' => 'yes' === $settings['pause_outside'] ? 'yes' : 'no',
            'data-esvw-restart'       => 'yes' === $settings['restart_on_enter'] ? 'yes' : 'no',
            'data-esvw-loop'          => $loop ? 'yes' : 'no',
        ];

        if ( in_array( $source, [ 'youtube', 'vimeo', 'dailymotion' ], true ) ) {
            $this->render_embed( $source, $settings, $wrapper_attrs, $muted, $loop, $controls_on );
            return;
        }

        $this->render_html5( $settings, $wrapper_attrs, $muted, $loop, $controls_on );
    }

    private function render_html5( $settings, $wrapper_attrs, $muted, $loop, $controls_on ) {
        $video_url = $this->get_html5_video_url( $settings );

        if ( empty( $video_url ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="esvw-editor-placeholder">' . esc_html__( 'Add a video URL or choose a hosted video.', 'shaban-scroll-video-widget-for-elementor' ) . '</div>';
            }
            return;
        }

        $poster_url = ! empty( $settings['poster']['url'] ) ? $settings['poster']['url'] : '';

        $video_attrs = [
            'class'       => 'esvw-scroll-video',
            'preload'     => esc_attr( $settings['preload'] ),
            'playsinline' => 'playsinline',
        ];

        if ( $muted ) {
            $video_attrs['muted'] = 'muted';
        }

        if ( $loop ) {
            $video_attrs['loop'] = 'loop';
        }

        if ( $controls_on ) {
            $video_attrs['controls'] = 'controls';
        }

        if ( $poster_url ) {
            $video_attrs['poster'] = esc_url( $poster_url );
        }

        $attr_html = '';
        foreach ( $video_attrs as $key => $value ) {
            $attr_html .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
        }

        ?>
        <div class="esvw-video-wrapper"
             data-esvw-type="html5"
             data-esvw-threshold="<?php echo esc_attr( $wrapper_attrs['data-esvw-threshold'] ); ?>"
             data-esvw-pause-outside="<?php echo esc_attr( $wrapper_attrs['data-esvw-pause-outside'] ); ?>"
             data-esvw-restart="<?php echo esc_attr( $wrapper_attrs['data-esvw-restart'] ); ?>"
             data-esvw-loop="<?php echo esc_attr( $wrapper_attrs['data-esvw-loop'] ); ?>">
            <video<?php echo $attr_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
                <?php esc_html_e( 'Your browser does not support the video tag.', 'shaban-scroll-video-widget-for-elementor' ); ?>
            </video>
        </div>
        <?php
    }

    private function render_embed( $source, $settings, $wrapper_attrs, $muted, $loop, $controls_on ) {
        if ( 'youtube' === $source ) {
            $video_id = $this->get_youtube_id( ! empty( $settings['youtube_url']['url'] ) ? $settings['youtube_url']['url'] : '' );
        } elseif ( 'vimeo' === $source ) {
            $vimeo    = $this->get_vimeo_data( ! empty( $settings['vimeo_url']['url'] ) ? $settings['vimeo_url']['url'] : '' );
            $video_id = $vimeo['id'];
        } else {
            $video_id = $this->get_dailymotion_id( ! empty( $settings['dailymotion_url']['url'] ) ? $settings['dailymotion_url']['url'] : '' );
        }

        if ( empty( $video_id ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<div class="esvw-editor-placeholder">' . esc_html__( 'Add a valid video link.', 'shaban-scroll-video-widget-for-elementor' ) . '</div>';
            }
            return;
        }

        ?>
        <div class="esvw-video-wrapper"
             data-esvw-type="<?php echo esc_attr( $source ); ?>"
             data-esvw-threshold="<?php echo esc_attr( $wrapper_attrs['data-esvw-threshold'] ); ?>"
             data-esvw-pause-outside="<?php echo esc_attr( $wrapper_attrs['data-esvw-pause-outside'] ); ?>"
             data-esvw-restart="<?php echo esc_attr( $wrapper_attrs['data-esvw-restart'] ); ?>"
             data-esvw-loop="<?php echo esc_attr( $wrapper_attrs['data-esvw-loop'] ); ?>">
            <?php if ( 'youtube' === $source ) : ?>
                <?php
                $yt_params = [
                    'enablejsapi'    => 1,
                    'rel'            => 0,
                    'modestbranding' => 1,
                    'playsinline'    => 1,
                    'controls'       => $controls_on ? 1 : 0,
                    'mute'           => $muted ? 1 : 0,
                    'origin'         => esc_url_raw( home_url() ),
                ];
                $yt_src = add_query_arg( $yt_params, 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $video_id ) );
                ?>
                <iframe id="esvw-yt-<?php echo esc_attr( $this->get_id() ); ?>"
                        class="esvw-embed-frame esvw-yt-player"
                        src="<?php echo esc_url( $yt_src ); ?>"
                        title="<?php echo esc_attr__( 'YouTube video player', 'shaban-scroll-video-widget-for-elementor' ); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        frameborder="0"></iframe>
            <?php elseif ( 'vimeo' === $source ) : ?>
                <?php
                $vimeo_params = [
                    'controls'  => $controls_on ? 1 : 0,
                    'muted'     => $muted ? 1 : 0,
                    'title'     => 0,
                    'byline'    => 0,
                    'portrait'  => 0,
                ];
                if ( ! empty( $vimeo['hash'] ) ) {
                    $vimeo_params['h'] = $vimeo['hash'];
                }
                $vimeo_src = add_query_arg( $vimeo_params, 'https://player.vimeo.com/video/' . rawurlencode( $video_id ) );
                ?>
                <iframe id="esvw-vimeo-<?php echo esc_attr( $this->get_id() ); ?>"
                        class="esvw-embed-frame esvw-vimeo-player"
                        src="<?php echo esc_url( $vimeo_src ); ?>"
                        title="<?php echo esc_attr__( 'Vimeo video player', 'shaban-scroll-video-widget-for-elementor' ); ?>"
                        allow="autoplay; fullscreen; picture-in-picture; clipboard-write"
                        allowfullscreen
                        frameborder="0"></iframe>
            <?php else : ?>
                <div id="esvw-dm-<?php echo esc_attr( $this->get_id() ); ?>"
                     class="esvw-embed-frame esvw-dm-player"
                     data-video-id="<?php echo esc_attr( $video_id ); ?>"
                     data-mute="<?php echo esc_attr( $muted ? 'yes' : 'no' ); ?>"
                     data-controls="<?php echo esc_attr( $controls_on ? 'yes' : 'no' ); ?>"></div>
            <?php endif; ?>
        </div>
        <?php
    }
}
