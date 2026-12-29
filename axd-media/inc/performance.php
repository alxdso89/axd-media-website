<?php
/**
 * Front-end speed: responsive and prioritized images, browser caching rules.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

/**
 * Responsive sources and loading priority for image blocks.
 *
 * - Theme images (assets/images/NAME.webp) get a srcset when an 800px copy
 *   (NAME-800.webp) exists, so phones download the smaller file.
 * - Media Library images placed by URL get WordPress's own srcset.
 * - The first hero image on a page loads with high priority.
 *
 * @param string $html  Block HTML.
 * @param array  $block Block data.
 * @return string
 */
function axd_perf_image_block( $html, $block ) {
	static $hero_done = false;
	if ( 'core/image' !== $block['blockName'] || false === strpos( $html, '<img' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag( 'img' ) ) {
		return $html;
	}
	$src = (string) $p->get_attribute( 'src' );

	if ( null === $p->get_attribute( 'srcset' ) ) {
		$theme_base = get_theme_file_uri( 'assets/images/' );
		if ( 0 === strpos( $src, $theme_base ) ) {
			$name  = substr( $src, strlen( $theme_base ) );
			$small = preg_replace( '/\.webp$/', '-800.webp', $name );
			$file  = get_theme_file_path( 'assets/images/' . $name );
			if ( $small !== $name && is_readable( get_theme_file_path( 'assets/images/' . $small ) ) && is_readable( $file ) ) {
				$size = wp_getimagesize( $file );
				if ( $size ) {
					$p->set_attribute( 'srcset', $theme_base . $small . ' 800w, ' . $src . ' ' . (int) $size[0] . 'w' );
					$p->set_attribute( 'sizes', '(max-width: 900px) 92vw, 640px' );
					$p->set_attribute( 'width', (string) (int) $size[0] );
					$p->set_attribute( 'height', (string) (int) $size[1] );
				}
			}
		} elseif ( false !== strpos( $src, '/wp-content/uploads/' ) ) {
			$id = attachment_url_to_postid( $src );
			if ( $id ) {
				$meta   = wp_get_attachment_metadata( $id );
				$srcset = $meta ? wp_calculate_image_srcset( array( (int) $meta['width'], (int) $meta['height'] ), $src, $meta, $id ) : false;
				if ( $srcset ) {
					$p->set_attribute( 'srcset', $srcset );
					$p->set_attribute( 'sizes', '(max-width: 900px) 92vw, 640px' );
					$p->set_attribute( 'width', (string) (int) $meta['width'] );
					$p->set_attribute( 'height', (string) (int) $meta['height'] );
				}
			}
		}
	}

	$class = $block['attrs']['className'] ?? '';
	if ( ! $hero_done && false !== strpos( $class, 'axd-hero__img' ) ) {
		$hero_done = true;
		$p->set_attribute( 'fetchpriority', 'high' );
		$p->set_attribute( 'loading', 'eager' );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block', 'axd_perf_image_block', 10, 2 );

/**
 * Browser caching rules, added once to .htaccess between "AXD Media cache"
 * markers (Apache only; every rule is wrapped in IfModule so a server without
 * the module simply ignores it). Removed again if the theme is switched off.
 */
function axd_perf_cache_rules() {
	return array(
		'<IfModule mod_expires.c>',
		'ExpiresActive On',
		'ExpiresByType image/webp "access plus 30 days"',
		'ExpiresByType image/png "access plus 30 days"',
		'ExpiresByType image/jpeg "access plus 30 days"',
		'ExpiresByType image/svg+xml "access plus 30 days"',
		'ExpiresByType font/woff2 "access plus 1 year"',
		'ExpiresByType text/css "access plus 30 days"',
		'ExpiresByType application/javascript "access plus 30 days"',
		'ExpiresByType text/javascript "access plus 30 days"',
		'</IfModule>',
	);
}

/**
 * Write the caching rules when an administrator next loads the dashboard.
 */
function axd_perf_maybe_write_rules() {
	if ( '2' === get_option( 'axd_cache_rules' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	$file = get_home_path() . '.htaccess';
	if ( file_exists( $file ) && wp_is_writable( $file ) && insert_with_markers( $file, 'AXD Media cache', axd_perf_cache_rules() ) ) {
		update_option( 'axd_cache_rules', '2', false );
	}
}
add_action( 'admin_init', 'axd_perf_maybe_write_rules' );

/**
 * Remove the caching rules when switching to another theme.
 */
function axd_perf_remove_rules() {
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	$file = get_home_path() . '.htaccess';
	if ( file_exists( $file ) && wp_is_writable( $file ) ) {
		insert_with_markers( $file, 'AXD Media cache', array() );
	}
	delete_option( 'axd_cache_rules' );
}
add_action( 'switch_theme', 'axd_perf_remove_rules' );
