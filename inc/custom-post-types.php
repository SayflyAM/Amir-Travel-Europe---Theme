<?php
/**
 * Custom Post Types for Amir Travel Europe
 * Tours and Reviews post types
 *
 * @package Amir Travel Europe
 */

// Register Tour Post Type
function amir_register_tour_post_type() {
    $labels = array(
        'name'               => __( 'الجولات السياحية', 'amir-travel-europe' ),
        'singular_name'      => __( 'جولة', 'amir-travel-europe' ),
        'add_new'            => __( 'إضافة جولة جديدة', 'amir-travel-europe' ),
        'add_new_item'       => __( 'إضافة جولة سياحية', 'amir-travel-europe' ),
        'edit_item'          => __( 'تعديل الجولة', 'amir-travel-europe' ),
        'new_item'           => __( 'جولة جديدة', 'amir-travel-europe' ),
        'view_item'          => __( 'عرض الجولة', 'amir-travel-europe' ),
        'all_items'          => __( 'جميع الجولات', 'amir-travel-europe' ),
        'search_items'       => __( 'بحث في الجولات', 'amir-travel-europe' ),
        'not_found'          => __( 'لم يتم العثور على جولات', 'amir-travel-europe' ),
        'menu_name'          => __( 'الجولات', 'amir-travel-europe' ),
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_rest'       => true,
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'rewrite'            => array( 'slug' => 'tours' ),
        'menu_icon'          => 'dashicons-palmtree',
        'menu_position'      => 5,
        'capability_type'    => 'post',
    );
    
    register_post_type( 'tour', $args );
}
add_action( 'init', 'amir_register_tour_post_type' );

// Register Review Post Type
function amir_register_review_post_type() {
    $labels = array(
        'name'               => __( 'التقييمات', 'amir-travel-europe' ),
        'singular_name'      => __( 'تقييم', 'amir-travel-europe' ),
        'add_new'            => __( 'إضافة تقييم', 'amir-travel-europe' ),
        'add_new_item'       => __( 'إضافة تقييم جديد', 'amir-travel-europe' ),
        'edit_item'          => __( 'تعديل التقييم', 'amir-travel-europe' ),
        'all_items'          => __( 'جميع التقييمات', 'amir-travel-europe' ),
        'menu_name'          => __( 'التقييمات', 'amir-travel-europe' ),
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_rest'       => true,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'            => array( 'slug' => 'reviews' ),
        'menu_icon'          => 'dashicons-star-filled',
        'menu_position'      => 6,
    );
    
    register_post_type( 'review', $args );
}
add_action( 'init', 'amir_register_review_post_type' );

// Register Taxonomies
function amir_register_taxonomies() {
    // Country Taxonomy
    register_taxonomy( 'country', 'tour', array(
        'labels' => array(
            'name'          => __( 'الدول', 'amir-travel-europe' ),
            'singular_name' => __( 'دولة', 'amir-travel-europe' ),
        ),
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'country' ),
    ) );
    
    // Tour Type Taxonomy
    register_taxonomy( 'tour-type', 'tour', array(
        'labels' => array(
            'name'          => __( 'أنواع الجولات', 'amir-travel-europe' ),
            'singular_name' => __( 'نوع', 'amir-travel-europe' ),
        ),
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'tour-type' ),
    ) );
    
    // Duration Taxonomy
    register_taxonomy( 'duration', 'tour', array(
        'labels' => array(
            'name'          => __( 'المدة', 'amir-travel-europe' ),
            'singular_name' => __( 'مدة', 'amir-travel-europe' ),
        ),
        'hierarchical'      => false,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'duration' ),
    ) );
}
add_action( 'init', 'amir_register_taxonomies' );

// Add Meta Boxes for Tours
function amir_tour_meta_boxes() {
    add_meta_box(
        'tour_details',
        __( 'تفاصيل الجولة', 'amir-travel-europe' ),
        'amir_tour_details_callback',
        'tour',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'amir_tour_meta_boxes' );

function amir_tour_details_callback( $post ) {
    wp_nonce_field( 'amir_tour_details', 'amir_tour_details_nonce' );
    
    $price = get_post_meta( $post->ID, '_tour_price', true );
    $currency = get_post_meta( $post->ID, '_tour_currency', true );
    $duration = get_post_meta( $post->ID, '_tour_duration', true );
    $max_people = get_post_meta( $post->ID, '_tour_max_people', true );
    $is_featured = get_post_meta( $post->ID, '_tour_is_featured', true );
    ?>
    
    <p>
        <label><strong><?php _e( 'السعر:', 'amir-travel-europe' ); ?></strong></label>
        <input type="number" name="tour_price" value="<?php echo esc_attr( $price ); ?>" step="0.01" style="width: 200px;" />
        
        <label style="margin-right: 20px;"><strong><?php _e( 'العملة:', 'amir-travel-europe' ); ?></strong></label>
        <select name="tour_currency">
            <option value="EUR" <?php selected( $currency, 'EUR' ); ?>>EUR (€)</option>
            <option value="USD" <?php selected( $currency, 'USD' ); ?>>USD ($)</option>
            <option value="GBP" <?php selected( $currency, 'GBP' ); ?>>GBP (£)</option>
        </select>
    </p>
    
    <p>
        <label><strong><?php _e( 'المدة (بالأيام):', 'amir-travel-europe' ); ?></strong></label>
        <input type="number" name="tour_duration" value="<?php echo esc_attr( $duration ); ?>" style="width: 100px;" />
        
        <label style="margin-right: 20px;"><strong><?php _e( 'العدد الأقصى للمشاركين:', 'amir-travel-europe' ); ?></strong></label>
        <input type="number" name="tour_max_people" value="<?php echo esc_attr( $max_people ); ?>" style="width: 100px;" />
    </p>
    
    <p>
        <label>
            <input type="checkbox" name="tour_is_featured" value="1" <?php checked( $is_featured, 1 ); ?> />
            <strong><?php _e( 'جولة مميزة (تظهر في الصفحة الرئيسية)', 'amir-travel-europe' ); ?></strong>
        </label>
    </p>
    
    <?php
}

function amir_save_tour_meta( $post_id ) {
    if ( ! isset( $_POST['amir_tour_details_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['amir_tour_details_nonce'], 'amir_tour_details' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    
    if ( isset( $_POST['tour_price'] ) ) {
        update_post_meta( $post_id, '_tour_price', sanitize_text_field( $_POST['tour_price'] ) );
    }
    if ( isset( $_POST['tour_currency'] ) ) {
        update_post_meta( $post_id, '_tour_currency', sanitize_text_field( $_POST['tour_currency'] ) );
    }
    if ( isset( $_POST['tour_duration'] ) ) {
        update_post_meta( $post_id, '_tour_duration', sanitize_text_field( $_POST['tour_duration'] ) );
    }
    if ( isset( $_POST['tour_max_people'] ) ) {
        update_post_meta( $post_id, '_tour_max_people', sanitize_text_field( $_POST['tour_max_people'] ) );
    }
    
    $is_featured = isset( $_POST['tour_is_featured'] ) ? 1 : 0;
    update_post_meta( $post_id, '_tour_is_featured', $is_featured );
}
add_action( 'save_post_tour', 'amir_save_tour_meta' );
