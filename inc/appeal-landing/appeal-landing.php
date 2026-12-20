<?php
/**
 * Appeal Landing template for the `appeals` post type.
 *
 * Load from the child theme's functions.php:
 *   require_once get_stylesheet_directory() . '/inc/appeal-landing/appeal-landing.php';
 *
 * Each appeal gets an "Appeal Landing Page" meta box. Tick "Use the Appeal
 * Landing template" to switch that appeal to this template; unticked appeals
 * keep rendering with Elementor exactly as before.
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Site-wide settings (edit here)
 * ------------------------------------------------------------------------- */
if ( ! defined( 'BSA_POST_TYPE' ) )   define( 'BSA_POST_TYPE', 'appeals' );
if ( ! defined( 'BSA_CHARITY_NO' ) )  define( 'BSA_CHARITY_NO', '1203588' );
if ( ! defined( 'BSA_EMAIL' ) )       define( 'BSA_EMAIL', 'contact@blackstonecharity.co.uk' );
if ( ! defined( 'BSA_CURRENCY' ) )    define( 'BSA_CURRENCY', '£' );
if ( ! defined( 'BSA_FR_BADGE' ) )    define( 'BSA_FR_BADGE', content_url( 'uploads/2020/10/Blackstone_FR_Fundraising-Badge_Primary_300ppi-300x92.webp' ) );
if ( ! defined( 'BSA_TEXTURE' ) )     define( 'BSA_TEXTURE', content_url( 'uploads/2023/12/BLACK-1-scaled.webp' ) );

define( 'BSA_DIR', __DIR__ );
define( 'BSA_URL', get_stylesheet_directory_uri() . '/inc/appeal-landing' );

require_once BSA_DIR . '/fields.php';
require_once BSA_DIR . '/marathon-page.php'; // London Marathon 2027 page: editable content box.

/* ---------------------------------------------------------------------------
 * Data helpers
 * ------------------------------------------------------------------------- */

/** Raw field value, or its default if never saved. */
function bsa_get( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$meta    = '_bsa_' . $key;
	if ( metadata_exists( 'post', $post_id, $meta ) ) {
		return (string) get_post_meta( $post_id, $meta, true );
	}
	$fields = bsa_fields();
	return isset( $fields[ $key ]['default'] ) ? (string) $fields[ $key ]['default'] : '';
}

function bsa_is_enabled( $post_id ) {
	return '1' === bsa_get( 'enabled', $post_id );
}

/**
 * Available designs: key => label.
 * A design "foo" is rendered by template/single-appeal-foo.php.
 * Add a new design by adding a template file and a line here.
 */
function bsa_designs() {
	return apply_filters(
		'bsa_designs',
		array(
			'landing' => 'Landing — hero slideshow + donation box (Build a Masjid)',
		)
	);
}

/** Template file for an appeal's chosen design (falls back to "landing"). */
function bsa_design_template( $post_id ) {
	$design = sanitize_key( bsa_get( 'design', $post_id ) );
	$file   = BSA_DIR . '/template/single-appeal-' . $design . '.php';
	return ( $design && array_key_exists( $design, bsa_designs() ) && file_exists( $file ) )
		? $file
		: BSA_DIR . '/template/single-appeal-landing.php';
}

/**
 * Content presets: post slug => preset file in presets/.
 * A preset fills every field in one go (images are matched by upload path).
 */
function bsa_presets() {
	return apply_filters(
		'bsa_presets',
		array(
			'build-a-masjid' => 'Build a Masjid',
		)
	);
}

/** Resolve "2026/03/file.webp" (relative to uploads) to an attachment ID. */
function bsa_attachment_id_from_path( $path ) {
	$uploads = wp_get_upload_dir();
	$id      = attachment_url_to_postid( trailingslashit( $uploads['baseurl'] ) . ltrim( $path, '/' ) );
	return $id ? (int) $id : 0;
}

/**
 * Write a preset's values into the appeal's fields.
 * Returns the list of image paths that could not be found in the Media Library.
 */
