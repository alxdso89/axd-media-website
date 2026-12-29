<?php
/**
 * Title: Page: Websites & Digital Solutions
 * Slug: axd-media/page-website-development
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Websites & Digital Solutions page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

echo axd_s_solution_page( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.
	array(
		'hero'             => array(
			'eyebrow' => 'Websites & Digital Solutions',
			'title'   => 'Websites That Make a <span class="axd-grad">Strong First Impression.</span>',
			'lead'    => 'Your website should represent your organization clearly and make it easy for people to find what they need. We build modern, responsive websites that balance design, performance, accessibility, and easy content management.',
			'buttons' => array(
				array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
				array( 'View Our Work', '/our-work/', 'is-style-outline' ),
			),
			'img'     => 'hero-web.webp',
			'alt'     => 'Responsive AXD Media website shown on a desktop monitor and a phone',
		),
		'approach'         => array(
			'eyebrow' => 'Our Approach',
			'title'   => 'More Than a<br><span class="axd-grad">Good-Looking Website</span>',
			'img'     => 'approach-web.webp',
			'alt'     => 'Illustration of a layered site structure with search, team, settings and analytics icons',
			'body'    => 'We learn about your audience, goals, and content before planning the layout. Every page is designed to guide visitors, support your message, and work well across desktop and mobile devices.',
			'steps'   => array( 'Learn your audience, goals, and content', 'Plan a layout that guides visitors', 'Design for desktop and mobile' ),
		),
		'challenges_title' => 'Solutions for Real <span class="axd-grad">Website Challenges</span>',
		'challenges'       => array(
			array( 'sparkle', 'blue', 'Outdated Design', 'Give your organization a modern and credible online presence.' ),
			array( 'compass', 'purple', 'Difficult Navigation', 'Help visitors find services, information, and next steps.' ),
			array( 'pencil', 'blue', 'Hard-to-Manage Content', 'Make routine updates easier for your staff.' ),
		),
		'collab'           => array(
			'quote'   => 'Your website should make it easy for people to find what they need.',
			'eyebrow' => 'Collaboration',
			'title'   => 'Your Brand,<br><span class="axd-grad">Your Voice</span>',
			'body'    => 'We work with your team to shape the site structure, visuals, and messaging so the finished website feels like your organization.',
			'checks'  => array( 'Site structure', 'Visuals', 'Messaging', 'Desktop and mobile ready' ),
		),
		'feature'          => array(
			'eyebrow'   => 'Beyond Launch',
			'title'     => 'Designed to Work<br><span class="axd-accent">Beyond Launch.</span>',
			'paras'     => array( 'From WordPress websites to contact forms and digital intake experiences, we focus on practical tools that support your visitors and staff.' ),
			'pills'     => array( 'WordPress', 'E-commerce', 'Online Booking', 'Bilingual Sites', 'SEO & Accessibility' ),
			'img'       => 'feature-web.webp',
			'alt'       => 'Web developer beside code, mobile, cloud and checklist panels',
			'img_class' => 'is-fade',
		),
		'services'         => array(
			'eyebrow' => 'What’s Included',
			'title'   => 'Digital Solutions That <span class="axd-grad">Work for You</span>',
			'cards'   => array(
				array( 'monitor', 'blue', 'Website Design & Development', array( 'Custom, responsive WordPress websites', 'Clear structure and messaging', 'Easy content editing' ) ),
				array( 'dollar', 'purple', 'E-commerce & Booking', array( 'Online stores and subscriptions', 'Booking and reservation platforms', 'Secure online payments' ) ),
				array( 'globe', 'blue', 'Bilingual & Accessible', array( 'English and Spanish websites', 'Accessibility best practices', 'Search engine foundations' ) ),
				array( 'wrench', 'purple', 'Hosting & Care', array( 'Performance and security tuning', 'Updates and backups', 'Ongoing improvements' ) ),
			),
		),
		'related'          => 'websites',
		'who'              => array(
			'eyebrow' => 'Who It’s For',
			'title' => 'Websites That Work for <span class="axd-grad">Your Business</span>',
			'paras' => array(
				'Your website is often the first conversation a client has with your organization. We design and build WordPress websites, e-commerce stores and online booking platforms for small and midsize businesses, professional firms, nonprofits and hospitality companies.',
				'Many South Florida audiences prefer Spanish, so we also build bilingual English and Spanish sites. Every site is responsive, built with accessibility and search foundations in mind, and easy for your team to update.',
				'Based in South Florida, we support organizations in Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.',
			),
			'checks' => array( 'WordPress websites', 'E-commerce and subscriptions', 'Online booking and reservations', 'Bilingual English and Spanish sites' ),
		),
		'faq'              => array(
			array( 'Will we be able to update the website ourselves?', 'Yes. We build on WordPress with editable layouts and show your team how to make changes.' ),
			array(
				'Do you help with search engines?',
				'Every site includes search foundations: page titles and descriptions, fast loading, mobile-friendly layouts and structured data.',
			),
			array( 'Can you take over our existing website?', 'Yes. We can improve, maintain or rebuild an existing site.' ),
			array( 'Can you build a bilingual website?', 'Yes. We build English and Spanish websites, including language switching and translated navigation.' ),
		),
		'links'            => array(
			array( 'Healthcare', '/healthcare/' ),
			array( 'Nonprofits', '/nonprofits/' ),
			array( 'Legal', '/legal/' ),
			array( 'Business & Professional Services', '/business-professional-services/' ),
		),
	)
);
