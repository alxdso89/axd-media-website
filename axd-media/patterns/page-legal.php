<?php
/**
 * Title: Page: Legal
 * Slug: axd-media/page-legal
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Technology solutions for legal organizations.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_hero(
	array(
		'eyebrow'   => 'Technology Solutions for Legal Organizations',
		'title'     => 'Technology That Helps Your Team <span class="axd-grad">Focus on Every Case.</span>',
		'lead'      => 'From client intake and case management to reporting and IT support, AXD Media helps legal organizations simplify their daily operations and build technology solutions that support their work.',
		'buttons'   => array(
			array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
			array( 'How We Help', '#help', 'is-style-outline' ),
		),
		'img'       => 'legal-hero-2.webp',
		'alt'       => 'Laptop showing a legal case manager, with scales of justice, gavel and law books',
		'img_class' => 'is-wide',
	)
);

$axd_left  = axd_b_p( 'Our Approach', 'axd-eyebrow has-rule' );
$axd_left .= axd_b_h( 2, 'We Understand the Importance of <span class="axd-grad">Reliable Technology.</span>' );
$axd_left .= axd_s_statcards(
	array(
		array(
			'icon'  => 'client-check',
			'color' => 'blue',
			'title' => 'Client Focused',
			'text'  => 'Technology that supports better client service',
		),
		array(
			'icon'  => 'wrench',
			'color' => 'purple',
			'title' => 'Practical Solutions',
			'text'  => 'Designed around real operational needs',
		),
	)
);
$axd_right  = axd_b_p( 'Legal organizations depend on secure, organized, and accessible information to serve their clients effectively.', 'axd-body' );
$axd_right .= axd_b_p( 'We work with leadership, attorneys, and administrative teams to understand existing systems, identify workflow challenges, and develop practical technology solutions that reduce manual tasks and improve access to information. Our approach considers the needs of both the people managing the organization and those working directly with clients.', 'axd-body' );
echo axd_s_section( axd_b_cols( array( $axd_left, $axd_right ), 'axd-split is-top' ) );

echo axd_s_section(
	axd_s_head( 'How We Help', 'Solutions for Real <span class="axd-grad">Legal Challenges</span>', 'Technology that supports your cases, clients, and staff.' )
	. axd_s_tiles(
		array(
			array( 'intake', 'blue', 'Client Intake & Case Workflows', 'Digital intake forms, application integrations, and automated workflows that help organize information and reduce repetitive administrative tasks.' ),
			array( 'grant', 'purple', 'Grant & Program Reporting', 'Data dashboards and reporting solutions that help legal nonprofits track services, monitor funding, and demonstrate program impact.' ),
			array( 'shield-check', 'blue', 'Reliable IT & Security', 'Helpdesk support, system administration, access management, and security guidance that help protect sensitive information and keep teams productive.' ),
		)
	),
	'is-alt',
	'help'
);

echo axd_s_quote_split(
	array(
		'quote'   => 'Technology should make serving clients easier.',
		'small'   => 'Practical systems and clear information help legal teams spend more time on the work that matters.',
		'eyebrow' => 'Collaboration',
		'title'   => 'Designed With the<br><span class="axd-grad">People Who Use It.</span>',
		'body'    => 'We collaborate with attorneys, intake specialists, program managers, and administrative teams to understand their workflows and build solutions that make their jobs easier.',
		'checks'  => array( 'Client intake', 'Case management integrations', 'Document workflows', 'IT support' ),
	)
);

echo axd_s_feature(
	array(
		'eyebrow'   => 'Applications & Reporting',
		'title'     => 'Make Your Data Work<br><span class="axd-accent">for Your Mission.</span>',
		'paras'     => array(
			'Legal service organizations need more than spreadsheets to understand their impact.',
			'We develop custom applications, data repositories, and dashboards that bring information together from different systems, simplify reporting, and help organizations track services, grants, and operational performance.',
		),
		'pills'     => array( 'Case management integrations', 'Grant dashboards', 'Custom applications', 'Workflow automation' ),
		'img'       => 'legal-team.webp',
		'alt'       => 'Legal team reviewing case and reporting data on a transparent display in front of a courthouse',
		'img_class' => 'is-photo-wide is-fade-soft',
	)
);

// Experience and service area.
echo axd_s_textcols(
	array(
		'eyebrow' => 'Our Experience',
		'title'   => 'Built for Legal <span class="axd-grad">Service Organizations</span>',
		'paras'   => array(
			'We help legal aid and legal service organizations turn case management data into clear reporting for leadership, funders and compliance.',
			'Our work includes LegalServer reporting and Power BI dashboards, grant and financial reporting, digital intake and workflow automation, built with the confidentiality legal work requires.',
			'We support legal organizations across South Florida, including Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.',
		),
		'checks'  => array(
			'LegalServer reporting and dashboards',
			'Grant and funder reporting',
			'Digital intake',
			'Workflow automation',
		),
		'extra'   => 'is-alt',
	)
);

// AI in this industry: potential use cases, kept separate from delivered work.
echo axd_s_ai_industry(
	array(
		'title'     => 'AI With Confidentiality <span class="axd-grad">Built In</span>',
		'intro'     => 'Legal teams can benefit from AI for research support and routine drafting, but client confidentiality and attorney judgment must come first.',
		'uses'      => array(
			array( 'file-chart', 'Document Summaries', 'Summarize long, non-privileged documents and internal guidance for staff to review.' ),
			array( 'repeat', 'Intake Triage', 'Help sort incoming intake requests by issue type for staff to confirm, so clients reach the right team sooner.' ),
			array( 'chart-line', 'Case & Grant Reporting', 'Explore case trends and funder measures faster, with figures verified against LegalServer.' ),
			array( 'team', 'Staff Productivity', 'Use approved AI assistants for internal communications and research outlines.' ),
		),
		'guard'     => array(
			'title' => 'Safeguards we plan for',
			'items' => array(
				'No confidential client information in any tool without appropriate agreements',
				'Attorneys review and own every legal judgment',
				'Access controls and audit trails',
				'Written policies aligned with professional responsibility rules',
			),
		),
		'delivered' => 'We built the <a href="/projects/connected-reporting-platform/">Legal Services Reporting &amp; Analytics Platform</a> for Florida Health Justice Project, connecting LegalServer and financial data in Power BI. It doesn’t use AI; it gives leadership trusted data, the foundation any future AI use depends on.',
	)
);

// Related projects.
echo axd_s_section(
	axd_s_head( 'Related Work', 'Projects for <span class="axd-grad">Legal Organizations</span>' )
	. axd_b_shortcode( '[axd_projects count="3" industry="legal"]' )
	. axd_b_buttons( array( array( 'View All Projects', '/our-work/', 'is-style-outline has-arrow' ) ), 'axd-center' ),
	'is-tight-top'
);

// FAQ.
echo axd_s_faq( array(
		array( 'Do you work with LegalServer?', 'Yes. We’ve built Power BI reporting that brings together LegalServer case data and financial information for leadership and grant oversight.' ),
		array( 'Can you help with funder and grant reporting?', 'Yes. We organize case and financial data so funder reports draw from a single, trusted source.' ),
		array( 'How do you handle confidential client information?', 'We limit access by role, keep audit trails, and design reports that show only the information each audience needs.' ),
		array( 'Can AI be used safely in a legal organization?', 'Yes, for the right tasks and with safeguards: approved tools, clear policies, and attorney review of anything that affects a client.' ),
	) );

// Services used most in this industry.
echo axd_s_links( 'How We Help', 'Explore Our <span class="axd-grad">Solutions</span>', array(
		array( 'AI Consulting & Strategy', '/ai-consulting-strategy/' ),
		array( 'Data Analytics & Business Intelligence', '/data-analytics-dashboards/' ),
		array( 'Custom Applications & Automation', '/custom-applications-ai/' ),
		array( 'Websites & Digital Solutions', '/website-development/' ),
		array( 'IT Strategy, Cloud & Security', '/it-support-consulting/' ),
	), '' );
echo axd_s_section( axd_b_buttons( array( array( 'Schedule a Consultation', '/contact/', 'has-arrow' ) ), 'axd-center' ), 'is-tight-top' );
