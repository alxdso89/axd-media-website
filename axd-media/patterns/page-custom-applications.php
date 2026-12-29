<?php
/**
 * Title: Page: Custom Applications & Automation
 * Slug: axd-media/page-custom-applications
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Custom Applications & Automation page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

echo axd_s_solution_page( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.
	array(
		'hero'             => array(
			'eyebrow' => 'Custom Applications & Automation',
			'title'   => 'Applications Built Around <span class="axd-grad">the Way You Work.</span>',
			'lead'    => 'When off-the-shelf software does not fit your workflow, we develop practical applications and automations that help your staff work more effectively. From internal portals to system integrations, each solution starts with a real business need.',
			'buttons' => array(
				array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
				array( 'View Our Work', '/our-work/', 'is-style-outline' ),
			),
			'img'     => 'hero-apps.webp',
			'alt'     => 'AI chip connected to settings, code and cloud application windows',
		),
		'approach'         => array(
			'eyebrow' => 'Our Approach',
			'title'   => 'Start With<br><span class="axd-grad">the Workflow</span>',
			'img'     => 'approach-apps.webp',
			'alt'     => 'Illustration of an AI hub connected to workflow, code, checklist and reporting windows',
			'body'    => 'We meet with the people who use your systems, map out the process, and identify what is slowing the team down. We then design solutions that fit your operations and connect with existing tools where practical.',
			'steps'   => array( 'Meet the people who use your systems', 'Map the process and find what slows it down', 'Design solutions that connect with your tools' ),
		),
		'challenges_title' => 'Solutions for Real <span class="axd-grad">Workflow Challenges</span>',
		'challenges'       => array(
			array( 'repeat', 'blue', 'Manual Processes', 'Replace repetitive tasks with easier digital workflows.' ),
			array( 'link', 'purple', 'Disconnected Systems', 'Connect applications and data to reduce duplicate work.' ),
			array( 'sliders', 'blue', 'One-Size-Fits-All Tools', 'Create tools designed around the way your organization operates.' ),
		),
		'collab'           => array(
			'quote'   => 'Every solution starts with a real business need.',
			'eyebrow' => 'Collaboration',
			'title'   => 'Designed With<br><span class="axd-grad">Your Team</span>',
			'body'    => 'We involve the people who will use the application, test real scenarios, and improve the experience based on feedback.',
			'checks'  => array( 'Real users involved', 'Real-scenario testing', 'Feedback-driven improvements', 'Connected to existing tools' ),
		),
		'feature'          => array(
			'eyebrow'   => 'Applications & Automation',
			'title'     => 'Tools That Solve<br><span class="axd-accent">Real Problems.</span>',
			'paras'     => array( 'We create staff portals, booking and request systems, workflow applications, and integrations. Where AI adds clear value, our AI Consulting team helps plan it with the right safeguards.' ),
			'pills'     => array( 'Internal Portals', 'Workflow Automation', 'System Integrations', 'Cloud Applications', 'AI-Powered Features' ),
			'img'       => 'feature-apps.webp',
			'alt'       => 'AI brain connected to reporting, automation, code, cloud and workflow panels',
			'img_class' => 'is-fade-soft',
		),
		'services'         => array(
			'eyebrow' => 'What’s Included',
			'title'   => 'Software Built Around <span class="axd-grad">Your Operations</span>',
			'cards'   => array(
				array( 'code', 'blue', 'Custom Software', array( 'Staff portals and internal tools', 'Request, booking and approval systems', 'Secure, role-based access' ) ),
				array( 'repeat', 'purple', 'Process Automation', array( 'Replace manual, repetitive steps', 'Automated notifications and approvals', 'Digital forms and workflows' ) ),
				array( 'link', 'blue', 'Systems Integration', array( 'Connect applications and data', 'APIs and data exchange', 'Reduce duplicate data entry' ) ),
				array( 'network', 'purple', 'Cloud Applications', array( 'Cloud-hosted, accessible anywhere', 'Mobile-friendly interfaces', 'Scalable as you grow' ) ),
			),
		),
		'related'          => 'custom-applications',
		'who'              => array(
			'eyebrow' => 'Who It’s For',
			'title' => 'When Off-the-Shelf <span class="axd-grad">Doesn’t Fit</span>',
			'paras' => array(
				'Custom software makes sense when your team relies on spreadsheets, email and manual steps to run a process that matters, or when the tools you already pay for don’t talk to each other.',
				'We build web applications, staff portals, request and booking systems, and automated workflows for businesses, healthcare organizations, nonprofits and legal teams, and we connect them to the systems you already use.',
				'Based in South Florida, we support organizations in Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.',
			),
			'checks' => array( 'Replace spreadsheets and paper forms', 'Automate approvals and notifications', 'Connect separate systems', 'Give staff one place to work' ),
		),
		'faq'              => array(
			array(
				'How do we know if we need custom software?',
				'If a process depends on spreadsheets, re-typing data or chasing approvals by email, it is worth a conversation. Sometimes configuring a tool you already have is the better answer, and we’ll tell you so.',
			),
			array( 'Can a custom application connect to our existing tools?', 'In most cases, yes. We integrate with common platforms through their APIs or data exports.' ),
			array( 'Who owns the application?', 'You do. We document what we build so your organization isn’t locked in.' ),
			array( 'What happens after launch?', 'We provide support and improvements as your needs change.' ),
		),
		'links'            => array(
			array( 'Healthcare', '/healthcare/' ),
			array( 'Nonprofits', '/nonprofits/' ),
			array( 'Legal', '/legal/' ),
			array( 'Business & Professional Services', '/business-professional-services/' ),
		),
	)
);
