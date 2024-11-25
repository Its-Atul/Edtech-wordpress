<?php
function online_courses_customizer($wp_customize) {
    // Section for Online Courses
    $wp_customize->add_section('online_courses_section', array(
        'title' => __('Online Courses Carousel', 'gyanxp'),
        'description' => __('Customize the Online Courses Carousel', 'gyanxp'),
        'priority' => 30,
    ));

    // Section Title
    $wp_customize->add_setting('online_courses_title', array(
        'default' => 'Online Courses',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('online_courses_title', array(
        'label' => __('Section Title', 'gyanxp'),
        'section' => 'online_courses_section',
        'type' => 'text',
    ));

    // "View All" Link
    $wp_customize->add_setting('online_courses_view_all_link', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('online_courses_view_all_link', array(
        'label' => __('View All Link', 'gyanxp'),
        'description' => __('Add the URL for the "View All" button below the Section Title.', 'gyanxp'),
        'section' => 'online_courses_section',
        'type' => 'url',
    ));

    // Number of Carousel Items
    $wp_customize->add_setting('online_courses_item_count', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('online_courses_item_count', array(
        'label' => __('Number of Carousel Items', 'gyanxp'),
        'section' => 'online_courses_section',
        'type' => 'number',
        'input_attrs' => array('min' => 1, 'max' => 10),
    ));

    // Dynamic Course Fields
    for ($i = 1; $i <= 10; $i++) {
        // Course Title
        $wp_customize->add_setting("course_{$i}_title", array(
            'default' => "Course {$i}",
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("course_{$i}_title", array(
            'label' => __("Course {$i} Title", 'gyanxp'),
            'section' => 'online_courses_section',
            'type' => 'text',
            'active_callback' => function () use ($i) {
                return $i <= absint(get_theme_mod('online_courses_item_count', 3));
            },
        ));

        // Course Image
        $wp_customize->add_setting("course_{$i}_image", array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "course_{$i}_image", array(
            'label' => __("Course {$i} Image", 'gyanxp'),
            'section' => 'online_courses_section',
            'active_callback' => function () use ($i) {
                return $i <= absint(get_theme_mod('online_courses_item_count', 3));
            },
        )));

        // Course Description
        $wp_customize->add_setting("course_{$i}_description", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("course_{$i}_description", array(
            'label' => __("Course {$i} Description", 'gyanxp'),
            'section' => 'online_courses_section',
            'type' => 'textarea',
            'active_callback' => function () use ($i) {
                return $i <= absint(get_theme_mod('online_courses_item_count', 3));
            },
        ));

        // Course Link
        $wp_customize->add_setting("course_{$i}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("course_{$i}_link", array(
            'label' => __("Course {$i} Link", 'gyanxp'),
            'section' => 'online_courses_section',
            'type' => 'url',
            'active_callback' => function () use ($i) {
                return $i <= absint(get_theme_mod('online_courses_item_count', 3));
            },
        ));

        // Language Option
        $wp_customize->add_setting("course_{$i}_language", array(
            'default' => '(Hindi/English)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("course_{$i}_language", array(
            'label' => __("Course {$i} Language", 'gyanxp'),
            'section' => 'online_courses_section',
            'type' => 'text',
            'active_callback' => function () use ($i) {
                return $i <= absint(get_theme_mod('online_courses_item_count', 3));
            },
        ));
    }
}
add_action('customize_register', 'online_courses_customizer');
