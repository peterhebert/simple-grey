<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Simple Grey
 */

if ( ! is_active_sidebar( 'sidebar-secondary' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php echo esc_attr__( 'Secondary', 'simple-grey' ); ?>">
	<div class="sidebar-inner"><?php dynamic_sidebar( 'sidebar-secondary' ); ?></div>
</aside><!-- #secondary -->
