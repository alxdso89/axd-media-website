<?php
/**
 * Title: Page: AI Consulting & Strategy
 * Slug: axd-media/page-ai-consulting
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: The AI Consulting & Strategy solution page.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// Hero.
echo axd_s_hero( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.
	array(
		'eyebrow'   => 'AI Consulting & Strategy',
		'title'     => 'Practical AI, Built Around <span class="axd-grad">How You Work.</span>',
		'lead'      => 'We help organizations understand where artificial intelligence can create real value, choose the right tools, and put AI to work safely, from first assessment to everyday use.',
		'buttons'   => array(
			array( 'Schedule an AI Consultation', '/contact/', 'has-arrow' ),
			array( 'Our Approach', '#approach', 'is-style-outline' ),
		),
		'img'       => 'feature-apps.webp',
		'alt'       => 'Glowing AI brain connected to analytics, settings, code, cloud and workflow panels',
		'img_class' => 'is-wide',
	)
);

// Introduction.
$axd_intro_l  = axd_b_p( 'Why AI, Why Now', 'axd-eyebrow has-rule' );
$axd_intro_l .= axd_b_h( 2, 'AI Should Solve <span class="axd-grad">Real Problems</span>' );
$axd_intro_r  = axd_b_p( 'AI is moving quickly, and most organizations are asking the same questions. Where should we start? Which tools are right for us? How do we protect our data?', 'axd-body' );
$axd_intro_r .= axd_b_p( 'AXD Media brings the same practical approach we use on every technology project. We start with your goals and workflows, identify where AI can genuinely help, and build a plan your team can adopt with confidence.', 'axd-body' );
echo axd_s_section( axd_b_cols( array( $axd_intro_l, $axd_intro_r ), 'axd-split is-top' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

// Services.
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'What We Help With', 'AI Services, From Strategy to <span class="axd-grad">Everyday Use</span>' )
	. axd_s_listcards(
		array(
			array( 'compass', 'blue', 'Strategy & Readiness', array( 'AI readiness assessments and strategic planning', 'Use-case discovery and prioritization', 'Business process analysis' ) ),
			array( 'layers', 'purple', 'Platforms & Implementation', array( 'AI platform evaluation, selection and implementation', 'AI tool rollout for teams, such as Microsoft Copilot, ChatGPT and Claude', 'AI integration with existing business systems' ) ),
			array( 'code', 'blue', 'Custom AI Solutions', array( 'AI-powered custom application development', 'Business process automation with AI', 'AI-powered data analytics, reporting and decision support' ) ),
			array( 'shield-check', 'purple', 'Governance & Adoption', array( 'AI governance, security, privacy and responsible use', 'Acceptable-use policies', 'Staff training and organizational adoption', 'Ongoing AI consulting and technology advisory' ) ),
		)
	),
	'is-alt'
);

// Use cases by department (potential, not delivered work).
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Where AI Helps', 'Practical Uses Across <span class="axd-grad">Your Organization</span>', 'Examples of where organizations commonly use AI. Every engagement starts by confirming which of these fit your goals, data and policies.' )
	. axd_s_tiles(
		array(
			array( 'headset', 'blue', 'Client & Patient Service', 'Draft replies to common questions, summarize long email threads, and route requests to the right person faster.' ),
			array( 'file-chart', 'purple', 'Reporting & Analysis', 'Ask questions of your data in plain language, summarize trends for leadership, and spot unusual results sooner.' ),
			array( 'repeat', 'blue', 'Operations', 'Turn meeting notes into action items, draft standard documents, and reduce repetitive data entry.' ),
			array( 'team', 'purple', 'Staff Productivity', 'Use Microsoft Copilot or ChatGPT safely for writing, research and planning, with clear guidelines.' ),
			array( 'shield-check', 'blue', 'Compliance Support', 'Organize policies and checklists, and prepare first drafts for human review, never final decisions.' ),
			array( 'code', 'purple', 'Custom AI Features', 'Add AI-powered search, summaries or classification to your own applications where it adds clear value.' ),
		),
		3
	)
);

// Approach.
$axd_steps = '';
foreach ( array(
	array( 'Assess', 'Review your goals, data, systems and processes to see where AI fits.' ),
	array( 'Prioritize', 'Rank opportunities by value, effort and risk, and pick a starting point.' ),
	array( 'Pilot', 'Test one focused use case with real users before committing further.' ),
	array( 'Implement', 'Roll out what works and connect it to the tools your team already uses.' ),
	array( 'Train & Adopt', 'Give people the skills and guidelines to use AI well in daily work.' ),
	array( 'Govern & Improve', 'Monitor results, keep policies current and expand only what helps.' ),
) as $axd_st ) {
	$axd_steps .= axd_b_group( axd_b_h( 3, esc_html( $axd_st[0] ) ) . axd_b_p( esc_html( $axd_st[1] ) ), 'axd-step' );
}
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Our Approach', 'A Clear Path From Idea to <span class="axd-grad">Adoption</span>', 'We start small with a focused pilot, measure whether it helps your team, and expand only what works.' )
	. axd_b_group( $axd_steps, 'axd-steps4 is-six' ),
	'',
	'approach'
);

// Platforms.
echo axd_s_feature( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'eyebrow'   => 'Platforms',
		'title'     => 'The Right Tool for<br><span class="axd-accent">Your Requirements.</span>',
		'paras'     => array( 'We’re platform-independent and recommend what fits your needs, budget and security requirements.' ),
		'pills'     => array( 'ChatGPT', 'OpenAI API', 'Claude', 'Anthropic API', 'Microsoft Copilot', 'Microsoft 365', 'Power BI', 'Other AI technologies as required' ),
		'img'       => 'featured-bulb.webp',
		'alt'       => 'Glowing light bulb with a network of connected points, beside a laptop and a plant',
		'img_class' => 'is-shadow',
	)
);

// Responsible AI.
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Responsible AI', 'Responsible <span class="axd-grad">by Design</span>' )
	. axd_s_tiles(
		array(
			array( 'lock', 'blue', 'Data Privacy First', 'Clear rules on which information may be used with which tools.' ),
			array( 'shield-check', 'purple', 'Security & Access', 'Business-grade accounts, permissions and audit trails.' ),
			array( 'eye', 'blue', 'Human Review', 'People stay responsible for decisions; AI supports them.' ),
			array( 'scale', 'purple', 'Regulatory Awareness', 'Planning that accounts for HIPAA and other requirements in healthcare, legal and nonprofit settings.' ),
		),
		4
	),
	'is-alt'
);

// Experience.
echo axd_s_quote_split( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'quote'   => 'We’re clear about what the AI does, where human review fits, and how data is handled.',
		'eyebrow' => 'Our Experience',
		'title'   => 'Where Our Experience<br><span class="axd-grad">Comes From</span>',
		'body'    => 'We have hands-on experience building custom applications, automating business processes and creating analytics platforms, and we use AI tools every day in our own development work.',
		'checks'  => array( 'Custom applications', 'Business process automation', 'Analytics platforms', 'AI-assisted development' ),
	)
);

// Who we serve.
echo axd_s_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	axd_s_head( 'Who We Serve', 'For Organizations of <span class="axd-grad">Every Size</span>', 'Small and midsize businesses, healthcare organizations, nonprofits, legal organizations and other professional services. We’re based in South Florida, serving Miami, Broward County, Fort Lauderdale and Weston, and work with clients nationwide.' ),
	'is-tight-top'
);

// Industries.
echo axd_s_links( 'By Industry', 'AI Guidance for <span class="axd-grad">Your Industry</span>', array( array( 'Healthcare', '/healthcare/' ), array( 'Nonprofits', '/nonprofits/' ), array( 'Legal', '/legal/' ), array( 'Business & Professional Services', '/business-professional-services/' ), array( 'Data Analytics & BI', '/data-analytics-dashboards/' ), array( 'Custom Applications & Automation', '/custom-applications-ai/' ) ), '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

// FAQ.
echo axd_s_faq( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		array( 'Do we need a large budget to start with AI?', 'No. Many organizations start with an assessment and one focused pilot, then grow from there.' ),
		array( 'Is our data safe with AI tools?', 'It depends on the tool and how it’s configured. We help you choose business-grade options and set clear rules on what information may be used.' ),
		array( 'Which AI platform should we use?', 'There’s no single answer. We compare options such as Microsoft Copilot, ChatGPT and Claude against your systems, security needs and budget before recommending one.' ),
		array( 'Can you train our staff?', 'Yes. Training and adoption support are part of every rollout we plan.' ),
		array( 'What is an AI readiness assessment?', 'A short review of your goals, data, systems, policies and staff skills that identifies where AI can help first and what needs to be in place before you start.' ),
		array( 'Do you work with organizations outside South Florida?', 'Yes. We’re based in South Florida and work with clients nationwide, mostly remotely.' ),
	)
);

// CTA.
echo axd_s_cta( 'Ready to explore what AI can do for your organization? Let’s talk through your goals, your data and the opportunities worth pursuing first.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
