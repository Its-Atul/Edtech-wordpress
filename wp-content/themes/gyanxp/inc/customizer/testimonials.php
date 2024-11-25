<?php 
function testimonial_register( $wp_customize ) {
    // Add section for testimonials
    $wp_customize->add_section('gyanxp_testimonials_section', array(
        'title'    => __('Testimonials', 'gyanxp'),
        'priority' => 50,
    ));

    // Add setting for the number of testimonials to display
    $wp_customize->add_setting('gyanxp_testimonials_count', array(
        'default'   => 4,  // Default to 4 testimonials
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('gyanxp_testimonials_count', array(
        'label'    => __('Number of Testimonials', 'gyanxp'),
        'section'  => 'gyanxp_testimonials_section',
        'type'     => 'number',
        'input_attrs' => array(
            'min'  => 1,
            'max'  => 10,  // You can adjust this max value as needed
        ),
    ));

    // Loop through dynamic number of testimonials
    $testimonial_count = get_theme_mod('gyanxp_testimonials_count', 4);  // Default to 4 if not set
    for ($i = 1; $i <= $testimonial_count; $i++) {
        // Testimonial Text
        $wp_customize->add_setting( "gyanxp_testimonial_{$i}_text", array(
            'default'   => '',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( "gyanxp_testimonial_{$i}_text", array(
            'label'    => __("Testimonial {$i} Text", 'gyanxp'),
            'section'  => 'gyanxp_testimonials_section',
            'type'     => 'textarea',
        ));

        // Reviewer Name
        $wp_customize->add_setting( "gyanxp_testimonial_{$i}_name", array(
            'default'   => '',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( "gyanxp_testimonial_{$i}_name", array(
            'label'    => __("Testimonial {$i} Name", 'gyanxp'),
            'section'  => 'gyanxp_testimonials_section',
            'type'     => 'text',
        ));

        // Testimonial Rating
        $wp_customize->add_setting( "gyanxp_testimonial_{$i}_rating", array(
            'default'   => 5,
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( "gyanxp_testimonial_{$i}_rating", array(
            'label'    => __("Testimonial {$i} Rating (1-5)", 'gyanxp'),
            'section'  => 'gyanxp_testimonials_section',
            'type'     => 'number',
            'input_attrs' => array(
                'min'  => 1,
                'max'  => 5,
            ),
        ));

        // Review Count
        $wp_customize->add_setting( "gyanxp_testimonial_{$i}_reviews", array(
            'default'   => 0,
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( "gyanxp_testimonial_{$i}_reviews", array(
            'label'    => __("Testimonial {$i} Review Count", 'gyanxp'),
            'section'  => 'gyanxp_testimonials_section',
            'type'     => 'number',
        ));
    }
}
add_action( 'customize_register', 'testimonial_register' );
