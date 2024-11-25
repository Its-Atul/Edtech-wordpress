<?php
function top_notification_customizer($wp_customize) {
    // Add a section for the top notification bar
    $wp_customize->add_section('top_notification_section', array(
        'title'    => __('Top Notification Bar', 'gyanxp'),
        'priority' => 30,
    ));

    // Setting for notification text
    $wp_customize->add_setting('top_notification_text', array(
        'default'   => 'Get our mobile app on play store -',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('top_notification_text_control', array(
        'label'   => __('Notification Text', 'gyanxp'),
        'section' => 'top_notification_section',
        'settings' => 'top_notification_text',
        'type'    => 'text',
    ));

    // Setting for download link
    $wp_customize->add_setting('top_notification_link', array(
        'default'   => '#',
        'transport' => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('top_notification_link_control', array(
        'label'   => __('Download Link', 'gyanxp'),
        'section' => 'top_notification_section',
        'settings' => 'top_notification_link',
        'type'    => 'url',
    ));

    // Setting for download text
    $wp_customize->add_setting('top_notification_link_text', array(
        'default'   => 'Download Now',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('top_notification_link_text_control', array(
        'label'   => __('Download Button Text', 'gyanxp'),
        'section' => 'top_notification_section',
        'settings' => 'top_notification_link_text',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'top_notification_customizer');
