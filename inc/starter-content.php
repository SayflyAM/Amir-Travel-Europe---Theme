<?php

function travel_tour_starter_content() {
	$starter_content = array(

    'options' => array(
    	'show_on_front' => 'page',
      'page_on_front' => '{{home}}',
      'page_for_posts' => '{{blog}}',
			'blogdescription' => esc_html__( 'Travel Tour Preview', 'travel-tour' ),
			'header_image' => '{{header-image}}',
    ),
    
    'posts' => array(
      'home' => array(
        'post_type' => 'page',
        'post_title' => esc_html__( 'Home', 'travel-tour' ),
        'template' => 'template-home.php',
    	),
			'about',
	    'blog',
	    'activities' => array(
        'post_type' => 'page',
        'post_title' => esc_html__( 'Activities', 'travel-tour' ),
        'template' => 'wp-travel-engine/content--template-taxonomy.php',
    	),
    	'destinations' => array(
        'post_type' => 'page',
        'post_title' => esc_html__( 'Destinations', 'travel-tour' ),
        'template' => 'wp-travel-engine/content--template-taxonomy.php',
    	),
    ),
	
		'attachments' => array(
      
		),

		'nav_menus' => array(
			'primary' => array(
				'name' => __( 'Main Menu', 'travel-tour' ),
				'items' => array(
					'page_home' => array(
						'type' => 'post_type',
						'object' => 'page',
						'object_id' => '{{home}}',
					),
					'page_activities' => array(
						'type' => 'post_type',
						'object' => 'page',
						'object_id' => '{{activities}}',
					),
					'page_destinations' => array(
						'type' => 'post_type',
						'object' => 'page',
						'object_id' => '{{destinations}}',
					),
					'page_about' => array(
						'type' => 'post_type',
						'object' => 'page',
						'object_id' => '{{about}}',
					),
					'page_blog' => array(
						'type' => 'post_type',
						'object' => 'page',
						'object_id' => '{{blog}}',
					),
				),
			),	
		),

		'theme_mods' => array(
      'contact_number' => esc_html__( '989-989-9899', 'travel-tour' ),
      'contact_email' => esc_html__( 'book@travel-tour.com', 'travel-tour' ),
			'travel_tour_social_media' => array(
				array(
					'social_media_title' => esc_attr('Facebook'),
					'social_media_class' => esc_attr( 'fa fa-facebook' ),
					'social_media_link'  => esc_url( '#' ),		
				),
				array(
					'social_media_title' => esc_attr('Twitter'),
					'social_media_class' => esc_attr( 'fa fa-twitter' ),
					'social_media_link'  => esc_url( '#' ),		
				),
				array(
					'social_media_title' => esc_attr('Instagram'),
					'social_media_class' => esc_attr( 'fa fa-instagram' ),
					'social_media_link'  => esc_url( '#' ),		
				),
			),
			'blogname' => esc_html__( 'Travel Tour', 'travel-tour' ),
			'blogdescription' => esc_html__( 'Travel Tour is attractive and modern responsive fitness theme', 'travel-tour' ),
			'banner_section_title' => esc_html__( 'Explore the best places around the world', 'travel-tour' ),
			'banner_section_description' => esc_html__( 'Start your own Travel and Tour Booking Website for your agency.', 'travel-tour' ),
	    'banner_section_cta_label' => esc_html__( 'Book Now', 'travel-tour' ),
	    'banner_section_cta_link' => esc_html__( '#', 'travel-tour' ),
			'font_size' => esc_attr('14px'),
	    'heading_font_weight' => 700,
	    'travel_tour_quick_info_blocks' => wp_json_encode(array(
	    	array(
		    	'info_name' => esc_html__('700 Destinations', 'travel-tour'),
		    	'info_desc' => esc_html__('Our expert team handpicked all destinations in this site', 'travel-tour'),
		    	'info_thumbnail' => esc_url( get_template_directory_uri() . '/images/quick-info1.webp' ),
		    ),
		    array(
		    	'info_name' => esc_html__('Best Price Guarantee', 'travel-tour'),
		    	'info_desc' => esc_html__('Price match within 48 hours of order confirmation', 'travel-tour'),
		    	'info_thumbnail' => esc_url( get_template_directory_uri() . '/images/quick-info2.webp' ),
		    ),
		    array(
		    	'info_name' => esc_html__('Top Notch Support', 'travel-tour'),
		    	'info_desc' => esc_html__('We are here to help, before, during, and even after your trip.', 'travel-tour'),
		    	'info_thumbnail' => esc_url( get_template_directory_uri() . '/images/quick-info3.webp' ),
		    ),
	    )),
	    'travel_tour_cta_section_title' => esc_html__('Reasons to travel with us', 'travel-tour'),
	    'travel_tour_cta_section_excerpt' => esc_html__('Let your visitors know why they should trust you. A Call To Action button to tell more about you and your services. You can modify this section from Appearance > Customize > Travel Tour Options > CTA Section.', 'travel-tour'),
	    'travel_tour_cta_section_button_label' => esc_html__('Contact us', 'travel-tour'),
	    'travel_tour_cta_section_button_link' => esc_html__('#', 'travel-tour'),
	    'travel_tour_cta_section_image' => esc_url( get_template_directory_uri() . '/images/cta.webp' ),
	    'blog_post_display_option' => false,
	    'travel_tour_testimonial_section_title' => esc_html__(' What our clients have to say about us', 'travel-tour'), 
			'copyright_text' => wp_kses_post( __( 'Travel Tour Copyright | Powered by <a href="https://wordpress.org">WordPress</a> | Theme by <a href="https://thebootstrapthemes.com/">TheBootstrapThemes</a>', 'travel-tour' ) ),
			'footer_color' => '#002c84',
		),

		'widgets' => array(
			'footer-1' => array(
				'my_text' => array( 'custom_html',
					array( 'content'  =>
						'<h2 class="text-white">' . esc_html__( 'Trip Types', 'travel-tour' ) . '</h2>' .
						'<ul class="list-unstyled"><li><a href="#">' . esc_html__( 'Budget travel', 'travel-tour' ) . '</a></li>'	.
						'<li><a href="#">' . esc_html__( 'Cultural', 'travel-tour' ). '</a></li>'.
						'<li><a href="#">' . esc_html__( 'Dog-friendly', 'travel-tour' ) . '</a></li>'.
						'<li><a href="#">' . esc_html__( 'Home stay', 'travel-tour' ). '</a></li></ul>',
					)
				)
			),
			'footer-2' => array(
				'my_text' => array( 'custom_html',
					array( 'content'  =>
						'<h2 class="text-white">' . esc_html__( 'Destinations', 'travel-tour' ) . '</h2>' .
						'<ul class="list-unstyled"><li><a href="#">' . esc_html__( 'London', 'travel-tour' ) . '</a></li>'	.
						'<li><a href="#">' . esc_html__( 'Japan', 'travel-tour' ). '</a></li>'.
						'<li><a href="#">' . esc_html__( 'India', 'travel-tour' ) . '</a></li>'.
						'<li><a href="#">' . esc_html__( 'Nepal', 'travel-tour' ). '</a></li></ul>',
					)
				)
			),
			'footer-3' => array(
				'my_text' => array( 'custom_html',
					array( 'content'  =>
						'<h2 class="text-white">' . esc_html__( 'Activities', 'travel-tour' ) . '</h2>' .
						'<ul class="list-unstyled"><li><a href="#">' . esc_html__( 'Hiking', 'travel-tour' ) . '</a></li>'	.
						'<li><a href="#">' . esc_html__( 'Jungle Safari', 'travel-tour' ). '</a></li>'.
						'<li><a href="#">' . esc_html__( 'Paragliding', 'travel-tour' ) . '</a></li>'.
						'<li><a href="#">' . esc_html__( 'Peak Climbing', 'travel-tour' ). '</a></li></ul>',
					)
				)
			),
			'footer-4' => array(
				'my_text' => array( 'custom_html',
					array( 'content'  =>
						'<h2 class="text-white">' . esc_html__( 'Contact', 'travel-tour' ) . '</h2>' .
						'<ul class="list-unstyled"><li>' . esc_html__( 'Phone: +977-1-47012454', 'travel-tour' ) . '</li>'					.
						'<li>' . esc_html__( 'Email: info@xyz-adventure.com', 'travel-tour' ). '</li>'.
						'<li>' . esc_html__( 'GPO Box : 5612, Thamel ,Kathmandu ', 'travel-tour' ) . '</li>'.
						'<li>' . esc_html__( 'Fax Number: 503-555-1213', 'travel-tour' ). '</li></ul>',
					)
				),
			),
			'testimonials' => array(
				'test1' => array( 'custom_html',
					array( 'content'  =>
						'<p><b>' . esc_html__( 'Great to travel in Nepal thanks to Namaste Nepal Travels & tours', 'travel-tour' ). '</b></p>'
					)
				),
				'test2' => array( 'custom_html',
					array( 'content'  =>
						'<p><b>' . esc_html__( 'Highly recommend Namaste Nepal Travels and Tours.', 'travel-tour' ) . '</b>' . esc_html__('We went for a 6 day trip to Nepal and It was one of the best trips. Sushan dai was very helpful and he organized our stay in comfortable hotels with pick up and drops. Despite a one day extension in our trip he promptly arranged our stay and travel. The best thing about Namaste Nepal Travels is that it is reasonably priced...I highly recommend Namaste Nepal Travels and Tours to everyone.good services', 'travel-tour') . '</p>'
					)
				),
				'test3' => array( 'custom_html',
					array( 'content'  =>
						'<p><b>' . esc_html__( 'Awesome experience', 'travel-tour' ) . '</b>' . esc_html__('We went for a trip from Kathmandu to Pokhara, jomsom, Muktinath and manakamna temple. It was a very nice experience. Sushan dai was very helpful throughout the trip. Stay were in good hotels. I would definitely suggest this piackage to my friends and family. One of the best travel experience I have had. Thank you sushan dai.', 'travel-tour') . '</p>'
					)
				)
			),
		)
	);

	return $starter_content; 
}