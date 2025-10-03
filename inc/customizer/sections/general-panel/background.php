<?php
/**
 * Background Settings
 *
 * @package travel-tour
 */


add_action( 'customize_register', 'travel_tour_change_background_panel' );

function travel_tour_change_background_panel( $wp_customize)  {
    $wp_customize->get_section( 'background_image' )->priority = 10;
    $wp_customize->get_section( 'background_image' )->panel = 'travel_tour_general_panel';
}