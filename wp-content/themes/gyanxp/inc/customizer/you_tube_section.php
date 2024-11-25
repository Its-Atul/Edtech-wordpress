<?php
// Add YouTube Section Customizer
class GyanXP_YouTube_Section_Customizer {
    public static function register($wp_customize) {
        // Add Section
        $wp_customize->add_section('gyanxp_youtube_section', array(
            'title'    => __('YouTube Section', 'gyanxp'),
            'priority' => 50,
        ));

        // Add Settings and Controls
        self::add_customizer_setting($wp_customize, 'youtube_section_heading', __('Heading Text', 'gyanxp'), 'textarea', 'Unlock Your Potential: <span class="potential">Discover Expert Educational Videos on Our</span> YouTube Channel!', 'wp_kses_post');
        self::add_customizer_setting($wp_customize, 'youtube_section_paragraph', __('Paragraph Text', 'gyanxp'), 'textarea', 'Skilline’s school management software helps traditional and online schools manage scheduling, attendance, payments, and virtual classrooms all in one secure cloud-based system.', 'sanitize_textarea_field');
        self::add_customizer_setting($wp_customize, 'youtube_section_button_text', __('Button Text', 'gyanxp'), 'text', 'Subscribe Now', 'sanitize_text_field');
        self::add_customizer_setting($wp_customize, 'youtube_section_button_link', __('Button Link', 'gyanxp'), 'url', '#', 'esc_url_raw');
        self::add_customizer_setting($wp_customize, 'youtube_section_video_link', __('YouTube Video Link', 'gyanxp'), 'url', 'https://www.youtube.com/embed/9y2sOJpr2k4', 'esc_url_raw');
    }

    private static function add_customizer_setting($wp_customize, $id, $label, $type, $default, $sanitize_callback) {
        $wp_customize->add_setting($id, array(
            'default'           => $default,
            'sanitize_callback' => $sanitize_callback,
        ));

        $wp_customize->add_control($id . '_control', array(
            'label'    => $label,
            'section'  => 'gyanxp_youtube_section',
            'settings' => $id,
            'type'     => $type,
        ));
    }
}

add_action('customize_register', array('GyanXP_YouTube_Section_Customizer', 'register'));
