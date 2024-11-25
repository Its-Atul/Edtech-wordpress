<?php
function featured_cards_customizer($wp_customize) {
    // Add a section for the featured cards
    $wp_customize->add_section('featured_cards_section', array(
        'title'    => __('Featured Cards', 'gyanxp'),
        'priority' => 40,
    ));

    // Add settings and controls for each card
    for ($i = 1; $i <= 3; $i++) {
        // Card Image
        $wp_customize->add_setting("card_{$i}_image", array(
            'default'           => get_template_directory_uri() . '/assets/img/Group 79.png',
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            "card_{$i}_image_control",
            array(
                'label'    => __("Card {$i} Image", 'gyanxp'),
                'section'  => 'featured_cards_section',
                'settings' => "card_{$i}_image",
            )
        ));

        // Card Title
        $wp_customize->add_setting("card_{$i}_title", array(
            'default'           => 'PDF & E-Book',
            'transport'         => 'refresh',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("card_{$i}_title_control", array(
            'label'    => __("Card {$i} Title", 'gyanxp'),
            'section'  => 'featured_cards_section',
            'settings' => "card_{$i}_title",
            'type'     => 'text',
        ));

        // Card Description
        $wp_customize->add_setting("card_{$i}_description", array(
            'default'           => 'Automate and track emails to individuals or groups. Skilline’s built-in system helps organize your organization.',
            'transport'         => 'refresh',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("card_{$i}_description_control", array(
            'label'    => __("Card {$i} Description", 'gyanxp'),
            'section'  => 'featured_cards_section',
            'settings' => "card_{$i}_description",
            'type'     => 'textarea',
        ));
    }
}
add_action('customize_register', 'featured_cards_customizer');
