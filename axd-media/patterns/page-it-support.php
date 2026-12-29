<?php
/**
 * Title: Page: IT Strategy, Cloud & Security
 * Slug: axd-media/page-it-support
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: IT Strategy, Cloud & Security page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

echo axd_s_solution_page( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.
	array(
		'hero'             => array(
			'eyebrow' => 'IT Strategy, Cloud & Security',
			'title'   => 'Technology Strategy and Support <span class="axd-grad">You Can Rely On.</span>',
			'lead'    => 'Technology should help your business move forward, not slow it down. We provide technology planning, responsive support, cloud solutions, and security guidance to keep your systems dependable and your team productive.',
			'buttons' => array(
				array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
				array( 'Open Support Case', '/support/', 'is-style-outline' ),
			),
			'img'     => 'hero-it.webp',
			'alt'     => 'IT support specialist with a headset working at dual monitors',
		),
		'approach'         => array(
			'eyebrow' => 'Our Approach',
			'title'   => 'Support That Understands<br><span class="axd-grad">Your Business</span>',
			'img'     => 'approach-it.webp',
			'alt'     => 'Illustration of a continuous support workflow connecting team, planning, checklists and reporting',
			'body'    => 'We look beyond individual technical issues to understand your environment, daily operations, and long-term needs. Our approach combines hands-on assistance with clear recommendations and proactive planning.',
			'steps'   => array( 'Understand your environment and operations', 'Provide hands-on assistance', 'Recommend and plan proactively' ),
		),
		'challenges_title' => 'Solutions for Real <span class="axd-grad">IT Challenges</span>',
		'challenges'       => array(
			array( 'wrench', 'blue', 'Recurring IT Issues', 'Address everyday problems and identify underlying causes.' ),
			array( 'staff', 'purple', 'Limited Internal Resources', 'Give your team access to experienced technical support and guidance.' ),
			array( 'network', 'blue', 'Complex Vendor Relationships', 'Coordinate providers and help ensure services meet your needs.' ),
		),
		'collab'           => array(
			'quote'   => 'Technology should help your business move forward, not slow it down.',
			'eyebrow' => 'Collaboration',
			'title'   => 'A Partner Your<br><span class="axd-grad">Team Can Reach</span>',
			'body'    => 'We work with staff, leadership, and technology vendors to resolve issues, plan improvements, and keep everyone informed.',
			'checks'  => array( 'Staff support', 'Leadership planning', 'Vendor coordination', 'Everyone kept informed' ),
		),
		'feature'          => array(
			'eyebrow'   => 'Ongoing Support',
			'title'     => 'Keeping Your<br><span class="axd-accent">Technology Working.</span>',
			'paras'     => array( 'From help desk support to infrastructure oversight, system reviews, and security coordination, we help your organization maintain reliable technology.' ),
			'pills'     => array( 'IT Planning', 'Help Desk', 'Microsoft 365 & Azure', 'Network Oversight', 'Cybersecurity' ),
			'img'       => 'feature-it.webp',
			'alt'       => 'IT support specialist with a headset beside support, security, cloud and settings icons',
			'img_class' => 'is-fade',
		),
		'services'         => array(
			'eyebrow' => 'What’s Included',
			'title'   => 'IT, Cloud and Security, <span class="axd-grad">Covered</span>',
			'cards'   => array(
				array( 'compass', 'blue', 'IT Strategy & Advisory', array( 'Technology planning and roadmaps', 'Budgeting and vendor selection', 'Leadership guidance' ) ),
				array( 'headset', 'purple', 'Managed Support', array( 'Help desk for your staff', 'Device and account management', 'Vendor coordination' ) ),
				array( 'network', 'blue', 'Cloud & Infrastructure', array( 'Microsoft 365, Azure and Google Workspace', 'Networks (Cisco, Ubiquiti)', 'Migrations and setup' ) ),
				array( 'shield-check', 'purple', 'Cybersecurity & Governance', array( 'Security reviews and multi-factor sign-in', 'Backup and recovery planning', 'Policies and staff awareness' ) ),
			),
		),
		'who'              => array(
			'eyebrow' => 'Who It’s For',
			'title' => 'IT Leadership Without <span class="axd-grad">a Full Department</span>',
			'paras' => array(
				'Growing organizations need dependable technology and someone who can plan ahead, but not every organization needs a full-time IT department. We provide IT strategy consulting, managed support and security guidance for businesses, health centers, nonprofits and legal organizations.',
				'Our work spans Microsoft 365 and Azure, Google Workspace, networks, backup and recovery, and cybersecurity, with clear recommendations your leadership can act on.',
				'Based in South Florida, we support organizations in Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.',
			),
			'checks' => array( 'Technology planning and budgeting', 'Microsoft 365 and cloud setup', 'Cybersecurity reviews and multi-factor sign-in', 'Backup and recovery planning' ),
		),
		'faq'              => array(
			array( 'Do you offer ongoing support or one-time projects?', 'Both. Some clients need a technology plan or a migration; others want ongoing support and advice.' ),
			array( 'Can you work alongside our existing IT provider?', 'Yes. We often coordinate with vendors and internal staff.' ),
			array(
				'Where should a small business start with cybersecurity?',
				'Usually with multi-factor sign-in, reliable backups, up-to-date devices and staff awareness. We review your setup and set priorities.',
			),
			array( 'Do you support organizations outside South Florida?', 'Yes. Much of our work is done remotely for clients nationwide.' ),
		),
		'links'            => array(
			array( 'Healthcare', '/healthcare/' ),
			array( 'Nonprofits', '/nonprofits/' ),
			array( 'Legal', '/legal/' ),
			array( 'Business & Professional Services', '/business-professional-services/' ),
		),
	)
);
