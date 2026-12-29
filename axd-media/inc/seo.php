<?php
/**
 * Search and social sharing: page descriptions, Open Graph / Twitter cards
 * and structured data (schema.org JSON-LD).
 *
 * Descriptions come from the map below (by page slug), then from a page's or
 * project's excerpt, then from the site default. If a dedicated SEO plugin
 * (Yoast, Rank Math, SEOPress, All in One SEO) is active, this file steps
 * aside so tags are never printed twice.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when another SEO plugin handles meta tags.
 *
 * @return bool
 */
function axd_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Default description (the brand's supporting statement).
 *
 * @return string
 */
function axd_seo_default_description() {
	return 'Empowering organizations through strategic technology consulting, artificial intelligence, data analytics and custom digital solutions.';
}

/**
 * Descriptions for the main pages, by slug.
 *
 * @return array<string,string>
 */
function axd_seo_descriptions() {
	$map = array(
		'home'                      => 'AXD Media is a technology consulting and solutions company offering AI consulting, data analytics and business intelligence, custom applications, websites, and IT strategy, cloud and security services.',
		'ai-consulting-strategy'    => 'AI consulting for organizations of every size: readiness assessments, platform selection, implementation, governance, staff training, and AI-powered applications and analytics.',
		'data-analytics-dashboards' => 'Power BI dashboards, business intelligence and reporting that bring your data together, with AI-assisted insights and clear governance.',
		'custom-applications-ai'    => 'Custom software, business process automation and systems integration, built around the way your organization works.',
		'website-development'       => 'Modern WordPress websites, e-commerce and online booking platforms, bilingual sites, accessibility and SEO foundations.',
		'it-support-consulting'     => 'IT strategy and advisory, managed support, Microsoft 365 and Azure cloud solutions, networks, and cybersecurity and governance.',
		'healthcare'                => 'Technology for healthcare organizations: quality and compliance applications, clinical and operational reporting, and secure systems that protect patient privacy.',
		'nonprofits'                => 'Cost-effective technology for nonprofits: grant and program reporting, websites, custom applications and reliable IT support.',
		'legal'                     => 'Technology for legal organizations: case management analytics, grant and financial reporting, digital intake and workflow automation.',
		'our-work'                  => 'Explore AXD Media projects: dashboards, custom applications, websites, booking platforms and integrations for businesses, healthcare, nonprofits and legal teams.',
		'about-us'                  => 'AXD Media brings more than 25 years of technology industry experience to consulting, data, software, websites and IT for organizations of every size.',
		'contact'                   => 'Contact AXD Media to schedule a consultation about AI, data analytics, custom applications, websites or IT strategy.',
		'support'                   => 'Existing AXD Media clients can open a support case and receive a case number to track their request.',
		'team'                      => 'Meet the people behind AXD Media.',
		'alex-dueso'                => 'Digital business card for Alex Dueso, Founder & Technology Consultant at AXD Media Technologies.',
	);
	return apply_filters( 'axd_seo_descriptions', $map );
}

/**
 * The description for the current request.
 *
 * @return string
 */
function axd_seo_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = axd_seo_descriptions()['home'] ?? '';
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$map  = axd_seo_descriptions();
		if ( isset( $map[ $post->post_name ] ) ) {
			$desc = $map[ $post->post_name ];
		} elseif ( has_excerpt( $post ) ) {
			$desc = get_the_excerpt( $post );
		}
	} elseif ( is_post_type_archive( 'axd_project' ) ) {
		$desc = axd_seo_descriptions()['our-work'] ?? '';
	}
	$desc = trim( wp_strip_all_tags( $desc ? $desc : axd_seo_default_description() ) );
	return wp_html_excerpt( $desc, 300, '…' );
}

/**
 * The share image for the current request: the featured image, else the
 * default AXD share card.
 *
 * @return array{0:string,1:int,2:int}
 */
function axd_seo_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			return array( $img[0], (int) $img[1], (int) $img[2] );
		}
	}
	return array( get_theme_file_uri( 'assets/images/share-default.jpg' ), 1200, 630 );
}

/**
 * Front page title: brand statement instead of the bare site name.
 *
 * @param array $parts Title parts.
 * @return array
 */
