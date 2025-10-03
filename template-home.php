<?php

// Template Name: Home
get_header();
$default = array(
    'banner-section',
    'info-section',
    'slider-section',
    'trips-section',
    'offer-section',
    'cta-section',
    'blog-section',
    'testimonial-section'
);
$sections = $default;
if ( !empty( $sections ) && is_array( $sections ) ) {
    foreach ( $sections as $section ) {
        get_template_part( 'template-parts/home-sections/' . $section, $section );
    }
}
get_footer();