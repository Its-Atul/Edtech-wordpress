<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package GyanXP
 */

get_header();
?>

<main>
    <!-- slider start-->
    <section>
        <div id="carouselExampleCaptions" class="carousel slide carousel-container mb-5 lg:p-0 py-5 px-2"
            data-bs-ride="carousel">
            <div class="container lg:p-0 py-4">
                <div class="carousel-inner">
                    <?php
                    $slide_count = get_theme_mod('carousel_slide_count', 3); // Get the number of slides from customizer

                    // Loop through slides
                    for ($i = 1; $i <= $slide_count; $i++) {
                        // Get slide settings dynamically
                        $heading = get_theme_mod("carousel_slide_{$i}_heading", "Slide $i Heading");
                        $paragraph = get_theme_mod("carousel_slide_{$i}_paragraph", "Description for Slide $i");
                        $button_1_text = get_theme_mod("carousel_slide_{$i}_button_1_text", "1"); // Updated to "1"
                        $button_2_text = get_theme_mod("carousel_slide_{$i}_button_2_text", "2"); // Updated to "2"
                        $button_1_link = get_theme_mod("carousel_slide_{$i}_button_1_link", "#");
                        $button_2_link = get_theme_mod("carousel_slide_{$i}_button_2_link", "#");
                        $image_url = get_theme_mod("carousel_slide_{$i}_image", get_template_directory_uri() . '/assets/img/default-image.png');

                        // Set active class for the first slide
                        $active_class = ($i == 1) ? 'active' : '';
                    ?>
                        <div class="carousel-item <?php echo esc_attr($active_class); ?>">
                            <div class="d-flex align-items-center gap-5 justify-content-center">
                                <div class="syllabus md:w-50 w-100">
                                    <h5><?php echo esc_html($heading); ?></h5>
                                    <p><?php echo esc_textarea($paragraph); ?></p>
                                    <div
                                        class="d-flex align-items-center gap-2 mt-3 pt-3 lg:flex-nowrap flex-wrap justify-content-center justify-content-md-start">
                                        <a href="<?php echo esc_url($button_1_link); ?>" class="view-course text-center">
                                            <?php echo esc_html($button_1_text); ?>
                                        </a>
                                        <span></span>
                                        <a href="<?php echo esc_url($button_2_link); ?>" class="view-class text-center">
                                            <?php echo esc_html($button_2_text); ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="w-50 d-md-block d-none">
                                    <img src="<?php echo esc_url($image_url); ?>" alt="carousel image" class="w-100">
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="carousel-indicators">
                <?php
                // Loop through to create indicators dynamically
                for ($i = 0; $i < $slide_count; $i++) {
                    $active_class = ($i == 0) ? 'active' : '';
                    echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="' . $i . '" class="' . esc_attr($active_class) . '" aria-current="true" aria-label="Slide ' . ($i + 1) . '"></button>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- slider-end -->

    <!--online cources start-->
    <section class="mt-2 container pb-4 pb-lg-5">
        <div class="row flex-wrap">
            <div class="col-md-4 col-6">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/courses.png'); ?>" alt="">
                    <div class="courses-contain">
                        <h2 class="text-center mb-0">20+</h2>
                        <p class="text-center">Online Courses</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/courses2.png'); ?>" alt="">
                    <div class="courses-contain">
                        <h2 class="text-center mb-0">200+</h2>
                        <p class="text-center">Happy Students</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-12">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/courses3.png'); ?>" alt="">
                    <div class="courses-contain">
                        <h2 class="text-center mb-0">20+</h2>
                        <p class="text-center">E-books</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--end-->

    <!-- card-section-start -->
    <section class="featured">
        <div class="pt-5 courses-contain mb-3">
            <div class="container">
                <div class="row g-5 justify-content-center m-auto">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <div class="col-sm-6 col-lg-4 position-relative card-banner mb-xl-0 mt-4">
                            <div class="card card-body p-5 h-100">
                                <figure>
                                    <span class="img">
                                        <img src="<?php echo esc_url(get_theme_mod("card_{$i}_image", get_template_directory_uri() . '/assets/img/Group 79.png')); ?>"
                                            alt="">
                                    </span>
                                </figure>
                                <h5 class="mt-4">
                                    <?php echo esc_html(get_theme_mod("card_{$i}_title", 'PDF & E-Book')); ?>
                                </h5>
                                <p class="mb-0">
                                    <?php echo esc_html(get_theme_mod("card_{$i}_description", 'Automate and track emails to individuals or groups. Skilline’s built-in system helps organize your organization.')); ?>
                                </p>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- end -->


    <!-- online-course -->
    <!-- online-course -->
    <section class="online-course-carousel">
        <div class="container pt-5 online-courses">
            <div class="d-flex align-items-center justify-content-between">
                <h5>Online Courses</h5>
                <a href="" class="View-All">View All</a>
            </div>
            <div id="carouselExampleControls" class="carousel slide pt-4" data-bs-ride="carousel">
                <div class="carousel-inner p-2">
                    <div class="carousel-item active">
                        <div class="d-flex carousel-item-contains">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between flex-wrap lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex carousel-item-contains carousel-items-contains-block">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Repeat similar structure for other carousel items -->
                    <div class="carousel-item">
                        <div class="d-flex carousel-item-contains">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div class="practice d-flex align-items-center justify-content-between">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex carousel-item-contains carousel-items-contains-block">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div class="practice d-flex align-items-center justify-content-between">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="d-flex carousel-item-contains">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex carousel-item-contains carousel-items-contains-block">
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                            <div class="div image-block-div">
                                <div class="image-sec">
                                    <img class="d-block w-100"
                                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/image (1).png'); ?>"
                                        alt="First slide">
                                </div>
                                <div class="image-text  mt-3">
                                    <div
                                        class="practice d-flex align-items-center justify-content-between  flex-wrap  lg:flex-nowrap">
                                        <h5>CCC Practice Set</h5>
                                        <span>(Hindi/English) </span>
                                    </div>
                                    <p>About Course CCC Practice Set के सभी प्रश्न CCC New Syllabus..</p>
                                    <a href="#" class="view-details text-decoration-none text-white">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </a>
            </div>
        </div>
    </section>
    <!-- end section -->
    <!--youtube start-->
    <section>
        <div class="gyanxp-container">
            <div class="container">
                <div class="row content-wrapper">
                    <!-- Text Section -->
                    <div class="col-md-6 text-section">
                        <div class="physical-text">
                            <h2 class="fw-bold">
                                <?php echo wp_kses_post(get_theme_mod('youtube_section_heading', 'Unlock Your Potential: <span class="potential">Discover Expert Educational Videos on Our</span> YouTube Channel!')); ?>
                            </h2>
                            <p>
                                <?php echo esc_html(get_theme_mod('youtube_section_paragraph', 'Skilline’s school management software helps traditional and online schools manage scheduling, attendance, payments, and virtual classrooms all in one secure cloud-based system.')); ?>
                            </p>
                            <a href="<?php echo esc_url(get_theme_mod('youtube_section_button_link', '#')); ?>"
                                class="learn-more bg-white text-primary d-flex align-items-center gap-2 border-1">
                                <span>
                                    <svg width="27" height="21" viewBox="0 0 27 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect y="0.453682" width="27" height="19.9286" rx="5.14286"
                                            fill="url(#pattern0_191_283)" />
                                        <defs>
                                            <pattern id="pattern0_191_283" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use xlink:href="#image0_191_283"
                                                    transform="matrix(0.0119048 0 0 0.016129 -0.0952381 -0.306452)" />
                                            </pattern>
                                            <image id="image0_191_283" width="100" height="100"
                                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAAEmElEQVR4nO2dXYhVVRTH/xpNWVlUGBS9KD2UH5UMmM1d69wopXqxzxktpo+3XsQo+oLg9ulTEFo5+RARQ0iQ9pBkA4YUMoUgPZRJ1kMNZYUaBqXigP3jnHvvMD2U3Tnr3r33af3g/zDMB6z9O/vMPufcvQ7gOI7jOI7jOI7jOI7jOI7jOI7jOI4TLazjbAouLFLH5RQsaOVqCvqL1HBDkfbXze81f675O83fvwVnha4nKrgcc1jHFaxBmGGIGR6mYj0Vm6jYQsUOCj6lYD8FP1Fwggoa53jxtxVfUTBOwQcUvE3Ba1S8SME6Ku6ioEbF/PyAQKpwBS5ghqUU3E3BExRspmJna4B/68Lgskf5lYp9FIxRMULFY8xwJwdwLZfhfMRCfgqg4B4q3msddfyf5iAF2yhYE+y0WMwCxUQEg8HIMpHPnt6JGMQZVLwSQeGMOoINBGZ3X4jLYAdSXu+2jAeDH3maWATD3ZExgLkUHAleoCYWwWGuxLn2QprXDOEL1CSz1l6IYncEhTHJCD6xv32hmAxemCabSdMrfmZYEkFRTDoZllhfBIYvShNOhiFLIU8HL0gTj+AZSyFvBS9Ik88WSyG7IiiIieczSyHfBC1m+CpyaH7oAS0Xwc92QhTHghbTGCQnT5LvbiRvnht+cGeWP9mPc8rLuAkXBy+mMcgpDh8k199PZrNCD3DnqePK8kJqWBSVkDb795APXRd+kDtJhpXlhWTQKIXknDpFjo2Sqy5JRci95YUobotWSJvfj5KbnyRv7As/6P8WwbpqPANpnEZIm4mvycdvjVnIC+WFCB5NRkib8e3k6gXVfIJIwfPJCcmJcZks2Goh5KUkhcS5TN5RXohiY9JCYlomC3ZZCBmphJAYlsmC8fJCBG9URkj4ZfJeixkyWjkh4ZbJ+yxmyDuVFdLrZbLgWxcS13XLAT9lxXTKEnxuMUP8n7qaSdltMUN82atmM2TMQohfGKqZkG3lhfitExqeskYthPjNRTUTsslCyCM9W4VoxW+/K54tL0TxQPBCGhV5QGWxLYEZVgUvpFGZR7hrygvJN/mHLqRRkQ85CFZYCPGPAamRkAxLywtZjouimiGHfozpCWCnM2ReaSGFFMEfwYVMRviMvLMcJzDLRojiQNBihivwYWuLO73ThHwUQUFMPDvthPiGHRoIedNSiG9p09JCnrIU4ps+taQQyw5BrGNxBOdgJp0aFlkK8cYBGlHjgEKKt9ZgCSEfm8oohHjzGcbVfKaO87w9E2Yi41BX2jMVUgT3Bf/nqInF4pb7aaRsCF6kJpORrsoohACzXQr+i4yXe9IEc0pMDXdQ8X0ERyGjiuC7fKNsz0T8TcpC9FGxOt+qVTQTDj0YGrSR8taiffpC9CEW8rbbrOEaCm4vNosKXqViOwVfUPBLwkf9kaLVuOLDqFuNz2hG5W8ryHB9a//7Wiqea/UCHqXi/eICVPAlBT906cHYsdZs/udm/M3e9ek34+8G7MeZU6+bUFw67TUUi6e9nqLeSvPrvCVh++cGcJm/rsJxHMdxHMdxHMdxHMdxHMdxHMdxHCTBXxp4UPpplArJAAAAAElFTkSuQmCC" />
                                        </defs>
                                    </svg>
                                </span>
                                <span
                                    class="text-capitalize text-black text fw-bold"><?php echo esc_html(get_theme_mod('youtube_section_button_text', 'Subscribe Now')); ?></span>
                            </a>
                        </div>
                    </div>
                    <!-- Image Section -->
                    <div class="col-md-6 image-section">
                        <div class="image-section-left"></div>
                        <div class="sample-image">
                            <iframe width="666" height="443"
                                src="<?php echo esc_url(get_theme_mod('youtube_section_video_link', 'https://www.youtube.com/embed/9y2sOJpr2k4')); ?>"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="image-section-right"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--youtube end-->

    <!--Test-series start-->
    <section class="test-series-section">
        <div class="container mt-5 test-series ">

            <!-- Dropdown for small screens -->
            <div class="d-flex justify-content-between flex-wrap">
                <div class="align-items-center d-flex d-lg-none mb-4 mb-lg-0 gap-4 gap-lg-none overflow-auto ">
                    <div class="dropdown-tabs">
                        <select class="form-select" id="dropdownMenu1">
                            <option value="" selected disabled>Test Series</option>
                            <option value="pills-home-item1">CCC</option>
                            <option value="pills-home-item2">CCC+</option>
                            <option value="pills-home-item3">O Level</option>
                            <option value="pills-home-item4">A Level</option>
                        </select>
                    </div>

                    <div class="dropdown-tabs">
                        <select class="form-select" id="dropdownMenu2">
                            <option value="" selected disabled>CCC</option>
                            <option value="pills-profile-item1">CCC part1</option>
                            <option value="pills-profile-item2">CCC part2</option>
                            <option value="pills-profile-item3">CCC part3</option>
                            <option value="pills-profile-item4">CCC part4</option>
                        </select>
                    </div>

                    <div class="dropdown-tabs">
                        <select class="form-select" id="dropdownMenu3">
                            <option value="" selected disabled>CCC</option>
                            <option value="pills-contact-item1">MCQ 1</option>
                            <option value="pills-contact-item2">MCQ 2</option>
                            <option value="pills-contact-item3">MCQ 3</option>
                            <option value="pills-contact-item4">MCQ 4</option>
                        </select>
                    </div>
                </div>
                <a href="#" class="View-All d-lg-none d-block mb-4">View All</a>
            </div>

            <!-- Horizontal Pills navigation -->
            <div class="d-none d-lg-block">
                <div class="test-series-text d-flex justify-content-between align-items-center">
                    <ul class="nav nav-pills mb-0 gap-4" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Test Series</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">CCC</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">MCQ</button>
                        </li>
                    </ul>
                    <a href="#" class="View-All">View All</a>
                </div>
                <!-- Main Tab Content -->
                <div class="tab-content" id="pills-tabContent">
                    <!-- Tab 1 -->
                    <div class="tab-pane fade show active mt-5" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="vertical-tabs">
                            <!-- Vertical Pills navigation inside Tab 1 -->
                            <div class="row justify-content-between">
                                <div class="col-md-3">
                                    <ul class="nav nav-pills flex-column mb-3 gap-4" id="pills-home-vertical-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-home-item1-tab" data-bs-toggle="pill" data-bs-target="#pills-home-item1" type="button" role="tab" aria-controls="pills-home-item1" aria-selected="true">CCC</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-home-item2-tab" data-bs-toggle="pill" data-bs-target="#pills-home-item2" type="button" role="tab" aria-controls="pills-home-item2" aria-selected="false">CCC+</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-home-item3-tab" data-bs-toggle="pill" data-bs-target="#pills-home-item3" type="button" role="tab" aria-controls="pills-home-item3" aria-selected="false">O Level</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-home-item4-tab" data-bs-toggle="pill" data-bs-target="#pills-home-item4" type="button" role="tab" aria-controls="pills-home-item4" aria-selected="false">A Level</button>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Vertical Tab Content under Tab 1 -->
                                <div class="col-md-9">
                                    <div class="tab-content" id="pills-home-vertical-tabContent">
                                        <div class="tab-pane fade show active " id="pills-home-item1" role="tabpanel" aria-labelledby="pills-home-item1-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>CCC Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>CCC Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-home-item2" role="tabpanel" aria-labelledby="pills-home-item2-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>CCC+ Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>CCC+ Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-home-item3" role="tabpanel" aria-labelledby="pills-home-item3-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>O Level Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>O Level Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-home-item4" role="tabpanel" aria-labelledby="pills-home-item4-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>A Level Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>A Level Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2 -->
                    <div class="tab-pane fade  mt-5" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="vertical-tabs">
                            <div class="row justify-content-between">
                                <div class="col-md-3">
                                    <ul class="nav nav-pills flex-column mb-3 gap-4" id="pills-profile-vertical-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-profile-item1-tab" data-bs-toggle="pill" data-bs-target="#pills-profile-item1" type="button" role="tab" aria-controls="pills-profile-item1" aria-selected="true">Item 1</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-profile-item2-tab" data-bs-toggle="pill" data-bs-target="#pills-profile-item2" type="button" role="tab" aria-controls="pills-profile-item2" aria-selected="false">Item 2</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-profile-item3-tab" data-bs-toggle="pill" data-bs-target="#pills-profile-item3" type="button" role="tab" aria-controls="pills-profile-item3" aria-selected="false">Item 3</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-profile-item4-tab" data-bs-toggle="pill" data-bs-target="#pills-profile-item4" type="button" role="tab" aria-controls="pills-profile-item4" aria-selected="false">Item 4</button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-9">
                                    <div class="tab-content" id="pills-profile-vertical-tabContent">
                                        <div class="tab-pane fade show active" id="pills-profile-item1" role="tabpanel" aria-labelledby="pills-profile-item1-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-profile-item2" role="tabpanel" aria-labelledby="pills-profile-item2-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-profile-item3" role="tabpanel" aria-labelledby="pills-profile-item3-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-profile-item4" role="tabpanel" aria-labelledby="pills-profile-item4-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3> Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3 -->
                    <div class="tab-pane fade  mt-5" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="vertical-tabs">
                            <div class="row justify-content-between">
                                <div class="col-md-3">
                                    <ul class="nav nav-pills flex-column mb-3 gap-4" id="pills-contact-vertical-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-contact-item1-tab" data-bs-toggle="pill" data-bs-target="#pills-contact-item1" type="button" role="tab" aria-controls="pills-contact-item1" aria-selected="true">Item 1</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-contact-item2-tab" data-bs-toggle="pill" data-bs-target="#pills-contact-item2" type="button" role="tab" aria-controls="pills-contact-item2" aria-selected="false">Item 2</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-contact-item3-tab" data-bs-toggle="pill" data-bs-target="#pills-contact-item3" type="button" role="tab" aria-controls="pills-contact-item3" aria-selected="false">Item 3</button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-9">
                                    <div class="tab-content" id="pills-contact-vertical-tabContent">
                                        <div class="tab-pane fade show active" id="pills-contact-item1" role="tabpanel" aria-labelledby="pills-contact-item1-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-contact-item2" role="tabpanel" aria-labelledby="pills-contact-item2-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-contact-item3" role="tabpanel" aria-labelledby="pills-contact-item3-tab">
                                            <div class="container container-lg-none dropdown-content d-flex align-items-center gap-5 flex-lg-nowrap flex-wrap">
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 1</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="element-nav-part">
                                                    <h3>Mcq item Part 2</h3>
                                                    <ul class="tab-content-element ps-0 d-flex flex-column gap-1 mt-1 ms-0">
                                                        <li class="list-unstyled d-flex align-items-center gap-3">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Types of file extensions</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Files and Folder Management</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Adding, removing & Sharing Printers</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">To Add or Remove Program and features</a>
                                                        </li>
                                                        <li class="list-unstyled d-flex align-items-center gap-3 ">
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/Folder.png'); ?>" alt="">
                                                            <a href="" class="text-decoration-none">Operating System Simple Setting</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="tabContentDisplay" class="dropdown-item-div d-lg-none d-block"></div>

    </section>
    <!---test series end---->

    <!---achivement-container start-->
    <section class="pt-0 pt-md-5 mb-md-5 achivement-container">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left side START -->
                <div class="col-lg-6 col-xxl-6 my-5 mt-lg-0">
                    <div class="row">
                        <div class="position-relative mt-5 mt-md-0 achivement-container-image">
                            <!-- Image -->
                            <svg width="600" height="600" viewBox="0 0 600 600" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_1_1903)">
                                    <path
                                        d="M79.1752 556.311C77.6044 554.964 74.1004 550.696 76.8028 545.73C77.794 543.91 79.8976 543.01 81.802 542.208C83.7064 541.407 85.708 540.709 87.2836 539.369C90.256 536.841 91.0756 532.639 93.0484 529.266C95.3128 525.394 99.5404 522.493 104.007 522.696C109.121 522.929 113.387 527.106 115.32 531.869C117.254 536.632 117.322 541.92 117.362 547.063C117.384 549.907 117.257 553.114 115.169 555.034C113.244 556.805 110.345 556.827 107.736 556.746C98.4196 556.459 89.1028 556.174 79.786 555.888"
                                        fill="#F5F5F5" />
                                    <path
                                        d="M132.632 479.453H59.1288L72.3696 558.403C72.948 561.852 75.4428 564.509 78.6456 565.432C78.7296 565.458 78.8172 565.477 78.9036 565.502C79.122 565.559 79.3332 565.632 79.5576 565.672C80.0424 565.771 80.5428 565.823 81.0528 565.843C81.0564 565.867 81.0612 565.894 81.0648 565.919L81.4236 565.862H81.426H114.185C114.802 565.862 115.403 565.799 115.985 565.684C119.854 565.085 122.95 561.98 123.421 557.966L129.804 503.568L130.092 501.406H130.058L132.586 479.862L132.632 479.453ZM118.765 529.814H111.222L111.983 506.902H120.722L118.765 529.814ZM121.456 506.9H128.677L125.988 529.813H119.497L121.456 506.9ZM99.906 555.215L99.4476 535.309H110.31L109.649 555.215H99.906ZM88.1616 535.309H98.7168L99.1752 555.215H89.7084L88.1616 535.309ZM88.9776 555.215H80.1276C79.2864 549.84 78.192 542.856 77.0076 535.309H87.4296L88.9776 555.215ZM87.7344 529.814L85.9536 506.902H98.0616L98.5896 529.814H87.7344ZM99.3204 529.814L98.7924 506.902H111.253L110.492 529.814H99.3204ZM98.6664 501.406L98.178 480.186H112.141L111.437 501.406H98.6664ZM97.9356 501.406H85.5264L83.8776 480.186H97.4472L97.9356 501.406ZM84.7956 501.406H71.6664C71.202 498.475 70.7604 495.701 70.362 493.205C68.9928 484.626 68.4768 481.399 68.1924 480.186H83.1456L84.7956 501.406ZM85.2228 506.9L87.0036 529.813H76.146C75.7812 527.488 75.4116 525.137 75.0408 522.782C74.19 517.374 73.338 511.967 72.5364 506.899H85.2228V506.9ZM75.4068 529.814H68.3136L64.47 506.902H71.796C72.9168 513.982 74.1576 521.863 75.4068 529.814ZM76.2696 535.309C77.3508 542.197 78.4152 548.989 79.3896 555.215H72.5748L69.2364 535.309H76.2696ZM110.378 555.215L111.04 535.309H118.296L116.596 555.215H110.378ZM112.166 501.406L112.871 480.186H123.006L121.193 501.406H112.166ZM67.4976 480.186C67.7892 481.72 69.1308 490.069 70.9272 501.406H63.5496L59.9904 480.186H67.4976ZM123.008 555.215H117.328L119.028 535.309H125.344L123.008 555.215ZM129.322 501.406H121.925L123.738 480.186H131.812L129.322 501.406Z"
                                        fill="#E0E0E0" />
                                    <path d="M370.388 424.159H181.6V511.227H370.388V424.159Z" fill="#F5F5F5" />
                                    <path
                                        d="M365.894 507.124H185.921V428.741H365.896V507.124H365.894ZM187.094 505.949H364.72V429.916H187.094V505.949Z"
                                        fill="#E0E0E0" />
                                    <path d="M416.509 424.159H370.389V511.227H416.509V424.159Z" fill="#E0E0E0" />
                                    <path
                                        d="M186.507 452.999C206.732 452.999 226.957 452.999 247.182 452.999C279.137 452.999 311.09 452.999 343.045 452.999C350.466 452.999 357.887 452.999 365.307 452.999C365.612 452.999 365.613 452.525 365.307 452.525C345.083 452.525 324.858 452.525 304.633 452.525C272.678 452.525 240.725 452.525 208.77 452.525C201.349 452.525 193.928 452.525 186.507 452.525C186.203 452.525 186.201 452.999 186.507 452.999Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M276.492 452.762C277.027 445.032 276.97 436.847 276.553 429.111C276.537 428.801 276.089 428.801 276.072 429.111C275.655 436.847 275.597 445.032 276.133 452.762C276.149 452.993 276.475 452.993 276.492 452.762Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M324.618 440.937C324.618 442.282 323.527 443.373 322.182 443.373C320.837 443.373 319.746 442.282 319.746 440.937C319.746 439.592 320.837 438.501 322.182 438.501C323.528 438.501 324.618 439.592 324.618 440.937Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M230.784 440.937C230.784 442.282 229.693 443.373 228.348 443.373C227.003 443.373 225.912 442.282 225.912 440.937C225.912 439.592 227.003 438.501 228.348 438.501C229.693 438.501 230.784 439.592 230.784 440.937Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M278.344 467.933C278.344 469.278 277.253 470.369 275.908 470.369C274.562 470.369 273.472 469.278 273.472 467.933C273.472 466.587 274.562 465.497 275.908 465.497C277.253 465.497 278.344 466.586 278.344 467.933Z"
                                        fill="#E0E0E0" />
                                    <path d="M204.172 511.227L194.45 565.89H199.918L217.84 511.227H204.172Z"
                                        fill="#E0E0E0" />
                                    <path d="M357.031 511.227L365.16 565.985H359.693L343.363 511.227H357.031Z"
                                        fill="#E0E0E0" />
                                    <path d="M393.528 511.227L402.736 565.985H397.269L379.858 511.227H393.528Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M278.18 492.574C278.18 493.919 277.09 495.01 275.744 495.01C274.399 495.01 273.308 493.919 273.308 492.574C273.308 491.228 274.399 490.138 275.744 490.138C277.09 490.138 278.18 491.228 278.18 492.574Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M186.507 479.961C206.732 479.961 226.957 479.961 247.182 479.961C279.137 479.961 311.09 479.961 343.045 479.961C350.466 479.961 357.887 479.961 365.307 479.961C365.612 479.961 365.613 479.487 365.307 479.487C345.083 479.487 324.858 479.487 304.633 479.487C272.678 479.487 240.725 479.487 208.77 479.487C201.349 479.487 193.928 479.487 186.507 479.487C186.203 479.487 186.201 479.961 186.507 479.961Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M313.412 394.622L313.351 383.003L256.269 383.305L256.331 394.925L313.412 394.622Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M320.265 423.925L320.169 405.87L256.549 406.207L256.644 424.262L320.265 423.925Z"
                                        fill="#F5F5F5" />
                                    <path
                                        d="M308.01 423.792C307.839 423.792 307.701 419.751 307.701 414.765C307.701 409.777 307.839 405.736 308.01 405.736C308.18 405.736 308.318 409.777 308.318 414.765C308.319 419.751 308.181 423.792 308.01 423.792Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M310.683 423.792C310.513 423.792 310.375 419.751 310.375 414.765C310.375 409.777 310.513 405.736 310.683 405.736C310.854 405.736 310.992 409.777 310.992 414.765C310.992 419.751 310.854 423.792 310.683 423.792Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M266.219 423.792C266.048 423.792 265.91 419.751 265.91 414.765C265.91 409.777 266.048 405.736 266.219 405.736C266.389 405.736 266.527 409.777 266.527 414.765C266.528 419.751 266.389 423.792 266.219 423.792Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M268.892 423.792C268.722 423.792 268.584 419.751 268.584 414.765C268.584 409.777 268.722 405.736 268.892 405.736C269.063 405.736 269.201 409.777 269.201 414.765C269.201 419.751 269.063 423.792 268.892 423.792Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M274.723 415.055C274.723 414.882 281.141 414.742 289.057 414.742C296.975 414.742 303.393 414.882 303.393 415.055C303.393 415.228 296.975 415.368 289.057 415.368C281.141 415.368 274.723 415.228 274.723 415.055Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M344.162 405.772L344.101 394.152L265.594 394.568L265.656 406.188L344.162 405.772Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M332.92 404.317C330.871 404.317 329.209 402.635 329.209 400.559C329.209 398.483 330.87 396.801 332.92 396.801C334.969 396.801 336.63 398.483 336.63 400.559C336.629 402.635 334.968 404.317 332.92 404.317Z"
                                        fill="#E0E0E0" />
                                    <path d="M322.716 401.721V399.398H270.164V401.721H322.716Z" fill="#E0E0E0" />
                                    <path
                                        d="M392.473 259.501C442.339 209.636 442.339 128.788 392.473 78.9226C342.608 29.0571 261.76 29.0571 211.895 78.9225C162.029 128.788 162.029 209.636 211.895 259.501C261.76 309.367 342.608 309.367 392.473 259.501Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M374.415 241.443C414.307 201.551 414.307 136.873 374.415 96.9806C334.523 57.0885 269.845 57.0885 229.953 96.9806C190.061 136.873 190.061 201.551 229.953 241.443C269.845 281.335 334.523 281.335 374.415 241.443Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M375.262 192.173C387.943 151.807 365.5 108.803 325.133 96.1222C284.767 83.4411 241.763 105.884 229.082 146.251C216.401 186.617 238.844 229.621 279.211 242.302C319.577 254.983 362.581 232.54 375.262 192.173Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M348.858 190.001C360.344 164.236 348.769 134.037 323.003 122.551C297.238 111.064 267.039 122.64 255.553 148.405C244.066 174.171 255.642 204.369 281.407 215.856C307.173 227.342 337.371 215.767 348.858 190.001Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M313.759 191.984C326.331 185.592 331.342 170.218 324.95 157.645C318.557 145.073 303.183 140.062 290.611 146.454C278.038 152.846 273.028 168.221 279.42 180.793C285.812 193.366 301.186 198.376 313.759 191.984Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M306.118 172.975L270.675 163.627L279.739 154.324L206.404 94.0874L210.456 90.1382L284.188 150.004L291.304 140.266L306.118 172.975Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M206.405 94.0872L205.291 94.716C199.794 97.8228 193.051 97.7328 187.639 94.4808L156.918 76.0176L177.595 72.7632L175.373 51.0024L203.654 70.3692C210.034 74.7372 212.797 82.77 210.456 90.138L206.405 94.0872Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M511.082 476.932C511.152 464.705 519.151 456.888 519.151 456.888C521.592 466.946 511.082 476.932 511.082 476.932Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M522.798 471.259C534.038 466.446 544.395 470.661 544.395 470.661C536.148 476.91 522.798 471.259 522.798 471.259Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M524.131 464.741C522.177 455.291 527.068 447.954 527.068 447.954C530.603 455.321 524.131 464.741 524.131 464.741Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M478.831 441.229C495.955 445.788 505.141 460.675 505.141 460.675C490.504 460.686 478.831 441.229 478.831 441.229Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M506.181 448.247C505.291 429.789 523.33 408.9 523.33 408.9C520.606 431.817 506.181 448.247 506.181 448.247Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M506.092 395.681C506.858 410.651 499.606 422.119 499.606 422.119C497.058 410.246 506.092 395.681 506.092 395.681Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M499.137 433.179C485.643 431.732 478.302 418.305 478.302 418.305C494.62 422.878 499.137 433.179 499.137 433.179Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M470.029 489.61C480.342 483.038 491.246 485.524 491.246 485.524C484.121 493.024 470.029 489.61 470.029 489.61Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M504.999 495.667C502.44 502.722 495.932 505.883 495.932 505.883C496.508 499.655 504.999 495.667 504.999 495.667Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M503.264 493.68C495.588 498.404 487.124 496.56 487.124 496.56C492.32 491.145 503.264 493.68 503.264 493.68Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M510.163 518.526C510.152 518.526 510.144 518.432 510.137 518.251C510.132 518.034 510.126 517.769 510.12 517.446C510.119 516.688 510.116 515.656 510.114 514.352C510.127 513.01 510.127 511.367 510.086 509.46C510.055 507.553 510.052 505.382 509.95 502.984C509.833 498.185 509.492 492.479 509.003 486.154C508.453 479.833 507.686 472.897 506.629 465.653C504.496 451.157 501.583 438.202 499.241 428.893C498.061 424.24 497.065 420.484 496.339 417.899C496 416.641 495.731 415.644 495.533 414.913C495.455 414.6 495.391 414.343 495.338 414.132C495.298 413.956 495.282 413.863 495.292 413.86C495.301 413.857 495.337 413.942 495.397 414.114C495.466 414.32 495.548 414.571 495.65 414.878C495.875 415.603 496.181 416.59 496.566 417.834C497.362 420.401 498.421 424.142 499.655 428.788C502.106 438.078 505.091 451.042 507.228 465.565C508.288 472.824 509.039 479.774 509.558 486.109C510.019 492.449 510.316 498.167 510.377 502.974C510.451 505.376 510.426 507.551 510.425 509.46C510.433 511.369 510.398 513.013 510.349 514.356C510.304 515.659 510.268 516.691 510.242 517.448C510.226 517.771 510.211 518.035 510.199 518.252C510.186 518.434 510.174 518.526 510.163 518.526Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M485.395 479.456C485.49 479.318 490.944 482.893 497.576 487.439C504.211 491.987 509.511 495.784 509.416 495.922C509.322 496.06 503.869 492.486 497.234 487.938C490.602 483.394 485.301 479.594 485.395 479.456Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M509.418 481.423C509.39 481.392 509.69 481.068 510.255 480.506C510.925 479.861 511.735 479.081 512.684 478.167C514.869 476.118 517.683 473.478 520.795 470.559C523.908 467.641 526.722 465.003 528.907 462.955C529.867 462.054 530.686 461.286 531.364 460.65C531.95 460.11 532.288 459.825 532.318 459.854C532.348 459.883 532.068 460.224 531.532 460.815C531.001 461.411 530.202 462.241 529.207 463.261C527.21 465.294 524.385 468.036 521.209 471.002C518.035 473.969 515.114 476.605 512.973 478.483C511.903 479.423 511.028 480.173 510.414 480.68C509.799 481.189 509.445 481.454 509.418 481.423Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M468.069 470.71C468.069 470.71 482.016 470.443 487.914 481.422C487.914 481.422 476.018 481.813 468.069 470.71Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M487.116 465.113C487.116 465.113 498.471 473.213 496.664 485.543C496.664 485.543 486.88 478.765 487.116 465.113Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M546.927 445.154C546.927 445.154 542.447 460.765 528.21 463.57C528.21 463.57 531.848 450.196 546.927 445.154Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M480.923 387.119C480.923 387.119 498.715 398.724 496.745 417.601C496.745 417.601 481.427 407.909 480.923 387.119Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M540.14 490.352C540.163 490.387 539.75 490.716 538.984 491.279C538.215 491.834 537.12 492.665 535.792 493.718C533.134 495.821 529.616 498.927 526.158 502.77C522.706 506.622 519.994 510.453 518.188 513.32C517.282 514.753 516.574 515.93 516.104 516.755C515.626 517.575 515.344 518.022 515.306 518.003C515.269 517.983 515.48 517.501 515.896 516.643C516.304 515.781 516.958 514.566 517.822 513.096C519.544 510.155 522.225 506.249 525.706 502.364C529.194 498.489 532.79 495.405 535.531 493.377C536.9 492.361 538.038 491.58 538.851 491.082C539.66 490.579 540.116 490.317 540.14 490.352Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M524.656 501.944C522.387 489.93 528.741 480.728 528.741 480.728C530.655 493.958 524.656 501.944 524.656 501.944Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M536.63 495.416C544.3 490.915 552.16 493.009 552.16 493.009C543.57 497.565 536.63 495.416 536.63 495.416Z"
                                        fill="#EBEBEB" />
                                    <path d="M484.22 519.978L490.895 563.847H529.678L538.679 520.613L484.22 519.978Z"
                                        fill="#EBEBEB" />
                                    <path
                                        d="M533.256 548.093C533.256 548.219 523.319 548.321 511.062 548.321C498.802 548.321 488.867 548.219 488.867 548.093C488.867 547.967 498.803 547.865 511.062 547.865C523.319 547.866 533.256 547.968 533.256 548.093Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M533.408 545.936C533.408 546.062 523.404 546.164 511.064 546.164C498.721 546.164 488.718 546.062 488.718 545.936C488.718 545.81 498.721 545.708 511.064 545.708C523.402 545.708 533.408 545.81 533.408 545.936Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M533.331 543.499C533.331 543.625 523.325 543.727 510.987 543.727C498.644 543.727 488.641 543.625 488.641 543.499C488.641 543.373 498.644 543.271 510.987 543.271C523.325 543.271 533.331 543.373 533.331 543.499Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M495.351 561.344C495.227 561.366 494.695 558.893 494.162 555.821C493.629 552.748 493.296 550.241 493.42 550.219C493.544 550.198 494.076 552.671 494.609 555.743C495.142 558.815 495.474 561.323 495.351 561.344Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M497.989 560.877C497.86 560.879 497.711 558.463 497.507 555.488C497.307 552.512 497.127 550.097 497.254 550.083C497.375 550.069 497.759 552.469 497.961 555.458C498.167 558.445 498.111 560.876 497.989 560.877Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M502.797 560.876C502.677 560.898 502.147 558.434 501.788 555.35C501.424 552.266 501.37 549.747 501.493 549.74C501.621 549.732 501.878 552.227 502.24 555.297C502.598 558.367 502.924 560.855 502.797 560.876Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M506.172 561.107C506.05 561.118 505.734 558.608 505.635 555.493C505.531 552.376 505.684 549.852 505.806 549.855C505.935 549.858 505.986 552.375 506.089 555.478C506.189 558.579 506.301 561.097 506.172 561.107Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M512.148 560.877C512.022 560.882 511.84 558.495 511.74 555.549C511.641 552.601 511.661 550.209 511.787 550.204C511.913 550.201 512.096 552.585 512.195 555.534C512.295 558.481 512.273 560.874 512.148 560.877Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M516.513 561.109C516.387 561.108 516.305 558.64 516.33 555.596C516.356 552.552 516.477 550.086 516.603 550.087C516.729 550.088 516.81 552.556 516.785 555.6C516.76 558.643 516.639 561.11 516.513 561.109Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M520.605 560.523C520.48 560.511 520.628 557.931 520.936 554.762C521.245 551.592 521.595 549.032 521.72 549.044C521.845 549.056 521.697 551.635 521.389 554.805C521.081 557.975 520.73 560.535 520.605 560.523Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M525.881 559.948C525.761 559.933 525.949 557.72 526.534 555.049C527.112 552.375 527.86 550.285 527.976 550.321C528.101 550.358 527.553 552.493 526.979 555.146C526.399 557.796 526.011 559.965 525.881 559.948Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M479.77 511.291V519.499C479.77 521.284 481.218 522.731 483.002 522.731H539.163C540.948 522.731 542.395 521.284 542.395 519.499V511.291H479.77Z"
                                        fill="#EBEBEB" />
                                    <path d="M484.639 522.732L485.106 525.344L536.926 529.038L538.239 522.732H484.639Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M539.582 564.977C539.582 565.15 432.31 565.289 300.012 565.289C167.669 565.289 60.4188 565.149 60.4188 564.977C60.4188 564.805 167.669 564.665 300.012 564.665C432.308 564.665 539.582 564.804 539.582 564.977Z"
                                        fill="#263238" />
                                    <path
                                        d="M41.2344 209.686C41.2344 209.686 53.5356 260.064 108.593 248.524C108.593 248.524 92.6364 197.506 41.2344 209.686Z"
                                        fill="#455A64" />
                                    <path
                                        d="M67.8359 285.98C67.8359 285.98 93.1115 323.665 134.869 297.605C134.869 297.605 106.397 260.496 67.8359 285.98Z"
                                        fill="#455A64" />
                                    <path
                                        d="M108.108 343.471C108.108 343.471 144.986 374.833 180.302 335.969C180.302 335.969 140.309 306.126 108.108 343.471Z"
                                        fill="#455A64" />
                                    <path
                                        d="M146.22 222.522C146.22 222.522 105.321 242.174 125.17 287.216C128.084 285.581 165.545 263.45 146.22 222.522Z"
                                        fill="#455A64" />
                                    <path
                                        d="M155.098 276.826C155.098 276.826 134.701 304.364 165.096 328.024C166.995 325.073 184.801 298.77 155.098 276.826Z"
                                        fill="#455A64" />
                                    <path
                                        d="M60.4988 151.71C60.4988 151.71 55.808 192.545 99.9128 199.086C99.9128 199.086 102.061 156.772 60.4988 151.71Z"
                                        fill="#455A64" />
                                    <path
                                        d="M123.755 110.394C123.755 110.394 88.0788 125.293 103.574 167.103C103.574 167.103 139.322 149.262 123.755 110.394Z"
                                        fill="#455A64" />
                                    <path
                                        d="M145.286 170.057C145.286 170.057 98.0493 175.446 102.21 226.852C102.21 226.852 150.449 218.21 145.286 170.057Z"
                                        fill="#455A64" />
                                    <path
                                        d="M212.502 349.498C212.502 349.498 212.302 349.428 211.904 349.32C211.486 349.21 210.899 349.054 210.135 348.851C208.58 348.441 206.271 347.898 203.369 346.947C197.542 345.16 189.196 342.128 179.591 336.938C169.983 331.787 159.236 324.294 148.782 314.352C143.556 309.384 138.432 303.789 133.56 297.638C132.389 296.064 131.208 294.477 130.018 292.877C129.424 292.077 128.828 291.273 128.228 290.465C127.649 289.643 127.12 288.783 126.561 287.939C125.456 286.242 124.342 284.532 123.221 282.812C122.201 281.028 121.176 279.234 120.143 277.428C119.63 276.524 119.118 275.621 118.608 274.722C118.15 273.795 117.694 272.871 117.239 271.95C116.336 270.105 115.41 268.286 114.542 266.456C113.751 264.59 112.965 262.738 112.186 260.902C111.802 259.982 111.395 259.074 111.035 258.153C110.702 257.222 110.369 256.294 110.039 255.37C109.378 253.523 108.722 251.693 108.072 249.879C107.526 248.032 106.985 246.203 106.451 244.392C106.184 243.488 105.917 242.588 105.653 241.691C105.383 240.797 105.212 239.883 104.987 238.988C104.564 237.19 104.146 235.414 103.733 233.658C100.637 219.556 99.9532 206.481 100.221 195.59C100.472 184.664 102.058 175.938 103.091 169.931C103.733 166.948 104.304 164.646 104.649 163.076C104.822 162.304 104.954 161.712 105.047 161.29C105.134 160.887 105.165 160.677 105.165 160.677C105.165 160.677 105.098 160.877 104.993 161.276C104.886 161.694 104.738 162.284 104.542 163.049C104.163 164.612 103.558 166.908 102.885 169.889C101.787 175.892 100.139 184.628 99.8392 195.578C99.5224 206.494 100.169 219.61 103.247 233.762C103.659 235.523 104.075 237.306 104.496 239.11C104.72 240.009 104.891 240.927 105.16 241.823C105.424 242.722 105.69 243.626 105.957 244.534C106.491 246.351 107.032 248.187 107.577 250.04C108.227 251.859 108.882 253.697 109.545 255.55C109.876 256.476 110.208 257.408 110.542 258.342C110.902 259.268 111.31 260.177 111.694 261.101C112.475 262.944 113.261 264.803 114.054 266.675C114.926 268.511 115.853 270.339 116.759 272.19C117.215 273.114 117.674 274.042 118.133 274.972C118.644 275.874 119.158 276.78 119.673 277.688C120.708 279.5 121.739 281.301 122.762 283.089C123.887 284.816 125.006 286.53 126.116 288.234C126.677 289.082 127.209 289.944 127.79 290.769C128.391 291.579 128.991 292.385 129.587 293.189C130.784 294.794 131.97 296.386 133.146 297.964C138.039 304.13 143.188 309.736 148.439 314.71C158.945 324.664 169.751 332.148 179.409 337.271C189.064 342.432 197.451 345.418 203.306 347.145C206.223 348.068 208.542 348.578 210.107 348.954C210.876 349.134 211.468 349.274 211.889 349.372C212.294 349.464 212.502 349.498 212.502 349.498Z"
                                        fill="#263238" />
                                    <path
                                        d="M159.515 299.028C159.478 299.033 159.494 299.443 159.552 300.182C159.61 300.921 159.722 301.988 159.882 303.303C160.203 305.934 160.748 309.558 161.522 313.529C162.299 317.501 163.158 321.062 163.852 323.621C164.199 324.9 164.496 325.929 164.721 326.636C164.944 327.343 165.084 327.729 165.12 327.72C165.156 327.71 165.084 327.306 164.922 326.582C164.73 325.748 164.496 324.728 164.219 323.528C163.622 320.952 162.822 317.387 162.047 313.425C161.274 309.465 160.673 305.863 160.257 303.251C160.061 302.035 159.894 301.002 159.759 300.156C159.638 299.425 159.551 299.023 159.515 299.028Z"
                                        fill="#263238" />
                                    <path
                                        d="M149.469 339.927C149.476 339.963 149.889 339.923 150.63 339.821C151.485 339.696 152.531 339.543 153.764 339.363C156.407 338.969 160.062 338.449 164.111 337.974C168.161 337.5 171.838 337.162 174.501 336.934C175.742 336.825 176.795 336.731 177.656 336.655C178.401 336.583 178.812 336.527 178.81 336.49C178.809 336.453 178.394 336.44 177.645 336.447C176.896 336.453 175.812 336.489 174.476 336.555C171.801 336.687 168.11 336.966 164.049 337.441C159.99 337.918 156.334 338.499 153.701 338.988C152.385 339.233 151.323 339.448 150.592 339.616C149.862 339.782 149.462 339.891 149.469 339.927Z"
                                        fill="#263238" />
                                    <path
                                        d="M99.762 289.94C99.756 289.978 100.242 290.093 101.124 290.269C102.109 290.464 103.363 290.711 104.861 291.006C108.016 291.629 112.362 292.537 117.128 293.69C121.896 294.847 126.176 296.03 129.266 296.92C130.734 297.342 131.962 297.696 132.926 297.974C133.792 298.22 134.276 298.34 134.287 298.306C134.299 298.271 133.836 298.084 132.99 297.776C132.144 297.467 130.91 297.048 129.377 296.556C126.311 295.572 122.034 294.328 117.256 293.167C112.477 292.012 108.107 291.16 104.929 290.632C103.34 290.366 102.052 290.173 101.158 290.062C100.265 289.949 99.768 289.903 99.762 289.94Z"
                                        fill="#263238" />
                                    <path
                                        d="M135.863 251.326C135.83 251.307 135.534 251.753 135.023 252.576C134.504 253.396 133.814 254.619 133.016 256.158C131.417 259.234 129.502 263.655 128.03 268.749C126.57 273.848 125.845 278.61 125.567 282.066C125.424 283.794 125.36 285.197 125.364 286.167C125.359 287.136 125.375 287.672 125.412 287.673C125.449 287.674 125.504 287.14 125.573 286.176C125.633 285.213 125.755 283.818 125.945 282.104C126.319 278.674 127.097 273.959 128.548 268.896C130.008 263.84 131.852 259.431 133.357 256.326C134.107 254.772 134.744 253.528 135.205 252.678C135.658 251.826 135.894 251.345 135.863 251.326Z"
                                        fill="#263238" />
                                    <path
                                        d="M81.0788 227.828C81.0596 227.861 81.4484 228.132 82.166 228.595C82.9712 229.121 83.9852 229.782 85.1912 230.57C87.7328 232.255 91.178 234.682 94.7936 237.607C98.4056 240.538 101.494 243.406 103.67 245.543C104.691 246.56 105.548 247.415 106.23 248.094C106.831 248.7 107.178 249.024 107.205 248.999C107.233 248.974 106.939 248.603 106.383 247.952C105.831 247.298 104.998 246.383 103.941 245.276C101.828 243.064 98.7644 240.137 95.1332 237.191C91.5008 234.251 88.0016 231.86 85.3988 230.252C84.098 229.447 83.0288 228.822 82.274 228.418C81.5216 228.006 81.0968 227.796 81.0788 227.828Z"
                                        fill="#263238" />
                                    <path
                                        d="M132.655 190.54C132.642 190.527 132.509 190.629 132.268 190.836C131.983 191.091 131.64 191.397 131.227 191.764C130.328 192.575 129.059 193.781 127.516 195.299C124.428 198.333 120.294 202.662 116.006 207.69C111.721 212.723 108.102 217.492 105.596 221.022C104.342 222.786 103.354 224.232 102.695 225.247C102.397 225.713 102.149 226.101 101.944 226.422C101.777 226.693 101.696 226.842 101.712 226.852C101.728 226.863 101.837 226.735 102.032 226.483C102.26 226.177 102.535 225.81 102.865 225.367C103.633 224.325 104.658 222.934 105.902 221.247C108.482 217.78 112.14 213.06 116.414 208.039C120.691 203.025 124.771 198.665 127.784 195.568C129.253 194.073 130.464 192.839 131.371 191.915C131.755 191.519 132.076 191.189 132.341 190.915C132.559 190.683 132.667 190.553 132.655 190.54Z"
                                        fill="#263238" />
                                    <path
                                        d="M75.7651 164.983C75.7375 165.008 76.1011 165.461 76.7803 166.259C77.5183 167.131 78.4819 168.27 79.6435 169.643C82.0447 172.512 85.2727 176.552 88.5955 181.193C91.9135 185.839 94.6915 190.2 96.6307 193.4C97.5547 194.944 98.3203 196.224 98.9071 197.204C99.4411 198.106 99.7519 198.595 99.7855 198.577C99.8179 198.559 99.5695 198.036 99.0907 197.102C98.6155 196.168 97.8895 194.834 96.9583 193.207C95.0995 189.95 92.3623 185.54 89.0323 180.88C85.6999 176.224 82.4131 172.207 79.9327 169.394C78.6931 167.987 77.6671 166.868 76.9363 166.117C76.2079 165.362 75.7915 164.957 75.7651 164.983Z"
                                        fill="#263238" />
                                    <path
                                        d="M118.472 126.215C118.438 126.201 118.176 126.734 117.729 127.712C117.282 128.688 116.66 130.113 115.911 131.882C114.412 135.418 112.432 140.343 110.396 145.839C108.362 151.338 106.659 156.366 105.494 160.026C104.911 161.856 104.456 163.342 104.16 164.375C103.862 165.407 103.714 165.983 103.749 165.994C103.784 166.005 104 165.45 104.359 164.439C104.743 163.336 105.247 161.891 105.855 160.146C107.112 156.52 108.868 151.518 110.9 146.026C112.933 140.536 114.855 135.597 116.263 132.026C116.937 130.306 117.496 128.88 117.922 127.793C118.309 126.791 118.507 126.23 118.472 126.215Z"
                                        fill="#263238" />
                                    <path
                                        d="M560.088 202.528C560.088 202.528 547.788 252.907 492.73 241.366C492.73 241.366 508.686 190.348 560.088 202.528Z"
                                        fill="#455A64" />
                                    <path
                                        d="M533.486 278.823C533.486 278.823 508.211 316.508 466.453 290.448C466.453 290.448 494.926 253.339 533.486 278.823Z"
                                        fill="#455A64" />
                                    <path
                                        d="M493.215 336.314C493.215 336.314 456.338 367.676 421.022 328.811C421.022 328.811 461.014 298.969 493.215 336.314Z"
                                        fill="#455A64" />
                                    <path
                                        d="M455.102 215.365C455.102 215.365 496.002 235.017 476.153 280.059C473.239 278.424 435.778 256.293 455.102 215.365Z"
                                        fill="#455A64" />
                                    <path
                                        d="M446.225 269.669C446.225 269.669 466.622 297.208 436.227 320.867C434.328 317.916 416.522 291.613 446.225 269.669Z"
                                        fill="#455A64" />
                                    <path
                                        d="M540.824 144.553C540.824 144.553 545.514 185.388 501.41 191.929C501.41 191.929 499.262 149.615 540.824 144.553Z"
                                        fill="#455A64" />
                                    <path
                                        d="M477.567 103.237C477.567 103.237 513.243 118.136 497.748 159.945C497.748 159.945 462 142.105 477.567 103.237Z"
                                        fill="#455A64" />
                                    <path
                                        d="M456.036 162.899C456.036 162.899 503.273 168.288 499.112 219.693C499.112 219.693 450.874 211.052 456.036 162.899Z"
                                        fill="#455A64" />
                                    <path
                                        d="M388.82 342.341C388.82 342.341 389.021 342.271 389.419 342.163C389.837 342.053 390.424 341.897 391.188 341.694C392.743 341.283 395.052 340.741 397.954 339.789C403.781 338.003 412.127 334.97 421.732 329.78C431.34 324.63 442.087 317.137 452.54 307.195C457.766 302.227 462.89 296.631 467.762 290.48C468.932 288.907 470.114 287.319 471.305 285.72C471.899 284.919 472.495 284.114 473.094 283.308C473.672 282.486 474.202 281.625 474.761 280.782C475.866 279.085 476.98 277.375 478.1 275.654C479.119 273.871 480.145 272.077 481.178 270.271C481.692 269.366 482.203 268.464 482.713 267.565C483.172 266.639 483.628 265.713 484.082 264.793C484.986 262.947 485.911 261.128 486.78 259.298C487.571 257.432 488.357 255.581 489.136 253.745C489.52 252.824 489.926 251.917 490.286 250.995C490.62 250.064 490.952 249.137 491.284 248.213C491.945 246.366 492.601 244.535 493.25 242.721C493.796 240.875 494.338 239.046 494.872 237.235C495.139 236.33 495.406 235.43 495.671 234.535C495.941 233.641 496.112 232.727 496.337 231.831C496.76 230.034 497.178 228.258 497.591 226.502C500.687 212.4 501.371 199.325 501.103 188.433C500.852 177.507 499.266 168.782 498.233 162.775C497.591 159.792 497.02 157.49 496.675 155.921C496.502 155.149 496.37 154.556 496.277 154.135C496.19 153.732 496.159 153.522 496.159 153.522C496.159 153.522 496.226 153.722 496.331 154.121C496.438 154.539 496.586 155.127 496.782 155.894C497.161 157.457 497.766 159.753 498.439 162.734C499.537 168.737 501.185 177.473 501.485 188.423C501.8 199.339 501.155 212.455 498.077 226.607C497.665 228.368 497.249 230.151 496.828 231.955C496.604 232.854 496.433 233.772 496.164 234.668C495.9 235.567 495.634 236.471 495.367 237.379C494.833 239.196 494.292 241.032 493.747 242.885C493.097 244.704 492.442 246.542 491.779 248.395C491.448 249.321 491.116 250.253 490.782 251.187C490.422 252.113 490.014 253.022 489.629 253.946C488.848 255.789 488.062 257.648 487.268 259.52C486.397 261.356 485.47 263.184 484.564 265.035C484.108 265.959 483.649 266.887 483.19 267.817C482.677 268.719 482.165 269.625 481.65 270.533C480.614 272.345 479.584 274.146 478.561 275.934C477.436 277.661 476.317 279.375 475.207 281.078C474.646 281.925 474.114 282.788 473.533 283.613C472.932 284.423 472.333 285.229 471.736 286.033C470.539 287.637 469.352 289.23 468.176 290.808C463.284 296.973 458.135 302.58 452.884 307.554C442.379 317.508 431.573 324.992 421.914 330.115C412.259 335.276 403.872 338.262 398.017 339.989C395.101 340.91 392.78 341.421 391.216 341.798C390.446 341.978 389.855 342.117 389.434 342.216C389.029 342.307 388.82 342.341 388.82 342.341Z"
                                        fill="#263238" />
                                    <path
                                        d="M441.808 291.871C441.845 291.876 441.829 292.286 441.77 293.025C441.713 293.765 441.601 294.831 441.44 296.147C441.12 298.778 440.575 302.401 439.801 306.372C439.024 310.344 438.164 313.905 437.471 316.464C437.125 317.743 436.826 318.774 436.602 319.479C436.379 320.186 436.238 320.573 436.202 320.563C436.166 320.553 436.238 320.149 436.4 319.425C436.592 318.591 436.826 317.571 437.102 316.371C437.7 313.795 438.499 310.23 439.274 306.269C440.047 302.31 440.648 298.706 441.065 296.094C441.26 294.878 441.427 293.845 441.563 292.999C441.686 292.268 441.772 291.866 441.808 291.871Z"
                                        fill="#263238" />
                                    <path
                                        d="M451.854 332.769C451.847 332.805 451.434 332.766 450.692 332.664C449.838 332.539 448.792 332.385 447.559 332.205C444.916 331.812 441.26 331.292 437.212 330.817C433.162 330.343 429.485 330.004 426.822 329.776C425.581 329.667 424.528 329.574 423.667 329.498C422.922 329.426 422.512 329.37 422.513 329.332C422.514 329.295 422.929 329.282 423.678 329.289C424.427 329.295 425.51 329.331 426.847 329.397C429.522 329.529 433.213 329.809 437.274 330.283C441.332 330.759 444.989 331.34 447.622 331.83C448.938 332.074 450 332.289 450.731 332.457C451.46 332.624 451.861 332.733 451.854 332.769Z"
                                        fill="#263238" />
                                    <path
                                        d="M501.561 282.782C501.567 282.82 501.081 282.935 500.199 283.111C499.214 283.306 497.96 283.553 496.462 283.848C493.307 284.471 488.961 285.379 484.194 286.532C479.427 287.689 475.146 288.872 472.056 289.762C470.589 290.185 469.362 290.539 468.396 290.818C467.531 291.064 467.046 291.184 467.034 291.149C467.022 291.114 467.486 290.927 468.332 290.62C469.178 290.31 470.411 289.891 471.945 289.4C475.012 288.415 479.288 287.172 484.066 286.012C488.844 284.855 493.215 284.004 496.392 283.476C497.981 283.211 499.27 283.018 500.164 282.906C501.058 282.792 501.555 282.746 501.561 282.782Z"
                                        fill="#263238" />
                                    <path
                                        d="M465.46 244.169C465.492 244.15 465.789 244.596 466.3 245.419C466.818 246.239 467.509 247.462 468.306 249.001C469.906 252.078 471.821 256.498 473.292 261.592C474.753 266.69 475.477 271.454 475.756 274.909C475.899 276.637 475.962 278.04 475.959 279.01C475.963 279.979 475.948 280.514 475.911 280.516C475.873 280.517 475.818 279.983 475.749 279.019C475.689 278.056 475.566 276.661 475.377 274.948C475.002 271.518 474.225 266.802 472.775 261.74C471.315 256.684 469.47 252.275 467.965 249.17C467.215 247.616 466.578 246.372 466.117 245.522C465.665 244.669 465.429 244.188 465.46 244.169Z"
                                        fill="#263238" />
                                    <path
                                        d="M520.243 220.671C520.263 220.704 519.874 220.975 519.156 221.438C518.351 221.964 517.337 222.625 516.13 223.413C513.588 225.097 510.143 227.525 506.529 230.45C502.917 233.381 499.828 236.249 497.652 238.386C496.631 239.403 495.774 240.258 495.093 240.936C494.491 241.542 494.145 241.866 494.117 241.841C494.089 241.815 494.383 241.445 494.939 240.794C495.491 240.14 496.324 239.225 497.381 238.118C499.494 235.905 502.558 232.977 506.189 230.033C509.821 227.093 513.321 224.702 515.923 223.094C517.224 222.289 518.293 221.664 519.047 221.259C519.801 220.849 520.225 220.639 520.243 220.671Z"
                                        fill="#263238" />
                                    <path
                                        d="M468.667 183.383C468.68 183.369 468.814 183.471 469.055 183.679C469.339 183.933 469.682 184.239 470.095 184.607C470.994 185.418 472.264 186.624 473.807 188.142C476.894 191.175 481.028 195.506 485.316 200.533C489.601 205.566 493.22 210.335 495.726 213.865C496.98 215.629 497.969 217.075 498.628 218.09C498.925 218.556 499.172 218.943 499.379 219.264C499.546 219.536 499.626 219.684 499.61 219.693C499.595 219.704 499.486 219.577 499.29 219.325C499.062 219.019 498.787 218.652 498.456 218.209C497.688 217.166 496.663 215.775 495.42 214.088C492.84 210.621 489.182 205.902 484.908 200.881C480.631 195.866 476.551 191.505 473.538 188.409C472.069 186.914 470.858 185.681 469.951 184.757C469.567 184.361 469.247 184.031 468.982 183.757C468.763 183.525 468.655 183.397 468.667 183.383Z"
                                        fill="#263238" />
                                    <path
                                        d="M525.557 157.825C525.585 157.85 525.221 158.303 524.542 159.101C523.804 159.973 522.84 161.112 521.679 162.485C519.278 165.355 516.05 169.394 512.728 174.035C509.41 178.681 506.631 183.042 504.693 186.243C503.769 187.787 503.003 189.067 502.416 190.047C501.882 190.947 501.572 191.438 501.538 191.42C501.506 191.402 501.754 190.879 502.233 189.945C502.708 189.011 503.434 187.677 504.365 186.05C506.224 182.793 508.961 178.385 512.291 173.723C515.624 169.067 518.91 165.05 521.391 162.237C522.63 160.83 523.656 159.711 524.387 158.96C525.116 158.205 525.531 157.801 525.557 157.825Z"
                                        fill="#263238" />
                                    <path
                                        d="M482.85 119.058C482.883 119.043 483.146 119.576 483.592 120.554C484.04 121.531 484.662 122.955 485.41 124.724C486.908 128.26 488.889 133.185 490.926 138.681C492.96 144.181 494.661 149.209 495.828 152.869C496.411 154.699 496.866 156.184 497.162 157.218C497.46 158.25 497.607 158.826 497.572 158.836C497.536 158.847 497.322 158.293 496.963 157.281C496.579 156.178 496.075 154.734 495.468 152.989C494.211 149.362 492.454 144.361 490.423 138.868C488.39 133.378 486.466 128.439 485.06 124.868C484.386 123.147 483.827 121.723 483.401 120.636C483.013 119.634 482.815 119.072 482.85 119.058Z"
                                        fill="#263238" />
                                    <path
                                        d="M363.374 416.634C363.374 416.634 369.588 441.472 363.374 451.534C363.115 451.953 362.844 452.372 362.562 452.79C354.418 464.808 338.999 469.567 325.265 464.863L255.336 440.908L260.678 422.133L305.567 427.675L353.474 414.642L363.374 416.634Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M332.193 378.296C332.193 378.296 354.593 443.539 353.475 459.191C352.356 474.843 309.11 556.82 309.11 556.82L290.148 548.113C290.148 548.113 297.422 525.107 302.266 504.983C304.712 494.821 305.678 482.477 307.553 477.476C313.143 462.569 319.847 454.809 319.847 454.809L289.336 392.085L332.193 378.296Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M270.84 334.79C270.84 334.79 264.222 352.979 268.803 370.16C273.385 387.342 316.398 457.776 316.398 457.776L366.199 428.966C366.199 428.966 364.281 366.206 346.935 331.187L270.84 334.79Z"
                                        fill="#263238" />
                                    <path
                                        d="M353.075 436.435C353.096 436.426 353.193 436.617 353.36 436.989C353.53 437.36 353.77 437.913 354.021 438.648C354.535 440.108 355.156 442.287 355.453 445.056C355.749 447.82 355.705 451.158 355.177 454.791C354.907 456.609 354.575 458.499 354.081 460.444C353.572 462.381 352.942 464.348 352.233 466.338C349.395 474.296 346.342 481.299 344.128 486.361C343.011 488.888 342.085 490.923 341.425 492.32C341.114 492.962 340.858 493.492 340.651 493.923C340.467 494.287 340.362 494.473 340.341 494.464C340.322 494.456 340.389 494.252 340.535 493.872C340.714 493.429 340.935 492.883 341.201 492.222C341.833 490.71 342.685 488.67 343.721 486.186C345.83 481.084 348.817 474.056 351.643 466.129C352.349 464.149 352.978 462.195 353.487 460.291C353.98 458.386 354.325 456.496 354.605 454.706C355.159 451.114 355.247 447.829 355.011 445.096C354.775 442.362 354.227 440.193 353.788 438.721C353.351 437.247 353.017 436.459 353.075 436.435Z"
                                        fill="#F16422" />
                                    <path
                                        d="M303.988 496.42C303.945 496.416 303.984 495.814 304.091 494.732C304.189 493.648 304.379 492.087 304.647 490.16C305.208 486.32 306.076 480.972 308.068 475.342C310.051 469.704 312.848 465.045 314.914 461.762C315.963 460.123 316.833 458.812 317.459 457.923C318.081 457.032 318.442 456.549 318.478 456.573C318.514 456.597 318.222 457.124 317.663 458.055C317.041 459.087 316.245 460.41 315.289 461.992C313.324 465.328 310.616 469.98 308.656 475.551C306.688 481.114 305.754 486.414 305.082 490.228C304.78 492.052 304.528 493.575 304.331 494.764C304.151 495.836 304.031 496.426 303.988 496.42Z"
                                        fill="#F16422" />
                                    <path
                                        d="M352.774 422.781C352.754 422.787 352.676 422.591 352.548 422.21C352.404 421.76 352.227 421.208 352.014 420.54C351.538 418.995 350.896 416.912 350.118 414.38C348.514 409.181 346.244 402.017 343.557 394.164C340.866 386.31 338.269 379.256 336.349 374.166C335.413 371.688 334.642 369.649 334.072 368.137C333.831 367.478 333.633 366.935 333.471 366.491C333.34 366.111 333.28 365.909 333.301 365.9C333.321 365.892 333.418 366.079 333.588 366.443C333.78 366.875 334.014 367.404 334.298 368.046C334.905 369.443 335.749 371.478 336.762 374.005C338.79 379.058 341.455 386.097 344.15 393.961C346.84 401.823 349.047 409.019 350.544 414.254C351.292 416.873 351.874 418.998 352.25 420.473C352.419 421.154 352.558 421.716 352.671 422.175C352.759 422.568 352.796 422.775 352.774 422.781Z"
                                        fill="#455A64" />
                                    <path
                                        d="M323.497 374.095C323.425 374.186 321.931 372.966 319.283 371.367C317.964 370.561 316.331 369.708 314.47 368.87C312.596 368.061 310.488 367.284 308.216 366.662C305.938 366.062 303.724 365.681 301.697 365.443C299.666 365.237 297.826 365.157 296.28 365.196C293.188 365.253 291.284 365.563 291.268 365.448C291.26 365.406 291.731 365.3 292.59 365.148C293.447 364.982 294.706 364.839 296.266 364.755C297.827 364.661 299.693 364.693 301.756 364.872C303.815 365.081 306.066 365.451 308.38 366.061C310.686 366.691 312.821 367.497 314.707 368.347C316.582 369.225 318.214 370.13 319.518 370.994C320.826 371.849 321.845 372.601 322.504 373.175C323.17 373.735 323.524 374.061 323.497 374.095Z"
                                        fill="#455A64" />
                                    <path
                                        d="M341.818 303.558C342.179 295.327 351.896 284.99 349.386 261.631C346.756 237.138 343.028 215.551 343.028 215.551L324.569 220.058L321.392 215.551L290.898 222.802L286.152 227.333L265.001 235.982C262.47 237.017 260.472 239.04 259.468 241.583L244.676 279.047L212.652 257.507L200.516 273.953C200.516 273.953 240.84 310.95 251.373 309.882C260.82 308.923 268.73 294.601 272.651 286.024L278.721 311.332C278.721 311.332 269.085 328.25 267.188 356.976L330.525 359.378C334.486 359.528 338.289 357.812 340.798 354.744L352.774 340.093C352.774 340.093 341.456 311.789 341.818 303.558Z"
                                        fill="#F16422" />
                                    <path
                                        d="M334.404 220.113L342.573 216.371L374.669 188.373L386.218 139.584L406.637 148.11C406.637 148.11 404.682 184.771 402.132 197.379C399.582 209.985 347.992 250.739 347.992 250.739L334.404 220.113Z"
                                        fill="#F16422" />
                                    <path
                                        d="M345.597 227.597C345.686 227.592 345.861 229.187 346.191 231.761C346.539 234.507 346.978 237.983 347.464 241.826C347.949 245.761 348.344 249.33 348.568 251.921C348.681 253.215 348.755 254.265 348.787 254.993C348.818 255.72 348.815 256.123 348.772 256.128C348.683 256.135 348.469 254.543 348.129 251.969C347.779 249.222 347.335 245.747 346.844 241.902C346.359 237.968 345.965 234.399 345.752 231.806C345.646 230.51 345.584 229.458 345.561 228.731C345.543 228.002 345.554 227.599 345.597 227.597Z"
                                        fill="#263238" />
                                    <path
                                        d="M323.691 293.125C323.674 293.14 323.468 292.927 323.091 292.51C322.677 292.042 322.136 291.428 321.462 290.665C320.022 288.992 318.016 286.663 315.559 283.808C310.581 277.932 303.78 269.903 296.266 261.034C292.497 256.542 288.908 252.266 285.661 248.398L285.532 248.244L285.631 248.071C286.437 246.649 287.215 245.278 287.961 243.962L288.256 244.357C286.867 244.649 285.548 244.711 284.348 244.972L284 245.047L284.044 244.698C284.689 239.599 285.219 235.393 285.6 232.384C285.794 230.968 285.95 229.836 286.066 228.991C286.182 228.214 286.255 227.802 286.28 227.806C286.305 227.809 286.281 228.224 286.214 229.008C286.131 229.856 286.021 230.994 285.882 232.416C285.554 235.432 285.096 239.647 284.541 244.757L284.238 244.483C285.492 244.198 286.816 244.122 288.136 243.83L288.724 243.701L288.432 244.226C287.695 245.548 286.928 246.925 286.132 248.353L286.101 248.027C289.36 251.887 292.962 256.151 296.745 260.632C304.204 269.548 310.956 277.618 315.897 283.524C318.291 286.432 320.245 288.804 321.648 290.509C322.285 291.304 322.796 291.942 323.187 292.429C323.534 292.871 323.708 293.111 323.691 293.125Z"
                                        fill="#263238" />
                                    <path
                                        d="M328.429 289.656C328.407 289.652 328.432 289.377 328.501 288.858C328.585 288.275 328.693 287.522 328.827 286.589C329.128 284.622 329.607 281.781 330.223 278.279C330.835 274.775 331.587 270.608 332.268 265.962C332.947 261.318 333.536 256.183 333.626 250.773C333.742 244.867 333.259 239.264 332.38 234.365L332.594 234.59C331.141 234.241 329.745 233.907 328.41 233.587L327.774 233.435L328.334 233.102C329.406 232.467 330.421 231.867 331.389 231.294L331.32 231.649C329.992 229.749 329.002 227.934 328.078 226.355C327.182 224.786 326.401 223.421 325.747 222.277C325.102 221.156 324.588 220.292 324.228 219.711C323.872 219.127 323.668 218.831 323.692 218.813C323.702 218.805 323.764 218.871 323.876 219.008C323.989 219.144 324.151 219.351 324.348 219.632C324.747 220.19 325.302 221.035 325.983 222.135C326.666 223.265 327.481 224.611 328.417 226.157C329.366 227.711 330.398 229.527 331.712 231.356L331.868 231.575L331.641 231.713C330.679 232.297 329.671 232.909 328.606 233.556L328.531 233.071C329.869 233.379 331.267 233.702 332.724 234.038L332.904 234.08L332.938 234.264C333.86 239.19 334.369 244.838 334.251 250.785C334.16 256.233 333.55 261.393 332.839 266.046C332.124 270.702 331.327 274.863 330.658 278.357C329.997 281.793 329.457 284.6 329.067 286.628C328.886 287.553 328.74 288.299 328.626 288.876C328.518 289.392 328.45 289.659 328.429 289.656Z"
                                        fill="#263238" />
                                    <path
                                        d="M332.359 302.572C332.378 302.61 332.046 302.819 331.425 303.163C330.807 303.511 329.894 303.979 328.753 304.53C326.472 305.634 323.253 307.028 319.604 308.321C315.954 309.61 312.573 310.55 310.106 311.126C308.873 311.416 307.868 311.624 307.169 311.743C306.47 311.864 306.08 311.912 306.071 311.869C306.05 311.778 307.565 311.382 309.995 310.698C312.425 310.014 315.765 309.013 319.395 307.73C323.023 306.445 326.25 305.123 328.569 304.127C330.891 303.133 332.318 302.489 332.359 302.572Z"
                                        fill="#263238" />
                                    <path
                                        d="M333.425 312.38C333.419 312.47 332.28 312.47 330.446 312.471C328.61 312.472 326.078 312.491 323.283 312.611C320.488 312.732 317.962 312.93 316.133 313.088C314.304 313.244 313.17 313.342 313.157 313.252C313.145 313.17 314.259 312.918 316.083 312.648C317.907 312.378 320.442 312.108 323.256 311.986C326.068 311.866 328.619 311.916 330.459 312.029C332.298 312.142 333.43 312.298 333.425 312.38Z"
                                        fill="#263238" />
                                    <path
                                        d="M328.767 302.819C328.594 302.824 328.378 299.88 328.286 296.246C328.192 292.61 328.257 289.661 328.43 289.657C328.603 289.652 328.818 292.596 328.911 296.231C329.004 299.864 328.94 302.815 328.767 302.819Z"
                                        fill="#263238" />
                                    <path
                                        d="M327.825 311.794C327.655 311.819 327.283 310.298 326.994 308.394C326.704 306.49 326.61 304.926 326.78 304.901C326.95 304.875 327.322 306.398 327.612 308.302C327.9 310.204 327.996 311.769 327.825 311.794Z"
                                        fill="#263238" />
                                    <path
                                        d="M335.328 358.624C335.284 358.625 335.217 357.986 335.133 356.831C335.049 355.676 334.928 354.005 334.743 351.944C334.393 347.821 333.77 342.138 332.837 335.894C331.898 329.65 330.829 324.032 329.955 319.988C329.527 317.964 329.153 316.331 328.895 315.203C328.637 314.074 328.514 313.444 328.556 313.433C328.598 313.422 328.8 314.03 329.131 315.142C329.461 316.253 329.901 317.874 330.386 319.89C331.372 323.92 332.515 329.54 333.456 335.802C334.39 342.062 334.946 347.771 335.184 351.912C335.312 353.982 335.366 355.661 335.376 356.82C335.386 357.98 335.371 358.622 335.328 358.624Z"
                                        fill="#263238" />
                                    <g opacity="0.3">
                                        <path
                                            d="M284.091 244.887L285.498 245.477L283.938 249.097C283.938 249.097 307.976 278.446 314.502 284.122C322.422 291.009 322.659 291.899 322.659 291.899L285.88 248.211L288.195 244.092L284.091 244.887Z"
                                            fill="black" />
                                    </g>
                                    <g opacity="0.3">
                                        <path
                                            d="M301.334 313.314C313.108 309.646 324.882 305.976 336.656 302.308C337.225 304.322 336.205 306.526 334.627 307.901C333.048 309.276 331.003 309.976 328.989 310.547C320.487 312.958 310.228 314.437 301.464 313.314"
                                            fill="black" />
                                    </g>
                                    <path
                                        d="M253.4 286.774C253.222 286.865 252.167 283.954 249.375 281.56C246.621 279.118 243.594 278.47 243.66 278.281C243.674 278.211 244.443 278.267 245.619 278.661C246.791 279.049 248.349 279.84 249.785 281.088C251.217 282.341 252.212 283.776 252.756 284.885C253.308 285.996 253.468 286.75 253.4 286.774Z"
                                        fill="#263238" />
                                    <path
                                        d="M265.971 254.002C265.991 253.997 266.057 254.194 266.162 254.57C266.277 255.019 266.418 255.566 266.589 256.229C266.955 257.768 267.448 259.837 268.046 262.352C269.249 267.529 270.872 274.69 272.627 282.605C274.342 290.486 275.894 297.618 277.043 302.897C277.568 305.428 278 307.51 278.321 309.06C278.45 309.731 278.556 310.285 278.643 310.741C278.711 311.126 278.738 311.332 278.721 311.334C278.67 311.35 278.447 310.554 278.084 309.114C277.714 307.576 277.216 305.507 276.611 302.994C275.399 297.82 273.773 290.659 272.016 282.74C270.261 274.824 268.707 267.649 267.614 262.448C267.095 259.916 266.668 257.832 266.35 256.282C266.225 255.61 266.122 255.054 266.038 254.598C265.973 254.21 265.949 254.005 265.971 254.002Z"
                                        fill="#263238" />
                                    <path
                                        d="M205.723 272.399C205.819 272.436 205.431 273.024 205.801 273.894C205.979 274.304 206.349 274.761 206.879 274.912C207.401 275.08 208.047 274.82 208.447 274.287C208.848 273.754 208.92 273.062 208.614 272.606C208.323 272.138 207.78 271.908 207.339 271.852C206.399 271.737 205.943 272.273 205.879 272.192C205.854 272.172 205.911 272.004 206.145 271.805C206.375 271.605 206.806 271.409 207.366 271.412C207.909 271.424 208.627 271.632 209.094 272.29C209.583 272.95 209.482 273.976 208.947 274.664C208.434 275.368 207.477 275.748 206.707 275.463C205.945 275.196 205.546 274.564 205.385 274.046C205.228 273.508 205.296 273.039 205.425 272.763C205.552 272.48 205.697 272.379 205.723 272.399Z"
                                        fill="#263238" />
                                    <path
                                        d="M388.903 146.454C388.886 146.433 389.005 146.268 389.346 146.178C389.685 146.088 390.223 146.19 390.718 146.546C391.196 146.907 391.706 147.491 391.83 148.347C391.966 149.239 391.299 150.195 390.388 150.506C389.499 150.866 388.438 150.685 387.825 150.054C387.186 149.399 387.241 148.513 387.408 147.966C387.788 146.808 388.467 146.405 388.494 146.454C388.582 146.52 388.056 147.038 387.836 148.071C387.74 148.571 387.772 149.226 388.23 149.643C388.674 150.066 389.467 150.204 390.163 149.923C390.872 149.67 391.32 149.015 391.256 148.406C391.2 147.775 390.813 147.23 390.442 146.893C390.057 146.556 389.655 146.415 389.373 146.42C389.091 146.423 388.93 146.503 388.903 146.454Z"
                                        fill="#263238" />
                                    <path
                                        d="M219.464 228.773C227.338 218.726 237.971 210.782 250.809 208.727C257.437 207.665 263.856 208.77 270.148 210.902C276.819 213.163 283.217 215.854 290.255 216.781C298.34 217.846 306.472 217.103 314.531 216.181C316.095 216.002 321.862 214.532 321.862 212.831C321.862 211.394 316.106 210.174 314.531 210.354C307.211 211.192 299.805 211.92 292.442 211.21C285.26 210.516 278.704 207.678 271.947 205.369C265.25 203.081 258.375 201.93 251.307 202.822C244.313 203.704 237.611 206.122 231.619 209.834C225.339 213.726 219.891 218.852 215.344 224.653C214.375 225.89 214.137 227.567 215.344 228.774C216.352 229.782 218.488 230.018 219.464 228.773Z"
                                        fill="#455A64" />
                                    <g opacity="0.3">
                                        <path
                                            d="M219.492 228.853C227.366 218.807 238 210.863 250.837 208.807C257.465 207.745 263.885 208.851 270.176 210.983C276.847 213.244 283.246 215.935 290.284 216.862C298.368 217.926 306.5 217.183 314.56 216.262C316.123 216.083 321.863 215.074 321.863 213.371C321.863 211.935 316.133 210.253 314.56 210.435C307.24 211.272 299.833 212.001 292.47 211.29C285.288 210.597 278.732 207.759 271.975 205.45C265.278 203.161 258.403 202.011 251.335 202.902C244.342 203.784 237.64 206.202 231.647 209.915C225.367 213.807 219.919 218.933 215.372 224.734C214.403 225.971 214.165 227.647 215.372 228.855C216.38 229.863 218.515 230.099 219.492 228.853Z"
                                            fill="black" />
                                    </g>
                                    <path
                                        d="M333.631 157.934C336.369 156.383 336.913 152.216 335.05 149.667C333.187 147.119 329.561 146.264 326.547 147.165C327.334 145.41 326.477 143.229 324.964 142.043C323.451 140.855 321.448 140.493 319.529 140.477C316.948 140.454 313.996 141.27 312.933 143.63C312.525 142.095 310.783 141.314 309.206 141.203C304.973 140.904 300.829 144.367 300.35 148.599C298.894 147.876 297.266 147.332 295.665 147.595C294.064 147.859 292.543 149.139 292.462 150.767C291.537 149.455 289.713 149.163 288.119 149.294C286.969 149.389 285.785 149.667 284.893 150.403C284.001 151.139 283.484 152.423 283.911 153.501C281.72 153.074 279.329 154.553 278.722 156.709C278.116 158.865 279.382 161.385 281.471 162.177C279.956 163.41 279.145 165.459 279.401 167.402C279.658 169.345 280.976 171.113 282.76 171.909C281.821 172.155 281.569 173.528 282.146 174.314C282.724 175.1 282.334 175.155 283.305 175.128C283.501 178.488 283.761 181.07 283.957 184.43C284.084 186.599 284.043 189.443 284.836 191.463C285.629 193.485 288.457 195.669 290.554 196.199L330.607 181.248C333.299 178.49 334.156 174.08 332.695 170.503C332.53 170.102 332.337 169.664 332.468 169.251C332.581 168.897 332.903 168.661 333.194 168.431C334.79 167.163 335.936 165.271 336.093 163.232C336.253 161.195 335.337 159.053 333.631 157.934Z"
                                        fill="#263238" />
                                    <path
                                        d="M329.976 171.554C329.071 163.452 319.959 155.749 311.937 156.988L286.027 163.224L286.325 167.593L292.95 226.42L321.025 243.146L319.375 214.238C319.375 214.238 329.631 212.023 331.115 198.374C331.854 191.587 330.982 180.557 329.976 171.554Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M324.991 183.367C325.068 184.283 324.359 185.102 323.409 185.198C322.459 185.294 321.627 184.633 321.55 183.716C321.473 182.801 322.182 181.98 323.131 181.883C324.082 181.787 324.915 182.45 324.991 183.367Z"
                                        fill="#263238" />
                                    <path
                                        d="M327.869 177.414C327.666 177.65 326.308 176.738 324.446 176.832C322.586 176.899 321.267 177.925 321.054 177.706C320.95 177.61 321.149 177.19 321.723 176.726C322.288 176.266 323.266 175.796 324.425 175.747C325.584 175.699 326.581 176.081 327.162 176.494C327.756 176.906 327.97 177.307 327.869 177.414Z"
                                        fill="#263238" />
                                    <path
                                        d="M308.704 183.885C308.781 184.8 308.071 185.62 307.121 185.717C306.172 185.813 305.339 185.152 305.262 184.235C305.185 183.319 305.895 182.499 306.844 182.403C307.794 182.304 308.627 182.968 308.704 183.885Z"
                                        fill="#263238" />
                                    <path
                                        d="M309.658 179.031C309.454 179.267 308.094 178.355 306.234 178.449C304.374 178.515 303.054 179.541 302.841 179.322C302.737 179.225 302.933 178.806 303.509 178.343C304.073 177.882 305.051 177.413 306.211 177.364C307.372 177.315 308.368 177.697 308.95 178.109C309.543 178.523 309.757 178.924 309.658 179.031Z"
                                        fill="#263238" />
                                    <path
                                        d="M317.017 192.175C317.003 192.07 318.151 191.814 320.015 191.484C320.487 191.412 320.933 191.296 320.997 190.967C321.092 190.617 320.869 190.111 320.611 189.567C320.108 188.433 319.581 187.243 319.028 185.998C316.825 180.915 315.205 176.725 315.409 176.639C315.614 176.551 317.565 180.601 319.769 185.685C320.3 186.939 320.809 188.134 321.293 189.279C321.499 189.813 321.839 190.413 321.631 191.14C321.521 191.503 321.183 191.778 320.883 191.875C320.583 191.983 320.316 192.001 320.082 192.027C318.199 192.217 317.029 192.281 317.017 192.175Z"
                                        fill="#263238" />
                                    <path
                                        d="M319.376 214.239C319.376 214.239 310.331 215.256 301.076 210.256C301.076 210.256 306.6 220.323 320.039 218.415L319.376 214.239Z"
                                        fill="#F16422" />
                                    <path
                                        d="M316.448 196.718C315.736 195.86 314.539 195.428 313.381 195.61C312.578 195.736 311.78 196.165 311.322 196.849C310.862 197.533 310.806 198.476 311.282 199.085C311.819 199.77 312.877 199.884 313.753 199.589C314.629 199.292 315.365 198.67 316.063 198.049C316.256 197.878 316.453 197.699 316.568 197.471C316.682 197.243 316.696 196.951 316.532 196.776"
                                        fill="#F16422" />
                                    <path
                                        d="M311.602 193.728C311.904 193.696 312.006 195.725 313.806 197.083C315.603 198.446 317.746 198.116 317.775 198.4C317.809 198.526 317.314 198.816 316.405 198.884C315.515 198.958 314.199 198.732 313.098 197.9C312 197.068 311.489 195.91 311.38 195.08C311.261 194.237 311.463 193.723 311.602 193.728Z"
                                        fill="#263238" />
                                    <path
                                        d="M309.894 172.324C309.734 172.841 307.865 172.688 305.694 173.056C303.515 173.38 301.785 174.106 301.473 173.663C301.333 173.451 301.617 172.959 302.305 172.433C302.987 171.909 304.091 171.388 305.394 171.179C306.698 170.973 307.909 171.125 308.72 171.413C309.539 171.699 309.961 172.079 309.894 172.324Z"
                                        fill="#263238" />
                                    <path
                                        d="M326.922 172.036C326.614 172.476 325.311 172.096 323.768 172.148C322.224 172.146 320.934 172.568 320.612 172.139C320.47 171.929 320.655 171.494 321.206 171.065C321.748 170.638 322.674 170.266 323.734 170.248C324.795 170.231 325.732 170.573 326.289 170.982C326.856 171.392 327.056 171.821 326.922 172.036Z"
                                        fill="#263238" />
                                    <path
                                        d="M323.658 156.205L322.828 155.853C324.136 152.922 321.92 149.172 318.803 148.439C315.687 147.705 312.326 149.633 310.857 152.485C309.479 149.941 306.19 148.626 303.452 149.525C301.184 150.27 299.562 152.223 298.007 154.039C297.656 154.448 297.212 154.893 296.676 154.831C296.285 154.785 295.984 154.478 295.692 154.212C293.117 151.847 288.996 151.668 285.916 153.306C282.836 154.944 280.76 158.113 279.832 161.489C279.454 162.867 279.248 164.34 279.605 165.726C279.962 167.112 280.974 168.393 282.356 168.747C281.142 170.448 280.774 172.728 281.387 174.729C282.002 176.731 283.584 178.41 285.543 179.135C285.677 179.598 285.887 180.031 286.131 180.444C285.926 182.911 285.786 185.382 285.869 187.855C285.905 188.919 285.993 190.026 286.523 190.95C287.054 191.874 288.15 192.553 289.173 192.27C290.295 191.958 291.857 191.394 292.187 190.272C292.775 188.275 292.131 185.529 292.278 183.452C294.357 183.115 296.255 181.673 297.039 179.7C297.969 177.356 297.26 174.453 295.354 172.805C297.282 173.609 299.586 173.429 301.365 172.337C303.143 171.245 304.352 169.267 304.516 167.178C306.405 168.986 309.105 169.903 311.697 169.619C312.929 169.483 314.201 169.041 314.975 168.069C315.749 167.097 315.822 165.506 314.885 164.688C317.26 165.774 320.268 165.259 322.146 163.443C324.022 161.629 324.65 158.629 323.658 156.205Z"
                                        fill="#263238" />
                                    <path
                                        d="M289.808 185.58C289.607 185.499 281.764 183.441 282.259 191.4C282.753 199.358 290.607 197.232 290.606 197.003C290.606 196.773 289.808 185.58 289.808 185.58Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M287.998 194.135C287.961 194.112 287.866 194.24 287.639 194.361C287.418 194.479 287.032 194.575 286.608 194.445C285.751 194.189 284.964 192.896 284.836 191.465C284.771 190.741 284.879 190.043 285.099 189.456C285.305 188.858 285.654 188.43 286.071 188.328C286.483 188.204 286.798 188.439 286.909 188.658C287.029 188.874 286.989 189.036 287.032 189.047C287.056 189.066 287.194 188.903 287.109 188.577C287.067 188.421 286.961 188.24 286.767 188.099C286.566 187.955 286.282 187.892 285.99 187.943C285.382 188.022 284.867 188.621 284.625 189.264C284.35 189.913 284.211 190.699 284.284 191.511C284.434 193.111 285.345 194.563 286.511 194.826C287.077 194.937 287.532 194.741 287.76 194.538C287.995 194.328 288.025 194.148 287.998 194.135Z"
                                        fill="#F16422" />
                                    <path
                                        d="M304.114 165.823C304.113 165.831 304.187 165.846 304.331 165.867C304.475 165.89 304.69 165.914 304.971 165.935C305.531 165.971 306.368 166.003 307.412 165.81C307.931 165.711 308.504 165.554 309.085 165.276C309.664 165.004 310.262 164.61 310.755 164.04C311.247 163.476 311.647 162.757 311.841 161.929C312.025 161.107 311.979 160.146 311.509 159.313L311.297 159.516C312.807 160.5 314.788 161.077 316.873 160.925C317.912 160.856 318.969 160.593 319.969 160.136C320.465 159.903 320.955 159.615 321.377 159.225C321.802 158.84 322.143 158.328 322.304 157.757C322.502 157.086 322.477 156.39 322.372 155.742C322.268 155.089 322.085 154.47 321.895 153.867C321.698 153.264 321.459 152.67 321.094 152.149C320.741 151.632 320.179 151.189 319.529 151.14L319.471 151.466C320.695 151.782 321.957 151.62 323.006 151.155C324.064 150.699 324.931 149.961 325.521 149.105C326.102 148.244 326.404 147.261 326.398 146.352C326.408 145.441 326.192 144.613 325.881 143.925C325.245 142.538 324.265 141.741 323.565 141.343C322.849 140.946 322.402 140.887 322.402 140.887C322.39 140.921 322.826 141.019 323.509 141.438C324.176 141.857 325.105 142.657 325.691 144.009C325.979 144.679 326.171 145.478 326.15 146.346C326.143 147.212 325.845 148.131 325.287 148.943C324.721 149.748 323.889 150.443 322.882 150.869C321.883 151.303 320.693 151.442 319.556 151.145L319.497 151.471C320.026 151.515 320.492 151.871 320.816 152.346C321.147 152.82 321.376 153.386 321.566 153.973C321.925 155.145 322.311 156.439 321.968 157.657C321.685 158.697 320.762 159.386 319.821 159.821C318.863 160.261 317.848 160.517 316.847 160.587C314.839 160.743 312.922 160.197 311.459 159.261L310.94 158.929L311.247 159.463C311.679 160.214 311.734 161.094 311.571 161.868C311.397 162.645 311.027 163.334 310.568 163.876C310.108 164.422 309.548 164.808 308.99 165.083C308.434 165.362 307.881 165.527 307.375 165.636C306.358 165.851 305.53 165.847 304.972 165.841C304.414 165.829 304.115 165.804 304.114 165.823Z"
                                        fill="white" />
                                    <path
                                        d="M325.235 161.783C325.228 161.802 325.388 161.892 325.707 161.979C326.024 162.066 326.509 162.137 327.103 162.063C327.688 161.982 328.406 161.772 329.017 161.214C329.311 160.933 329.575 160.531 329.59 160.045C329.609 159.585 329.405 159.039 328.905 158.802L328.787 159.131C328.826 159.139 328.867 159.149 328.909 159.158C330.759 159.605 332.476 158.924 333.407 158.186C333.887 157.817 334.213 157.445 334.402 157.167C334.592 156.889 334.667 156.719 334.651 156.708C334.595 156.665 334.222 157.325 333.263 157.983C332.337 158.64 330.707 159.231 328.991 158.816C328.953 158.808 328.915 158.799 328.879 158.791L327.217 158.418L328.761 159.12C329.09 159.269 329.263 159.671 329.251 160.034C329.245 160.399 329.044 160.735 328.793 160.983C328.274 161.484 327.608 161.718 327.064 161.821C325.945 162.013 325.246 161.715 325.235 161.783Z"
                                        fill="white" />
                                    <path
                                        d="M389.696 140.609L390.578 135.63C390.578 135.63 387.675 124.832 387.976 123.279C388.277 121.727 388.59 114.315 388.59 114.315L396.059 105.865C396.059 105.865 397.775 105.723 398.584 107.414C398.584 107.414 401.99 107.139 402.758 109.446C402.758 109.446 405.234 108.347 405.639 111.095C405.867 112.643 405.878 113.126 405.844 113.252C406.335 113.359 409.158 114.038 409.187 115.445C409.211 116.604 408.737 119.917 407.998 121.778C407.705 122.517 407.045 123.047 406.266 123.21L405.434 127.044C405.434 127.044 404.696 133.326 403.288 136.263L402.225 138L401.902 145.832L389.696 140.609Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M400.743 112.711C400.426 110.713 399.497 108.847 398.413 107.138L395.555 108.955C395.825 110.017 396.286 110.738 396.72 111.792C397.155 112.845 397.986 113.798 399.09 114.082C399.717 114.244 400.534 114.075 400.737 113.461C400.815 113.221 400.782 112.959 400.743 112.711Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M395.555 108.955C395.541 108.959 395.572 109.172 395.685 109.544C395.795 109.917 396.017 110.437 396.304 111.062C396.443 111.384 396.592 111.731 396.752 112.1C396.928 112.475 397.166 112.854 397.481 113.202C397.793 113.55 398.194 113.861 398.669 114.063C399.135 114.267 399.726 114.351 400.256 114.12C400.52 114.009 400.752 113.785 400.846 113.505C400.94 113.223 400.898 112.945 400.859 112.7C400.779 112.205 400.664 111.733 400.528 111.293C400.257 110.412 399.914 109.656 399.594 109.04C399.274 108.426 398.98 107.948 398.768 107.624C398.556 107.3 398.426 107.13 398.414 107.138C398.398 107.148 398.502 107.335 398.688 107.672C398.874 108.009 399.144 108.497 399.443 109.116C399.74 109.735 400.062 110.487 400.317 111.355C400.444 111.788 400.553 112.25 400.628 112.735C400.665 112.975 400.692 113.219 400.62 113.429C400.548 113.637 400.378 113.807 400.158 113.901C399.71 114.096 399.194 114.036 398.759 113.847C398.32 113.663 397.942 113.378 397.642 113.052C397.34 112.728 397.106 112.369 396.929 112.014C396.76 111.66 396.612 111.296 396.456 110.991C396.149 110.372 395.909 109.873 395.772 109.514C395.634 109.155 395.573 108.95 395.555 108.955Z"
                                        fill="#F16422" />
                                    <path
                                        d="M400.104 114.05C400.096 114.05 400.087 114.107 400.079 114.218C400.068 114.328 400.067 114.493 400.079 114.704C400.105 115.124 400.207 115.745 400.549 116.431C400.893 117.111 401.452 117.85 402.288 118.441C402.708 118.719 403.277 118.927 403.852 118.781C404.133 118.714 404.41 118.568 404.608 118.328C404.809 118.088 404.895 117.77 404.901 117.469C404.898 116.86 404.734 116.326 404.62 115.796C404.493 115.269 404.352 114.766 404.212 114.29C403.921 113.355 403.659 112.506 403.432 111.775C403.211 111.06 403.048 110.476 402.941 110.072C402.833 109.667 402.774 109.443 402.757 109.447C402.743 109.449 402.771 109.681 402.851 110.093C402.93 110.506 403.069 111.099 403.27 111.823C403.482 112.557 403.729 113.411 404.001 114.352C404.135 114.827 404.269 115.329 404.393 115.851C404.503 116.372 404.663 116.924 404.662 117.463C404.656 117.73 404.583 117.987 404.424 118.178C404.267 118.371 404.035 118.497 403.795 118.556C403.306 118.683 402.804 118.513 402.406 118.257C401.614 117.713 401.043 116.998 400.698 116.355C400.348 115.703 400.224 115.107 400.17 114.698C400.12 114.283 400.125 114.05 400.104 114.05Z"
                                        fill="#F16422" />
                                    <path
                                        d="M401.927 118.092C401.918 118.09 401.896 118.154 401.858 118.281C401.816 118.407 401.777 118.598 401.73 118.845C401.65 119.34 401.59 120.075 401.729 120.969C401.87 121.845 402.217 122.948 403.129 123.778C403.574 124.187 404.183 124.509 404.876 124.501C405.218 124.49 405.587 124.355 405.829 124.076C406.076 123.802 406.186 123.439 406.234 123.095C406.349 121.709 406.247 120.419 406.174 119.239C406.082 118.074 406 117.018 405.929 116.115C405.862 115.227 405.826 114.507 405.808 114.011C405.788 113.513 405.784 113.237 405.766 113.237C405.757 113.237 405.749 113.305 405.739 113.436C405.731 113.567 405.718 113.761 405.715 114.011C405.704 114.51 405.715 115.235 405.761 116.126C405.817 117.03 405.882 118.086 405.954 119.253C406.016 120.423 406.108 121.733 405.997 123.062C405.952 123.385 405.853 123.696 405.653 123.919C405.455 124.146 405.162 124.256 404.867 124.269C404.267 124.283 403.69 123.995 403.274 123.615C402.41 122.849 402.052 121.794 401.894 120.942C401.592 119.188 401.989 118.092 401.927 118.092Z"
                                        fill="#F16422" />
                                    <path
                                        d="M326.27 114.138L326.388 113.85L326.567 114.106C326.711 114.31 326.909 114.469 327.141 114.564L327.429 114.683L327.173 114.862C326.969 115.006 326.81 115.204 326.715 115.435L326.596 115.723L326.417 115.468C326.273 115.264 326.075 115.104 325.844 115.009L325.556 114.89L325.811 114.712C326.015 114.569 326.175 114.37 326.27 114.138Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M406.186 80.9999L406.39 80.5031L406.698 80.9423C406.946 81.2951 407.288 81.5687 407.686 81.7319L408.183 81.9359L407.744 82.2443C407.391 82.4915 407.117 82.8335 406.954 83.2319L406.75 83.7287L406.442 83.2895C406.194 82.9379 405.852 82.6631 405.454 82.4999L404.957 82.2959L405.396 81.9875C405.749 81.7403 406.023 81.3971 406.186 80.9999Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M402.67 63.0864L403.012 62.2524L403.53 62.9904C403.945 63.582 404.521 64.0428 405.19 64.3164L406.024 64.6584L405.284 65.1768C404.693 65.592 404.232 66.168 403.958 66.8364L403.616 67.6704L403.098 66.9312C402.683 66.3396 402.107 65.8788 401.438 65.6052L400.604 65.2632L401.342 64.7448C401.934 64.332 402.395 63.756 402.67 63.0864Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M362.191 137.579L361.898 136.725L362.774 136.939C363.476 137.111 364.213 137.077 364.897 136.843L365.75 136.55L365.536 137.426C365.364 138.128 365.398 138.865 365.632 139.549L365.924 140.402L365.048 140.189C364.346 140.017 363.61 140.051 362.926 140.285L362.072 140.577L362.287 139.701C362.46 138.999 362.426 138.263 362.191 137.579Z"
                                        fill="#E0E0E0" />
                                    <path
                                        d="M347.632 106.838C346.108 108.667 344.536 110.465 343.058 112.329C341.76 113.965 341.144 116.003 341.54 118.077C341.967 120.312 343.374 121.787 345.184 123.027C350.782 126.866 357.642 130.104 364.606 129.252C369.412 128.664 373.484 126.043 376.574 122.39C377.822 120.914 375.516 118.992 374.266 120.469C371.942 123.217 368.958 125.396 365.37 126.101C362.354 126.692 359.204 126.301 356.297 125.365C353.51 124.467 350.848 123.131 348.38 121.563C347.226 120.833 345.73 120.043 344.999 118.86C344.081 117.372 344.308 115.591 345.364 114.251C346.838 112.382 348.416 110.588 349.938 108.759C351.176 107.275 348.872 105.351 347.632 106.838Z"
                                        fill="#F16422" />
                                    <path
                                        d="M378.828 73.6883C380.264 71.9651 381.69 70.2359 383.134 68.5199C383.994 67.4963 385.024 66.7379 386.428 66.7343C388.194 66.7295 389.316 67.9511 390.456 69.1235C394.493 73.2731 398.23 78.6059 398.636 84.5543C398.913 88.6403 397.298 92.3843 394.742 95.5007C393.516 96.9935 395.82 98.9195 397.049 97.4231C399.77 94.1075 401.549 90.1847 401.656 85.8587C401.748 82.1495 400.572 78.5807 398.838 75.3431C397.232 72.3431 395.096 69.6707 392.758 67.2107C391.416 65.7995 390.08 64.4471 388.126 63.9479C385.956 63.3935 383.584 63.9743 381.908 65.4527C379.87 67.2503 378.257 69.6851 376.522 71.7671C375.285 73.2503 377.59 75.1751 378.828 73.6883Z"
                                        fill="#F16422" />
                                    <path
                                        d="M400.374 115.913L397.212 118.307L397.176 118.277L397.129 118.369L397.046 118.432L397.082 118.462L395.299 122.004C395.299 122.004 400.839 127.289 403.192 133.048L407.863 127.441L407.992 127.285L412.663 121.679C406.573 120.407 400.374 115.913 400.374 115.913Z"
                                        fill="#F16422" />
                                    <path
                                        d="M401.725 115.218L394.86 123.459C393.972 124.525 392.389 124.669 391.323 123.782C390.258 122.894 390.113 121.311 391.001 120.246L397.866 112.004C398.754 110.939 400.338 110.795 401.403 111.681C402.469 112.568 402.613 114.152 401.725 115.218Z"
                                        fill="#F16422" />
                                    <path
                                        d="M373.209 65.39L357.001 84.8468L356.14 85.88L340.831 104.258C341.115 104.716 377.768 138.498 394.989 116.493L395.028 116.446C413.558 95.534 373.711 65.5868 373.209 65.39Z"
                                        fill="#F16422" />
                                    <path
                                        d="M373.209 65.3901C373.198 65.3781 373.357 65.4513 373.598 65.6229C373.845 65.7909 374.207 66.0501 374.67 66.4029C375.599 67.1073 376.944 68.1765 378.619 69.6237C381.943 72.5325 386.695 76.8921 391.549 83.1753C393.916 86.3445 396.378 89.9817 398.133 94.3341C399.919 98.6109 400.957 103.842 399.5 109.004C398.787 111.557 397.478 114.029 395.667 116.117C393.966 118.261 391.951 120.343 389.418 121.765C386.91 123.213 383.995 124.014 381.026 124.183C378.05 124.361 375.031 123.957 372.087 123.21C365.638 121.524 359.856 118.472 354.636 115.188C352.026 113.532 349.554 111.785 347.212 109.997C346.042 109.103 344.905 108.197 343.806 107.277C343.261 106.812 342.72 106.35 342.182 105.891C341.636 105.398 341.165 105.014 340.589 104.407L340.454 104.265L340.612 104.077C350.228 92.6109 358.358 82.9161 364.109 76.0581C366.969 72.6825 369.236 70.0053 370.814 68.1429C371.574 67.2585 372.165 66.5673 372.591 66.0717C372.78 65.8569 372.93 65.6877 373.05 65.5509C373.154 65.4369 373.207 65.3829 373.209 65.3901C373.212 65.3973 373.161 65.4669 373.062 65.5965C372.944 65.7453 372.799 65.9289 372.617 66.1617C372.2 66.6765 371.619 67.3941 370.875 68.3145C369.328 70.2021 367.106 72.9165 364.302 76.3401C358.61 83.2185 350.564 92.9409 341.048 104.441L340.862 104.24C340.927 104.203 341.109 104.09 341.076 104.114L341.079 104.118L341.088 104.125L341.103 104.139L341.133 104.168L341.21 104.244L341.396 104.419L341.778 104.768L342.56 105.463C343.095 105.917 343.634 106.374 344.176 106.835C345.272 107.745 346.405 108.643 347.571 109.53C349.904 111.302 352.365 113.035 354.962 114.675C360.152 117.93 365.894 120.949 372.241 122.607C375.136 123.343 378.093 123.737 380.988 123.565C383.876 123.402 386.69 122.631 389.114 121.236C391.567 119.861 393.509 117.867 395.204 115.742C396.984 113.7 398.246 111.319 398.946 108.849C400.37 103.863 399.393 98.7573 397.652 94.5297C395.945 90.2337 393.525 86.6085 391.196 83.4441C386.418 77.1645 381.724 72.7653 378.458 69.8085C376.812 68.3361 375.494 67.2381 374.592 66.5037C374.159 66.1557 373.816 65.8821 373.56 65.6757C373.323 65.4861 373.218 65.4045 373.209 65.3901Z"
                                        fill="#263238" />
                                    <g opacity="0.3">
                                        <path
                                            d="M373.209 65.3901C375.564 67.3605 377.884 69.1233 380.007 71.0541C394.33 84.0741 403.574 98.8077 398.436 111.317L394.479 117.368C394.479 117.368 398.649 102.036 390.848 90.9525C383.048 79.8681 372.365 67.3005 372.365 67.3005L373.209 65.3901Z"
                                            fill="black" />
                                    </g>
                                    <path
                                        d="M422.571 118.583L402.354 142.853L402.353 142.851C399.038 140.09 398.591 135.165 401.351 131.851L411.571 119.582C414.332 116.269 419.257 115.821 422.571 118.583Z"
                                        fill="#F16422" />
                                    <path
                                        d="M425.572 114.34L398.438 146.909L414.113 159.969L441.247 127.4L425.572 114.34Z"
                                        fill="#263238" />
                                    <path
                                        d="M425.599 122.575L406.401 145.618L414.086 152.02L433.284 128.978L425.599 122.575Z"
                                        fill="#455A64" />
                                    <path
                                        d="M366.967 92.5968L374.535 94.4171L380.325 89.2151L380.932 96.9756L387.67 100.876L380.476 103.85L378.849 111.463L373.797 105.541L366.055 106.346L370.125 99.7116L366.967 92.5968Z"
                                        fill="white" />
                                    <path
                                        d="M386.709 120.144C386.709 120.144 386.68 120.172 386.618 120.222C386.552 120.275 386.461 120.347 386.343 120.44C386.098 120.628 385.714 120.877 385.191 121.142C384.659 121.392 383.983 121.645 383.165 121.814C382.349 121.986 381.398 122.077 380.349 122.066C379.3 122.048 378.152 121.94 376.939 121.722C376.334 121.604 375.709 121.483 375.064 121.357C374.425 121.213 373.772 121.038 373.099 120.872C370.423 120.152 367.553 119.096 364.661 117.737C361.766 116.38 359.117 114.862 356.768 113.399C354.417 111.934 352.359 110.526 350.643 109.327C348.933 108.119 347.563 107.124 346.619 106.43C346.153 106.085 345.789 105.815 345.537 105.628C345.417 105.538 345.325 105.467 345.257 105.416C345.195 105.368 345.165 105.341 345.165 105.341C345.165 105.341 345.201 105.361 345.266 105.406C345.335 105.454 345.43 105.521 345.553 105.606C345.808 105.788 346.178 106.051 346.649 106.388C347.601 107.069 348.98 108.053 350.696 109.25C352.418 110.438 354.481 111.838 356.831 113.296C359.182 114.751 361.827 116.262 364.718 117.617C367.605 118.974 370.465 120.03 373.132 120.755C373.803 120.922 374.453 121.098 375.091 121.243C375.733 121.37 376.357 121.494 376.959 121.613C378.167 121.835 379.309 121.948 380.351 121.972C381.395 121.988 382.34 121.904 383.152 121.741C383.966 121.579 384.64 121.336 385.172 121.094C385.696 120.838 386.081 120.598 386.331 120.418C386.451 120.329 386.545 120.26 386.613 120.21C386.674 120.166 386.709 120.144 386.709 120.144Z"
                                        fill="white" />
                                    <path
                                        d="M391.71 121.002C391.734 121.014 391.59 121.188 391.573 121.519C391.553 121.843 391.694 122.317 392.061 122.663C392.433 123.007 392.883 123.171 393.2 123.283C393.52 123.392 393.725 123.452 393.72 123.471C393.716 123.487 393.506 123.459 393.174 123.372C392.847 123.282 392.373 123.128 391.974 122.759C391.574 122.382 391.437 121.862 391.483 121.513C391.504 121.337 391.56 121.201 391.614 121.118C391.664 121.034 391.704 120.997 391.71 121.002Z"
                                        fill="white" />
                                    <path
                                        d="M402.538 131.732C402.547 131.739 402.459 131.847 402.307 132.047C402.154 132.246 401.946 132.542 401.721 132.93C401.27 133.697 400.791 134.868 400.681 136.229C400.57 137.591 400.855 138.823 401.175 139.653C401.335 140.071 401.493 140.397 401.611 140.619C401.728 140.841 401.797 140.961 401.788 140.967C401.785 140.97 401.763 140.942 401.725 140.888C401.688 140.833 401.63 140.754 401.566 140.645C401.434 140.43 401.26 140.106 401.089 139.688C400.742 138.858 400.437 137.606 400.55 136.22C400.662 134.834 401.164 133.649 401.641 132.884C401.878 132.499 402.102 132.207 402.266 132.017C402.346 131.919 402.416 131.85 402.462 131.802C402.51 131.753 402.535 131.729 402.538 131.732Z"
                                        fill="white" />
                                    <path
                                        d="M395.934 123.442C397.221 122.004 398.541 120.515 399.17 118.691C399.799 116.867 399.566 114.603 398.098 113.349C395.298 116.565 392.497 119.779 389.696 122.995L399.109 135.279C401.826 130.5 399.615 124.942 395.934 123.442Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M400.843 133.204C400.849 133.205 400.87 133.132 400.906 132.988C400.936 132.842 401.005 132.631 401.042 132.347C401.131 131.783 401.185 130.936 401.017 129.89C400.845 128.851 400.448 127.606 399.631 126.4C398.842 125.188 397.6 124.028 395.976 123.337L396.016 123.516C396.661 122.8 397.341 122.045 397.958 121.189C398.569 120.335 399.128 119.372 399.415 118.28C399.654 117.362 399.684 116.405 399.48 115.517C399.282 114.63 398.824 113.818 398.172 113.261L398.085 113.188L398.011 113.273C395.595 116.072 393.511 118.487 392.013 120.223C391.291 121.074 390.71 121.758 390.292 122.249C390.105 122.474 389.956 122.656 389.84 122.796C389.739 122.922 389.689 122.989 389.694 122.994C389.698 122.999 389.758 122.94 389.87 122.822C389.992 122.689 390.152 122.515 390.35 122.299C390.778 121.819 391.376 121.15 392.12 120.317C393.634 118.595 395.74 116.198 398.182 113.422L398.023 113.434C398.631 113.958 399.061 114.721 399.249 115.568C399.442 116.414 399.414 117.337 399.183 118.22C398.908 119.269 398.365 120.211 397.766 121.051C397.161 121.894 396.489 122.646 395.848 123.366L395.744 123.484L395.889 123.545C397.467 124.207 398.689 125.326 399.472 126.505C400.285 127.678 400.692 128.894 400.879 129.913C401.062 130.938 401.032 131.774 400.966 132.336C400.893 132.898 400.825 133.2 400.843 133.204Z"
                                        fill="#F16422" />
                                    <path
                                        d="M401.24 132.519C404.66 128.01 408.876 123.338 412.297 118.828L401.24 132.519Z"
                                        fill="#F16422" />
                                    <path
                                        d="M412.297 118.829C412.446 118.938 410.142 122.156 407.01 125.874C405.529 127.627 404.187 129.216 402.998 130.625C401.964 131.833 401.312 132.574 401.241 132.521C401.093 132.412 403.396 129.194 406.53 125.476C408.009 123.724 409.351 122.135 410.541 120.726C411.573 119.515 412.226 118.775 412.297 118.829Z"
                                        fill="#263238" />
                                    <path
                                        d="M258.689 445.831L257.18 445.464C257.18 445.464 240.588 468.469 235.673 467.54L248.506 416.875L265.19 421.835C259.794 428.481 257.404 436.266 258.689 445.831Z"
                                        fill="#455A64" />
                                    <path
                                        d="M258.501 425.598C258.48 424.549 257.55 423.593 256.502 423.57C255.453 423.546 254.472 424.484 254.474 425.533C254.475 426.582 255.557 427.765 256.601 427.67C257.645 427.577 258.737 426.411 258.485 425.394"
                                        fill="white" />
                                    <path
                                        d="M248.506 416.873L252.518 418.066L238.75 466.188C238.75 466.188 237.197 468.196 235.673 467.538L248.506 416.873Z"
                                        fill="#263238" />
                                    <path
                                        d="M256.994 445.605C256.749 445.534 256.949 444.269 256.462 442.849C256.012 441.418 255.1 440.519 255.255 440.316C255.36 440.1 256.746 440.844 257.306 442.572C257.882 444.295 257.207 445.716 256.994 445.605Z"
                                        fill="#263238" />
                                    <path
                                        d="M253.45 450.362C253.196 450.359 253.047 449.18 252.213 448.075C251.412 446.946 250.335 446.447 250.407 446.203C250.427 445.961 251.919 446.156 252.929 447.551C253.952 448.934 253.688 450.416 253.45 450.362Z"
                                        fill="#263238" />
                                    <path
                                        d="M246.325 451.769C246.329 451.53 247.652 451.5 248.846 452.478C250.048 453.447 250.286 454.75 250.054 454.802C249.815 454.89 249.278 453.955 248.286 453.167C247.313 452.357 246.287 452.021 246.325 451.769Z"
                                        fill="#263238" />
                                    <path
                                        d="M311.203 554.236L310.633 555.565C310.633 555.565 329.222 574.355 327.612 578.729L283.023 559.138L290.149 544.567C295.429 550.551 302.215 553.945 311.203 554.236Z"
                                        fill="#455A64" />
                                    <path
                                        d="M292.58 551.296C291.614 551.153 290.59 551.861 290.408 552.821C290.225 553.781 290.936 554.828 291.9 554.987C292.864 555.148 294.118 554.335 294.192 553.36C294.267 552.386 293.364 551.204 292.39 551.279"
                                        fill="white" />
                                    <path
                                        d="M283.022 559.139L284.736 555.634L326.844 575.694C326.844 575.694 328.45 577.431 327.611 578.73L283.022 559.139Z"
                                        fill="#263238" />
                                    <path
                                        d="M310.734 555.76C310.631 555.975 309.499 555.594 308.12 555.825C306.736 556.018 305.77 556.719 305.606 556.545C305.424 556.414 306.32 555.255 307.996 555.006C309.667 554.742 310.87 555.581 310.734 555.76Z"
                                        fill="#263238" />
                                    <path
                                        d="M314.561 559.749C314.517 559.981 313.412 559.937 312.267 560.533C311.106 561.096 310.482 562.009 310.269 561.905C310.05 561.85 310.459 560.508 311.897 559.794C313.326 559.068 314.647 559.54 314.561 559.749Z"
                                        fill="#263238" />
                                    <path
                                        d="M314.758 566.513C314.54 566.472 314.715 565.252 315.797 564.305C316.874 563.35 318.107 563.332 318.119 563.553C318.164 563.786 317.222 564.135 316.344 564.926C315.449 565.696 314.984 566.588 314.758 566.513Z"
                                        fill="#263238" />
                                    <path
                                        d="M289.241 197.261C289.118 196.367 288.202 195.661 287.306 195.768L287.178 195.788C286.293 195.961 285.638 196.915 285.795 197.804C285.952 198.694 286.893 199.366 287.784 199.225C288.677 199.084 289.366 198.155 289.241 197.261Z"
                                        fill="#455A64" />
                                    <path
                                        d="M290.898 222.802L301.446 251.959L326.78 293.125L327.536 249.458L320.25 215.711H319.665L314.437 238.018L307.49 229.62L291.69 218.621L290.898 222.802Z"
                                        fill="#FAFAFA" />
                                    <path
                                        d="M324.299 234.465C324.23 234.512 323.647 233.755 322.691 232.518C322.211 231.901 321.635 231.164 320.959 230.373C320.28 229.602 319.512 228.692 318.553 228.071L319.016 227.871C318.922 228.26 318.796 228.651 318.648 229.033C317.616 231.611 316.429 233.777 315.665 235.397C314.857 236.997 314.515 238.031 314.437 238.017C314.344 238.003 314.551 236.873 315.262 235.215C315.925 233.544 317.059 231.319 318.064 228.811C318.205 228.443 318.324 228.078 318.41 227.737L318.521 227.304L318.874 227.538C319.982 228.276 320.706 229.205 321.385 230.019C322.048 230.847 322.59 231.619 323.029 232.273C323.902 233.585 324.362 234.422 324.299 234.465Z"
                                        fill="#263238" />
                                    <path
                                        d="M326.78 293.125C326.737 293.131 326.574 292.392 326.313 291.049C326.027 289.608 325.645 287.693 325.184 285.371C324.211 280.58 322.788 273.978 321.164 266.696C319.535 259.463 318.061 252.918 316.965 248.053C316.454 245.741 316.033 243.833 315.716 242.398C315.432 241.06 315.293 240.316 315.335 240.305C315.377 240.295 315.596 241.02 315.953 242.34C316.309 243.661 316.805 245.578 317.395 247.951C318.578 252.698 320.153 259.271 321.774 266.56C323.397 273.846 324.753 280.469 325.617 285.287C326.043 287.696 326.376 289.649 326.553 291.007C326.739 292.366 326.823 293.118 326.78 293.125Z"
                                        fill="#263238" />
                                    <path
                                        d="M321.862 213.371C314.846 218.493 299.496 219.437 293 219.009C284.256 218.435 274.824 214.764 266.348 212.544C257.604 210.254 249.501 210.391 240.827 211.639C232.154 212.888 221.699 218.805 216.564 225.906L220.156 229.758C220.156 229.758 232.119 219.776 243.093 218.322C253.588 216.931 260.066 219.168 272.378 222.42C286.391 226.122 303.339 225.309 308.679 223.874C316.792 221.693 323.272 217.477 323.272 217.477L321.862 213.371Z"
                                        fill="#455A64" />
                                    <path
                                        d="M293.414 229.758C293.441 229.726 293.81 229.985 294.451 230.483C295.091 230.98 296.007 231.715 297.128 232.634C299.371 234.473 302.441 237.043 305.807 239.914L305.99 240.068L305.481 240.241C306.064 237.565 306.61 235.055 307.09 232.855L307.185 232.421L307.527 232.698C309.44 234.247 311.027 235.555 312.127 236.485C313.226 237.416 313.839 237.971 313.803 238.018C313.767 238.063 313.087 237.594 311.929 236.736C310.771 235.878 309.135 234.632 307.189 233.124L307.624 232.967C307.168 235.171 306.649 237.688 306.093 240.37L305.986 240.886L305.584 240.544L305.402 240.389C302.036 237.52 299.011 234.894 296.841 232.97C295.756 232.009 294.885 231.222 294.292 230.668C293.701 230.113 293.386 229.79 293.414 229.758Z"
                                        fill="#263238" />
                                    <path
                                        d="M207.29 258.518C207.363 258.048 204.851 248.6 204.851 248.6L192.867 243.115L194.973 254.069C194.973 254.069 199.059 257.976 199.278 257.903C199.496 257.83 207.29 258.518 207.29 258.518Z"
                                        fill="#F16422" />
                                    <path
                                        d="M225.32 238.39C226.069 247.198 219.536 254.945 210.728 255.694C201.92 256.443 194.173 249.91 193.423 241.102C192.674 232.294 199.207 224.547 208.015 223.797C216.823 223.047 224.571 229.582 225.32 238.39Z"
                                        fill="#F16422" />
                                    <g opacity="0.3">
                                        <path
                                            d="M225.32 238.39C226.069 247.198 219.536 254.945 210.728 255.694C201.92 256.443 194.173 249.91 193.423 241.102C192.674 232.294 199.207 224.547 208.015 223.797C216.823 223.047 224.571 229.582 225.32 238.39Z"
                                            fill="black" />
                                    </g>
                                    <path
                                        d="M225.32 236.321C226.069 245.129 219.536 252.876 210.728 253.625C201.92 254.374 194.173 247.841 193.423 239.033C192.674 230.225 199.207 222.478 208.015 221.728C216.823 220.978 224.571 227.513 225.32 236.321Z"
                                        fill="#F16422" />
                                    <g opacity="0.3">
                                        <path
                                            d="M198.192 239.288C197.614 232.496 202.651 226.523 209.443 225.946C209.619 225.931 209.793 225.935 209.968 225.928C209.427 225.902 208.88 225.899 208.326 225.946C201.534 226.523 196.497 232.498 197.074 239.288C197.637 245.903 203.322 250.837 209.892 250.558C203.806 250.268 198.722 245.525 198.192 239.288Z"
                                            fill="black" />
                                    </g>
                                    <g opacity="0.3">
                                        <path
                                            d="M216.043 227.86L218.671 224.651L220.684 226.354L217.858 229.285L216.043 227.86Z"
                                            fill="white" />
                                    </g>
                                    <path
                                        d="M221.668 237.192C221.588 237.205 221.56 236.096 220.913 234.261C220.275 232.461 218.809 229.866 215.861 228.017C214.402 227.115 212.603 226.398 210.587 226.224C208.586 226.061 206.367 226.317 204.321 227.306C203.288 227.768 202.31 228.417 201.427 229.205C200.531 229.98 199.739 230.913 199.112 231.972C197.805 234.061 197.189 236.654 197.386 239.256C197.631 241.855 198.675 244.307 200.317 246.146C201.115 247.082 202.053 247.869 203.067 248.483C204.07 249.11 205.144 249.584 206.241 249.865C208.425 250.495 210.656 250.373 212.601 249.873C214.559 249.36 216.211 248.349 217.496 247.214C220.088 244.893 221.095 242.088 221.42 240.206C221.746 238.29 221.587 237.193 221.668 237.192C221.668 237.192 221.918 238.277 221.659 240.246C221.401 242.174 220.438 245.093 217.791 247.542C216.478 248.739 214.773 249.815 212.737 250.373C210.713 250.916 208.383 251.064 206.089 250.421C204.938 250.133 203.807 249.643 202.751 248.99C201.686 248.352 200.696 247.53 199.853 246.548C198.123 244.622 197.017 242.04 196.761 239.307C196.552 236.573 197.207 233.841 198.587 231.651C199.252 230.543 200.087 229.566 201.031 228.757C201.961 227.935 202.991 227.262 204.077 226.783C206.23 225.762 208.552 225.513 210.637 225.708C212.738 225.914 214.6 226.685 216.095 227.643C219.118 229.61 220.561 232.323 221.14 234.182C221.731 236.081 221.668 237.192 221.668 237.192Z"
                                        fill="#263238" />
                                    <path
                                        d="M203.499 224.137C203.532 224.241 202.61 224.479 201.387 225.324C200.15 226.148 198.737 227.664 197.364 229.506C195.997 231.312 195.276 233.28 194.954 234.729C194.622 236.185 194.607 237.128 194.505 237.127C194.436 237.132 194.29 236.177 194.521 234.647C194.74 233.127 195.428 231.03 196.867 229.129C198.254 227.265 199.789 225.72 201.152 224.952C202.502 224.161 203.493 224.075 203.499 224.137Z"
                                        fill="white" />
                                    <path
                                        d="M206.55 223.055C206.594 223.221 206.3 223.445 205.892 223.555C205.484 223.664 205.118 223.617 205.074 223.451C205.03 223.284 205.324 223.061 205.732 222.951C206.138 222.842 206.504 222.888 206.55 223.055Z"
                                        fill="white" />
                                    <path
                                        d="M214.59 247.366C214.678 247.498 212.95 248.593 210.497 248.912C208.045 249.251 206.09 248.648 206.141 248.497C206.174 248.312 208.09 248.617 210.414 248.292C212.741 247.994 214.508 247.196 214.59 247.366Z"
                                        fill="white" />
                                    <path
                                        d="M221.704 243.32C221.553 243.228 221.825 242.526 222.046 241.652C222.276 240.781 222.377 240.036 222.555 240.028C222.722 240.013 222.906 240.833 222.651 241.808C222.401 242.786 221.843 243.414 221.704 243.32Z"
                                        fill="white" />
                                    <g opacity="0.3">
                                        <path d="M211.021 233.575V244.65H208.458V235.632H206.242V233.575H211.021Z"
                                            fill="black" />
                                    </g>
                                    <path
                                        d="M208.033 257.11C205.743 256.163 197.571 255.168 197.571 255.168L198.219 251.405C198.219 251.405 202.801 250.037 204.037 248.047C205.273 246.058 204.136 243.898 204.136 243.898L201.603 244.624C202.867 243.325 202.141 240.792 202.141 240.792L199.324 241.391C201.124 239.656 199.608 238.123 199.608 238.123L197.42 238.836C198.747 237.397 196.398 235.829 196.398 235.829C196.398 235.829 186.459 243.575 185.809 244.64C185.16 245.706 186.591 248.557 186.591 248.557C186.591 248.557 185.2 250.138 185.13 251.803C185.059 253.469 187.161 254.076 187.161 254.076C187.161 254.076 186.936 255.332 187.336 256.702C187.738 258.071 194.336 261.89 194.336 261.89L203.013 270.634L211.736 258.707C211.736 258.707 210.322 258.055 208.033 257.11Z"
                                        fill="#FFBE9D" />
                                    <path
                                        d="M204.037 244.025C204.067 244.102 203.256 244.489 201.877 244.896C200.513 245.333 198.56 245.712 196.615 246.571C195.643 247.002 194.791 247.543 194.119 248.161C193.441 248.779 192.887 249.424 192.387 249.94C191.403 250.998 190.614 251.474 190.569 251.404C190.518 251.33 191.174 250.759 192.056 249.647C192.509 249.1 193.029 248.42 193.725 247.741C194.421 247.055 195.338 246.454 196.358 246.002C198.411 245.099 200.387 244.795 201.767 244.469C203.159 244.175 204.006 243.94 204.037 244.025Z"
                                        fill="#F16422" />
                                    <path
                                        d="M202.316 256.021C202.284 256.179 200.26 255.723 197.47 255.844L197.058 255.862L197.174 255.456C197.331 254.908 197.482 254.31 197.605 253.686C197.78 252.805 197.886 251.953 197.944 251.175L197.964 250.919L198.222 250.901C199.344 250.824 200.334 250.381 200.994 250.12C201.662 249.837 202.041 249.635 202.081 249.691C202.116 249.741 201.798 250.049 201.152 250.433C200.497 250.793 199.574 251.328 198.244 251.478L198.522 251.206C198.493 252.011 198.399 252.894 198.218 253.806C198.092 254.452 197.928 255.069 197.749 255.63L197.452 255.243C200.344 255.197 202.358 255.905 202.316 256.021Z"
                                        fill="#F16422" />
                                    <path
                                        d="M189.368 247.569C189.308 247.507 189.859 246.887 190.799 245.935C191.339 245.404 191.896 244.855 192.475 244.285C192.783 243.999 193.132 243.617 193.574 243.348C193.999 243.067 194.462 242.843 194.942 242.64C196.873 241.849 198.691 241.453 199.995 241.155C201.305 240.875 202.112 240.712 202.139 240.792C202.167 240.876 201.389 241.194 200.108 241.583C198.835 241.99 197.039 242.457 195.185 243.216C194.726 243.411 194.287 243.619 193.905 243.864C193.514 244.09 193.222 244.397 192.874 244.699C192.263 245.236 191.675 245.752 191.107 246.252C190.089 247.122 189.428 247.63 189.368 247.569Z"
                                        fill="#F16422" />
                                    <path
                                        d="M187.715 245.023C187.66 244.957 188.208 244.397 189.14 243.544C189.68 243.065 190.231 242.575 190.799 242.07C191.125 241.791 191.455 241.506 191.792 241.217L192.322 240.769L192.595 240.541C192.716 240.46 192.844 240.377 192.953 240.327C194.749 239.484 196.399 238.981 197.608 238.59C198.816 238.219 199.58 238.041 199.608 238.122C199.636 238.204 198.924 238.529 197.756 239.007C196.604 239.495 194.933 240.088 193.243 240.88C193.133 240.931 193.062 240.983 192.984 241.03L192.713 241.253L192.179 241.692C191.834 241.972 191.497 242.245 191.164 242.517C190.567 242.986 189.989 243.439 189.422 243.885C188.419 244.649 187.77 245.089 187.715 245.023Z"
                                        fill="#F16422" />
                                    <path
                                        d="M224.528 175.879L224.98 174.776L225.664 175.752C226.212 176.533 226.972 177.142 227.855 177.504L228.958 177.956L227.982 178.64C227.201 179.189 226.593 179.95 226.23 180.833L225.778 181.936L225.094 180.96C224.546 180.179 223.785 179.57 222.902 179.208L221.799 178.756L222.774 178.072C223.557 177.523 224.165 176.761 224.528 175.879Z"
                                        fill="#FF725E" />
                                    <path
                                        d="M374.119 302.708L374.572 301.606L375.256 302.581C375.804 303.362 376.564 303.971 377.447 304.333L378.55 304.786L377.574 305.47C376.792 306.018 376.185 306.779 375.822 307.662L375.37 308.765L374.686 307.789C374.137 307.008 373.377 306.4 372.493 306.037L371.391 305.585L372.366 304.901C373.149 304.352 373.757 303.592 374.119 302.708Z"
                                        fill="#FF725E" />
                                    <path
                                        d="M399.934 251.525L400.386 250.422L401.07 251.398C401.618 252.179 402.379 252.787 403.261 253.15L404.364 253.602L403.388 254.286C402.607 254.835 401.999 255.595 401.636 256.477L401.184 257.58L400.5 256.605C399.952 255.823 399.191 255.215 398.308 254.853L397.206 254.4L398.182 253.716C398.963 253.168 399.571 252.408 399.934 251.525Z"
                                        fill="#FF725E" />
                                    <path
                                        d="M181.511 169.852L181.774 169.211L182.171 169.777C182.489 170.231 182.93 170.584 183.444 170.795L184.084 171.058L183.517 171.455C183.064 171.773 182.711 172.215 182.5 172.728L182.237 173.368L181.84 172.801C181.522 172.348 181.08 171.995 180.566 171.784L179.927 171.521L180.493 171.124C180.948 170.806 181.301 170.364 181.511 169.852Z"
                                        fill="#FF725E" />
                                    <path
                                        d="M375.674 265.277L375.936 264.636L376.334 265.202C376.652 265.656 377.093 266.009 377.607 266.22L378.246 266.483L377.68 266.88C377.226 267.198 376.874 267.639 376.662 268.153L376.4 268.793L376.002 268.226C375.684 267.773 375.243 267.42 374.73 267.209L374.091 266.946L374.657 266.549C375.111 266.232 375.464 265.79 375.674 265.277Z"
                                        fill="#FF725E" />
                                    <path
                                        d="M201.733 136.069L202.742 134.34L203.654 136.122C204.385 137.55 205.51 138.738 206.894 139.547L208.624 140.556L206.842 141.468C205.414 142.199 204.226 143.323 203.417 144.708L202.409 146.437L201.497 144.655C200.766 143.227 199.642 142.039 198.256 141.23L196.526 140.221L198.308 139.309C199.736 138.58 200.924 137.454 201.733 136.069Z"
                                        fill="#FF725E" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1_1903">
                                        <rect width="600" height="600" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>


                        </div>

                    </div> <!-- Row END -->
                </div>
                <!-- Left side END -->

                <!-- Right side START -->
                <div class="col-lg-6 col-xxl-6 position-relative mb-5">
                    <!-- Title -->
                    <h2 class="h1 text-primary mx-3 mx-md-0 text-capitalize">
                        Achivement of our excellent Journey
                    </h2>
                    <!-- List -->
                    <ul class="list-group list-group-borderless mt-4 ms-0">
                        <li class="d-flex fw-normal mb-0 flex align-items-center gap-3">
                            <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16.5" cy="16" r="16" fill="white" />
                                <path
                                    d="M10.9 15.2C11.7825 15.2 12.5 14.4227 12.5 13.4667C12.5 12.5106 11.7825 11.7333 10.9 11.7333C10.0175 11.7333 9.3 12.5106 9.3 13.4667C9.3 14.4227 10.0175 15.2 10.9 15.2ZM22.1 15.2C22.9825 15.2 23.7 14.4227 23.7 13.4667C23.7 12.5106 22.9825 11.7333 22.1 11.7333C21.2175 11.7333 20.5 12.5106 20.5 13.4667C20.5 14.4227 21.2175 15.2 22.1 15.2ZM22.9 16.0667H21.3C20.86 16.0667 20.4625 16.259 20.1725 16.5704C21.18 17.169 21.895 18.2496 22.05 19.5333H23.7C24.1425 19.5333 24.5 19.146 24.5 18.6667V17.8C24.5 16.844 23.7825 16.0667 22.9 16.0667ZM16.5 16.0667C18.0475 16.0667 19.3 14.7098 19.3 13.0333C19.3 11.3569 18.0475 10 16.5 10C14.9525 10 13.7 11.3569 13.7 13.0333C13.7 14.7098 14.9525 16.0667 16.5 16.0667ZM18.42 16.9333H18.2125C17.6925 17.2042 17.115 17.3667 16.5 17.3667C15.885 17.3667 15.31 17.2042 14.7875 16.9333H14.58C12.99 16.9333 11.7 18.3308 11.7 20.0533V20.8333C11.7 21.551 12.2375 22.1333 12.9 22.1333H20.1C20.7625 22.1333 21.3 21.551 21.3 20.8333V20.0533C21.3 18.3308 20.01 16.9333 18.42 16.9333ZM12.8275 16.5704C12.5375 16.259 12.14 16.0667 11.7 16.0667H10.1C9.2175 16.0667 8.5 16.844 8.5 17.8V18.6667C8.5 19.146 8.8575 19.5333 9.3 19.5333H10.9475C11.105 18.2496 11.82 17.169 12.8275 16.5704Z"
                                    fill="#2F327D" />
                            </svg>
                            <span>Received Creator Award.</span>
                        </li>
                        <li class=" d-flex align-items-center fw-normal mb-0 gap-3">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16" cy="16" r="16" fill="white" />
                                <rect x="12.3198" y="12.2" width="10.6667" height="10.6667" rx="1.07121"
                                    fill="#2F327D" />
                                <rect x="8" y="9" width="11.3197" height="11.3197" rx="1.07121" fill="#F48C06" />
                            </svg>
                            <span>1093 Live Watching. [O Level Record]</span>
                        </li>
                        <li class="d-flex align-items-center fw-normal mb-0 gap-3">

                            <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16.5" cy="16" r="16" fill="white" />
                                <path
                                    d="M10.9 15.2C11.7825 15.2 12.5 14.4227 12.5 13.4667C12.5 12.5106 11.7825 11.7333 10.9 11.7333C10.0175 11.7333 9.3 12.5106 9.3 13.4667C9.3 14.4227 10.0175 15.2 10.9 15.2ZM22.1 15.2C22.9825 15.2 23.7 14.4227 23.7 13.4667C23.7 12.5106 22.9825 11.7333 22.1 11.7333C21.2175 11.7333 20.5 12.5106 20.5 13.4667C20.5 14.4227 21.2175 15.2 22.1 15.2ZM22.9 16.0667H21.3C20.86 16.0667 20.4625 16.259 20.1725 16.5704C21.18 17.169 21.895 18.2496 22.05 19.5333H23.7C24.1425 19.5333 24.5 19.146 24.5 18.6667V17.8C24.5 16.844 23.7825 16.0667 22.9 16.0667ZM16.5 16.0667C18.0475 16.0667 19.3 14.7098 19.3 13.0333C19.3 11.3569 18.0475 10 16.5 10C14.9525 10 13.7 11.3569 13.7 13.0333C13.7 14.7098 14.9525 16.0667 16.5 16.0667ZM18.42 16.9333H18.2125C17.6925 17.2042 17.115 17.3667 16.5 17.3667C15.885 17.3667 15.31 17.2042 14.7875 16.9333H14.58C12.99 16.9333 11.7 18.3308 11.7 20.0533V20.8333C11.7 21.551 12.2375 22.1333 12.9 22.1333H20.1C20.7625 22.1333 21.3 21.551 21.3 20.8333V20.0533C21.3 18.3308 20.01 16.9333 18.42 16.9333ZM12.8275 16.5704C12.5375 16.259 12.14 16.0667 11.7 16.0667H10.1C9.2175 16.0667 8.5 16.844 8.5 17.8V18.6667C8.5 19.146 8.8575 19.5333 9.3 19.5333H10.9475C11.105 18.2496 11.82 17.169 12.8275 16.5704Z"
                                    fill="#2F327D" />
                            </svg>


                            <span>Thousands of Students Completed their O Level Course via our content.</span>
                        </li>
                        <li class=" d-flex align-items-center fw-normal mb-0 gap-3">
                            <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16.5" cy="16" r="16" fill="white" />
                                <path
                                    d="M10.9 15.2C11.7825 15.2 12.5 14.4227 12.5 13.4667C12.5 12.5106 11.7825 11.7333 10.9 11.7333C10.0175 11.7333 9.3 12.5106 9.3 13.4667C9.3 14.4227 10.0175 15.2 10.9 15.2ZM22.1 15.2C22.9825 15.2 23.7 14.4227 23.7 13.4667C23.7 12.5106 22.9825 11.7333 22.1 11.7333C21.2175 11.7333 20.5 12.5106 20.5 13.4667C20.5 14.4227 21.2175 15.2 22.1 15.2ZM22.9 16.0667H21.3C20.86 16.0667 20.4625 16.259 20.1725 16.5704C21.18 17.169 21.895 18.2496 22.05 19.5333H23.7C24.1425 19.5333 24.5 19.146 24.5 18.6667V17.8C24.5 16.844 23.7825 16.0667 22.9 16.0667ZM16.5 16.0667C18.0475 16.0667 19.3 14.7098 19.3 13.0333C19.3 11.3569 18.0475 10 16.5 10C14.9525 10 13.7 11.3569 13.7 13.0333C13.7 14.7098 14.9525 16.0667 16.5 16.0667ZM18.42 16.9333H18.2125C17.6925 17.2042 17.115 17.3667 16.5 17.3667C15.885 17.3667 15.31 17.2042 14.7875 16.9333H14.58C12.99 16.9333 11.7 18.3308 11.7 20.0533V20.8333C11.7 21.551 12.2375 22.1333 12.9 22.1333H20.1C20.7625 22.1333 21.3 21.551 21.3 20.8333V20.0533C21.3 18.3308 20.01 16.9333 18.42 16.9333ZM12.8275 16.5704C12.5375 16.259 12.14 16.0667 11.7 16.0667H10.1C9.2175 16.0667 8.5 16.844 8.5 17.8V18.6667C8.5 19.146 8.8575 19.5333 9.3 19.5333H10.9475C11.105 18.2496 11.82 17.169 12.8275 16.5704Z"
                                    fill="#2F327D" />
                            </svg>
                            <span>India's No. 1 Channel For O Level Course.</span>
                        </li>
                    </ul>
                </div>
                <!-- Right side END -->
            </div>
        </div>
    </section>
    <!---achivement-container end ----->
    <!-- Meet Our Team -->
    <div class="meat-our-team">
        <div class="container">
            <!-- Section Title -->
            <div class="d-flex align-items-center justify-content-center">
                <h3 class="meat-team-text m-0"><?php echo esc_html__('Meet Our Team', 'gyanxp'); ?></h3>
            </div>

            <!-- Team Members -->
            <div class="row mt-4">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                        <div class="our-team-img">
                            <img src="<?php echo esc_url(get_theme_mod("team_member_{$i}_image", get_template_directory_uri() . '/assets/img/team.png')); ?>"
                                alt="<?php echo esc_attr(get_theme_mod("team_member_{$i}_name", __("Team Member $i", 'gyanxp'))); ?>"
                                class="w-100">
                        </div>
                        <div class="team-text mt-3 text-center text-lg-start">
                            <h6 class="mb-1 mt-1">
                                <?php echo esc_html(get_theme_mod("team_member_{$i}_role", __('Role', 'gyanxp'))); ?></h6>
                            <h4 class="mb-1 mt-1">
                                <?php echo esc_html(get_theme_mod("team_member_{$i}_name", __("Team Member $i", 'gyanxp'))); ?>
                            </h4>
                            <span><?php echo esc_html(get_theme_mod("team_member_{$i}_description", __('Short description about the member.', 'gyanxp'))); ?></span>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <!---testimonial start-->
    <div
        class="testimonial-container mb-md-5 d-md-flex justify-content-md-between max-w-screen-1xl align-items-center app-store-px-2 app-store-md:px-8 app-store-md:m-auto app-store-grid app-store-gap-4 app-store-grid-cols-1 app-store-xl:grid-cols-2 app-store-mt-4 container">
        <div class="container-fluid mt-md-5">
            <div class="row justify-content-center app-store-px-2">
                <div class="content-box">
                    <div class="testimonial-text">
                        TESTIMONIAL
                    </div>
                    <div class="title">
                        What They Say?
                    </div>
                    <div class="subtitle">
                        GyanXP has got more than 100k positive ratings from our users around the world.
                    </div>
                    <div class="subtitle">
                        Some of the students and teachers were greatly helped by the Skilline.
                    </div>
                    <div class="subtitle">
                        Are you too? Please give your assessment
                    </div>
                    <button class="btn btn-custom d-flex align-items-center">
                        <span class="btn-text">Write your assessment</span>
                        <span class="btn-svg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="81" viewBox="0 0 80 81"
                                fill="none">
                                <circle cx="40" cy="40.4934" r="39.5" stroke="#F16422" />
                                <path
                                    d="M52.7071 41.2005C53.0976 40.81 53.0976 40.1768 52.7071 39.7863L46.3431 33.4223C45.9526 33.0318 45.3195 33.0318 44.9289 33.4223C44.5384 33.8129 44.5384 34.446 44.9289 34.8366L50.5858 40.4934L44.9289 46.1503C44.5384 46.5408 44.5384 47.174 44.9289 47.5645C45.3195 47.955 45.9526 47.955 46.3431 47.5645L52.7071 41.2005ZM27 41.4934L52 41.4934L52 39.4934L27 39.4934L27 41.4934Z"
                                    fill="#F16422" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <div class="testimonial-carousel-section container-fluid px-0">
            <img src="<?php echo esc_url(url: get_template_directory_uri() . '/assets/img/crousel.png'); ?>" alt=""
                class="w-100">
            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="d-flex align-items-center">
                    <div class="carousel-inner">
                        <?php
                        // Get the number of testimonials from the customizer setting
                        $testimonial_count = get_theme_mod('gyanxp_testimonials_count', 4);  // Default to 4 if not set

                        // Loop through the testimonials
                        for ($i = 1; $i <= $testimonial_count; $i++) {
                            $testimonial_text = get_theme_mod("gyanxp_testimonial_{$i}_text", ""); // Get testimonial text
                            $testimonial_name = get_theme_mod("gyanxp_testimonial_{$i}_name", ""); // Get reviewer name
                            $testimonial_reviews = get_theme_mod("gyanxp_testimonial_{$i}_reviews", 0); // Get review count

                            // Display testimonial if text is set
                            if (!empty($testimonial_text)) :
                        ?>
                                <div class="carousel-item <?php echo $i == 1 ? 'active' : ''; ?>">
                                    <div class="img-text-container">
                                        <p>"<?php echo esc_html($testimonial_text); ?>"</p>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="name fw-bold"><?php echo esc_html($testimonial_name); ?></div>
                                            <div class="">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="137" height="25"
                                                    viewBox="0 0 137 25" fill="none">
                                                    <path d="M11.9875 0.580078L16.0742 6.94269L23.3883 8.86324L18.6 14.7161L19.0336 22.2657L11.9875 19.5203L4.94142 22.2657L5.37504 14.7161L0.58671 8.86324L7.90078 6.94269L11.9875 0.580078Z" fill="#FBA333" />
                                                    <path d="M40.2438 0.580078L44.3306 6.94269L51.6446 8.86324L46.8563 14.7161L47.2899 22.2657L40.2438 19.5203L33.1978 22.2657L33.6314 14.7161L28.8431 8.86324L36.1571 6.94269L40.2438 0.580078Z" fill="#FBA333" />
                                                    <path d="M68.5 0.580078L72.5867 6.94269L79.9007 8.86324L75.1124 14.7161L75.546 22.2657L68.5 19.5203L61.4539 22.2657L61.8875 14.7161L57.0992 8.86324L64.4132 6.94269L68.5 0.580078Z" fill="#FBA333" />
                                                    <path d="M96.7563 0.580078L100.843 6.94269L108.157 8.86324L103.369 14.7161L103.802 22.2657L96.7563 19.5203L89.7102 22.2657L90.1438 14.7161L85.3555 8.86324L92.6696 6.94269L96.7563 0.580078Z" fill="#FBA333" />
                                                    <path d="M125.012 0.580078L129.099 6.94269L136.413 8.86324L131.625 14.7161L132.058 22.2657L125.012 19.5203L117.966 22.2657L118.4 14.7161L113.612 8.86324L120.926 6.94269L125.012 0.580078Z" fill="#FBA333" />
                                                </svg>
                                                <p class="rating-text"><?php echo esc_html($testimonial_reviews); ?> reviews yet</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            endif; // End if testimonial text exists
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!---testimonial end-->

    <!---app-store-conatiner start-->
    <div class="container app-store-conatiner">
        <div class="widget block block-static-block ">
            <div
                class="max-w-screen-1xl align-items-center app-store-px-2 app-store-md:px-8 app-store-md:m-auto app-store-grid app-store-gap-4 app-store-grid-cols-1 app-store-xl:grid-cols-2 app-store-mt-4">

                <div
                    class="app-store-py-[10px] app-store-px-12 app-store-w-full app-store-md:w-auto app-store-flex bg-secondary-100">
                    <div
                        class="app-store-w-full app-store-flex app-store-flex-col app-store-items-start  lg:gap-3 app-store-justify-center">
                        <span class="text-secondary-200">“Now you can access a wide range of study resources, practice
                            exams, and
                            real-time exam updates—all in one place!"</span>
                        <span class="app-store-text-3xl app-store-font-semibold app-store-text-black pt-3 pb-5">Download
                            Our App</span>
                        <div class="d-flex gap-3">
                            <a href="#" class="cursor-pointer">
                                <span class="cstm-store-btn">
                                    <svg width="368" height="119" viewBox="0 0 368 119" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect width="368" height="119" rx="12" fill="black" />
                                        <rect x="1" y="1" width="366" height="117" rx="11" stroke="white"
                                            stroke-opacity="0.71" stroke-width="2" />
                                        <rect x="30" y="20" width="79" height="79" fill="url(#pattern0_167_21)" />
                                        <path
                                            d="M152.216 44.5H150.176L148.496 40.108H141.32L139.64 44.5H137.624L143.792 28.66H146.072L152.216 44.5ZM142.016 38.308H147.8L144.896 30.508L142.016 38.308ZM162.703 32.5H164.719L159.727 44.5H157.807L152.815 32.5H154.999L158.791 42.556L162.703 32.5ZM174.411 36.748C174.411 35.852 174.171 35.164 173.691 34.684C173.211 34.188 172.531 33.94 171.651 33.94C170.819 33.94 170.115 34.124 169.539 34.492C168.963 34.844 168.539 35.42 168.267 36.22L166.707 35.26C167.027 34.364 167.619 33.644 168.483 33.1C169.347 32.54 170.419 32.26 171.699 32.26C172.563 32.26 173.347 32.412 174.051 32.716C174.755 33.004 175.307 33.452 175.707 34.06C176.123 34.652 176.331 35.42 176.331 36.364V42.172C176.331 42.748 176.635 43.036 177.243 43.036C177.547 43.036 177.843 42.996 178.131 42.916L178.035 44.428C177.715 44.588 177.299 44.668 176.787 44.668C176.323 44.668 175.907 44.58 175.539 44.404C175.171 44.228 174.883 43.964 174.675 43.612C174.467 43.244 174.363 42.788 174.363 42.244V42.004L174.843 42.076C174.651 42.7 174.323 43.212 173.859 43.612C173.395 43.996 172.875 44.284 172.299 44.476C171.723 44.652 171.155 44.74 170.595 44.74C169.891 44.74 169.235 44.62 168.627 44.38C168.019 44.14 167.531 43.78 167.163 43.3C166.811 42.804 166.635 42.196 166.635 41.476C166.635 40.58 166.931 39.844 167.523 39.268C168.131 38.676 168.971 38.276 170.043 38.068L174.795 37.132V38.716L170.931 39.508C170.147 39.668 169.563 39.892 169.179 40.18C168.795 40.468 168.603 40.868 168.603 41.38C168.603 41.876 168.795 42.284 169.179 42.604C169.579 42.908 170.139 43.06 170.859 43.06C171.323 43.06 171.763 43.004 172.179 42.892C172.611 42.764 172.995 42.58 173.331 42.34C173.667 42.084 173.931 41.772 174.123 41.404C174.315 41.02 174.411 40.572 174.411 40.06V36.748ZM182.437 30.196C182.005 30.196 181.653 30.068 181.381 29.812C181.125 29.54 180.997 29.188 180.997 28.756C180.997 28.324 181.125 27.98 181.381 27.724C181.653 27.452 182.005 27.316 182.437 27.316C182.869 27.316 183.213 27.452 183.469 27.724C183.741 27.98 183.877 28.324 183.877 28.756C183.877 29.188 183.741 29.54 183.469 29.812C183.213 30.068 182.869 30.196 182.437 30.196ZM183.397 32.5V44.5H181.477V32.5H183.397ZM190.156 26.98V41.452C190.156 42.06 190.268 42.484 190.492 42.724C190.716 42.948 191.076 43.06 191.572 43.06C191.892 43.06 192.156 43.036 192.364 42.988C192.572 42.94 192.852 42.852 193.204 42.724L192.892 44.404C192.636 44.516 192.356 44.596 192.052 44.644C191.748 44.708 191.436 44.74 191.116 44.74C190.14 44.74 189.412 44.476 188.932 43.948C188.468 43.42 188.236 42.612 188.236 41.524V26.98H190.156ZM203.156 36.748C203.156 35.852 202.916 35.164 202.436 34.684C201.956 34.188 201.276 33.94 200.396 33.94C199.564 33.94 198.86 34.124 198.284 34.492C197.708 34.844 197.284 35.42 197.012 36.22L195.452 35.26C195.772 34.364 196.364 33.644 197.228 33.1C198.092 32.54 199.164 32.26 200.444 32.26C201.308 32.26 202.092 32.412 202.796 32.716C203.5 33.004 204.052 33.452 204.452 34.06C204.868 34.652 205.076 35.42 205.076 36.364V42.172C205.076 42.748 205.38 43.036 205.988 43.036C206.292 43.036 206.588 42.996 206.876 42.916L206.78 44.428C206.46 44.588 206.044 44.668 205.532 44.668C205.068 44.668 204.652 44.58 204.284 44.404C203.916 44.228 203.628 43.964 203.42 43.612C203.212 43.244 203.108 42.788 203.108 42.244V42.004L203.588 42.076C203.396 42.7 203.068 43.212 202.604 43.612C202.14 43.996 201.62 44.284 201.044 44.476C200.468 44.652 199.9 44.74 199.34 44.74C198.636 44.74 197.98 44.62 197.372 44.38C196.764 44.14 196.276 43.78 195.908 43.3C195.556 42.804 195.38 42.196 195.38 41.476C195.38 40.58 195.676 39.844 196.268 39.268C196.876 38.676 197.716 38.276 198.788 38.068L203.54 37.132V38.716L199.676 39.508C198.892 39.668 198.308 39.892 197.924 40.18C197.54 40.468 197.348 40.868 197.348 41.38C197.348 41.876 197.54 42.284 197.924 42.604C198.324 42.908 198.884 43.06 199.604 43.06C200.068 43.06 200.508 43.004 200.924 42.892C201.356 42.764 201.74 42.58 202.076 42.34C202.412 42.084 202.676 41.772 202.868 41.404C203.06 41.02 203.156 40.572 203.156 40.06V36.748ZM216.101 44.74C215.429 44.74 214.805 44.62 214.229 44.38C213.653 44.14 213.157 43.804 212.741 43.372C212.325 42.94 212.013 42.452 211.805 41.908L212.069 41.572L211.901 44.5H210.221V26.98H212.141V35.212L211.901 34.852C212.221 34.1 212.757 33.484 213.509 33.004C214.277 32.508 215.149 32.26 216.125 32.26C217.117 32.26 218.029 32.508 218.861 33.004C219.693 33.5 220.357 34.212 220.853 35.14C221.349 36.068 221.597 37.188 221.597 38.5C221.597 39.796 221.341 40.916 220.829 41.86C220.333 42.788 219.669 43.5 218.837 43.996C218.005 44.492 217.093 44.74 216.101 44.74ZM215.909 43.06C217.093 43.06 218.013 42.644 218.669 41.812C219.341 40.98 219.677 39.876 219.677 38.5C219.677 37.124 219.349 36.02 218.693 35.188C218.037 34.356 217.117 33.94 215.933 33.94C215.181 33.94 214.517 34.132 213.941 34.516C213.381 34.9 212.941 35.436 212.621 36.124C212.301 36.812 212.141 37.62 212.141 38.548C212.141 39.46 212.293 40.26 212.597 40.948C212.917 41.62 213.357 42.14 213.917 42.508C214.493 42.876 215.157 43.06 215.909 43.06ZM227.572 26.98V41.452C227.572 42.06 227.684 42.484 227.908 42.724C228.132 42.948 228.492 43.06 228.988 43.06C229.308 43.06 229.572 43.036 229.78 42.988C229.988 42.94 230.268 42.852 230.62 42.724L230.308 44.404C230.052 44.516 229.772 44.596 229.468 44.644C229.164 44.708 228.852 44.74 228.532 44.74C227.556 44.74 226.828 44.476 226.348 43.948C225.884 43.42 225.652 42.612 225.652 41.524V26.98H227.572ZM238.58 44.74C237.444 44.74 236.428 44.492 235.532 43.996C234.652 43.5 233.964 42.788 233.468 41.86C232.972 40.916 232.724 39.796 232.724 38.5C232.724 37.204 232.972 36.092 233.468 35.164C233.964 34.22 234.644 33.5 235.508 33.004C236.372 32.508 237.356 32.26 238.46 32.26C239.58 32.26 240.532 32.5 241.316 32.98C242.116 33.46 242.724 34.116 243.14 34.948C243.556 35.764 243.764 36.684 243.764 37.708C243.764 37.98 243.756 38.228 243.74 38.452C243.724 38.676 243.7 38.876 243.668 39.052H233.972V37.348H242.828L241.844 37.54C241.844 36.388 241.524 35.5 240.884 34.876C240.26 34.252 239.436 33.94 238.412 33.94C237.628 33.94 236.948 34.124 236.372 34.492C235.812 34.844 235.372 35.364 235.052 36.052C234.748 36.724 234.596 37.54 234.596 38.5C234.596 39.444 234.756 40.26 235.076 40.948C235.396 41.636 235.844 42.164 236.42 42.532C237.012 42.884 237.716 43.06 238.532 43.06C239.412 43.06 240.124 42.892 240.668 42.556C241.228 42.22 241.676 41.764 242.012 41.188L243.524 42.076C243.22 42.62 242.828 43.092 242.348 43.492C241.884 43.892 241.332 44.204 240.692 44.428C240.068 44.636 239.364 44.74 238.58 44.74ZM261.523 32.26C262.659 32.26 263.659 32.508 264.523 33.004C265.403 33.5 266.091 34.22 266.587 35.164C267.083 36.092 267.331 37.204 267.331 38.5C267.331 39.796 267.083 40.916 266.587 41.86C266.091 42.788 265.403 43.5 264.523 43.996C263.659 44.492 262.659 44.74 261.523 44.74C260.403 44.74 259.403 44.492 258.523 43.996C257.643 43.5 256.955 42.788 256.459 41.86C255.963 40.916 255.715 39.796 255.715 38.5C255.715 37.204 255.963 36.092 256.459 35.164C256.955 34.22 257.643 33.5 258.523 33.004C259.403 32.508 260.403 32.26 261.523 32.26ZM261.523 33.916C260.707 33.916 260.011 34.1 259.435 34.468C258.859 34.836 258.411 35.364 258.091 36.052C257.787 36.724 257.635 37.54 257.635 38.5C257.635 39.444 257.787 40.26 258.091 40.948C258.411 41.636 258.859 42.164 259.435 42.532C260.011 42.9 260.707 43.084 261.523 43.084C262.339 43.084 263.035 42.9 263.611 42.532C264.187 42.164 264.627 41.636 264.931 40.948C265.251 40.26 265.411 39.444 265.411 38.5C265.411 37.54 265.251 36.724 264.931 36.052C264.627 35.364 264.187 34.836 263.611 34.468C263.035 34.1 262.339 33.916 261.523 33.916ZM271.426 44.5V32.5H273.106L273.274 35.188L272.962 34.924C273.218 34.284 273.562 33.772 273.994 33.388C274.426 32.988 274.922 32.7 275.482 32.524C276.058 32.348 276.65 32.26 277.258 32.26C278.122 32.26 278.906 32.428 279.61 32.764C280.314 33.084 280.874 33.58 281.29 34.252C281.722 34.924 281.938 35.78 281.938 36.82V44.5H280.018V37.492C280.018 36.164 279.73 35.244 279.154 34.732C278.594 34.204 277.898 33.94 277.066 33.94C276.49 33.94 275.914 34.076 275.338 34.348C274.762 34.62 274.282 35.06 273.898 35.668C273.53 36.276 273.346 37.092 273.346 38.116V44.5H271.426ZM297.788 29.092V41.188C297.788 41.78 297.956 42.22 298.292 42.508C298.628 42.796 299.06 42.94 299.588 42.94C300.052 42.94 300.452 42.86 300.788 42.7C301.124 42.54 301.428 42.324 301.7 42.052L302.372 43.66C302.004 43.996 301.564 44.26 301.052 44.452C300.556 44.644 299.98 44.74 299.324 44.74C298.716 44.74 298.148 44.636 297.62 44.428C297.092 44.204 296.668 43.86 296.348 43.396C296.044 42.916 295.884 42.292 295.868 41.524V29.62L297.788 29.092ZM302.156 32.5V34.156H293.468V32.5H302.156ZM305.491 44.5V26.98H307.411V34.3C307.827 33.58 308.379 33.06 309.067 32.74C309.755 32.42 310.507 32.26 311.323 32.26C312.187 32.26 312.971 32.428 313.675 32.764C314.379 33.084 314.939 33.58 315.355 34.252C315.787 34.924 316.003 35.78 316.003 36.82V44.5H314.083V37.492C314.083 36.164 313.795 35.244 313.219 34.732C312.659 34.204 311.963 33.94 311.131 33.94C310.555 33.94 309.979 34.076 309.403 34.348C308.827 34.62 308.347 35.068 307.963 35.692C307.595 36.3 307.411 37.116 307.411 38.14V44.5H305.491ZM325.846 44.74C324.71 44.74 323.694 44.492 322.798 43.996C321.918 43.5 321.23 42.788 320.734 41.86C320.238 40.916 319.99 39.796 319.99 38.5C319.99 37.204 320.238 36.092 320.734 35.164C321.23 34.22 321.91 33.5 322.774 33.004C323.638 32.508 324.622 32.26 325.726 32.26C326.846 32.26 327.798 32.5 328.582 32.98C329.382 33.46 329.99 34.116 330.406 34.948C330.822 35.764 331.03 36.684 331.03 37.708C331.03 37.98 331.022 38.228 331.006 38.452C330.99 38.676 330.966 38.876 330.934 39.052H321.238V37.348H330.094L329.11 37.54C329.11 36.388 328.79 35.5 328.15 34.876C327.526 34.252 326.702 33.94 325.678 33.94C324.894 33.94 324.214 34.124 323.638 34.492C323.078 34.844 322.638 35.364 322.318 36.052C322.014 36.724 321.862 37.54 321.862 38.5C321.862 39.444 322.022 40.26 322.342 40.948C322.662 41.636 323.11 42.164 323.686 42.532C324.278 42.884 324.982 43.06 325.798 43.06C326.678 43.06 327.39 42.892 327.934 42.556C328.494 42.22 328.942 41.764 329.278 41.188L330.79 42.076C330.486 42.62 330.094 43.092 329.614 43.492C329.15 43.892 328.598 44.204 327.958 44.428C327.334 44.636 326.63 44.74 325.846 44.74Z"
                                            fill="white" />
                                        <path
                                            d="M159.61 85.5H155.655L153.45 79.445H143.755L141.55 85.5H137.7L146.415 62.4H150.895L159.61 85.5ZM144.805 76.4H152.4L148.62 65.62L144.805 76.4ZM163.881 92.85V68H167.206L167.486 72.9L166.996 72.305C167.276 71.395 167.708 70.59 168.291 69.89C168.875 69.19 169.598 68.6417 170.461 68.245C171.348 67.8483 172.316 67.65 173.366 67.65C174.79 67.65 176.085 68.0117 177.251 68.735C178.418 69.4583 179.34 70.4967 180.016 71.85C180.693 73.18 181.031 74.8017 181.031 76.715C181.031 78.6283 180.681 80.2733 179.981 81.65C179.305 83.0033 178.371 84.0417 177.181 84.765C176.015 85.4883 174.708 85.85 173.261 85.85C171.768 85.85 170.496 85.465 169.446 84.695C168.396 83.9017 167.65 82.8983 167.206 81.685L167.626 81.09V92.85H163.881ZM172.456 82.805C173.973 82.805 175.151 82.2683 175.991 81.195C176.855 80.1217 177.286 78.64 177.286 76.75C177.286 74.86 176.866 73.3783 176.026 72.305C175.186 71.2083 174.02 70.66 172.526 70.66C171.546 70.66 170.683 70.9167 169.936 71.43C169.213 71.92 168.641 72.62 168.221 73.53C167.825 74.4167 167.626 75.49 167.626 76.75C167.626 77.9867 167.825 79.06 168.221 79.97C168.618 80.88 169.178 81.58 169.901 82.07C170.625 82.56 171.476 82.805 172.456 82.805ZM186.525 92.85V68H189.85L190.13 72.9L189.64 72.305C189.92 71.395 190.351 70.59 190.935 69.89C191.518 69.19 192.241 68.6417 193.105 68.245C193.991 67.8483 194.96 67.65 196.01 67.65C197.433 67.65 198.728 68.0117 199.895 68.735C201.061 69.4583 201.983 70.4967 202.66 71.85C203.336 73.18 203.675 74.8017 203.675 76.715C203.675 78.6283 203.325 80.2733 202.625 81.65C201.948 83.0033 201.015 84.0417 199.825 84.765C198.658 85.4883 197.351 85.85 195.905 85.85C194.411 85.85 193.14 85.465 192.09 84.695C191.04 83.9017 190.293 82.8983 189.85 81.685L190.27 81.09V92.85H186.525ZM195.1 82.805C196.616 82.805 197.795 82.2683 198.635 81.195C199.498 80.1217 199.93 78.64 199.93 76.75C199.93 74.86 199.51 73.3783 198.67 72.305C197.83 71.2083 196.663 70.66 195.17 70.66C194.19 70.66 193.326 70.9167 192.58 71.43C191.856 71.92 191.285 72.62 190.865 73.53C190.468 74.4167 190.27 75.49 190.27 76.75C190.27 77.9867 190.468 79.06 190.865 79.97C191.261 80.88 191.821 81.58 192.545 82.07C193.268 82.56 194.12 82.805 195.1 82.805ZM229.65 62.05C231.727 62.05 233.523 62.4467 235.04 63.24C236.557 64.01 237.84 65.1533 238.89 66.67L236.37 69.085C235.483 67.7317 234.48 66.7633 233.36 66.18C232.263 65.5733 230.957 65.27 229.44 65.27C228.32 65.27 227.398 65.4217 226.675 65.725C225.952 66.0283 225.415 66.4367 225.065 66.95C224.738 67.44 224.575 68 224.575 68.63C224.575 69.3533 224.82 69.9833 225.31 70.52C225.823 71.0567 226.768 71.4767 228.145 71.78L232.835 72.83C235.075 73.32 236.662 74.0667 237.595 75.07C238.528 76.0733 238.995 77.345 238.995 78.885C238.995 80.3083 238.61 81.545 237.84 82.595C237.07 83.645 235.997 84.45 234.62 85.01C233.267 85.57 231.668 85.85 229.825 85.85C228.192 85.85 226.722 85.64 225.415 85.22C224.108 84.8 222.965 84.2283 221.985 83.505C221.005 82.7817 220.2 81.9533 219.57 81.02L222.16 78.43C222.65 79.2467 223.268 79.9817 224.015 80.635C224.762 81.265 225.625 81.755 226.605 82.105C227.608 82.455 228.717 82.63 229.93 82.63C231.003 82.63 231.925 82.5017 232.695 82.245C233.488 81.9883 234.083 81.615 234.48 81.125C234.9 80.6117 235.11 80.005 235.11 79.305C235.11 78.6283 234.877 78.0333 234.41 77.52C233.967 77.0067 233.127 76.61 231.89 76.33L226.815 75.175C225.415 74.8717 224.26 74.44 223.35 73.88C222.44 73.32 221.763 72.6433 221.32 71.85C220.877 71.0333 220.655 70.1233 220.655 69.12C220.655 67.8133 221.005 66.635 221.705 65.585C222.428 64.5117 223.467 63.66 224.82 63.03C226.173 62.3767 227.783 62.05 229.65 62.05ZM249.516 62.855V80.25C249.516 81.1133 249.738 81.7433 250.181 82.14C250.648 82.5367 251.266 82.735 252.036 82.735C252.666 82.735 253.214 82.6417 253.681 82.455C254.148 82.245 254.579 81.965 254.976 81.615L255.816 84.345C255.279 84.8117 254.614 85.185 253.821 85.465C253.051 85.7217 252.188 85.85 251.231 85.85C250.228 85.85 249.306 85.6867 248.466 85.36C247.626 85.0333 246.973 84.5083 246.506 83.785C246.039 83.0383 245.794 82.07 245.771 80.88V63.905L249.516 62.855ZM255.536 68V70.94H242.411V68H255.536ZM267.535 67.65C269.238 67.65 270.743 68.0117 272.05 68.735C273.357 69.4583 274.372 70.5083 275.095 71.885C275.842 73.2383 276.215 74.86 276.215 76.75C276.215 78.64 275.842 80.2733 275.095 81.65C274.372 83.0033 273.357 84.0417 272.05 84.765C270.743 85.4883 269.238 85.85 267.535 85.85C265.832 85.85 264.327 85.4883 263.02 84.765C261.713 84.0417 260.687 83.0033 259.94 81.65C259.193 80.2733 258.82 78.64 258.82 76.75C258.82 74.86 259.193 73.2383 259.94 71.885C260.687 70.5083 261.713 69.4583 263.02 68.735C264.327 68.0117 265.832 67.65 267.535 67.65ZM267.535 70.59C266.485 70.59 265.587 70.835 264.84 71.325C264.117 71.7917 263.557 72.48 263.16 73.39C262.763 74.3 262.565 75.42 262.565 76.75C262.565 78.0567 262.763 79.1767 263.16 80.11C263.557 81.02 264.117 81.72 264.84 82.21C265.587 82.6767 266.485 82.91 267.535 82.91C268.585 82.91 269.472 82.6767 270.195 82.21C270.918 81.72 271.478 81.02 271.875 80.11C272.272 79.1767 272.47 78.0567 272.47 76.75C272.47 75.42 272.272 74.3 271.875 73.39C271.478 72.48 270.918 71.7917 270.195 71.325C269.472 70.835 268.585 70.59 267.535 70.59ZM281.626 85.5V68H284.811L285.161 71.15C285.628 70.0067 286.316 69.1433 287.226 68.56C288.16 67.9533 289.303 67.65 290.656 67.65C291.006 67.65 291.356 67.685 291.706 67.755C292.056 67.8017 292.348 67.8833 292.581 68L292.056 71.29C291.8 71.1967 291.508 71.1267 291.181 71.08C290.878 71.01 290.458 70.975 289.921 70.975C289.198 70.975 288.486 71.1733 287.786 71.57C287.086 71.9433 286.503 72.515 286.036 73.285C285.593 74.055 285.371 75.035 285.371 76.225V85.5H281.626ZM304.074 85.85C302.324 85.85 300.784 85.4883 299.454 84.765C298.124 84.0417 297.086 83.0033 296.339 81.65C295.616 80.2733 295.254 78.64 295.254 76.75C295.254 74.86 295.616 73.2383 296.339 71.885C297.086 70.5083 298.112 69.4583 299.419 68.735C300.726 68.0117 302.207 67.65 303.864 67.65C305.567 67.65 307.014 68 308.204 68.7C309.394 69.4 310.304 70.3567 310.934 71.57C311.564 72.7833 311.879 74.16 311.879 75.7C311.879 76.12 311.867 76.5167 311.844 76.89C311.821 77.2633 311.786 77.59 311.739 77.87H297.669V75H310.094L308.239 75.56C308.239 73.9733 307.842 72.76 307.049 71.92C306.256 71.0567 305.171 70.625 303.794 70.625C302.791 70.625 301.916 70.8583 301.169 71.325C300.422 71.7917 299.851 72.4917 299.454 73.425C299.057 74.335 298.859 75.455 298.859 76.785C298.859 78.0917 299.069 79.2 299.489 80.11C299.909 81.02 300.504 81.7083 301.274 82.175C302.044 82.6417 302.954 82.875 304.004 82.875C305.171 82.875 306.116 82.6533 306.839 82.21C307.562 81.7667 308.134 81.1483 308.554 80.355L311.529 81.755C311.109 82.595 310.537 83.33 309.814 83.96C309.114 84.5667 308.274 85.0333 307.294 85.36C306.314 85.6867 305.241 85.85 304.074 85.85Z"
                                            fill="white" />
                                        <defs>
                                            <pattern id="pattern0_167_21" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use xlink:href="#image0_167_21" transform="scale(0.0031348)" />
                                            </pattern>
                                            <image id="image0_167_21" width="319" height="319"
                                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAT8AAAE/CAYAAAAwpsSrAAAAAXNSR0IArs4c6QAAIABJREFUeAHtnQl8FdW9x4P7rrhREXcsitVqqda61DwXKK1Sl8a2tlgUTK2KT1xofdr29lkXxIJGUIJAWGQxgpiAUdaYEDCQhBAgG9n3u+Tud/btvd9lDh2uASHc5IbMfz6fybmzz/nmf35zlv85JymJFiJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEkpKSRowYcfzll19+5lNPPXXRa6+9dkV6evoVCxYsuHDNmjWnEiAiQASIQL8gMHz48BPeeuutM1esWHFBaWnppR6P5/uVlZUjVq5cOfLzzz9/NCcn58+bNm1K3b59+0Pl5eVD+0WkKRJEgAjYlsAAxDwlJeXY5OTkS1977bV7ly9f/sru3bszPB5PniAIlbIsN0iS1CxJUpMsy9WyLG9UVfXXtiVGEScCRODoJZCcnHzc9ddff9Z77713y+bNm8f5/X6H0+mc297e/mVHR8f2QCDQKAhCQFEU2TAMFauu65KqqiFN0+pFUfxTUlLScUcvAXpzIkAE7ETgmJEjR5765ZdfXlpUVHTrzp07HykqKppWW1u7gef5FkVReFPodMMwDE3Toit+Y9E0TVMURdB13RWJRJ4bMmTIyUlJSdGco50gUlyJABE4ygikpKSc8POf/3zYqlWrnq2pqflKUZSwruuyruuaKW77xE7XdUNV1ei6V/oMQ9+7ICfoDQQCL5533nmnkfgdZUZAr0sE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SwT6PYEpU6ac/uabb96wY8eOSW63e5koijtEUayRZbkZPUVEUXRD4FRV9aqq6jGn0ERjQKM5K1gefOlKS0v/Jysr657nnnvu0mHDhqHBol8nXEws9dhjj100c+bM2/Lz859obm6eGYlE1oEfuMiy3IAGJvS71TQNvBCCaQP8FzVNK5NleW1LS8vUtWvXprzxxhtX/fSnPz2Zcnn9PslRBPsKAeQupk6deur27dsHt7W1DQsEAj/asWPHyC1btjyydevWiUVFRY4dO3a8g7WwsPDv33zzzbNbtmx5dPPmzb8qLS1NbmxsvKGlpeXKsrKyIStXrjwLriim8PXr+inUVaJoDJeiwsLCQU1NTZeHw+Fr2tvbf1xRUfGzwsLCX2zduvWB4uLilKKiot+VlJQ8XFRU9FBRUdGYwsLCexoaGm6WJOma//9wXLpq1apzp02bRsLXVxIFvYdtCQx4/PHHT3/99dcvmDVr1pVLly69IScn5+ZVq1b9NCMj43rsczgcQ8aPH3+2mVPp1zm8bljBscnJySdhvMWnn376HIfDcT5cahA6HI5z//znPw+89dZbT6e+uN0gS5cQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSACBABIkAEiAARIAJEgAgQASJABIgAESACRIAIEAEiQASIABEgAkSg1wj8H5pAo4S1dBH0AAAAAElFTkSuQmCC" />
                                        </defs>
                                    </svg>
                                </span>
                            </a>
                            <a href="#" class="cursor-pointer">
                                <span class="cstm-store-btn">

                                    <svg width="368" height="119" viewBox="0 0 368 119" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect width="368" height="119" rx="12" fill="black" />
                                        <rect x="1" y="1" width="366" height="117" rx="11" stroke="white"
                                            stroke-opacity="0.71" stroke-width="2" />
                                        <rect x="30" y="20" width="79" height="79" fill="url(#pattern0_167_20)" />
                                        <path
                                            d="M147.192 26.988C149.376 26.988 151.196 27.5253 152.652 28.6C154.108 29.6747 155.07 31.1393 155.538 32.994H152.418C152.019 32.006 151.361 31.2173 150.442 30.628C149.541 30.0387 148.466 29.744 147.218 29.744C146.074 29.744 145.043 30.0127 144.124 30.55C143.223 31.0873 142.512 31.85 141.992 32.838C141.489 33.826 141.238 34.9873 141.238 36.322C141.238 37.726 141.498 38.9307 142.018 39.936C142.538 40.9413 143.266 41.7127 144.202 42.25C145.155 42.77 146.256 43.03 147.504 43.03C149.029 43.03 150.338 42.562 151.43 41.626C152.522 40.6727 153.181 39.3727 153.406 37.726H146.672V35.542H155.902V38.376C155.694 39.728 155.209 40.9587 154.446 42.068C153.701 43.16 152.704 44.0353 151.456 44.694C150.225 45.3527 148.813 45.682 147.218 45.682C145.433 45.682 143.855 45.2833 142.486 44.486C141.117 43.6887 140.059 42.588 139.314 41.184C138.569 39.7627 138.196 38.142 138.196 36.322C138.196 34.502 138.569 32.89 139.314 31.486C140.059 30.0647 141.108 28.964 142.46 28.184C143.829 27.3867 145.407 26.988 147.192 26.988ZM162.387 29.536V35.1H169.147V37.388H162.387V43.082H169.927V45.5H159.423V27.144H169.927V29.536H162.387ZM185.128 27.144V29.536H180.006V45.5H177.016V29.536H171.92V27.144H185.128ZM197.438 27.144V45.5H194.474V27.144H197.438ZM213.348 27.144V29.536H208.226V45.5H205.236V29.536H200.14V27.144H213.348ZM231.196 26.91C232.894 26.91 234.428 27.3087 235.798 28.106C237.184 28.9033 238.268 30.0213 239.048 31.46C239.845 32.8813 240.244 34.4933 240.244 36.296C240.244 38.0987 239.845 39.7193 239.048 41.158C238.268 42.5793 237.184 43.6973 235.798 44.512C234.428 45.3093 232.894 45.708 231.196 45.708C229.48 45.708 227.928 45.3093 226.542 44.512C225.172 43.6973 224.089 42.5793 223.292 41.158C222.494 39.7193 222.096 38.0987 222.096 36.296C222.096 34.4933 222.494 32.8813 223.292 31.46C224.089 30.0213 225.172 28.9033 226.542 28.106C227.928 27.3087 229.48 26.91 231.196 26.91ZM231.196 29.666C230.017 29.666 228.968 29.9347 228.05 30.472C227.131 31.0093 226.412 31.7807 225.892 32.786C225.389 33.7913 225.138 34.9613 225.138 36.296C225.138 37.6307 225.389 38.8007 225.892 39.806C226.412 40.8113 227.131 41.5827 228.05 42.12C228.968 42.6573 230.017 42.926 231.196 42.926C232.357 42.926 233.388 42.6573 234.29 42.12C235.208 41.5827 235.919 40.8113 236.422 39.806C236.942 38.8007 237.202 37.6307 237.202 36.296C237.202 34.9613 236.942 33.7913 236.422 32.786C235.919 31.7807 235.208 31.0093 234.29 30.472C233.388 29.9347 232.357 29.666 231.196 29.666ZM258.601 45.5H255.637L246.719 31.954V45.5H243.755V27.17H246.719L255.637 40.768V27.17H258.601V45.5Z"
                                            fill="white" />
                                        <path
                                            d="M153.731 75.6826H163.643C163.643 75.8535 163.649 76.0928 163.66 76.4004C163.694 77.2093 163.711 77.7562 163.711 78.041C163.711 81.5615 162.703 84.2959 160.687 86.2441C158.67 88.1924 155.827 89.1665 152.159 89.1665C150.108 89.1665 148.279 88.8646 146.673 88.2607C145.066 87.6569 143.659 86.7454 142.452 85.5264C141.267 84.3187 140.355 82.9002 139.717 81.271C139.091 79.6418 138.777 77.8986 138.777 76.0415C138.777 74.1502 139.096 72.4071 139.734 70.812C140.384 69.217 141.341 67.8099 142.605 66.5908C143.825 65.3945 145.254 64.4831 146.895 63.8564C148.536 63.2298 150.29 62.9165 152.159 62.9165C154.13 62.9165 155.89 63.2754 157.439 63.9932C159 64.7109 160.39 65.8104 161.609 67.2915L158.636 69.5303C157.793 68.5505 156.841 67.8213 155.782 67.3428C154.722 66.8643 153.537 66.625 152.227 66.625C149.515 66.625 147.299 67.4966 145.579 69.2397C143.87 70.9715 143.016 73.2274 143.016 76.0073C143.016 78.8328 143.87 81.1286 145.579 82.8945C147.299 84.6491 149.527 85.5264 152.261 85.5264C154.585 85.5264 156.414 84.9852 157.747 83.9028C159.08 82.8205 159.747 81.3451 159.747 79.4766V79.1177H153.731V75.6826ZM181.125 80.4507C181.125 78.9468 180.641 77.6764 179.673 76.6396C178.704 75.5915 177.519 75.0674 176.118 75.0674C174.728 75.0674 173.543 75.5915 172.563 76.6396C171.595 77.6764 171.111 78.9468 171.111 80.4507C171.111 81.9546 171.595 83.2306 172.563 84.2788C173.543 85.3156 174.728 85.834 176.118 85.834C177.508 85.834 178.687 85.3156 179.656 84.2788C180.635 83.2306 181.125 81.9546 181.125 80.4507ZM167.197 80.4165C167.197 79.2316 167.419 78.1151 167.864 77.0669C168.319 76.0073 168.969 75.0674 169.812 74.2471C170.644 73.4382 171.601 72.8172 172.683 72.3843C173.765 71.9513 174.899 71.7349 176.084 71.7349C177.303 71.7349 178.448 71.9513 179.519 72.3843C180.601 72.8172 181.57 73.4552 182.424 74.2983C183.279 75.13 183.928 76.07 184.372 77.1182C184.817 78.1663 185.039 79.2658 185.039 80.4165C185.039 81.6128 184.817 82.735 184.372 83.7832C183.939 84.8314 183.301 85.7599 182.458 86.5688C181.57 87.4233 180.584 88.0671 179.502 88.5C178.419 88.9443 177.28 89.1665 176.084 89.1665C174.91 89.1665 173.782 88.9443 172.7 88.5C171.618 88.0671 170.655 87.4347 169.812 86.603C168.957 85.7599 168.308 84.8143 167.864 83.7661C167.419 82.7179 167.197 81.6014 167.197 80.4165ZM202.401 80.4507C202.401 78.9468 201.917 77.6764 200.949 76.6396C199.98 75.5915 198.796 75.0674 197.394 75.0674C196.004 75.0674 194.819 75.5915 193.839 76.6396C192.871 77.6764 192.387 78.9468 192.387 80.4507C192.387 81.9546 192.871 83.2306 193.839 84.2788C194.819 85.3156 196.004 85.834 197.394 85.834C198.784 85.834 199.963 85.3156 200.932 84.2788C201.912 83.2306 202.401 81.9546 202.401 80.4507ZM188.473 80.4165C188.473 79.2316 188.695 78.1151 189.14 77.0669C189.595 76.0073 190.245 75.0674 191.088 74.2471C191.92 73.4382 192.877 72.8172 193.959 72.3843C195.041 71.9513 196.175 71.7349 197.36 71.7349C198.579 71.7349 199.724 71.9513 200.795 72.3843C201.877 72.8172 202.846 73.4552 203.7 74.2983C204.555 75.13 205.204 76.07 205.649 77.1182C206.093 78.1663 206.315 79.2658 206.315 80.4165C206.315 81.6128 206.093 82.735 205.649 83.7832C205.216 84.8314 204.578 85.7599 203.734 86.5688C202.846 87.4233 201.86 88.0671 200.778 88.5C199.696 88.9443 198.556 89.1665 197.36 89.1665C196.186 89.1665 195.059 88.9443 193.976 88.5C192.894 88.0671 191.931 87.4347 191.088 86.603C190.233 85.7599 189.584 84.8143 189.14 83.7661C188.695 82.7179 188.473 81.6014 188.473 80.4165ZM222.584 80.3481C222.584 78.6733 222.191 77.3688 221.405 76.4346C220.63 75.5003 219.542 75.0332 218.141 75.0332C216.739 75.0332 215.634 75.5174 214.825 76.4858C214.028 77.4429 213.629 78.7759 213.629 80.4849C213.629 82.2052 214.016 83.5326 214.791 84.4668C215.566 85.401 216.659 85.8682 218.072 85.8682C219.405 85.8682 220.488 85.3612 221.319 84.3472C222.162 83.3332 222.584 82.0002 222.584 80.3481ZM226.19 87.4917C226.19 90.659 225.558 92.8864 224.293 94.1738C223.028 95.4727 220.898 96.1221 217.901 96.1221C215.668 96.1221 213.885 95.6493 212.552 94.7036C211.219 93.7694 210.541 92.5218 210.518 90.9609L214.5 90.9438C214.557 91.6388 214.882 92.1686 215.475 92.5332C216.067 92.8978 216.899 93.0801 217.97 93.0801C219.553 93.0801 220.693 92.7326 221.388 92.0376C222.083 91.3426 222.436 90.1805 222.447 88.5513L222.481 86.3979C221.821 87.3322 221.046 88.0272 220.157 88.4829C219.28 88.9386 218.272 89.1665 217.132 89.1665C214.842 89.1665 213.036 88.3861 211.715 86.8252C210.405 85.2529 209.749 83.1053 209.749 80.3823C209.749 77.7961 210.422 75.7111 211.766 74.1274C213.11 72.5324 214.865 71.7349 217.03 71.7349C218.351 71.7349 219.479 72.014 220.413 72.5723C221.359 73.1191 222.048 73.911 222.481 74.9478V72.2988H226.19V87.4917ZM232.188 88.5V62.0107H235.896V88.5H232.188ZM257.514 80.9463H244.56C244.651 82.4616 245.101 83.6465 245.91 84.501C246.719 85.3441 247.796 85.7656 249.14 85.7656C250.336 85.7656 251.333 85.515 252.131 85.0137C252.928 84.5124 253.623 83.7035 254.216 82.5869L257.343 84.3301C256.432 85.9593 255.304 87.1727 253.959 87.9702C252.615 88.7677 251.037 89.1665 249.226 89.1665C246.628 89.1665 244.56 88.3747 243.022 86.791C241.484 85.2074 240.715 83.0939 240.715 80.4507C240.715 77.91 241.507 75.825 243.09 74.1958C244.685 72.5552 246.73 71.7349 249.226 71.7349C251.835 71.7349 253.868 72.4811 255.327 73.9736C256.785 75.4661 257.514 77.5568 257.514 80.2456V80.9463ZM253.669 78.4512C253.521 77.2891 253.076 76.4061 252.336 75.8022C251.595 75.187 250.581 74.8794 249.294 74.8794C248.075 74.8794 247.095 75.1756 246.354 75.7681C245.614 76.3605 245.096 77.2549 244.799 78.4512H253.669ZM277.73 73.9395H278.773C281.028 73.9395 282.532 73.6945 283.284 73.2046C284.036 72.7147 284.412 71.8488 284.412 70.6069C284.412 69.2739 284.008 68.334 283.199 67.7871C282.401 67.2402 280.926 66.9668 278.773 66.9668H277.73V73.9395ZM277.474 77.272V88.5H273.663V63.4805H279.815C281.638 63.4805 282.977 63.583 283.831 63.7881C284.697 63.9818 285.449 64.3065 286.087 64.7622C286.873 65.3433 287.488 66.1294 287.933 67.1206C288.377 68.1004 288.599 69.1828 288.599 70.3677C288.599 71.5526 288.377 72.6463 287.933 73.6489C287.488 74.6515 286.873 75.4377 286.087 76.0073C285.449 76.4631 284.697 76.7878 283.831 76.9814C282.977 77.1751 281.638 77.272 279.815 77.272H279.012H277.474ZM292.854 88.5V62.0107H296.562V88.5H292.854ZM317.821 88.5H314.113V86.3979C313.452 87.3322 312.677 88.0272 311.789 88.4829C310.911 88.9386 309.903 89.1665 308.764 89.1665C306.474 89.1665 304.668 88.3861 303.346 86.8252C302.036 85.2529 301.381 83.1053 301.381 80.3823C301.381 77.7961 302.053 75.7111 303.398 74.1274C304.742 72.5324 306.497 71.7349 308.661 71.7349C309.983 71.7349 311.111 72.014 312.045 72.5723C312.991 73.1191 313.68 73.911 314.113 74.9478V72.2988H317.821V88.5ZM314.216 80.3481C314.216 78.6733 313.822 77.3688 313.036 76.4346C312.262 75.5003 311.174 75.0332 309.772 75.0332C308.371 75.0332 307.266 75.5174 306.457 76.4858C305.659 77.4429 305.26 78.7759 305.26 80.4849C305.26 82.2052 305.648 83.5326 306.423 84.4668C307.197 85.401 308.291 85.8682 309.704 85.8682C311.037 85.8682 312.119 85.3612 312.951 84.3472C313.794 83.3332 314.216 82.0002 314.216 80.3481ZM326.434 96.1221H322.623L327.066 87.0986L321.119 72.2988H325.221L328.194 80.6899C328.365 81.2026 328.513 81.7267 328.639 82.2622C328.775 82.7863 328.884 83.3218 328.963 83.8687C329.111 83.299 329.465 82.3932 330.023 81.1514L330.108 80.9463L334.107 72.2988H338.124L326.434 96.1221Z"
                                            fill="white" />
                                        <defs>
                                            <pattern id="pattern0_167_20" patternContentUnits="objectBoundingBox"
                                                width="1" height="1">
                                                <use xlink:href="#image0_167_20" transform="scale(0.0031348)" />
                                            </pattern>
                                            <image id="image0_167_20" width="319" height="319"
                                                xlink:href="data:image/png;base64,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" />
                                        </defs>
                                    </svg>

                                </span>
                            </a>
                        </div>

                    </div>
                </div>

                <a href="#" class="app-store-hidden app-store-md:block pt-4">
                    <div class="app-store-w-full app-store-md:w-auto app-store-flex">
                        <div class="app-store-w-1/2 app-store-hidden app-store-md:block cstm-mob-img">
                            <img src="<?php echo esc_url(url: get_template_directory_uri() . '/assets/img/iPhone14%20Pro%20Deep%20Purple.svg'); ?>"
                                alt="" class="w-100">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <!---app-store-conatiner end-->
</main>

<?php
get_footer();
