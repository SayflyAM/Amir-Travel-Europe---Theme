<?php
/**
 * General Settings
 *
 * @package travel-tour
 */

add_action( 'customize_register', 'travel_tour_customize_register_general_options' );

function travel_tour_customize_register_general_options( $wp_customize ) {
	$wp_customize->add_panel( 'travel_tour_general_panel', array(
    'priority'    => 10,
    'title'       => esc_html__( 'General Options', 'travel-tour' ),
    'description' => esc_html__( 'General Options', 'travel-tour' ),
	) );
}