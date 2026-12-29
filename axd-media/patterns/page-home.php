<?php
/**
 * Title: Page: Home
 * Slug: axd-media/page-home
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: The AXD Media home page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// Hero: brand statement with the animated AI hub.
$axd_hub = str_replace(
	array( '{{IMG800}}', '{{IMG}}' ),
	array( axd_img( 'hero-home-800.webp' ), axd_img( 'hero-home.webp' ) ),
	(string) file_get_contents( get_theme_file_path( 'inc/hub.html' ) ) // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
);
$axd_left  = axd_b_p( 'Technology &amp; AI Consulting · South Florida', 'axd-eyebrow is-light has-rule' );
$axd_left .= axd_b_h( 1, '<span class="axd-h-t">Technology.</span> <span class="axd-h-i">Intelligence.</span> <span class="axd-h-n">Innovation.</span>', 'axd-statement' );
$axd_left .= axd_b_p( 'Empowering organizations through strategic technology consulting, artificial intelligence, data analytics and custom digital solutions.', 'axd-lead' );
$axd_left .= axd_b_buttons(
	array(
		array( 'Schedule a Consultation', '/contact/', 'has-arrow' ),
		array( 'Explore AI Consulting', '/ai-consulting-strategy/', 'is-style-glass' ),
	)
);
$axd_hero  = axd_b_cols( array( $axd_left, axd_b_html( '<div class="axd-hub-wrap">' . $axd_hub . '</div>' ) ) );
$axd_hero .= axd_b_list(
	array( 'IT strategy', 'Business intelligence', 'Custom software', 'Process automation', 'Cloud &amp; integration', 'Cybersecurity', 'Websites &amp; digital', 'AI consulting' ),
	'axd-capstrip'
);
echo axd_b_group( axd_b_group( $axd_hero, 'axd-hero2', 'div', 'constrained' ), 'axd-hero2-shell' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

// Solutions.
$axd_sol = array(
	array( 'sparkle', 'AI Consulting &amp; Strategy', 'Readiness assessments, platform selection, implementation, governance and training.', '/ai-consulting-strategy/', true ),
	array( 'chart-line', 'Data Analytics &amp; Business Intelligence', 'Power BI dashboards, reporting and AI-assisted decision support.', '/data-analytics-dashboards/', false ),
	array( 'code', 'Custom Applications &amp; Automation', 'Custom software, process automation and systems integration.', '/custom-applications-ai/', false ),
	array( 'monitor', 'Websites &amp; Digital Solutions', 'Modern websites, e-commerce and online booking platforms.', '/website-development/', false ),
	array( 'shield-check', 'IT Strategy, Cloud &amp; Security', 'Technology planning, managed support, cloud and cybersecurity.', '/it-support-consulting/', false ),
);
$axd_grid = '';
foreach ( $axd_sol as $axd_s ) {
	$axd_card  = axd_b_icon( $axd_s[0], $axd_s[4] ? 'white' : 'blue', 'is-sm' );
	$axd_card .= axd_b_h( 3, '<a href="' . esc_url( $axd_s[3] ) . '">' . $axd_s[1] . '</a>' );
	$axd_card .= axd_b_p( esc_html( $axd_s[2] ) );
	$axd_card .= axd_b_p( 'Learn more →', 'axd-more' );
	$axd_grid .= axd_b_group( $axd_card, $axd_s[4] ? 'axd-sol is-featured' : 'axd-sol' );
}
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Our Solutions', 'Five Ways We Help Organizations <span class="axd-grad">Move Forward</span>', 'Strategy, data, software, digital and infrastructure, connected by one team that understands how your organization works.' )
	. axd_b_group( $axd_grid, 'axd-sols' ),
	'',
	'solutions'
);

// AI spotlight.
$axd_ai_l  = axd_b_p( 'AI Consulting', 'axd-eyebrow is-light has-rule' );
$axd_ai_l .= axd_b_h( 2, 'Put AI to Work, <span class="axd-accent">Responsibly.</span>' );
$axd_ai_l .= axd_b_p( 'Find where AI can genuinely help, choose the right platform, and roll it out with the policies and training your team needs.' );
$axd_ai_l .= axd_b_list( array( 'ChatGPT', 'OpenAI API', 'Claude', 'Anthropic API', 'Microsoft Copilot', 'Microsoft 365', 'Power BI' ), 'axd-pills' );
$axd_ai_l .= axd_b_buttons( array( array( 'Explore AI Consulting', '/ai-consulting-strategy/', 'is-style-white has-arrow' ) ) );
$axd_ai_r  = '';
foreach ( array(
	array( 'Readiness &amp; strategy', 'Assess your data, systems and processes, then prioritize the use cases worth pursuing first.' ),
	array( 'Implementation &amp; integration', 'Deploy AI tools and connect them to the systems your team already uses.' ),
	array( 'Governance &amp; adoption', 'Privacy, security and acceptable-use policies, plus training so people use AI well.' ),
) as $axd_p ) {
	$axd_ai_r .= axd_b_group( axd_b_p( $axd_p[0], 'axd-aipoint__title' ) . axd_b_p( esc_html( $axd_p[1] ) ), 'axd-aipoint' );
}
echo axd_s_section( axd_b_group( axd_b_cols( array( $axd_ai_l, $axd_ai_r ) ), 'axd-aiband' ), 'is-tight-top' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

// Featured work: newest projects, updated automatically.
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Featured Work', 'Real Solutions for <span class="axd-grad">Real Organizations</span>', 'A selection of recent projects for businesses, healthcare organizations, nonprofits and legal teams.' )
	. axd_b_shortcode( '[axd_projects count="3"]' )
	. axd_b_buttons( array( array( 'View All Projects', '/our-work/', 'is-style-outline has-arrow' ) ), 'axd-center' ),
	'is-tight-top'
);

// Industries.
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Industries', 'Experience Where <span class="axd-grad">It Matters</span>', 'We work with organizations of every size, with deep experience in regulated and mission-driven environments.' )
	. axd_s_tiles(
		array(
			array( 'heart', 'blue', 'Healthcare', 'Quality, compliance and reporting solutions that protect patient privacy.', '/healthcare/' ),
			array( 'team', 'purple', 'Nonprofits', 'Cost-effective technology and grant reporting that keep teams mission-focused.', '/nonprofits/' ),
			array( 'scale', 'blue', 'Legal', 'Case management analytics and digital intake for legal organizations.', '/legal/' ),
			array( 'building', 'purple', 'Business &amp; Professional Services', 'IT, automation and digital solutions for growing organizations.' ),
			array( 'globe', 'blue', 'Tourism &amp; Hospitality', 'Booking platforms and digital experiences for travel businesses.' ),
		),
		5
	),
	'is-alt'
);

// How we work + why AXD.
$axd_steps = '';
foreach ( array(
	array( 'Listen &amp; Assess', 'Understand your goals, workflows and the pain points that slow your team down.' ),
	array( 'Plan &amp; Design', 'Recommend practical, budget-conscious solutions that fit how you operate.' ),
	array( 'Build &amp; Implement', 'Develop, integrate and roll out, with the people who will use it every day.' ),
	array( 'Support &amp; Improve', 'Stay with you after launch with support, guidance and continuous improvement.' ),
) as $axd_st ) {
	$axd_steps .= axd_b_group( axd_b_h( 3, $axd_st[0] ) . axd_b_p( esc_html( $axd_st[1] ) ), 'axd-step' );
}
$axd_why = '';
foreach ( array(
	array( '25+ years', 'of technology industry experience' ),
	array( 'One partner', 'for strategy, data, software and IT' ),
	array( 'Practical', 'solutions sized to your budget and team' ),
	array( 'Secure', 'privacy and security built into every project' ),
) as $axd_w ) {
	$axd_why .= axd_b_group( axd_b_p( esc_html( $axd_w[0] ), 'axd-why__big' ) . axd_b_p( esc_html( $axd_w[1] ) ), 'axd-why' );
}
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'How We Work', 'From First Conversation to <span class="axd-grad">Ongoing Support</span>' )
	. axd_b_group( $axd_steps, 'axd-steps4' )
	. axd_b_group( $axd_why, 'axd-whys' )
);

// CTA.
echo axd_s_cta( 'Have a project, challenge or idea? Let’s talk about how AXD Media can help.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
