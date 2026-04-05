<?php
/**
 * Template Helper Functions
 *
 * Reusable output functions for post metadata (date, author, terms),
 * SVG icons, and breadcrumb navigation. Called from template files.
 * All output is escaped; all visible strings are translation-ready.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

/**
 * Outputs the post publication date wrapped in a <time> element.
 *
 * @return void
 */
function egyptian_limestones_posted_on() {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	echo '<span class="posted-on">';
	/* translators: %s: post date */
	printf( esc_html__( 'Posted on %s', 'egyptian-limestones' ), $time_string ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</span>';
}

/**
 * Outputs the post author name linked to the author archive.
 *
 * @return void
 */
function egyptian_limestones_posted_by() {
	echo '<span class="byline">';
	printf(
		/* translators: %s: post author linked name */
		esc_html__( 'by %s', 'egyptian-limestones' ),
		'<a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</span>';
}

/**
 * Outputs post categories and tags in the entry footer.
 *
 * @return void
 */
function egyptian_limestones_entry_footer() {
	// Categories.
	$categories_list = get_the_category_list( ', ' );
	if ( $categories_list ) {
		echo '<span class="cat-links">';
		printf(
			/* translators: %s: comma-separated list of category links */
			esc_html__( 'Categories: %s', 'egyptian-limestones' ),
			$categories_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		echo '</span>';
	}

	// Tags.
	$tags_list = get_the_tag_list( '', ', ' );
	if ( $tags_list ) {
		echo '<span class="tags-links">';
		printf(
			/* translators: %s: comma-separated list of tag links */
			esc_html__( 'Tags: %s', 'egyptian-limestones' ),
			$tags_list // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		echo '</span>';
	}
}

/**
 * Returns SVG icon markup for a named icon from the hardcoded whitelist.
 * Returns an empty string if the icon name is not recognised.
 *
 * @param string $icon_name Icon name. One of: menu, close, search, arrow-right, phone, email, location.
 * @return string SVG markup string, or empty string for unknown names.
 */
function egyptian_limestones_get_svg_icon( $icon_name ) {
	switch ( $icon_name ) {
		case 'menu':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>';

		case 'close':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';

		case 'search':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 14z"/></svg>';

		case 'arrow-right':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6z"/></svg>';

		case 'phone':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>';

		case 'email':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>';

		case 'location':
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>';

		default:
			return '';
	}
}

/**
 * Outputs a category-aware breadcrumb navigation trail with JSON-LD structured data.
 *
 * Trail rules:
 * - Homepage:              Home (plain text, no link)
 * - Single post w/ cat:   Home > Category > Post Title
 * - Single post, no cat:  Home > Post Title
 * - Page w/ parent:       Home > Parent Page > Page Title
 * - Page, no parent:      Home > Page Title
 * - Category archive:     Home > Category Name
 * - Tag archive:          Home > Tag Name
 * - Date archive:         Home > [formatted date]
 * - Search results:       Home > Search Results
 *
 * All items except the last are hyperlinks.
 * The last item is plain text with aria-current="page".
 *
 * @return void
 */
function egyptian_limestones_breadcrumbs() {
	$items     = array();
	$home_url  = home_url( '/' );
	$home_text = __( 'Home', 'egyptian-limestones' );

	if ( is_front_page() ) {
		$items[] = array(
			'label'      => $home_text,
			'url'        => null,
			'is_current' => true,
		);
	} elseif ( is_post_type_archive( 'product' ) ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array( 'label' => __( 'Our Products', 'egyptian-limestones' ), 'url' => null, 'is_current' => true );
	} elseif ( is_tax( 'product_category' ) ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array(
			'label'      => __( 'Our Products', 'egyptian-limestones' ),
			'url'        => get_post_type_archive_link( 'product' ),
			'is_current' => false,
		);
		$items[] = array( 'label' => single_term_title( '', false ), 'url' => null, 'is_current' => true );
	} elseif ( is_single() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		if ( 'product' === get_post_type() ) {
			$product_terms = get_the_terms( get_the_ID(), 'product_category' );
			$items[]       = array(
				'label'      => __( 'Our Products', 'egyptian-limestones' ),
				'url'        => get_post_type_archive_link( 'product' ),
				'is_current' => false,
			);
			if ( $product_terms && ! is_wp_error( $product_terms ) ) {
				$term      = $product_terms[0];
				$items[] = array(
					'label'      => $term->name,
					'url'        => get_term_link( $term ),
					'is_current' => false,
				);
			}
		} else {
			$categories = get_the_category();
			if ( $categories ) {
				$cat     = $categories[0];
				$items[] = array(
					'label'      => $cat->name,
					'url'        => get_category_link( $cat->term_id ),
					'is_current' => false,
				);
			}
		}
		$items[] = array( 'label' => get_the_title(), 'url' => null, 'is_current' => true );
	} elseif ( is_page() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$post    = get_post();
		if ( $post->post_parent ) {
			$items[] = array(
				'label'      => get_the_title( $post->post_parent ),
				'url'        => get_permalink( $post->post_parent ),
				'is_current' => false,
			);
		}
		$items[] = array( 'label' => get_the_title(), 'url' => null, 'is_current' => true );
	} elseif ( is_category() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array( 'label' => single_cat_title( '', false ), 'url' => null, 'is_current' => true );
	} elseif ( is_tag() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array( 'label' => single_tag_title( '', false ), 'url' => null, 'is_current' => true );
	} elseif ( is_date() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array( 'label' => get_the_date( 'F Y' ), 'url' => null, 'is_current' => true );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
		$items[] = array( 'label' => __( 'Search Results', 'egyptian-limestones' ), 'url' => null, 'is_current' => true );
	} else {
		$items[] = array( 'label' => $home_text, 'url' => $home_url, 'is_current' => false );
	}

	// Build visible HTML.
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'egyptian-limestones' ) . '">';
	echo '<ol class="breadcrumbs__list">';
	foreach ( $items as $item ) {
		if ( $item['is_current'] ) {
			echo '<li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">' . esc_html( $item['label'] ) . '</li>';
		} else {
			echo '<li class="breadcrumbs__item"><a class="breadcrumbs__link" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
	}
	echo '</ol>';
	echo '</nav>';

	// Build JSON-LD structured data.
	$json_items = array();
	foreach ( $items as $index => $item ) {
		$list_item = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $item['label'],
		);
		if ( ! $item['is_current'] && $item['url'] ) {
			$list_item['item'] = $item['url'];
		}
		$json_items[] = $list_item;
	}

	$json_ld = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $json_items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $json_ld ) . '</script>' . "\n";
}

/**
 * Outputs LocalBusiness schema markup for the homepage in the document head.
 *
 * @return void
 */
function egyptian_limestones_output_local_business_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$contact_address = get_theme_mod( 'contact_address', '' );
	$contact_phone   = get_theme_mod( 'contact_phone', '' );
	$contact_email   = get_theme_mod( 'contact_email', '' );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'LocalBusiness',
		'name'     => 'Egyptian Limestones',
	);

	if ( ! empty( $contact_email ) ) {
		$schema['email'] = $contact_email;
	}

	if ( ! empty( $contact_phone ) ) {
		$schema['telephone'] = $contact_phone;
	}

	if ( ! empty( $contact_address ) ) {
		$schema['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => $contact_address,
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'egyptian_limestones_output_local_business_schema' );
