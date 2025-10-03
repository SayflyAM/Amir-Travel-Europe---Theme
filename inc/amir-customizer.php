<?php
/**
 * Theme Customizer for Amir Travel Europe
 *
 * @package Amir Travel Europe
 */

function amir_customize_register( $wp_customize ) {
    
    // Contact Settings Section
    $wp_customize->add_section( 'amir_contact_settings', array(
        'title'    => __( 'إعدادات التواصل', 'amir-travel-europe' ),
        'priority' => 30,
    ) );
    
    // WhatsApp Number
    $wp_customize->add_setting( 'amir_whatsapp_number', array(
        'default'           => '+971565598682',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    
    $wp_customize->add_control( 'amir_whatsapp_number', array(
        'label'       => __( 'رقم الواتساب', 'amir-travel-europe' ),
        'description' => __( 'أدخل رقم الواتساب مع رمز الدولة (مثال: +971565598682)', 'amir-travel-europe' ),
        'section'     => 'amir_contact_settings',
        'type'        => 'text',
    ) );
    
    // Phone Number
    $wp_customize->add_setting( 'amir_phone_number', array(
        'default'           => '+971565598682',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'amir_phone_number', array(
        'label'       => __( 'رقم الهاتف', 'amir-travel-europe' ),
        'section'     => 'amir_contact_settings',
        'type'        => 'text',
    ) );
    
    // Email
    $wp_customize->add_setting( 'amir_email', array(
        'default'           => 'info@amirtraveleurope.com',
        'sanitize_callback' => 'sanitize_email',
    ) );
    
    $wp_customize->add_control( 'amir_email', array(
        'label'       => __( 'البريد الإلكتروني', 'amir-travel-europe' ),
        'section'     => 'amir_contact_settings',
        'type'        => 'email',
    ) );
    
    // Social Media Section
    $wp_customize->add_section( 'amir_social_media', array(
        'title'    => __( 'وسائل التواصل الاجتماعي', 'amir-travel-europe' ),
        'priority' => 31,
    ) );
    
    // Facebook
    $wp_customize->add_setting( 'amir_facebook', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'amir_facebook', array(
        'label'   => __( 'Facebook', 'amir-travel-europe' ),
        'section' => 'amir_social_media',
        'type'    => 'url',
    ) );
    
    // Instagram
    $wp_customize->add_setting( 'amir_instagram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'amir_instagram', array(
        'label'   => __( 'Instagram', 'amir-travel-europe' ),
        'section' => 'amir_social_media',
        'type'    => 'url',
    ) );
    
    // TikTok
    $wp_customize->add_setting( 'amir_tiktok', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'amir_tiktok', array(
        'label'   => __( 'TikTok', 'amir-travel-europe' ),
        'section' => 'amir_social_media',
        'type'    => 'url',
    ) );
    
    // Brand Colors Section
    $wp_customize->add_section( 'amir_brand_colors', array(
        'title'    => __( 'ألوان العلامة التجارية', 'amir-travel-europe' ),
        'priority' => 32,
    ) );
    
    // Primary Color (Blue)
    $wp_customize->add_setting( 'amir_primary_color', array(
        'default'           => '#1E88E5',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'amir_primary_color', array(
        'label'   => __( 'اللون الأساسي (الأزرق - الثقة)', 'amir-travel-europe' ),
        'section' => 'amir_brand_colors',
    ) ) );
    
    // Secondary Color (Gold)
    $wp_customize->add_setting( 'amir_secondary_color', array(
        'default'           => '#FFC107',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'amir_secondary_color', array(
        'label'   => __( 'اللون الثانوي (الذهبي - الفخامة)', 'amir-travel-europe' ),
        'section' => 'amir_brand_colors',
    ) ) );
    
    // WhatsApp Color (Green)
    $wp_customize->add_setting( 'amir_whatsapp_color', array(
        'default'           => '#25D366',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'amir_whatsapp_color', array(
        'label'   => __( 'لون الواتساب (الأخضر)', 'amir-travel-europe' ),
        'section' => 'amir_brand_colors',
    ) ) );
}
add_action( 'customize_register', 'amir_customize_register' );

// Add Custom CSS based on customizer settings
function amir_customizer_css() {
    $primary_color = get_theme_mod( 'amir_primary_color', '#1E88E5' );
    $secondary_color = get_theme_mod( 'amir_secondary_color', '#FFC107' );
    $whatsapp_color = get_theme_mod( 'amir_whatsapp_color', '#25D366' );
    ?>
    <style type="text/css">
        :root {
            --amir-primary: <?php echo esc_attr( $primary_color ); ?>;
            --amir-secondary: <?php echo esc_attr( $secondary_color ); ?>;
            --amir-whatsapp: <?php echo esc_attr( $whatsapp_color ); ?>;
        }
        
        .btn-primary, 
        .primary-bg {
            background-color: var(--amir-primary) !important;
            border-color: var(--amir-primary) !important;
        }
        
        .btn-secondary,
        .secondary-bg {
            background-color: var(--amir-secondary) !important;
            border-color: var(--amir-secondary) !important;
        }
        
        .floating-whatsapp {
            background-color: var(--amir-whatsapp) !important;
        }
        
        a:hover,
        .text-primary {
            color: var(--amir-primary) !important;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'amir_customizer_css' );