function bsa_apply_preset( $post_id, $slug ) {
	$file = BSA_DIR . '/presets/' . sanitize_file_name( $slug ) . '.php';
	if ( ! array_key_exists( $slug, bsa_presets() ) || ! file_exists( $file ) ) {
		return array();
	}
	$preset  = include $file;
	$missing = array();
	$fields  = bsa_fields();

	foreach ( $preset as $key => $value ) {
		if ( ! isset( $fields[ $key ] ) ) {
			continue;
		}
		if ( in_array( $fields[ $key ]['type'], array( 'image', 'gallery' ), true ) ) {
			$ids = array();
			foreach ( (array) $value as $path ) {
				$id = bsa_attachment_id_from_path( $path );
				if ( $id ) {
					$ids[] = $id;
				} else {
					$missing[] = $path;
				}
			}
			$value = implode( ',', $ids );
		}
		update_post_meta( $post_id, '_bsa_' . $key, $value );
	}
	update_post_meta( $post_id, '_bsa_enabled', '1' );
	return $missing;
}

/** "a\nb\n\nc" → ['a','b','c'] */
function bsa_lines( $str ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $str ) ), 'strlen' ) );
}

/** "a | b\nc | d" → [['a','b'],['c','d']] */
function bsa_pairs( $str ) {
	return array_map(
		function ( $line ) {
			return array_map( 'trim', explode( '|', $line ) );
		},
		bsa_lines( $str )
	);
}

/** Blank-line separated blocks → [['q'=>…, 'a'=>…], …] */
function bsa_faqs( $str ) {
	$out = array();
	foreach ( preg_split( '/\R\s*\R/', trim( (string) $str ) ) as $block ) {
		$lines = bsa_lines( $block );
		if ( count( $lines ) < 2 ) {
			continue;
		}
		$out[] = array(
			'q' => array_shift( $lines ),
			'a' => implode( "\n", $lines ),
		);
	}
	return $out;
}

/** "12,5,9" → [12,5,9] */
function bsa_ids( $str ) {
	return array_values( array_filter( array_map( 'absint', explode( ',', (string) $str ) ) ) );
}

function bsa_money( $n ) {
	return BSA_CURRENCY . number_format_i18n( (float) $n, ( floor( $n ) == $n ) ? 0 : 2 );
}

