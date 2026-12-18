<?php
/**
 * The Sidebar containing the featured widget areas.
 *
 * @package peterhebert
 */

if ( ! is_active_sidebar( 'sidebar-featured' ) ) {
	return;
}
?>
<aside id="featured" class="widget-area" aria-label="<?php echo esc_attr__( 'Featured', 'simple-grey' ); ?>">
	<div class="sidebar-inner"><?php dynamic_sidebar( 'sidebar-featured' ); ?></div>
</aside><!-- #featured -->
