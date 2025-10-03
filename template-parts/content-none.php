<?php
/**
 * The template part for displaying a message that posts cannot be found.
 *
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package Travel Tour
 */

?>

<div class="w-p100 g-col-12">
	<h1 class="text-center mb-32">
		<?php esc_html_e( 'Nothing Found.', 'travel-tour' ); ?>
  </h1>

	<div class="d-flex flex-column justify-content-start align-items-start mb-64">
    <?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

      <p><?php printf( wp_kses( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'travel-tour' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>

    <?php elseif ( is_search() ) : ?>

      <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'travel-tour' ); ?></p>
    	<?php get_search_form(); ?>

    <?php else : ?>

      <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'travel-tour' ); ?></p>
    	<?php get_search_form(); ?>

    <?php endif; ?>
  </div>
</div>