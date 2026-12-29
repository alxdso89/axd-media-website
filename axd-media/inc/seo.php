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
		'home'                           => 'Technology, AI and data consulting for businesses, healthcare organizations, nonprofits and legal teams in South Florida and nationwide.',
		'ai-consulting-strategy'         => 'Practical AI consulting: readiness assessments, platform selection, Copilot and ChatGPT rollout, governance, training and AI-powered applications.',
		'data-analytics-dashboards'      => 'Power BI dashboards and business intelligence that connect your systems, from executive KPIs to grant and health center reporting.',
		'custom-applications-ai'         => 'Custom web applications, workflow automation and systems integration, built around how your team works.',
		'website-development'            => 'WordPress websites, e-commerce, booking platforms and bilingual sites, designed for performance, accessibility and search.',
		'it-support-consulting'          => 'IT strategy, Microsoft 365 and Azure, network oversight and cybersecurity guidance for growing organizations.',
		'healthcare'                     => 'Technology, reporting and AI guidance for health centers and healthcare organizations, with patient privacy and HIPAA in mind.',
		'nonprofits'                     => 'Grant and program reporting, websites, applications and IT for nonprofits, built for tight budgets and funder requirements.',
		'legal'                          => 'LegalServer reporting, Power BI dashboards, digital intake and workflow automation for legal service organizations.',
		'business-professional-services' => 'Technology consulting, AI, automation, websites and IT for small and midsize businesses, professional firms and hospitality companies.',
		'leadership'                     => 'Alex Dueso leads AXD Media with about 25 years of experience in technology management, healthcare technology and executive leadership.',
		'our-work'                       => 'Case studies in dashboards, custom applications, websites, booking platforms and integrations across healthcare, nonprofit, legal and business.',
		'about-us'                       => 'AXD Media brings more than 25 years of technology industry experience to consulting, data, software, websites and IT for organizations of every size.',
		'contact'                        => 'Contact AXD Media to schedule a consultation about AI, data analytics, custom applications, websites or IT strategy.',
		'support'                        => 'Existing AXD Media clients can open a support case and receive a case number to track their request.',
		'alex-dueso'                     => 'Digital business card for Alex Dueso, Founder & Technology Consultant at AXD Media Technologies.',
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
 * Search titles (kept under 60 characters), by page or project slug. The
 * visible headline on the page is not affected.
 *
 * @return array<string,string>
 */
function axd_seo_titles() {
	return apply_filters(
		'axd_seo_titles',
		array(
			'ai-consulting-strategy'         => 'AI Consulting & Strategy for Organizations | AXD Media',
			'data-analytics-dashboards'      => 'Power BI & Business Intelligence Consulting | AXD Media',
			'custom-applications-ai'         => 'Custom Software & Process Automation | AXD Media',
			'website-development'            => 'Website Development, E-commerce & Booking | AXD Media',
			'it-support-consulting'          => 'IT Strategy, Cloud & Cybersecurity Consulting | AXD Media',
			'healthcare'                     => 'Healthcare & FQHC Technology Consulting | AXD Media',
			'nonprofits'                     => 'Nonprofit Technology Consulting & Reporting | AXD Media',
			'legal'                          => 'Legal Aid Technology & LegalServer Reporting | AXD Media',
			'business-professional-services' => 'Technology Consulting for Businesses & Firms | AXD Media',
			'leadership'                     => 'Alex Dueso, Founder & CEO | AXD Media',
			'our-work'                       => 'Technology Projects & Case Studies | AXD Media',
			'metaflor-digital-product-catalog-customer-credit-application' => 'Metaflor: Digital Catalog & Credit Application | AXD Media',
			'lobeloo-personalized-earring-subscription-experience' => 'Lobeloo: Earring Subscription Website | AXD Media',
			'spanish-link-services-online-translation-request-document-submission-portal' => 'Spanish Link: Translation Request Portal | AXD Media',
			'venetia-villas-resident-services-community-workflow-automation' => 'Venetia Villas: Resident Services Automation | AXD Media',
			'serenity-crown-tours-tourism-website-online-booking-platform' => 'Serenity Crown Tours: Booking Website | AXD Media',
			'connected-reporting-platform'   => 'Legal Services Reporting & Analytics | AXD Media',
		)
	);
}

/**
 * Use the search title map for singular pages.
 *
 * @param string $title Title (empty to let WordPress build it).
 * @return string
 */
function axd_seo_pre_title( $title ) {
	if ( is_singular() && ! is_front_page() ) {
		$map  = axd_seo_titles();
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) {
			return $map[ $slug ];
		}
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'axd_seo_pre_title' );

/**
 * Front page title: brand statement instead of the bare site name.
 *
 * @param array $parts Title parts.
 * @return array
 */