function axd_seo_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = get_bloginfo( 'name' );
		$parts['tagline'] = 'Technology. Intelligence. Innovation.';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'axd_seo_title_parts' );
add_filter(
	'document_title_separator',
	static function () {
		return '|';
	}
);

/**
 * Print description, canonical-friendly Open Graph and Twitter tags.
 */
function axd_seo_head() {
	if ( axd_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}
	$desc  = axd_seo_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	$img   = axd_seo_image();
	$type  = is_front_page() ? 'website' : ( is_singular( 'axd_project' ) ? 'article' : 'website' );

	$tags = array(
		array( 'name', 'description', $desc ),
		array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
		array( 'property', 'og:type', $type ),
		array( 'property', 'og:title', $title ),
		array( 'property', 'og:description', $desc ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:image', $img[0] ),
		array( 'property', 'og:image:width', (string) $img[1] ),
		array( 'property', 'og:image:height', (string) $img[2] ),
		array( 'property', 'og:locale', 'en_US' ),
		array( 'name', 'twitter:card', 'summary_large_image' ),
		array( 'name', 'twitter:title', $title ),
		array( 'name', 'twitter:description', $desc ),
		array( 'name', 'twitter:image', $img[0] ),
	);
	echo "\n<!-- AXD Media SEO -->\n";
	foreach ( $tags as $t ) {
		printf( '<meta %1$s="%2$s" content="%3$s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( $t[2] ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( axd_seo_schema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded.
}
add_action( 'wp_head', 'axd_seo_head', 2 );

/**
 * Structured data: Organization + WebSite on every page, Service on solution
 * pages, BreadcrumbList on inner pages.
 *
 * @return array
 */
function axd_seo_schema() {
	$home = home_url( '/' );
	$logo = get_theme_file_uri( 'assets/images/logo.png' );
	$org  = array(
		'@type'       => 'Organization',
		'@id'         => $home . '#organization',
		'name'        => 'AXD Media',
		'url'         => $home,
		'logo'        => $logo,
		'description' => axd_seo_default_description(),
		'slogan'      => 'Technology. Intelligence. Innovation.',
		'email'       => 'info@axdmedia.com',
		'telephone'   => '+1-305-929-3239',
		'areaServed'  => 'Worldwide',
		'knowsAbout'  => array( 'Artificial intelligence consulting', 'Business intelligence', 'Data analytics', 'Custom software development', 'Business process automation', 'Cloud solutions', 'Cybersecurity', 'Website development', 'IT strategy' ),
	);
	$graph = array(
		$org,
		array(
			'@type'     => 'WebSite',
			'@id'       => $home . '#website',
			'url'       => $home,
			'name'      => 'AXD Media',
			'publisher' => array( '@id' => $home . '#organization' ),
		),
	);

	$services = array(
		'ai-consulting-strategy'    => 'AI Consulting & Strategy',
		'data-analytics-dashboards' => 'Data Analytics & Business Intelligence',
		'custom-applications-ai'    => 'Custom Applications & Automation',
		'website-development'       => 'Websites & Digital Solutions',
		'it-support-consulting'     => 'IT Strategy, Cloud & Security',
	);
	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		if ( isset( $services[ $post->post_name ] ) ) {
			$graph[] = array(
				'@type'       => 'Service',
				'name'        => $services[ $post->post_name ],
				'description' => axd_seo_description(),
				'url'         => get_permalink( $post ),
				'provider'    => array( '@id' => $home . '#organization' ),
				'areaServed'  => 'Worldwide',
			);
		}
		$crumbs = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => $home,
			),
		);
		if ( 'axd_project' === $post->post_type ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Our Work',
				'item'     => home_url( '/our-work/' ),
			);
		} elseif ( $post->post_parent ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title( $post->post_parent ),
				'item'     => get_permalink( $post->post_parent ),
			);
		}
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => count( $crumbs ) + 1,
			'name'     => wp_strip_all_tags( get_the_title( $post ) ),
			'item'     => get_permalink( $post ),
		);
		$graph[]  = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $crumbs,
		);
	}
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
}
