<?php
/**
 * Title: Page: Healthcare
 * Slug: axd-media/page-healthcare
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Healthcare technology solutions page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_hero(
	array(
		'eyebrow'   => 'Healthcare Technology Solutions',
		'title'     => 'Technology That Supports<br><span class="axd-grad">Better Care.</span>',
		'lead'      => 'Healthcare technology should help providers focus on patients, not create additional work. AXD Media helps healthcare organizations improve workflows, connect systems, develop applications, and turn data into meaningful insights.',
		'buttons'   => array(
			array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
			array( 'Explore Solutions', '/#solutions', 'is-style-outline' ),
		),
		'img'       => 'healthcare-hero-2.webp',
		'alt'       => 'Healthcare analytics dashboard on a tablet with a clipboard, stethoscope and AXD Media branding',
		'img_class' => 'is-wide',
	)
);

$axd_left  = axd_b_p( 'Our Experience', 'axd-eyebrow has-rule' );
$axd_left .= axd_b_h( 2, 'We Understand the<br><span class="axd-grad">Healthcare Environment.</span>' );
$axd_left .= axd_s_statcards(
	array(
		array(
			'icon'  => 'pulse',
			'color' => 'blue',
			'title' => 'Care-Team Focused',
			'text'  => 'Solutions designed around clinical and front-desk workflows',
		),
		array(
			'icon'  => 'disconnected',
			'color' => 'purple',
			'title' => 'Connected Systems',
			'text'  => 'EHRs, applications, and reporting working together',
		),
	)
);
$axd_right  = axd_b_p( 'With more than 20 years of experience in healthcare technology and work across many Federally Qualified Health Centers, our team understands the operational, clinical, and reporting challenges healthcare organizations face.', 'axd-body' );
$axd_right .= axd_b_p( 'We work alongside executive leadership, clinical teams, and administrative staff to identify opportunities that improve efficiency, support patient engagement, and make technology easier to use.', 'axd-body' );
echo axd_s_section( axd_b_cols( array( $axd_left, $axd_right ), 'axd-split is-top' ) );

echo axd_s_section(
	axd_s_head( 'How We Help', 'Solutions for Real <span class="axd-grad">Healthcare Challenges</span>', 'Technology that supports your staff and the patients they serve.' )
	. axd_s_tiles(
		array(
			array( 'disconnected', 'blue', 'Disconnected Systems', 'Connecting EHR platforms, applications, and data sources to improve information flow and reduce manual work.' ),
			array( 'clinical-reporting', 'purple', 'Complex Clinical Reporting', 'Dashboards and reporting solutions that support quality improvement, operational performance, and leadership decisions.' ),
			array( 'staff', 'blue', 'Staff Productivity', 'Custom applications, AI-assisted workflows, and technology support that reduce repetitive tasks and help staff work more efficiently.' ),
		)
	),
	'is-alt',
	'help'
);

echo axd_s_quote_split(
	array(
		'quote'   => 'Technology should support care teams, not slow them down.',
		'small'   => 'We focus on practical tools that reduce administrative work and make information easier to access.',
		'eyebrow' => 'Collaboration',
		'title'   => 'Built Around Your<br><span class="axd-grad">Clinical Workflows.</span>',
		'body'    => 'The best healthcare solutions begin with understanding how care teams actually work. We collaborate with providers, medical assistants, operational leaders, and support staff to develop practical solutions that fit their environment.',
		'checks'  => array( 'Clinical workflows', 'EHR integrations', 'Patient engagement', 'Reporting and analytics' ),
	)
);

echo axd_s_feature(
	array(
		'eyebrow' => 'Data & Reporting',
		'title'   => 'Better Data.<br><span class="axd-accent">Better Decisions.</span>',
		'paras'   => array(
			'From patient access and appointment trends to clinical quality measures and operational performance, healthcare organizations generate valuable data every day.',
			'We help turn that information into dashboards, reporting tools, and integrated applications that give leadership and staff a clearer understanding of performance.',
		),
		'pills'   => array( 'EHR integrations', 'Clinical dashboards', 'Quality reporting', 'Operational analytics' ),
		'img'       => 'healthcare-care-team.webp',
		'alt'       => 'Nurse and doctor reviewing patient data on a tablet beside a health analytics display',
		'img_class' => 'is-photo-wide',
	)
);

// Experience and service area.
echo axd_s_textcols(
	array(
		'eyebrow' => 'Our Experience',
		'title'   => 'Healthcare Technology <span class="axd-grad">Leadership</span>',
		'paras'   => array(
			'AXD Media is led by a technology executive with extensive healthcare experience, including information systems leadership and support for federally qualified health centers (FQHCs) and community health organizations.',
			'That experience covers electronic health records and systems integration, clinical and operational reporting, enterprise infrastructure, cloud technologies and cybersecurity, so we understand both the technology and the realities of a busy care team.',
			'We support healthcare organizations across South Florida, including Miami, Broward County, Fort Lauderdale and Weston, and work with health centers nationwide.',
		),
		'checks'  => array(
			'Federally qualified health centers',
			'Community and behavioral health',
			'Clinics and medical practices',
			'Healthcare nonprofits',
		),
		'extra'   => 'is-alt',
	)
);

// AI in this industry: potential use cases, kept separate from delivered work.
echo axd_s_ai_industry(
	array(
		'title'     => 'Responsible AI for <span class="axd-grad">Healthcare Teams</span>',
		'intro'     => 'AI can reduce administrative work, but in healthcare it has to protect patient privacy and keep clinicians in control.',
		'uses'      => array(
			array( 'file-chart', 'Documentation Support', 'Draft summaries of meeting notes, policies and non-clinical documents for staff to review and finalize.' ),
			array( 'chart-line', 'Quality & Reporting Insights', 'Help analysts explore quality and operational data faster, with every figure checked against the source.' ),
			array( 'headset', 'Patient Access Workflows', 'Draft responses to common scheduling and access questions for staff approval, reducing time spent on routine messages.' ),
			array( 'shield-check', 'Policy & Compliance Assistance', 'Organize policies and audit checklists, and prepare first drafts for compliance staff to review.' ),
		),
		'guard'     => array(
			'title' => 'Safeguards we plan for',
			'items' => array(
				'No patient information in any tool without a signed Business Associate Agreement (BAA)',
				'Human review of every AI output that affects care or records',
				'Role-based access and audit logs',
				'Clear acceptable-use policies and staff training',
			),
		),
		'delivered' => 'We’ve built secure healthcare applications and reporting, such as a <a href="/projects/healthcare-quality-compliance-audit-platform/">quality and compliance audit platform</a> with automated compliance dashboards. These projects don’t use AI; they create the reliable data foundation AI tools depend on.',
	)
);

// Related projects.
echo axd_s_section(
	axd_s_head( 'Related Work', 'Projects for <span class="axd-grad">Healthcare Organizations</span>' )
	. axd_b_shortcode( '[axd_projects count="3" industry="healthcare"]' )
	. axd_b_buttons( array( array( 'View All Projects', '/our-work/', 'is-style-outline has-arrow' ) ), 'axd-center' ),
	'is-tight-top'
);

// FAQ.
echo axd_s_faq( array(
		array( 'Do you work with federally qualified health centers?', 'Yes. Our leadership has direct experience supporting FQHCs and community health organizations, including reporting, systems integration and IT operations.' ),
		array( 'Can you build dashboards from our EHR data?', 'In most cases, yes. We work with the data your electronic health record and other systems can export or share, and build reports in Power BI.' ),
		array( 'How do you protect patient information?', 'We limit access by role, keep audit trails, avoid collecting patient-identifying information where it isn’t needed, and follow your organization’s HIPAA policies.' ),
		array( 'Can AI be used safely in healthcare?', 'Yes, with the right tools and safeguards: business-grade platforms with a signed BAA, clear policies, and human review of results.' ),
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
