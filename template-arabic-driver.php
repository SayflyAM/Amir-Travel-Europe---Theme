<?php
/**
 * Template Name: Arabic Driver Service
 * 
 * @package Amir Travel Europe
 */

get_header();
?>

<div class="container my-5">
    
    <!-- Hero Section -->
    <section class="arabic-driver-hero text-center mb-5">
        <h1 class="display-4 mb-3"><?php echo esc_html__( 'خدمة السائق العربي المحترف', 'amir-travel-europe' ); ?></h1>
        <p class="lead"><?php echo esc_html__( 'ميزتنا التنافسية الكبرى - سائقون عرب محترفون يفهمون ثقافتك ولغتك', 'amir-travel-europe' ); ?></p>
    </section>
    
    <!-- Introduction -->
    <section class="driver-intro mb-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><?php echo esc_html__( 'لماذا السائق العربي؟', 'amir-travel-europe' ); ?></h2>
                <p><?php echo esc_html__( 'عندما تسافر إلى أوروبا، فإن وجود سائق عربي محترف لا يعني فقط التنقل من مكان لآخر، بل يعني:', 'amir-travel-europe' ); ?></p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-success"></i> <strong><?php echo esc_html__( 'التواصل بدون حواجز', 'amir-travel-europe' ); ?></strong> - تحدث بلغتك الأم براحة تامة</li>
                    <li><i class="fas fa-check-circle text-success"></i> <strong><?php echo esc_html__( 'الفهم الثقافي', 'amir-travel-europe' ); ?></strong> - سائق يفهم عاداتك وتقاليدك</li>
                    <li><i class="fas fa-check-circle text-success"></i> <strong><?php echo esc_html__( 'المعرفة المحلية', 'amir-travel-europe' ); ?></strong> - خبرة واسعة بالمطاعم الحلال وأماكن الصلاة</li>
                    <li><i class="fas fa-check-circle text-success"></i> <strong><?php echo esc_html__( 'الأمان والراحة', 'amir-travel-europe' ); ?></strong> - شعور بالأمان مع شخص يشاركك نفس الخلفية</li>
                </ul>
            </div>
            <div class="col-md-6">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/banner.webp' ); ?>" 
                     alt="<?php echo esc_attr__( 'سائق عربي محترف', 'amir-travel-europe' ); ?>" 
                     class="img-fluid rounded shadow">
            </div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="driver-features mb-5">
        <h2 class="text-center mb-5"><?php echo esc_html__( 'مميزات خدمة السائق العربي', 'amir-travel-europe' ); ?></h2>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <h4><?php echo esc_html__( 'تواصل بلا حواجز', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'سائقون يتحدثون العربية بطلاقة، مما يضمن تواصل سلس ومريح طوال رحلتك. لن تشعر بالغربة أو صعوبة في التعبير عن احتياجاتك.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-mosque"></i>
                    </div>
                    <h4><?php echo esc_html__( 'مراعاة الجوانب الدينية', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'معرفة تامة بأماكن الصلاة، المساجد، والمطاعم التي تقدم طعاماً حلالاً في جميع المدن الأوروبية التي نزورها.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4><?php echo esc_html__( 'مرشد سياحي ثقافي', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'ليس مجرد سائق، بل مرشد سياحي يشرح المعالم السياحية والتاريخية بطريقة تناسب الثقافة العربية وبلغة مفهومة.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4><?php echo esc_html__( 'خبرة واسعة', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'سنوات من الخبرة في تقديم خدمات النقل السياحي في أوروبا، مع معرفة عميقة بالطرق والمعالم السياحية والأماكن الخفية.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4><?php echo esc_html__( 'مرونة في المواعيد', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'نتفهم احتياجاتك الخاصة، لذا نوفر مرونة كاملة في مواعيد الانطلاق والتوقف، مع إمكانية تعديل البرنامج حسب رغبتك.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-box h-100">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4><?php echo esc_html__( 'دعم على مدار الساعة', 'amir-travel-europe' ); ?></h4>
                    <p><?php echo esc_html__( 'فريق دعم عربي متاح 24/7 للإجابة على استفساراتك ومساعدتك في أي وقت أثناء رحلتك في أوروبا.', 'amir-travel-europe' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services Included -->
    <section class="services-included bg-light p-5 rounded mb-5">
        <h2 class="text-center mb-4"><?php echo esc_html__( 'ما الذي تشمله الخدمة؟', 'amir-travel-europe' ); ?></h2>
        
        <div class="row">
            <div class="col-md-6">
                <h5><?php echo esc_html__( 'مشمول في الخدمة:', 'amir-travel-europe' ); ?></h5>
                <ul>
                    <li><?php echo esc_html__( 'سائق عربي محترف ومرخص', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'سيارة حديثة ومريحة (حسب عدد المسافرين)', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'الوقود وجميع تكاليف الطريق', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'مواقف السيارات', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'تأمين شامل على السيارة', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'خرائط ودليل سياحي', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'واي فاي مجاني في السيارة', 'amir-travel-europe' ); ?></li>
                </ul>
            </div>
            
            <div class="col-md-6">
                <h5><?php echo esc_html__( 'غير مشمول في الخدمة:', 'amir-travel-europe' ); ?></h5>
                <ul>
                    <li><?php echo esc_html__( 'رسوم دخول المعالم السياحية', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'الوجبات والمشروبات', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'الإقامة في الفنادق', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'تذاكر الطيران', 'amir-travel-europe' ); ?></li>
                    <li><?php echo esc_html__( 'التأمين السياحي الشخصي', 'amir-travel-europe' ); ?></li>
                </ul>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="driver-testimonials mb-5">
        <h2 class="text-center mb-5"><?php echo esc_html__( 'ماذا يقول عملاؤنا؟', 'amir-travel-europe' ); ?></h2>
        
        <div class="row">
            <?php
            $reviews = new WP_Query( array(
                'post_type'      => 'review',
                'posts_per_page' => 6
            ) );
            
            if ( $reviews->have_posts() ) :
                while ( $reviews->have_posts() ) : $reviews->the_post();
                    $rating = get_post_meta( get_the_ID(), '_review_rating', true );
                    ?>
                    
                    <div class="col-md-4 mb-4">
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
    </section>
    
    <!-- CTA Section -->
    <section class="driver-cta text-center bg-primary text-white p-5 rounded">
        <h2><?php echo esc_html__( 'جاهز للحجز؟', 'amir-travel-europe' ); ?></h2>
        <p class="lead mb-4"><?php echo esc_html__( 'تواصل معنا الآن واحجز سائقك العربي المحترف', 'amir-travel-europe' ); ?></p>
        
        <?php 
        $whatsapp_number = get_theme_mod( 'amir_whatsapp_number', '+971565598682' );
        $whatsapp_message = urlencode( __( 'مرحباً، أرغب في الاستفسار عن خدمة السائق العربي', 'amir-travel-europe' ) );
        ?>
        
        <a href="https://wa.me/<?php echo str_replace( array( '+', ' ' ), '', esc_attr( $whatsapp_number ) ); ?>?text=<?php echo $whatsapp_message; ?>" 
           class="btn btn-amir-whatsapp btn-lg mx-2" target="_blank">
            <i class="fab fa-whatsapp"></i> <?php echo esc_html__( 'تواصل عبر الواتساب', 'amir-travel-europe' ); ?>
        </a>
        
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-light btn-lg mx-2">
            <?php echo esc_html__( 'أرسل استفسار', 'amir-travel-europe' ); ?>
        </a>
    </section>
    
</div>

<?php get_footer(); ?>
