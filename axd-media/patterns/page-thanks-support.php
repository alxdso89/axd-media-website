<?php
/**
 * Title: Page: Case Submitted
 * Slug: axd-media/page-thanks-support
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Confirmation shown after a support case is opened.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_section(
	axd_b_group(
		axd_b_p( 'AXD Media', 'axd-eyebrow has-rule' )
		. axd_b_h( 1, 'Your Support Case <span class="axd-grad">Is Open</span>' )
		. axd_b_p( 'Keep your case number for reference. We’ll email updates as we work on it.', 'axd-sub' ),
		'axd-section-head'
	)
	. axd_b_group( axd_b_shortcode( '[axd_support_form]' ), 'axd-thanks__form' )
	. axd_b_list( array( '<a href="/ai-consulting-strategy/">AI Consulting &amp; Strategy</a>', '<a href="/our-work/">Our Work</a>', '<a href="/leadership/">Leadership</a>', '<a href="/">Home</a>' ), 'axd-linkchips' ),
	'axd-thanks'
);
