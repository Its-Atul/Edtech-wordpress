<?php
function dynamic_carousel_customizer_settings($wp_customize) {
    // Add a new section for the carousel settings
    $wp_customize->add_section('carousel_section', array(
        'title'    => __('Carousel Section', 'gyanxp'),
        'priority' => 30,
    ));

    // Number of slides
    $wp_customize->add_setting('carousel_slide_count', array(
        'default'   => 3,
        'transport' => 'refresh',
        'sanitize_callback' => 'absint',  // Sanitizing for number
    ));
    $wp_customize->add_control('carousel_slide_count_control', array(
        'label'   => __('Number of Slides', 'gyanxp'),
        'section' => 'carousel_section',
        'settings' => 'carousel_slide_count',
        'type'    => 'number',
        'min'     => 1,
        'max'     => 10, // You can adjust the max number of slides
    ));

    // Add settings for each slide (heading, paragraph, buttons, image)
    $slide_count = get_theme_mod('carousel_slide_count', 3); // Default to 3 slides

    // Loop through slides to add settings and controls dynamically
    for ($i = 1; $i <= $slide_count; $i++) {  // Adjust the max slide count (10 here)
        // Heading
        $wp_customize->add_setting("carousel_slide_{$i}_heading", array(
            'default'   => "Slide $i Heading",
            'transport' => 'refresh',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_heading_control", array(
            'label'   => __("Slide $i Heading", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_heading",
            'type'    => 'text',
        ));

        // Paragraph
        $wp_customize->add_setting("carousel_slide_{$i}_paragraph", array(
            'default'   => "Description for Slide $i",
            'transport' => 'refresh',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_paragraph_control", array(
            'label'   => __("Slide $i Paragraph", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_paragraph",
            'type'    => 'textarea',
        ));

        // Button Text (Button 1)
        $wp_customize->add_setting("carousel_slide_{$i}_button_1_text", array(
            'default'   => "1",
            'transport' => 'refresh',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_button_1_text_control", array(
            'label'   => __("Slide $i Button 1 Text", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_button_1_text",
            'type'    => 'text',
        ));

        // Button Link (Button 1)
        $wp_customize->add_setting("carousel_slide_{$i}_button_1_link", array(
            'default'   => "#",
            'transport' => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_button_1_link_control", array(
            'label'   => __("Slide $i Button 1 Link", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_button_1_link",
            'type'    => 'url',
        ));

        // Button Text (Button 2)
        $wp_customize->add_setting("carousel_slide_{$i}_button_2_text", array(
            'default'   => "2",
            'transport' => 'refresh',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_button_2_text_control", array(
            'label'   => __("Slide $i Button 2 Text", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_button_2_text",
            'type'    => 'text',
        ));

        // Button Link (Button 2)
        $wp_customize->add_setting("carousel_slide_{$i}_button_2_link", array(
            'default'   => "#",
            'transport' => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_button_2_link_control", array(
            'label'   => __("Slide $i Button 2 Link", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_button_2_link",
            'type'    => 'url',
        ));

        // Image Link (for each slide)
        $wp_customize->add_setting("carousel_slide_{$i}_image", array(
            'default'   => get_template_directory_uri() . '/assets/img/default-image.png', // Default image
            'transport' => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("carousel_slide_{$i}_image_control", array(
            'label'   => __("Slide $i Image", 'gyanxp'),
            'section' => 'carousel_section',
            'settings' => "carousel_slide_{$i}_image",
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'dynamic_carousel_customizer_settings');
