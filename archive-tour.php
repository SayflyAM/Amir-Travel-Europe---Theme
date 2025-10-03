<?php
/**
 * Archive Tour Template
 * 
 * @package Amir Travel Europe
 */

get_header();
?>

<div class="container my-5">
    <header class="page-header mb-5 text-center">
        <h1><?php echo esc_html__( 'جميع الجولات السياحية', 'amir-travel-europe' ); ?></h1>
        <p><?php echo esc_html__( 'اكتشف أفضل الجولات الأوروبية مع سائق عربي محترف', 'amir-travel-europe' ); ?></p>
    </header>
    
    <!-- Filter Section -->
    <div class="tour-filters mb-5">
        <div class="row">
            <div class="col-md-4">
                <?php
                $countries = get_terms( array(
                    'taxonomy' => 'country',
                    'hide_empty' => true,
                ) );
                
                if ( ! empty( $countries ) && ! is_wp_error( $countries ) ) : ?>
                    <select id="filter-country" class="form-control">
                        <option value=""><?php echo esc_html__( 'جميع الدول', 'amir-travel-europe' ); ?></option>
                        <?php foreach ( $countries as $country ) : ?>
                            <option value="<?php echo esc_attr( $country->slug ); ?>">
                                <?php echo esc_html( $country->name ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <?php
                $tour_types = get_terms( array(
                    'taxonomy' => 'tour-type',
                    'hide_empty' => true,
                ) );
                
                if ( ! empty( $tour_types ) && ! is_wp_error( $tour_types ) ) : ?>
                    <select id="filter-type" class="form-control">
                        <option value=""><?php echo esc_html__( 'جميع الأنواع', 'amir-travel-europe' ); ?></option>
                        <?php foreach ( $tour_types as $type ) : ?>
                            <option value="<?php echo esc_attr( $type->slug ); ?>">
                                <?php echo esc_html( $type->name ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <select id="filter-duration" class="form-control">
                    <option value=""><?php echo esc_html__( 'جميع المدد', 'amir-travel-europe' ); ?></option>
                    <option value="3"><?php echo esc_html__( '3 أيام', 'amir-travel-europe' ); ?></option>
                    <option value="5"><?php echo esc_html__( '5 أيام', 'amir-travel-europe' ); ?></option>
                    <option value="7"><?php echo esc_html__( '7 أيام', 'amir-travel-europe' ); ?></option>
                    <option value="14"><?php echo esc_html__( '14 يوم', 'amir-travel-europe' ); ?></option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="row">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                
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
            
            // Pagination
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '&laquo; السابق', 'amir-travel-europe' ),
                'next_text' => __( 'التالي &raquo;', 'amir-travel-europe' ),
            ) );
            
        else :
            ?>
            <div class="col-12">
                <p class="text-center"><?php echo esc_html__( 'لا توجد جولات متاحة حالياً', 'amir-travel-europe' ); ?></p>
            </div>
            <?php
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>
