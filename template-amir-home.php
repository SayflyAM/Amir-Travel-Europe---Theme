<?php
/**
 * Template Name: Amir Home Page
 * 
 * @package Amir Travel Europe
 */

get_header(); 
?>

<!-- Hero Section -->
<section class="amir-hero">
    <div class="container">
        <h1><?php echo esc_html__( 'أمير للسفر والسياحة - جولات أوروبية مع سائق عربي', 'amir-travel-europe' ); ?></h1>
        <p><?php echo esc_html__( 'اكتشف أوروبا بثقة وراحة مع سائقين عرب محترفين', 'amir-travel-europe' ); ?></p>
        <div class="cta-buttons">
            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="btn btn-amir-primary btn-lg">
                <?php echo esc_html__( 'استكشف الجولات', 'amir-travel-europe' ); ?>
            </a>
            <?php 
            $whatsapp_number = get_theme_mod( 'amir_whatsapp_number', '+971565598682' );
            $whatsapp_message = urlencode( __( 'مرحباً، أرغب في الاستفسار عن خدماتكم', 'amir-travel-europe' ) );
            ?>
            <a href="https://wa.me/<?php echo str_replace( array( '+', ' ' ), '', esc_attr( $whatsapp_number ) ); ?>?text=<?php echo $whatsapp_message; ?>" 
               class="btn btn-amir-whatsapp btn-lg" target="_blank">
                <i class="fab fa-whatsapp"></i> <?php echo esc_html__( 'تواصل عبر الواتساب', 'amir-travel-europe' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- Featured Tours Section -->
<section class="featured-tours-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html__( 'الجولات المميزة', 'amir-travel-europe' ); ?></h2>
        
        <div class="row">
            <?php
            $featured_tours = new WP_Query( array(
                'post_type'      => 'tour',
                'posts_per_page' => 6,
                'meta_query'     => array(
                    array(
                        'key'     => '_tour_is_featured',
                        'value'   => '1',
                        'compare' => '='
                    )
                )
            ) );
            
            if ( $featured_tours->have_posts() ) :
                while ( $featured_tours->have_posts() ) : $featured_tours->the_post();
                    $price = get_post_meta( get_the_ID(), '_tour_price', true );
                    $currency = get_post_meta( get_the_ID(), '_tour_currency', true );
                    $duration = get_post_meta( get_the_ID(), '_tour_duration', true );
                    $countries = get_the_terms( get_the_ID(), 'country' );
                    ?>
                    
                    <div class="col-md-4">
                        <div class="tour-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium_large', array( 'class' => 'tour-card-img' ) ); ?>
                                </a>
                            <?php else : ?>
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/no-image.png' ); ?>" alt="<?php the_title(); ?>" class="tour-card-img">
                            <?php endif; ?>
                            
                            <div class="tour-card-body">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                
                                <div class="tour-meta">
                                    <?php if ( $countries && ! is_wp_error( $countries ) ) : ?>
                                        <span class="tour-country">
                                            <i class="fas fa-map-marker-alt"></i> <?php echo esc_html( $countries[0]->name ); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ( $duration ) : ?>
                                        <span class="tour-duration">
                                            <i class="fas fa-clock"></i> <?php echo esc_html( $duration ); ?> <?php echo esc_html__( 'أيام', 'amir-travel-europe' ); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="tour-excerpt">
                                    <?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
                                </div>
                                
                                <?php if ( $price ) : ?>
                                    <div class="tour-price">
                                        <?php echo esc_html( $price ); ?> <?php echo esc_html( $currency ); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <a href="<?php the_permalink(); ?>" class="btn btn-amir-primary btn-sm mt-3">
                                    <?php echo esc_html__( 'التفاصيل', 'amir-travel-europe' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                <?php
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p class="text-center"><?php echo esc_html__( 'لا توجد جولات مميزة حالياً', 'amir-travel-europe' ); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="btn btn-amir-primary btn-lg">
                <?php echo esc_html__( 'عرض جميع الجولات', 'amir-travel-europe' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- Arabic Driver Service Section -->
<section class="arabic-driver-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html__( 'خدمة السائق العربي المحترف', 'amir-travel-europe' ); ?></h2>
        <p class="text-center mb-5"><?php echo esc_html__( 'ميزتنا التنافسية الكبرى - سائقون عرب محترفون يفهمون ثقافتك ولغتك', 'amir-travel-europe' ); ?></p>
        
        <div class="driver-features">
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-language"></i>
                </div>
                <h4><?php echo esc_html__( 'تواصل بلا حواجز', 'amir-travel-europe' ); ?></h4>
                <p><?php echo esc_html__( 'سائقون يتحدثون العربية بطلاقة لضمان تواصل سلس ومريح', 'amir-travel-europe' ); ?></p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <h4><?php echo esc_html__( 'مراعاة الجوانب الدينية', 'amir-travel-europe' ); ?></h4>
                <p><?php echo esc_html__( 'معرفة بأماكن الصلاة والمطاعم الحلال في جميع المدن الأوروبية', 'amir-travel-europe' ); ?></p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h4><?php echo esc_html__( 'مرشد سياحي ثقافي', 'amir-travel-europe' ); ?></h4>
                <p><?php echo esc_html__( 'ليس مجرد سائق، بل مرشد يشرح المعالم بطريقة تناسب الثقافة العربية', 'amir-travel-europe' ); ?></p>
            </div>
            
            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h4><?php echo esc_html__( 'خبرة واسعة', 'amir-travel-europe' ); ?></h4>
                <p><?php echo esc_html__( 'سنوات من الخبرة في تقديم خدمات النقل السياحي في أوروبا', 'amir-travel-europe' ); ?></p>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo esc_url( home_url( '/arabic-driver' ) ); ?>" class="btn btn-amir-primary btn-lg">
                <?php echo esc_html__( 'المزيد عن خدمة السائق العربي', 'amir-travel-europe' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="featured-tours-section">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html__( 'آراء عملائنا', 'amir-travel-europe' ); ?></h2>
        
        <div class="row">
            <?php
            $reviews = new WP_Query( array(
                'post_type'      => 'review',
                'posts_per_page' => 3
            ) );
            
            if ( $reviews->have_posts() ) :
                while ( $reviews->have_posts() ) : $reviews->the_post();
                    $rating = get_post_meta( get_the_ID(), '_review_rating', true );
                    ?>
                    
                    <div class="col-md-4">
                        <div class="review-card">
                            <?php if ( $rating ) : ?>
                                <div class="review-stars">
                                    <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                        <?php if ( $i <= $rating ) : ?>
                                            <i class="fas fa-star"></i>
                                        <?php else : ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="review-content">
                                <?php the_content(); ?>
                            </div>
                            
                            <div class="review-author">
                                <?php the_title(); ?>
                            </div>
                        </div>
                    </div>
                    
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
