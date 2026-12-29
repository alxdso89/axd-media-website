<?php
/**
 * Title: Page: Business & Professional Services
 * Slug: axd-media/page-business
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Industry page for small and midsize businesses, professional firms and hospitality.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_hero(
	array(
		'eyebrow'   => 'Business & Professional Services',
		'title'     => 'Technology That Helps Your <span class="axd-grad">Business Grow.</span>',
		'lead'      => 'Technology consulting, AI, automation, data and digital solutions for small and midsize businesses, professional service firms, and tourism and hospitality companies, without the cost of a full in-house team.',
		'buttons'   => array(
			array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
			array( 'See Our Work', '#work', 'is-style-outline' ),
		),
		'img'       => 'featured-devices.webp',
		'alt'       => 'Business applications shown on a laptop, tablet and monitors',
		'img_class' => 'is-wide',
	)
);

echo axd_s_textcols(
	array(
		'eyebrow' => 'Who We Help',
		'title'   => 'A Technology Partner for <span class="axd-grad">Growing Businesses</span>',
		'paras'   => array(
			'Growing businesses run into the same technology problems: manual processes that eat time, systems that don’t talk to each other, reports that take days to assemble, and websites that no longer reflect the business.',
			'AXD Media works as your technology partner, from planning and AI strategy to building the applications, dashboards and websites you need, and keeping your systems secure and dependable.',
			'Based in South Florida, we work with businesses in Miami, Broward County, Fort Lauderdale and Weston, and with clients nationwide.',
		),
		'checks'  => array( 'Small and midsize businesses', 'Professional service firms', 'Tourism and hospitality', 'Commercial and service companies' ),
	)
);

echo axd_s_section(
	axd_s_head( 'How We Help', 'Everything Your Business Needs, <span class="axd-grad">One Partner</span>' )
	. axd_s_tiles(
		array(
			array( 'compass', 'blue', 'Technology Consulting & Planning', 'A clear technology plan and budget, aligned with where your business is going.', '/it-support-consulting/' ),
			array( 'sparkle', 'purple', 'AI Consulting & Implementation', 'Find practical uses for AI, choose the right tools and roll them out safely.', '/ai-consulting-strategy/' ),
			array( 'repeat', 'blue', 'Business Process Automation', 'Replace manual steps, approvals and re-typing with automated workflows.', '/custom-applications-ai/' ),
			array( 'link', 'purple', 'Custom Applications & Integration', 'Portals, booking and request systems connected to the tools you already use.', '/custom-applications-ai/' ),
			array( 'chart-line', 'blue', 'Business Intelligence & Reporting', 'Power BI dashboards that show sales, operations and finances at a glance.', '/data-analytics-dashboards/' ),
			array( 'monitor', 'purple', 'Websites & Digital Experiences', 'Professional websites, e-commerce and online booking that win new customers.', '/website-development/' ),
			array( 'shield-check', 'blue', 'Cloud Solutions & Cybersecurity', 'Microsoft 365, cloud services, backups and security that protect your business.', '/it-support-consulting/' ),
			array( 'headset', 'purple', 'Ongoing Support', 'A team you can call for help, advice and improvements as you grow.', '/it-support-consulting/' ),
		),
		4
	),
	'is-alt'
);

echo axd_s_ai_industry(
	array(
		'title'     => 'AI That Works for <span class="axd-grad">Your Business</span>',
		'intro'     => 'AI can help a small team do more, from answering customers faster to understanding the numbers behind the business.',
		'uses'      => array(
			array( 'headset', 'Customer Communication', 'Draft replies to common customer questions and summarize inquiries so your team responds faster.' ),
			array( 'chart-line', 'Sales & Operations Insights', 'Ask questions of your business data in plain language and get summaries for planning meetings.' ),
			array( 'repeat', 'Back-Office Automation', 'Extract information from forms and emails, and reduce repetitive data entry.' ),
			array( 'team', 'Staff Productivity', 'Roll out Microsoft Copilot or ChatGPT with guidelines, so staff use AI safely and well.' ),
		),
		'guard'     => array(
			'title' => 'Safeguards we plan for',
			'items' => array( 'Business-grade tools that protect your data', 'Clear rules on what information may be used', 'Human review of anything sent to customers', 'Training and simple written guidelines' ),
		),
		'delivered' => 'We’ve delivered websites, booking platforms and custom applications for businesses, such as <a href="/projects/higher-life-executive-car-rental-platform/">Higher Life</a>, <a href="/projects/blue-chip-solutions-360-website/">Blue Chip Solutions 360</a> and <a href="/projects/serenity-crown-tours-tourism-website-online-booking-platform/">Serenity Crown Tours</a>. These projects don’t use AI; AI consulting is a new service we plan with each client.',
	)
);

echo axd_s_section(
	axd_s_head( 'Our Work', 'Projects for <span class="axd-grad">Businesses</span>' )
	. axd_b_shortcode( '[axd_projects count="6" industry="business,tourism-hospitality"]' )
	. axd_b_buttons( array( array( 'View All Projects', '/our-work/', 'is-style-outline has-arrow' ) ), 'axd-center' ),
	'is-tight-top',
	'work'
);

echo axd_s_faq(
	array(
		array( 'Do we need a big budget to work with you?', 'No. We scope projects to your goals and budget, and often start with a focused first phase.' ),
		array( 'Can you replace our spreadsheets with a real system?', 'Yes. We build custom applications and automated workflows that replace spreadsheets and email chains.' ),
		array( 'Do you build booking and e-commerce websites?', 'Yes. We’ve built online booking platforms, subscription e-commerce and bilingual websites for businesses.' ),
		array( 'Can you be our ongoing technology partner?', 'Yes. Many businesses work with us for planning, support and improvements over time.' ),
	)
);

echo axd_s_section( axd_b_buttons( array( array( 'Schedule a Consultation', '/contact/', 'has-arrow' ) ), 'axd-center' ), 'is-tight-top' );