function axd_seo_title_parts( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = get_bloginfo( 'name' );
		$parts['tagline'] = 'Technology & AI Consulting in South Florida';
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
		'legalName'   => 'AXD Media Technologies, LLC',
		'founder'     => array( '@id' => $home . '#alex-dueso' ),
		'areaServed'  => array(
			array( '@type' => 'AdministrativeArea', 'name' => 'Miami-Dade County, Florida' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Broward County, Florida' ),
			array( '@type' => 'City', 'name' => 'Fort Lauderdale, Florida' ),
			array( '@type' => 'City', 'name' => 'Weston, Florida' ),
			array( '@type' => 'City', 'name' => 'Miami, Florida' ),
			array( '@type' => 'Country', 'name' => 'United States' ),
		),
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
				'areaServed'  => 'South Florida and nationwide',
			);
		}
		if ( in_array( $post->post_name, array( 'leadership', 'alex-dueso' ), true ) ) {
			$graph[] = array(
				'@type'    => 'Person',
				'@id'      => $home . '#alex-dueso',
				'name'     => 'Alex Dueso',
				'jobTitle' => 'Founder & CEO',
				'worksFor' => array( '@id' => $home . '#organization' ),
				'url'      => home_url( '/leadership/' ),
				'image'    => get_theme_file_uri( 'assets/images/profile-alex-dueso.webp' ),
				'knowsAbout' => array( 'Healthcare technology', 'Information technology management', 'Cloud technologies', 'Cybersecurity', 'Electronic health records', 'Business intelligence', 'Business process automation', 'AI consulting', 'Digital transformation' ),
			);
		}
		$faq = axd_seo_faq_items( $post->post_content );
		if ( $faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faq,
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

/**
 * FAQ questions and answers found in a page's FAQ blocks.
 *
 * @param string $content Post content.
 * @return array
 */
function axd_seo_faq_items( $content ) {
	if ( false === strpos( $content, 'axd-faq' ) ) {
		return array();
	}
	preg_match_all( '#<details class="wp-block-details axd-faq"><summary>(.*?)</summary>(.*?)</details>#s', $content, $m, PREG_SET_ORDER );
	$out = array();
	foreach ( $m as $row ) {
		$q = trim( wp_strip_all_tags( html_entity_decode( $row[1] ) ) );
		$a = trim( wp_strip_all_tags( html_entity_decode( preg_replace( '/<!--.*?-->/s', '', $row[2] ) ) ) );
		if ( $q && $a ) {
			$out[] = array(
				'@type'          => 'Question',
				'name'           => $q,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $a,
				),
			);
		}
	}
	return $out;
}

/**
 * Keep thin or utility pages out of search results: project category
 * archives, thank-you pages and the old Team page.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function axd_seo_robots( $robots ) {
	$noindex = is_tax( array( 'axd_project_type', 'axd_industry' ) ) || is_post_type_archive( 'axd_project' );
	if ( is_page() ) {
		$path    = get_page_uri( get_queried_object_id() );
		$noindex = $noindex || in_array( $path, array( 'contact/thank-you', 'support/case-submitted', 'team' ), true );
	}
	if ( $noindex ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'axd_seo_robots' );

/**
 * Sitemap: drop the category archives and utility pages.
 */
add_filter(
	'wp_sitemaps_taxonomies',
	static function ( $taxonomies ) {
		unset( $taxonomies['axd_project_type'], $taxonomies['axd_industry'] );
		return $taxonomies;
	}
);
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args, $post_type ) {
		if ( 'page' !== $post_type ) {
			return $args;
		}
		$ids = array();
		foreach ( array( 'contact/thank-you', 'support/case-submitted', 'team' ) as $path ) {
			$page = get_page_by_path( $path );
			if ( $page ) {
				$ids[] = $page->ID;
			}
		}
		if ( $ids ) {
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $ids );
		}
		return $args;
	},
	10,
	2
);

/**
 * /llms.txt: a plain-text summary of AXD Media for AI tools (an emerging,
 * optional convention). Generated from the same facts as the site.
 */
function axd_seo_llms_txt() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( 'llms.txt' !== $path ) {
		return;
	}
	$h     = home_url( '/' );
	$lines = array(
		'# AXD Media',
		'',
		'> ' . axd_seo_default_description() . ' Based in South Florida (Miami, Broward County, Fort Lauderdale, Weston), serving clients nationwide.',
		'',
		'AXD Media Technologies, LLC is led by founder and CEO Alex Dueso, with about 25 years of experience in information technology, technology management and healthcare technology leadership.',
		'',
		'## Solutions',
		'- [AI Consulting & Strategy](' . $h . 'ai-consulting-strategy/): ' . axd_seo_descriptions()['ai-consulting-strategy'],
		'- [Data Analytics & Business Intelligence](' . $h . 'data-analytics-dashboards/): ' . axd_seo_descriptions()['data-analytics-dashboards'],
		'- [Custom Applications & Automation](' . $h . 'custom-applications-ai/): ' . axd_seo_descriptions()['custom-applications-ai'],
		'- [Websites & Digital Solutions](' . $h . 'website-development/): ' . axd_seo_descriptions()['website-development'],
		'- [IT Strategy, Cloud & Security](' . $h . 'it-support-consulting/): ' . axd_seo_descriptions()['it-support-consulting'],
		'',
		'## Industries',
		'- [Healthcare](' . $h . 'healthcare/)',
		'- [Nonprofits](' . $h . 'nonprofits/)',
		'- [Legal](' . $h . 'legal/)',
		'- [Business & Professional Services](' . $h . 'business-professional-services/)',
		'',
		'## Company',
		'- [Our Work](' . $h . 'our-work/): case studies',
		'- [Leadership](' . $h . 'leadership/)',
		'- [About](' . $h . 'about-us/)',
		'- [Contact](' . $h . 'contact/): info@axdmedia.com, (305) 929-3239',
	);
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text.
	exit;
}
add_action( 'template_redirect', 'axd_seo_llms_txt', 0 );

/**
 * No user sitemap: usernames stay private (see inc/security.php).
 */
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
