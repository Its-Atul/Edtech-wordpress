<?php
// Add Meet Our Team Section to Customizer
class GyanXP_Meet_Our_Team_Customizer {
    public static function register($wp_customize) {
        // Add Section
        $wp_customize->add_section('gyanxp_meet_our_team', array(
            'title'    => __('Meet Our Team', 'gyanxp'),
            'priority' => 50,
        ));

        // Add team member settings
        for ($i = 1; $i <= 4; $i++) {
            self::add_team_member_settings($wp_customize, $i);
        }
    }

    private static function add_team_member_settings($wp_customize, $index) {
        // Add settings and controls for each team member's fields

        // Name
        $wp_customize->add_setting("team_member_{$index}_name", array(
            'default'           => __("Team Member $index", 'gyanxp'),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("team_member_{$index}_name_control", array(
            'label'    => __("Name for Member $index", 'gyanxp'),
            'section'  => 'gyanxp_meet_our_team',
            'settings' => "team_member_{$index}_name",
            'type'     => 'text',
        ));

        // Role
        $wp_customize->add_setting("team_member_{$index}_role", array(
            'default'           => __('Role', 'gyanxp'),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("team_member_{$index}_role_control", array(
            'label'    => __("Role for Member $index", 'gyanxp'),
            'section'  => 'gyanxp_meet_our_team',
            'settings' => "team_member_{$index}_role",
            'type'     => 'text',
        ));

        // Description
        $wp_customize->add_setting("team_member_{$index}_description", array(
            'default'           => __('Short description about the member.', 'gyanxp'),
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("team_member_{$index}_description_control", array(
            'label'    => __("Description for Member $index", 'gyanxp'),
            'section'  => 'gyanxp_meet_our_team',
            'settings' => "team_member_{$index}_description",
            'type'     => 'textarea',
        ));

        // Image
        $wp_customize->add_setting("team_member_{$index}_image", array(
            'default'           => get_template_directory_uri() . '/assets/img/team.png',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            "team_member_{$index}_image_control",
            array(
                'label'    => __("Image for Member $index", 'gyanxp'),
                'section'  => 'gyanxp_meet_our_team',
                'settings' => "team_member_{$index}_image",
            )
        ));
    }
}

add_action('customize_register', array('GyanXP_Meet_Our_Team_Customizer', 'register'));
?>
