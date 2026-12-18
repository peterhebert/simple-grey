<?php
/**
 * Search form template.
 *
 * @package Simple Grey
 */

$simple_grey_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-label" for="<?php echo esc_attr( $simple_grey_search_id ); ?>">
		<?php echo esc_html__( 'Search for', 'simple-grey' ); ?>
		<span class="required"><?php echo esc_html__( '(required)', 'simple-grey' ); ?></span>
	</label>
	<div class="search-input-wrap">
		<input type="search" id="<?php echo esc_attr( $simple_grey_search_id ); ?>" class="form-control" placeholder="<?php echo esc_attr__( 'Enter keyword(s)', 'simple-grey' ); ?>" value="<?php echo get_search_query(); ?>" name="s" required>
		<input type="submit" class="search-submit" value="<?php echo esc_attr__( 'Search', 'simple-grey' ); ?>">
	</div>
</form>
