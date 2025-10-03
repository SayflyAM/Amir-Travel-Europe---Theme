<?php 
/**  
 * The template used for displaying page content in page.php  
 *  
 * @package Travel Tour
 */

?>

<h1><?php the_title(); ?></h1>

<div class="flex flex-column">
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

	<?php if ( get_edit_post_link() ) : ?>
		<div class="mt-32">
			<?php edit_post_link( __( 'Edit', 'travel-tour' ), '<span class="edit-link">', '</span>' ); ?>
		</div><!-- .entry-meta -->
	<?php endif; ?>

</div>