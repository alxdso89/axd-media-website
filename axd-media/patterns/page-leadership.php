<?php
/**
 * Title: Page: Leadership
 * Slug: axd-media/page-leadership
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Executive profile for the AXD Media founder.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_hero(
	array(
		'eyebrow'   => 'Leadership',
		'title'     => 'Alex <span class="axd-grad">Dueso</span>',
		'lead'      => '<strong>Founder &amp; CEO, AXD Media Technologies, LLC.</strong> Alex founded AXD Media to give organizations the kind of technology leadership usually reserved for large enterprises: practical strategy, dependable systems and solutions that make work easier.',
		'buttons'   => array(
			array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
			array( 'View Digital Business Card', '/team/alex-dueso/', 'is-style-outline' ),
		),
		'img'       => 'profile-alex-dueso.webp',
		'alt'       => 'Alex Dueso, Founder and CEO of AXD Media',
		'img_class' => 'is-headshot',
	)
);

echo axd_s_textcols(
	array(
		'eyebrow' => 'Experience',
		'title'   => 'Twenty-Five Years of <span class="axd-grad">Technology Leadership</span>',
		'paras'   => array(
			'Alex brings approximately 25 years of experience in information technology and technology management, including service as Director of Management Information Systems, leading technology for organizations where reliable systems directly affect the people they serve.',
			'Much of that work has been in healthcare, with extensive executive leadership experience supporting federally qualified health centers and nonprofit organizations, from electronic health records and systems integration to the reporting that leadership and funders depend on.',
			'Today Alex leads AXD Media’s work in AI consulting, technology strategy and digital transformation, alongside business intelligence, custom application development, business process automation, and enterprise infrastructure, cloud and cybersecurity.',
		),
	)
);

echo axd_s_section(
	axd_s_head( 'Areas of Expertise', 'Where Experience <span class="axd-grad">Meets Strategy</span>' )
	. axd_s_tiles(
		array(
			array( 'heart-plus', 'blue', 'Healthcare Technology Leadership', 'Executive experience supporting federally qualified health centers, community health and nonprofit organizations.', '/healthcare/' ),
			array( 'network', 'purple', 'Infrastructure, Cloud & Cybersecurity', 'Enterprise IT infrastructure, cloud technologies and cybersecurity programs.', '/it-support-consulting/' ),
			array( 'link', 'blue', 'EHR & Systems Integration', 'Electronic health records and connecting the systems organizations rely on.', '/healthcare/' ),
			array( 'chart-line', 'purple', 'Business Intelligence & Reporting', 'Data analytics and executive reporting that support better decisions.', '/data-analytics-dashboards/' ),
			array( 'code', 'blue', 'Custom Applications & Automation', 'Applications and automated workflows built around how organizations actually work.', '/custom-applications-ai/' ),
			array( 'sparkle', 'purple', 'AI Consulting & Strategy', 'AI readiness, governance, technology strategy and digital transformation.', '/ai-consulting-strategy/' ),
		),
		3
	),
	'is-alt'
);

echo axd_s_quote_split(
	array(
		'quote'   => 'Technology should make work easier, not more complicated.',
		'small'   => 'Alex Dueso',
		'eyebrow' => 'Leadership Approach',
		'title'   => 'Listening First,<br><span class="axd-grad">Then Building</span>',
		'body'    => 'Every engagement starts by understanding how people actually work. From there, Alex and the AXD Media team recommend practical solutions, build them with the people who will use them, and stay involved as needs change.',
		'checks'  => array( 'Listen and assess', 'Plan practical solutions', 'Build with your team', 'Support and improve' ),
	)
);

$axd_connect  = axd_b_p( 'Connect', 'axd-eyebrow has-rule' );
$axd_connect .= axd_b_h( 2, 'Let’s Talk About <span class="axd-grad">Your Goals</span>' );
$axd_connect .= axd_b_p( 'Save Alex’s contact details, open the digital business card, or schedule a consultation.', 'axd-body' );
$axd_connect .= axd_b_buttons(
	array(
		array( 'Save Contact', '/team/alex-dueso/?vcard=1', 'has-arrow' ),
		array( 'Digital Business Card', '/team/alex-dueso/', 'is-style-outline' ),
		array( 'Schedule a Consultation', '/contact/', 'is-style-outline' ),
	)
);
echo axd_s_section( axd_b_group( $axd_connect, 'axd-section-head axd-connect' ), 'is-tight-top' );
