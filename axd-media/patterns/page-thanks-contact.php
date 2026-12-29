<?php
/**
 * Title: Page: Thank You
 * Slug: axd-media/page-thanks-contact
 * Categories: axd-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: Confirmation shown after the contact form is sent.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built from escaped parts.

echo axd_s_section(
	axd_b_group(
		axd_b_p( 'AXD Media', 'axd-eyebrow has-rule' )
		. axd_b_h( 1, 'Thank You for <span class="axd-grad">Reaching Out</span>' )
		. axd_b_p( 'Your message is on its way, and we’ll be in touch soon.', 'axd-sub' ),
		'axd-section-head'
	)
	. axd_b_group( axd_b_shortcode( '[axd_contact_form]' ), 'axd-thanks__form' )
	. axd_b_list( array( '<a href="/ai-consulting-strategy/">AI Consulting &amp; Strategy</a>', '<a href="/our-work/">Our Work</a>', '<a href="/leadership/">Leadership</a>', '<a href="/">Home</a>' ), 'axd-linkchips' ),
	'axd-thanks'
);