function bsa_youtube_id( $url ) {
	if ( preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/** Project options → [['name'=>'Pakistan','amount'=>10000,'code'=>'PK'], …] */
function bsa_options( $post_id = null ) {
	$out = array();
	foreach ( bsa_pairs( bsa_get( 'full_options', $post_id ) ) as $p ) {
		$amount = isset( $p[1] ) ? (float) preg_replace( '/[^0-9.]/', '', $p[1] ) : 0;
		if ( '' === $p[0] || $amount <= 0 ) {
			continue;
		}
		$out[] = array(
			'name'   => $p[0],
			'amount' => $amount,
			'code'   => ! empty( $p[2] ) ? $p[2] : strtoupper( substr( $p[0], 0, 2 ) ),
		);
	}
	return $out;
}

/** Preset amounts → [50,100,…] */
function bsa_amounts( $post_id = null ) {
	$vals = array_map(
		function ( $v ) {
			return (float) preg_replace( '/[^0-9.]/', '', $v );
		},
		explode( ',', bsa_get( 'amounts', $post_id ) )
	);
	return array_values( array_filter( $vals ) );
}

/** Turns plain-text e-mail addresses into links (input must already be escaped). */
function bsa_link_emails( $escaped ) {
	return preg_replace( '/([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/', '<a href="mailto:$1">$1</a>', $escaped );
}

/** Inline SVG icons (trusted, fixed set). */
function bsa_icon( $name ) {
	$p = array(
		'check'  => '<path d="M20 6 9 17l-5-5"/>',
		'shield' => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/>',
		'heart'  => '<path d="M12 21s-7-4.5-7-11a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 6.5-7 11-7 11Z"/>',
		'home'   => '<path d="M3 21h18M5 21V10l7-6 7 6v11M10 21v-5h4v5"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'lock'   => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'prev'   => '<path d="m15 6-6 6 6 6"/>',
		'next'   => '<path d="m9 6 6 6-6 6"/>',
		'play'   => '<path d="M8 5v14l11-7z"/>',
		'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'users'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
		'star'   => '<path d="M12 2 15 10 23 12 15 14 12 22 9 14 1 12 9 10Z"/><circle cx="12" cy="12" r="2.5"/>',
		'arch'   => '<path d="M5 22V11c0-4 3.5-7.5 7-8.5 3.5 1 7 4.5 7 8.5v11"/><path d="M9.5 22v-6a2.5 2.5 0 0 1 5 0v6"/><path d="M3 22h18"/>',
		'pin'     => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/>',
		'wallet'  => '<rect x="3" y="6" width="18" height="14" rx="2"/><path d="M3 10h18M16 15h2M7 6l9-3 1 3"/>',
		'plaque'  => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'tools'   => '<path d="M14.5 6.5a4 4 0 0 0 5 5L12 19a2.1 2.1 0 0 1-3-3l7.5-7.5"/><path d="M3 21l4-4M4 4l5 5M3 7l4-4"/>',
		'chat'    => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>',
		'sparkle' => '<path d="M10 3l1.8 5.2L17 10l-5.2 1.8L10 17l-1.8-5.2L3 10l5.2-1.8Z"/><path d="M18 14l.9 2.1L21 17l-2.1.9L18 20l-.9-2.1L15 17l2.1-.9Z"/>',
		'report'  => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8Z"/><path d="M14 3v5h5"/><path d="M9 17v-3M12 17v-5M15 17v-2"/>',
		'flag'    => '<path d="M5 21V4"/><path d="M5 4h12l-2.5 4.5L17 13H5"/>',
		'target'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
		'route'   => '<circle cx="6" cy="19" r="2.5"/><circle cx="18" cy="5" r="2.5"/><path d="M8.5 19H17a3.5 3.5 0 0 0 0-7H7a3.5 3.5 0 0 1 0-7h8.5"/>',
		'medal'   => '<circle cx="12" cy="15" r="6"/><path d="M8.5 10.2 6 3h4l2 4.5L14 3h4l-2.5 7.2"/>',
		'bowl'    => '<path d="M3 12h18a9 9 0 0 1-18 0Z"/><path d="M8 8c0-1.2 1-1.6 1-2.8M12 8c0-1.2 1-1.6 1-2.8M16 8c0-1.2 1-1.6 1-2.8"/>',
	);
	$name = isset( $p[ $name ] ) ? $name : 'check';
	return '<svg class="bsa-ico" viewBox="0 0 24 24" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/**
 * True on an appeal using the Appeal Landing template, and on a regular page
 * using one of the landing-style page templates in page-templates/
 * (e.g. the London Marathon 2027 page), so both get the same CSS/JS.
 */
function bsa_is_landing_view() {
	if ( is_singular( BSA_POST_TYPE ) && bsa_is_enabled( get_queried_object_id() ) ) {
		return true;
	}
	return is_page() && 0 === strpos( (string) get_page_template_slug( get_queried_object_id() ), 'page-templates/landing-' );
}

/* ---------------------------------------------------------------------------
 * Template switch
 *   Runs late so it also wins over an Elementor Pro "Single" template
 *   that targets appeals — but only for appeals with the box ticked.
 * ------------------------------------------------------------------------- */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_singular( BSA_POST_TYPE ) && bsa_is_enabled( get_queried_object_id() ) ) {
			return bsa_design_template( get_queried_object_id() );
		}
		return $template;
	},
	99999
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( bsa_is_landing_view() ) {
			$classes[] = 'bsa-landing';
		}
		return $classes;
	}
);

/* ---------------------------------------------------------------------------
 * Front-end assets
 * ------------------------------------------------------------------------- */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! bsa_is_landing_view() ) {
			return;
		}
		$css = BSA_DIR . '/assets/appeal.css';
		$js  = BSA_DIR . '/assets/appeal.js';
		wp_enqueue_style( 'bsa-poppins', 'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap', array(), null );
		wp_enqueue_style( 'bsa-appeal', BSA_URL . '/assets/appeal.css', array(), filemtime( $css ) );
		wp_enqueue_script( 'bsa-appeal', BSA_URL . '/assets/appeal.js', array(), filemtime( $js ), true );
	},
	20
);

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */
if ( is_admin() ) {
	require_once BSA_DIR . '/admin.php';
}
