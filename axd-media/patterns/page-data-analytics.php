<?php
/**
 * Title: Page: Data Analytics & Dashboards
 * Slug: axd-media/page-data-analytics
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Data Analytics & Dashboards solution page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

echo axd_s_solution_page( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.
	array(
		'hero'             => array(
			'eyebrow' => 'Data Analytics & Business Intelligence',
			'title'   => 'Turn Your Data Into <span class="axd-grad">Decisions That Matter.</span>',
			'lead'    => 'Bring information from different systems together and make it easier to understand. We build business intelligence dashboards and reports, including AI-assisted insights, that help your team monitor performance, identify trends, and take action with confidence.',
			'buttons' => array(
				array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
				array( 'View Our Work', '/our-work/', 'is-style-outline' ),
			),
			'img'     => 'hero-da.webp',
			'alt'     => 'Analytics dashboard with KPI cards, trend charts and reports',
		),
		'approach'         => array(
			'eyebrow' => 'Our Approach',
			'title'   => 'Clarity Behind<br><span class="axd-grad">Every Number</span>',
			'img'     => 'approach-da.webp',
			'alt'     => 'Illustration of a dashboard with rising charts, data and goal icons',
			'body'    => 'We start by understanding your operations, the questions your leadership needs answered, and where your data lives. Then we organize the information and build reports that are useful in day-to-day decisions.',
			'steps'   => array( 'Understand your operations and questions', 'Organize information from your systems', 'Build reports for day-to-day decisions' ),
		),
		'challenges_title' => 'Solutions for Real <span class="axd-grad">Reporting Challenges</span>',
		'challenges'       => array(
			array( 'database', 'blue', 'Disconnected Data', 'Bring information from multiple systems into a more reliable reporting view.' ),
			array( 'table', 'purple', 'Manual Reporting', 'Reduce repetitive spreadsheets and time spent preparing reports.' ),
			array( 'eye', 'blue', 'Limited Visibility', 'Make key measures easier to track across teams and programs.' ),
		),
		'collab'           => array(
			'quote'   => 'Reports should answer real questions and help your team take action.',
			'eyebrow' => 'Collaboration',
			'title'   => 'Built Around<br><span class="axd-grad">Your Questions</span>',
			'body'    => 'We work with leadership and frontline staff to define meaningful KPIs, validate results, and build reporting tools people can actually use.',
			'checks'  => array( 'Leadership input', 'Frontline staff input', 'Meaningful KPIs', 'Validated results' ),
		),
		'feature'          => array(
			'eyebrow'   => 'Dashboards & Reporting',
			'title'     => 'Reporting That<br><span class="axd-accent">Tells Your Story.</span>',
			'paras'     => array( 'From operational dashboards to financial and grant reporting, we help your organization turn complex information into clear, useful insights.' ),
			'pills'     => array( 'Power BI Dashboards', 'KPI Tracking', 'Data Integration', 'Grant & Financial Reporting', 'AI-Assisted Insights' ),
			'img'       => 'feature-da.webp',
			'alt'       => 'Operations dashboard with appointments, calls answered, no-show rate and satisfaction metrics',
			'img_class' => 'is-fade-late',
		),
		'services'         => array(
			'eyebrow' => 'What’s Included',
			'title'   => 'Business Intelligence, <span class="axd-grad">End to End</span>',
			'cards'   => array(
				array( 'chart-line', 'blue', 'Dashboards & Reporting', array( 'Interactive Power BI dashboards', 'KPI and performance tracking', 'Financial, grant and program reporting' ) ),
				array( 'database', 'purple', 'Data Integration', array( 'Connecting data from separate systems', 'Data repositories and models', 'Automated data refresh' ) ),
				array( 'sparkle', 'blue', 'AI-Assisted Insights', array( 'Power BI Copilot and natural-language questions', 'Trend and anomaly spotting', 'Decision support for leadership' ) ),
				array( 'shield-check', 'purple', 'Data Governance', array( 'Role-based access to reports', 'Data quality checks', 'Clear definitions for every measure' ) ),
			),
		),
		'related'          => 'dashboards-reporting',
		'who'              => array(
			'eyebrow' => 'Who It’s For',
			'title' => 'Reporting Built for <span class="axd-grad">Decision-Makers</span>',
			'paras' => array(
				'Power BI consulting from AXD Media helps leadership teams, program managers and finance staff see what is happening across their organization without assembling spreadsheets by hand.',
				'We work with health centers, nonprofits, legal service organizations and growing businesses, connecting the systems they already use, such as electronic health records, case management platforms like LegalServer, finance systems and Microsoft 365, into dashboards people trust.',
				'Based in South Florida, we support organizations in Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.',
			),
			'checks' => array( 'Executive and board dashboards', 'Program and grant reporting', 'Operational and quality measures', 'Financial performance tracking' ),
		),
		'faq'              => array(
			array(
				'Do we need to replace our current systems to get better reporting?',
				'No. Most projects connect to the systems you already use and bring the data together in Power BI.',
			),
			array(
				'What do we need to get started with Power BI?',
				'Usually a Microsoft 365 account, access to your data sources and a short list of the questions leadership needs answered. We help with licensing and setup.',
			),
			array( 'Can dashboards update automatically?', 'Yes. Where your data sources allow it, reports refresh on a schedule so people always see current information.' ),
			array( 'Who can see the data?', 'Access is set by role, so each person sees only the reports and records appropriate to them.' ),
		),
		'links'            => array(
			array( 'Healthcare', '/healthcare/' ),
			array( 'Nonprofits', '/nonprofits/' ),
			array( 'Legal', '/legal/' ),
			array( 'Business & Professional Services', '/business-professional-services/' ),
		),
	)
);
