<?php
/**
 * Custom functions that act independently of the theme templates.
 *
 * @package Simple Grey
 */

/**
 * Get our wp_nav_menu() fallback, wp_page_menu(), to show a home link.
 *
 * @param array $args Configuration arguments.
 *
 * @return array
 */
function simple_grey_page_menu_args( $args ) {
	$args['show_home'] = true;

	return $args;
}
add_filter( 'wp_page_menu_args', 'simple_grey_page_menu_args' );

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 *
 * @return array
 */
function simple_grey_body_classes( $classes ) {
	// Adds a class of group-blog to blogs with more than 1 published author.
	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	// add classes for each active sidebar.
	if ( is_array( $GLOBALS['wp_registered_sidebars'] ) && count( $GLOBALS['wp_registered_sidebars'] ) > 0 ) {
		foreach ( $GLOBALS['wp_registered_sidebars'] as $sidebar ) {
			if ( is_active_sidebar( $sidebar['id'] ) ) {
				$classes[] = sanitize_html_class( 'has-' . $sidebar['id'] );
			}
		}
	}

	return $classes;
}
add_filter( 'body_class', 'simple_grey_body_classes' );

/**
 * Improve get_the_excerpt function.
 *
 * @param string $text The text for which wwe're creating an excerpt.
 * @return string The custom excerpt.
 */
function simple_grey_trim_excerpt( $text ) {
	if ( '' === $text ) {
		$text = get_the_content( '' );

		$text = strip_shortcodes( $text );

		/* This filter is documented in wp-includes/post-template.php */
		$text = apply_filters( 'the_content', $text );
		$text = str_replace( ']]>', ']]&gt;', $text );

		$text         = preg_replace( '@<script[^>]*?>.*?</script>@si', '', $text );
		$text         = wp_strip_all_tags( $text );
		$remove_chars = array( "\n", "\r", "\t" );
		$text         = str_replace( $remove_chars, ' ', $text );

		/* reset length default to 30 words */
		$excerpt_length = apply_filters( 'excerpt_length', 30 );

		/*
		* Filter the string in the "more" link displayed after a trimmed excerpt.
		*
		* @since 2.9.0
		*
		* @param string $more_string The string shown within the more link.
		*/
		$excerpt_more = apply_filters( 'excerpt_more', '' );

		/* new length trimming code to replace wp_trim_words */
		$words = explode( ' ', $text, $excerpt_length + 1 );
		if ( count( $words ) > $excerpt_length ) {
			array_pop( $words );
			$text = implode( ' ', $words );
		}
		$text = rtrim( $text, " \t\n\r.," );
		/* now add more text */
		$text .= $excerpt_more;
	}
	return $text;
}
add_filter( 'get_the_excerpt', 'simple_grey_trim_excerpt' );

/**
 * Custom read more link for the Excerpt.
 *
 * @param string $more The string shown within the more link.
 * @return string the custom read more link HTML.
 */
function simple_grey_excerpt_more( string $more ) {

	$more = sprintf(
		'&hellip; <a class="read-more" href="%1$s">%2$s<span class="screen-reader-text">: %3$s</span></a>',
		esc_url( get_permalink( get_the_ID() ) ),
		esc_html__( 'Read More', 'simple-grey' ),
		esc_html( get_the_title() )
	);

	return $more;
}
add_filter( 'excerpt_more', 'simple_grey_excerpt_more' );

/**
 * Return array of basic allowed HTML for wp_kses().
 *
 * @return array Allowed tags and attributes.
 */
function simple_grey_basic_allowed_html() {

	$allowed_tags = array(
		'a'          => array(
			'class' => array(),
			'href'  => array(),
			'rel'   => array(),
			'title' => array(),
		),
		'abbr'       => array(
			'title' => array(),
		),
		'b'          => array(),
		'blockquote' => array(
			'cite' => array(),
		),
		'cite'       => array(
			'title' => array(),
		),
		'code'       => array(),
		'del'        => array(
			'datetime' => array(),
			'title'    => array(),
		),
		'dd'         => array(),
		'div'        => array(
			'class' => array(),
			'title' => array(),
			'style' => array(),
		),
		'dl'         => array(),
		'dt'         => array(),
		'em'         => array(),
		'h1'         => array(),
		'h2'         => array(),
		'h3'         => array(),
		'h4'         => array(),
		'h5'         => array(),
		'h6'         => array(),
		'i'          => array(),
		'img'        => array(
			'alt'    => array(),
			'class'  => array(),
			'height' => array(),
			'src'    => array(),
			'width'  => array(),
		),
		'li'         => array(
			'class' => array(),
		),
		'ol'         => array(
			'class' => array(),
		),
		'p'          => array(
			'class' => array(),
		),
		'q'          => array(
			'cite'  => array(),
			'title' => array(),
		),
		'span'       => array(
			'aria-hidden' => array(),
			'class'       => array(),
			'title' => array(),
			'style' => array(),
		),
		'strike'     => array(),
		'strong'     => array(),
		'ul'         => array(
			'class' => array(),
		),
		'time'       => array(
			'class'    => array(),
			'datetime' => array(),
		),
	);

	return $allowed_tags;
}

/**
 * Get the version string for a given file.
 *
 * @param string $file Path to the file relative to the theme.
 * @return string version string.
 */
function simple_grey_file_version( string $file ) {

	$file_path = get_template_directory() . $file;

	// If the file exists, and on development or local,
	// return its modification date and time.

	if ( defined( 'WP_ENV' ) && in_array( WP_ENV, array( 'development', 'local' ), true ) && file_exists( $file_path ) ) {
		return gmdate( 'Ymd-His', filemtime( $file_path ) );
	}

	// Otherwise return theme version.
	return SIMPLE_GREY_VERSION;
}
