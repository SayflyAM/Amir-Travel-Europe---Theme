<?php
/**
 * Single Tour Template
 * 
 * @package Amir Travel Europe
 */

get_header();
?>

<div class="container my-5">
    <?php
    while ( have_posts() ) : the_post();
        
        $price = get_post_meta( get_the_ID(), '_tour_price', true );
        $currency = get_post_meta( get_the_ID(), '_tour_currency', true );
        $duration = get_post_meta( get_the_ID(), '_tour_duration', true );
        $max_people = get_post_meta( get_the_ID(), '_tour_max_people', true );
        $countries = get_the_terms( get_the_ID(), 'country' );
        $tour_types = get_the_terms( get_the_ID(), 'tour-type' );
        $whatsapp_number = get_theme_mod( 'amir_whatsapp_number', '+971565598682' );
        $whatsapp_message = urlencode( sprintf( __( 'مرحباً، أرغب في الاستفسار عن رحلة: %s', 'amir-travel-europe' ), get_the_title() ) );
        ?>
        
        <div class="row">
            <div class="col-lg-8">
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'tour-detail' ); ?>>
                    
                    <h1 class="tour-title entry-title"><?php the_title(); ?></h1>
                    
                    <div class="tour-meta-info mb-4">
                        <?php if ( $countries && ! is_wp_error( $countries ) ) : ?>
                            <span class="tour-country">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo esc_html( $countries[0]->name ); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ( $duration ) : ?>
                            <span class="tour-duration">
                                <i class="fas fa-clock"></i> 
                                <?php echo esc_html( $duration ); ?> <?php echo esc_html__( 'أيام', 'amir-travel-europe' ); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ( $tour_types && ! is_wp_error( $tour_types ) ) : ?>
                            <span class="tour-type">
                                <i class="fas fa-tag"></i> 
                                <?php echo esc_html( $tour_types[0]->name ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="tour-featured-image mb-4">
                            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded' ) ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="tour-content">
                        <?php the_content(); ?>
                    </div>
                    
                </article>
            </div>
            
            <div class="col-lg-4">
                <div class="tour-sidebar">
                    
                    <!-- Price Box -->
                    <div class="tour-price-box bg-light p-4 rounded mb-4">
                        <?php if ( $price ) : ?>
                            <div class="tour-price-large text-center mb-3">
                                <span class="price"><?php echo esc_html( $price ); ?></span>
                                <span class="currency"><?php echo esc_html( $currency ); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ( $max_people ) : ?>
                            <p class="mb-2">
                                <i class="fas fa-users"></i> 
                                <?php echo esc_html__( 'العدد الأقصى:', 'amir-travel-europe' ); ?> 
                                <?php echo esc_html( $max_people ); ?>
                            </p>
                        <?php endif; ?>
                        
                        <a href="https://wa.me/<?php echo str_replace( array( '+', ' ' ), '', esc_attr( $whatsapp_number ) ); ?>?text=<?php echo $whatsapp_message; ?>" 
                           class="btn btn-amir-whatsapp btn-block btn-lg mt-3" target="_blank">
                            <i class="fab fa-whatsapp"></i> <?php echo esc_html__( 'احجز الآن', 'amir-travel-europe' ); ?>
                        </a>
                        
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" 
                           class="btn btn-outline-primary btn-block mt-2">
                            <?php echo esc_html__( 'استفسار', 'amir-travel-europe' ); ?>
                        </a>
                    </div>
                    
                    <!-- Features Box -->
                    <div class="tour-features bg-white border rounded p-4">
                        <h5 class="mb-3"><?php echo esc_html__( 'مميزات الجولة', 'amir-travel-europe' ); ?></h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success"></i> <?php echo esc_html__( 'سائق عربي محترف', 'amir-travel-europe' ); ?></li>
                            <li><i class="fas fa-check text-success"></i> <?php echo esc_html__( 'مرشد سياحي متخصص', 'amir-travel-europe' ); ?></li>
                            <li><i class="fas fa-check text-success"></i> <?php echo esc_html__( 'دعم على مدار الساعة', 'amir-travel-europe' ); ?></li>
                            <li><i class="fas fa-check text-success"></i> <?php echo esc_html__( 'مرونة في الجدول', 'amir-travel-europe' ); ?></li>
                        </ul>
                    </div>
                    
                </div>
            </div>
        </div>
        
    <?php
    endwhile;
    ?>
</div>

<?php get_footer(); ?>
