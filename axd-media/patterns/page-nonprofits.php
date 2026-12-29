<?php
/**
 * Title: Page: Nonprofits
 * Slug: axd-media/page-nonprofits
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Nonprofit and community health technology page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_hero(
	array(
		'eyebrow'   => 'Nonprofits & Community Health',
		'title'     => 'Technology That Keeps<br>Your Team <span class="axd-grad">Mission-Focused.</span>',
		'lead'      => 'IT solutions designed to improve efficiency and drive impact, so your staff spends less time fighting systems and more time serving your community.',
		'buttons'   => array(
			array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
			array( 'How We Help', '#help', 'is-style-outline' ),
		),
		'img'       => 'nonprofits-hero.webp',
		'alt'       => 'Hands stacked together in front of paper cut-out figures holding hands around a heart',
		'img_class' => 'is-framed',
	)
);

$axd_left  = axd_b_p( 'Our Experience', 'axd-eyebrow has-rule' );
$axd_left .= axd_b_h( 2, 'We Understand<br><span class="axd-grad">the Nonprofit World</span>' );
$axd_left .= axd_s_statcards(
	array(
		array(
			'num'  => '20+',
			'text' => 'Years working with nonprofits and community health centers',
		),
		array(
			'num'  => 'Many',
			'text' => 'Federally Qualified Health Centers (FQHCs) partnered with nationwide',
		),
	)
);
$axd_right  = axd_b_p( 'For more than 20 years, our team has worked alongside nonprofit organizations and community health centers, partnering with many FQHCs across the country. That experience gives us a deep understanding of the challenges nonprofits face: limited resources, complex reporting requirements, and the need for reliable, cost-effective technology that truly supports the mission.', 'axd-body' );
$axd_right .= axd_b_p( 'We work closely with executive leadership, clinical teams, and administrative staff to address real operational challenges. From in-depth assessments to practical, budget-conscious solutions, every approach is rooted in improving efficiency while staying aligned with your organization’s goals and mission.', 'axd-body' );
echo axd_s_section( axd_b_cols( array( $axd_left, $axd_right ), 'axd-split is-top' ) );

echo axd_s_section(
	axd_s_head( 'How We Help', 'Solutions for <span class="axd-grad">Real Challenges</span>', 'Technology that supports people, not complicates their work.' )
	. axd_s_tiles(
		array(
			array( 'dollar', 'blue', 'Limited Resources', 'Budget-conscious solutions that make the most of every dollar and every staff hour, without cutting corners on reliability.' ),
			array( 'file-chart', 'purple', 'Complex Reporting', 'Grant, funder, and compliance reporting built on structured, reliable data your leadership and staff can trust.' ),
			array( 'shield-check', 'blue', 'Reliable Technology', 'Stable infrastructure and responsive support, so technology never stands between your team and the people you serve.' ),
		)
	),
	'is-alt',
	'help'
);

echo axd_s_quote_split(
	array(
		'quote'   => 'Technology should support people, not complicate their work.',
		'small'   => 'Every solution is designed to reduce friction, increase productivity, and let teams focus on what matters most: serving their communities.',
		'eyebrow' => 'Collaboration',
		'title'   => 'Built With Your<br><span class="axd-grad">Front-Line Staff</span>',
		'body'    => 'The people who use your systems every day see the pain points that often go unseen. By involving them in design and implementation, we create solutions that don’t just work on paper; they work in real-world environments.',
		'checks'  => array( 'Improving workflows', 'Strengthening infrastructure', 'Enhancing reporting capabilities', 'Implementing new systems' ),
	)
);

echo axd_s_feature(
	array(
		'eyebrow' => 'Data & Reporting',
		'title'   => 'Data That Tells<br><span class="axd-accent">Your Story.</span>',
		'paras'   => array(
			'Funding, grants, and program success depend on the ability to capture, track, and report meaningful data. Your data is more than numbers. It’s the story of the patients served, the services delivered, and the impact made in your community.',
			'We build structured, reliable data repositories, integrate systems, and develop dashboards and reports that create a single source of truth for leadership and staff.',
		),
		'pills'   => array( 'Data repositories', 'System integrations', 'Dashboards & reports', 'Grant reporting' ),
		'buttons' => array( array( 'Explore Data Analytics', '/data-analytics-dashboards/', 'is-style-white has-arrow' ) ),
		'img'     => 'home-hero-laptop.webp',
		'alt'     => 'Laptop showing an AXD dashboard',
	)
);

// Experience and service area.
echo axd_s_textcols(
	array(
		'eyebrow' => 'Our Experience',
		'title'   => 'Technology That Respects <span class="axd-grad">Your Budget</span>',
		'paras'   => array(
			'We help nonprofit and community organizations report to funders, serve clients more efficiently and keep their technology dependable without overspending.',
			'Our work ranges from grant and program reporting dashboards to websites with digital intake, custom applications and day-to-day IT guidance, including making the most of nonprofit licensing programs such as Microsoft 365 for nonprofits.',
			'We work with nonprofits across South Florida, including Miami, Broward County, Fort Lauderdale and Weston, and with mission-driven organizations nationwide.',
		),
		'checks'  => array(
			'Grant and program reporting',
			'Board-ready dashboards',
			'Websites and digital intake',
			'Dependable, affordable IT',
		),
		'extra'   => 'is-alt',
	)
);

// AI in this industry: potential use cases, kept separate from delivered work.
echo axd_s_ai_industry(
	array(
		'title'     => 'AI That Gives Your Team <span class="axd-grad">Time Back</span>',
		'intro'     => 'Small teams carry a lot. Used carefully, AI can take on routine writing and analysis so staff can focus on the people you serve.',
		'uses'      => array(
			array( 'file-chart', 'Grant Writing Support', 'Draft first versions of grant narratives and reports from your own program data, for staff to edit and verify.' ),
			array( 'chart-line', 'Program Insights', 'Summarize program outcomes and trends for board meetings and funder updates.' ),
			array( 'repeat', 'Intake & Follow-Up', 'Automate routine intake, scheduling and follow-up messages, with staff in the loop.' ),
			array( 'team', 'Staff Productivity', 'Use AI assistants safely for research, writing and planning, within clear guidelines.' ),
		),
		'guard'     => array(
			'title' => 'Safeguards we plan for',
			'items' => array(
				'Keep client and donor information out of public AI tools',
				'Verify every figure before it reaches a funder',
				'Simple, written acceptable-use guidelines',
				'Training so staff use AI confidently',
			),
		),
		'delivered' => 'We’ve delivered nonprofit reporting and digital tools, such as the <a href="/projects/connected-reporting-platform/">Legal Services Reporting &amp; Analytics Platform</a> for Florida Health Justice Project. These solutions don’t use AI; they give your data the structure AI depends on.',
	)
);

// Related projects.
echo axd_s_section(
	axd_s_head( 'Related Work', 'Projects for <span class="axd-grad">Nonprofits</span>' )
	. axd_b_shortcode( '[axd_projects count="3" industry="nonprofit"]' )
	. axd_b_buttons( array( array( 'View All Projects', '/our-work/', 'is-style-outline has-arrow' ) ), 'axd-center' ),
	'is-tight-top'
);

// FAQ.
echo axd_s_faq( array(
		array( 'Can you help us report to multiple funders?', 'Yes. We organize your program and financial data so each funder’s report draws from the same trusted source.' ),
		array( 'Can you work within a tight budget?', 'Yes. We recommend practical, phased solutions and help you take advantage of nonprofit licensing programs where they apply.' ),
		array( 'Can you build a website with online intake?', 'Yes. We build accessible websites with guided, step-by-step intake forms.' ),
		array( 'Is AI appropriate for a small nonprofit?', 'It can be. Start with low-risk tasks like drafting and summarizing, keep sensitive client information out of public tools, and set simple guidelines.' ),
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
