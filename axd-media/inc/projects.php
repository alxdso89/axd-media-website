<?php
/**
 * "Projects" portfolio: custom post type, taxonomies and the filter bar
 * used on the Our Work page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Project post type and its taxonomies.
 */
function axd_register_projects() {
	register_post_type(
		'axd_project',
		array(
			'labels'        => array(
				'name'               => __( 'Projects', 'axd-media' ),
				'singular_name'      => __( 'Project', 'axd-media' ),
				'add_new_item'       => __( 'Add New Project', 'axd-media' ),
				'edit_item'          => __( 'Edit Project', 'axd-media' ),
				'new_item'           => __( 'New Project', 'axd-media' ),
				'view_item'          => __( 'View Project', 'axd-media' ),
				'search_items'       => __( 'Search Projects', 'axd-media' ),
				'not_found'          => __( 'No projects found.', 'axd-media' ),
				'all_items'          => __( 'All Projects', 'axd-media' ),
				'featured_image'     => __( 'Project image', 'axd-media' ),
				'set_featured_image' => __( 'Set project image', 'axd-media' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 21,
			'has_archive'   => 'projects',
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			// New projects start from the case-study layout.
			'template'      => array(
				array( 'core/pattern', array( 'slug' => 'axd-media/project-case-study' ) ),
			),
		)
	);

	register_taxonomy(
		'axd_project_type',
		'axd_project',
		array(
			'labels'            => array(
				'name'          => __( 'Project Types', 'axd-media' ),
				'singular_name' => __( 'Project Type', 'axd-media' ),
				'add_new_item'  => __( 'Add New Project Type', 'axd-media' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-type' ),
		)
	);

	register_taxonomy(
		'axd_industry',
		'axd_project',
		array(
			'labels'            => array(
				'name'          => __( 'Industries', 'axd-media' ),
				'singular_name' => __( 'Industry', 'axd-media' ),
				'add_new_item'  => __( 'Add New Industry', 'axd-media' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'industry' ),
		)
	);
}
add_action( 'init', 'axd_register_projects' );

/**
 * Default terms, created once when the theme is activated.
 */
function axd_create_default_terms() {
	$types = array(
		'dashboards-reporting' => __( 'Dashboards & Reporting', 'axd-media' ),
		'custom-applications'  => __( 'Custom Applications', 'axd-media' ),
		'websites'             => __( 'Websites', 'axd-media' ),
		'integrations'         => __( 'Integrations', 'axd-media' ),
	);
	foreach ( $types as $slug => $name ) {
		if ( ! term_exists( $slug, 'axd_project_type' ) ) {
			wp_insert_term( $name, 'axd_project_type', array( 'slug' => $slug ) );
		}
	}

	$industries = array(
		'healthcare' => __( 'Healthcare', 'axd-media' ),
		'nonprofit'  => __( 'Nonprofit', 'axd-media' ),
		'legal'      => __( 'Legal', 'axd-media' ),
		'business'   => __( 'Business', 'axd-media' ),
	);
	foreach ( $industries as $slug => $name ) {
		if ( ! term_exists( $slug, 'axd_industry' ) ) {
			wp_insert_term( $name, 'axd_industry', array( 'slug' => $slug ) );
		}
	}
}

/**
 * On theme activation: register types, add terms, refresh permalinks.
 */
function axd_on_activate() {
	axd_register_projects();
	axd_create_default_terms();
	axd_maybe_set_logo();
	flush_rewrite_rules();
}

/**
 * If no site logo is set yet, add the bundled AXD logo to the Media Library
 * and use it as the site logo (editable later in the Site Editor).
 */
function axd_maybe_set_logo() {
	if ( get_theme_mod( 'custom_logo' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( 'axd-media-logo.png' );
	if ( ! $tmp || ! copy( get_theme_file_path( 'assets/images/logo.png' ), $tmp ) ) {
		return;
	}
	$id = media_handle_sideload(
		array(
			'name'     => 'axd-media-logo.png',
			'tmp_name' => $tmp,
		),
		0,
		'AXD Media'
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', 'AXD Media' );
	set_theme_mod( 'custom_logo', $id );
	update_option( 'site_logo', $id );
}
add_action( 'after_switch_theme', 'axd_on_activate' );

/**
 * [axd_project_filters] - filter buttons for the Our Work project grid.
 *
 * Filtering happens in the browser (assets/js/theme.js) using the
 * "axd_project_type-{slug}" classes WordPress adds to each project card.
 *
 * @return string
 */
function axd_project_filters_shortcode() {
	$groups = array(
		'axd_project_type' => __( 'Solution', 'axd-media' ),
		'axd_industry'     => __( 'Industry', 'axd-media' ),
	);
	$html = '';
	foreach ( $groups as $taxonomy => $label ) {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			continue;
		}
		$id    = 'axd-filter-' . $taxonomy;
		$html .= '<div class="axd-filtergroup">';
		$html .= '<p class="axd-filtergroup__label" id="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</p>';
		$html .= '<div class="axd-filters" role="group" aria-labelledby="' . esc_attr( $id ) . '" data-group="' . esc_attr( $taxonomy ) . '">';
		$html .= '<button type="button" class="axd-filter is-active" aria-pressed="true" data-filter="all">' . esc_html__( 'All', 'axd-media' ) . '</button>';
		foreach ( $terms as $term ) {
			$html .= sprintf(
				'<button type="button" class="axd-filter" aria-pressed="false" data-filter="%1$s">%2$s</button>',
				esc_attr( $taxonomy . '-' . $term->slug ),
				esc_html( $term->name )
			);
		}
		$html .= '</div></div>';
	}
	if ( '' === $html ) {
		return '';
	}
	return '<div class="axd-filterbar">' . $html . '<p class="axd-filtercount" aria-live="polite"></p></div>';
}
add_shortcode( 'axd_project_filters', 'axd_project_filters_shortcode' );

/**
 * [axd_projects] - a grid of project cards, same look as the Our Work grid.
 *
 * Attributes: count (default 3), type (project type slug, optional),
 * industry (industry slug, optional).
 * Newest first. Used for "Featured work" on the homepage and "Related
 * projects" on solution pages, so new projects appear automatically.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function axd_projects_shortcode( $atts ) {
	$a = shortcode_atts(
		array(
			'count'    => 3,
			'type'     => '',
			'industry' => '',
		),
		$atts,
		'axd_projects'
	);

	$tax = array();
	foreach ( array( 'type' => 'axd_project_type', 'industry' => 'axd_industry' ) as $key => $taxonomy ) {
		if ( '' !== $a[ $key ] ) {
			$tax[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $a[ $key ] ) ),
			);
		}
	}

	$q = new WP_Query(
		array(
			'post_type'           => 'axd_project',
			'posts_per_page'      => max( 1, min( 12, (int) $a['count'] ) ),
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => $tax ? array_merge( array( 'relation' => 'AND' ), $tax ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( ! $q->have_posts() ) {
		return '';
	}

	$terms = static function ( $id, $taxonomy ) {
		$list = get_the_terms( $id, $taxonomy );
		if ( ! $list || is_wp_error( $list ) ) {
			return '';
		}
		$out = array();
		foreach ( $list as $t ) {
			$out[] = '<a href="' . esc_url( home_url( '/our-work/' ) ) . '">' . esc_html( $t->name ) . '</a>';
		}
		return '<div class="taxonomy-' . esc_attr( $taxonomy ) . ' wp-block-post-terms">' . implode( '<span class="wp-block-post-terms__separator">, </span>', $out ) . '</div>';
	};

	$html = '<div class="axd-projects is-embedded"><ul class="wp-block-post-template">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id    = get_the_ID();
		$link  = get_permalink();
		$html .= '<li class="wp-block-post">';
		if ( has_post_thumbnail() ) {
			$html .= '<figure class="wp-block-post-featured-image">' . get_the_post_thumbnail( $id, 'axd-card', array( 'loading' => 'lazy' ) ) . '</figure>';
		}
		$html .= '<div class="axd-project__body">';
		$html .= $terms( $id, 'axd_project_type' );
		$html .= '<h3 class="wp-block-post-title"><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
		$html .= $terms( $id, 'axd_industry' );
		$html .= '<div class="wp-block-post-excerpt"><p class="wp-block-post-excerpt__excerpt">' . esc_html( wp_trim_words( get_the_excerpt(), 30 ) ) . '</p></div>';
		$html .= '<p class="axd-more">View project →</p>';
		$html .= '</div></li>';
	}
	wp_reset_postdata();
	return $html . '</ul></div>';
}
add_shortcode( 'axd_projects', 'axd_projects_shortcode' );

/**
 * [axd_project_links] - on a project page, links to the matching solution
 * and industry pages (internal links that help visitors and search engines).
 *
 * @return string
 */
function axd_project_links_shortcode() {
	if ( ! is_singular( 'axd_project' ) ) {
		return '';
	}
	$map = array(
		'axd_project_type' => array(
			'dashboards-reporting'   => array( 'Data Analytics & Business Intelligence', '/data-analytics-dashboards/' ),
			'custom-applications'    => array( 'Custom Applications & Automation', '/custom-applications-ai/' ),
			'automation-integration' => array( 'Custom Applications & Automation', '/custom-applications-ai/' ),
			'websites'               => array( 'Websites & Digital Solutions', '/website-development/' ),
			'ecommerce'              => array( 'Websites & Digital Solutions', '/website-development/' ),
			'ai-solutions'           => array( 'AI Consulting & Strategy', '/ai-consulting-strategy/' ),
		),
		'axd_industry'     => array(
			'healthcare'          => array( 'Healthcare', '/healthcare/' ),
			'nonprofit'           => array( 'Nonprofits', '/nonprofits/' ),
			'legal'               => array( 'Legal', '/legal/' ),
			'business'            => array( 'Business & Professional Services', '/business-professional-services/' ),
			'tourism-hospitality' => array( 'Business & Professional Services', '/business-professional-services/' ),
		),
	);
	$links = array();
	foreach ( $map as $taxonomy => $pairs ) {
		$terms = get_the_terms( get_the_ID(), $taxonomy );
		if ( ! $terms || is_wp_error( $terms ) ) {
			continue;
		}
		foreach ( $terms as $t ) {
			if ( isset( $pairs[ $t->slug ] ) ) {
				$links[ $pairs[ $t->slug ][1] ] = $pairs[ $t->slug ][0];
			}
		}
	}
	if ( ! $links ) {
		return '';
	}
	$html = '';
	foreach ( $links as $url => $label ) {
		$html .= '<li><a href="' . esc_url( home_url( $url ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return '<div class="axd-projlinks"><p class="axd-eyebrow has-rule">Related Solutions</p><ul class="axd-linkchips">' . $html . '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Schedule a Consultation</a></li></ul></div>';
}
add_shortcode( 'axd_project_links', 'axd_project_links_shortcode' );
