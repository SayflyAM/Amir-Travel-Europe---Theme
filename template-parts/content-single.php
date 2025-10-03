<?php
/**
 * Template part for displaying single posts.
 *
 * @package Travel Tour
 */

?>

<h1 class="mb-32"><?php the_title(); ?></h1>

<div class="flex flex-column">

  <div class="d-flex flex-row flex-wrap mb-24 lh-sm">
    <?php $archive_year  = get_the_time('Y'); $archive_month = get_the_time('m'); $archive_day = get_the_time('d'); ?>
    <span class="me-16">
      <i class="fa fa-clock-o text-primary"></i>
      <a href="<?php echo esc_url( get_day_link( $archive_year, $archive_month, $archive_day ) ); ?>" class="text-dark text-opacity-50"><?php echo get_the_date(); ?></a>
    </span>
  
    <span class="me-16">
      <a class="text-dark text-opacity-50" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
        <?php $avatar = get_avatar( get_the_author_meta( 'ID' ), $size = 60 ); ?>
        <?php if( $avatar ) : ?>
          <i class="fa fa-user text-primary"></i>
        <?php endif; ?>
        <?php echo esc_html( get_the_author() ); ?>
      </a>
    </span>
  
    <span class="me-16 text-dark text-opacity-50">
      <i class="fa fa-comments-o text-primary"></i>
      <?php comments_popup_link( __( 'zero comment', 'travel-tour' ), __( 'one comment', 'travel-tour' ), __( '% comments', 'travel-tour' ) ); ?>
    </span>
  
    <?php $categories = get_the_category();
    if( ! empty( $categories ) ) :
      foreach ( $categories as $cat ) { ?>
        <span class="me-16">
          <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="text-dark text-opacity-50">
            <?php echo esc_html( $cat->name ); ?>
          </a>
        </span>
      <?php }
    endif; ?>
  
    <?php $tags = get_the_tags();
    if( ! empty( $tags ) ) :
      foreach ( $tags as $tag ) { ?>
        <span class="me-16">
          <a href="<?php echo esc_url( get_category_link( $tag->term_id ) ); ?>" class="text-dark text-opacity-50">
            <?php echo esc_html( $tag->name ); ?>
          </a>
        </span>
      <?php }
    endif; ?>
  </div>

 


  <div class="post-content">
    
    <?php if ( has_post_thumbnail() ) : ?>
    <figure class="mb-32">
      <?php the_post_thumbnail( 'full', array('class' => 'w-p100 h-auto object-fit-cover object-position-center') ); ?>
    </figure>      
    <?php endif; ?>    
    
    <article>
      <?php the_content(); ?>
      
      <?php
        wp_link_pages( array(
          'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'travel-tour' ),
          'after'  => '</div>',
        ) );
      ?>
    </article>

  </div>

    
  <div class="d-flex flex-row justify-content-start align-items-start px-24 py-24 my-32 border border-light-subtle">
    <?php $avatar = get_avatar( get_the_author_meta( 'ID' ), $size = 64 ); ?>
    <?php if( $avatar ) : ?>
      <div class="w-64 h-64 rounded-circle overflow-hidden"> 
        <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo $avatar; ?></a>
      </div>
    <?php endif; ?>
    <div class="d-flex flex-1 flex-column px-32 justify-content-start align-items-start">
    <h4 class="mb-16"><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a></h4>
    <p class="mb-0 text-dark text-opacity-50"><?php echo esc_html( get_the_author_meta('description') ); ?></p>
    </div>
  </div>
    
</div>