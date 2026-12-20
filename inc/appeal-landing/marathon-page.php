<?php
/**
 * London Marathon 2027 page — editable content.
 *
 * Adds a "Page Content" box to the edit screen of any page that uses the
 * "London Marathon 2027 (MSN x BSC)" template. Values are stored as post meta
 * `_bslm_{key}`; a field that has never been saved shows its default below.
 *
 * Loaded from appeal-landing.php.
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

define( 'BSLM_TEMPLATE', 'page-templates/landing-london-marathon-2027.php' );

/* ---------------------------------------------------------------------------
 * Field schema (tab => fields). Image defaults are upload paths.
 * ------------------------------------------------------------------------- */
function bslm_sections() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}
	$img = '2026/12/london-marathon-2027-';

	$sections = array(
		'hero' => array(
			'title'  => 'Hero',
			'fields' => array(
				'hero_eyebrow'  => array( 'type' => 'text', 'label' => 'Small label above title', 'default' => 'Muslim Sports Network × Blackstone Charity' ),
				'hero_title'    => array( 'type' => 'text', 'label' => 'Title', 'default' => 'Every Mile Has a Purpose.' ),
				'hero_subtitle' => array( 'type' => 'text', 'label' => 'Subtitle (gold)', 'default' => 'Every Step Can Change a Life.' ),
				'hero_text'     => array( 'type' => 'textarea', 'label' => 'Text', 'default' => 'Imagine crossing the finish line of the London Marathon knowing that every mile you’ve run has helped change someone’s life. In 2027, you have the chance to do exactly that!' ),
				'hero_button'   => array( 'type' => 'text', 'label' => 'Main button label', 'default' => 'Choose Your Cause', 'help' => 'Scrolls to the causes.' ),
				'hero_button2'  => array( 'type' => 'text', 'label' => 'Second button label', 'default' => 'About the Challenge', 'help' => 'Scrolls to the About section. Leave blank to hide.' ),
				'hero_slides'   => array( 'type' => 'gallery', 'label' => 'Background slideshow images', 'default' => array( $img . 'gaza-03.webp', $img . 'masjid-08.webp', $img . 'home-03.webp' ), 'help' => 'Fades every 5 seconds.' ),
				'bib_event'     => array( 'type' => 'text', 'label' => 'Race card — event', 'default' => 'London Marathon' ),
				'bib_year'      => array( 'type' => 'text', 'label' => 'Race card — big number', 'default' => '2027' ),
				'bib_miles'     => array( 'type' => 'text', 'label' => 'Race card — line under number', 'default' => '<b>26.2</b> miles of purpose', 'help' => 'Wrap the gold part in <b>…</b>.' ),
				'bib_team'      => array( 'type' => 'text', 'label' => 'Race card — dark strip', 'default' => 'MSN × Blackstone Charity' ),
			),
		),

		'intro' => array(
			'title'  => 'About',
			'fields' => array(
				'intro_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'London Marathon 2027' ),
				'intro_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Not just for the challenge, but for a cause far greater' ),
				'intro_lead'    => array( 'type' => 'textarea', 'label' => 'Lead paragraph (gold bar)', 'default' => 'Muslim Sports Network, in partnership with Blackstone Charity, is bringing together a team of passionate runners to take on the iconic London Marathon 2027 – not just for the challenge, but for a cause far greater than themselves.' ),
				'intro_content' => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 10, 'help' => 'Leave a blank line between paragraphs.', 'default' => 'Whether this is your first marathon or another milestone in your running journey, you can turn your determination, dedication and every step along the route into something truly meaningful.

We believe every runner should have the freedom to run for a cause that means something to them. That’s why, together with Blackstone Charity, we’ve created three dedicated fundraising campaigns, each supporting a different charitable project.

Whether your heart is drawn towards supporting families in Gaza, helping provide homes for vulnerable families in Bangladesh and Pakistan, or contributing towards building a masjid in Bangladesh, you can choose the cause that inspires you most.' ),
				'intro_closing' => array( 'type' => 'textarea', 'label' => 'Closing line (gold italic)', 'default' => 'Select your campaign, rally your friends and family behind you, and turn your marathon journey into a legacy of hope, compassion and positive change.' ),
				'intro_image'   => array( 'type' => 'image', 'label' => 'Main image', 'default' => array( $img . 'gaza-12.webp' ) ),
				'intro_inset'   => array( 'type' => 'image', 'label' => 'Small overlapping image', 'default' => array( $img . 'masjid-03.webp' ) ),
				'intro_badge'   => array( 'type' => 'text', 'label' => 'Gold circle — number', 'default' => '3', 'help' => 'Leave blank to hide the circle.' ),
				'intro_badge_text' => array( 'type' => 'text', 'label' => 'Gold circle — text', 'default' => 'causes to run for' ),
			),
		),

		'causes' => array(
			'title'  => 'Causes — heading',
			'fields' => array(
				'causes_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Three campaigns' ),
				'causes_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Choose Your Cause. Run for Change.' ),
				'causes_text'    => array( 'type' => 'textarea', 'label' => 'Intro text (optional)', 'default' => '' ),
			),
		),
	);

	$causes = array(
		1 => array(
			'title'    => 'Feed the Fasting & Medical Aid in Gaza',
			'short'    => 'Feed the Fasting',
			'location' => 'Gaza',
			'icon'     => 'bowl',
			'image'    => array( $img . 'gaza-06.webp' ),
			'thumbs'   => array( $img . 'gaza-01.webp', $img . 'gaza-08.webp', $img . 'gaza-14.webp' ),
			'text'     => 'Your miles can help provide essential food support and medical assistance to those facing immense hardship in Gaza.

Through this campaign, your fundraising will support efforts to provide food for those in need, particularly during fasting periods, alongside vital medical aid for vulnerable communities.',
			'tagline'  => 'Run for Gaza. Run to save lives.',
			'button'   => 'Support Feed the Fasting & Medical Aid in Gaza',
			'url'      => 'https://app.blackstonecharity.co.uk/appeal/feedthefasting',
		),
		2 => array(
			'title'    => 'Building Homes in Bangladesh & Pakistan',
			'short'    => 'Building Homes',
			'location' => 'Bangladesh & Pakistan',
			'icon'     => 'home',
			'image'    => array( $img . 'home-03.webp' ),
			'thumbs'   => array( $img . 'home-01.webp', $img . 'home-02.webp' ),
			'text'     => 'A safe and secure home is something everyone deserves. Yet, many families continue to live in inadequate and unsafe housing conditions.

By choosing this campaign, your fundraising will help support the construction of homes for vulnerable families in Bangladesh and Pakistan, giving them the opportunity to build a safer and more secure future.',
			'tagline'  => 'Run for homes. Run for hope.',
			'button'   => 'Support Building Homes in Bangladesh & Pakistan',
			'url'      => 'https://app.blackstonecharity.co.uk/appeal/runforhomes',
		),
		3 => array(
			'title'    => 'Building a Masjid in Bangladesh',
			'short'    => 'Build a Masjid',
			'location' => 'Bangladesh',
			'icon'     => 'arch',
			'image'    => array( $img . 'masjid-04.webp' ),
			'thumbs'   => array( $img . 'masjid-02.webp', $img . 'masjid-05.webp', $img . 'masjid-06.webp' ),
			'text'     => 'A masjid is more than a place of prayer. It is a centre for faith, learning, unity and community.

Through this campaign, your fundraising will contribute towards building a masjid in Bangladesh, creating a place where communities can come together to worship, learn and strengthen their connection with their faith.',
			'tagline'  => 'Run for a masjid. Leave a lasting legacy.',
			'button'   => 'Support Building a Masjid in Bangladesh',
			'url'      => 'https://app.blackstonecharity.co.uk/appeal/buildamasjid',
		),
	);
	foreach ( $causes as $n => $c ) {
		$sections[ "cause{$n}" ] = array(
			'title'  => "Cause {$n}",
			'fields' => array(
				"cause{$n}_title"    => array( 'type' => 'text', 'label' => 'Title', 'default' => $c['title'], 'help' => 'The cause is hidden when the title or the link is empty.' ),
				"cause{$n}_short"    => array( 'type' => 'text', 'label' => 'Short name', 'default' => $c['short'], 'help' => 'Used on the cards under the hero and the closing banner buttons.' ),
				"cause{$n}_location" => array( 'type' => 'text', 'label' => 'Location', 'default' => $c['location'] ),
				"cause{$n}_icon"     => array( 'type' => 'select', 'label' => 'Icon', 'default' => $c['icon'], 'options' => 'bslm_icon_options' ),
				"cause{$n}_text"     => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 7, 'default' => $c['text'], 'help' => 'Leave a blank line between paragraphs.' ),
				"cause{$n}_tagline"  => array( 'type' => 'text', 'label' => 'Closing line (gold italic)', 'default' => $c['tagline'] ),
				"cause{$n}_button"   => array( 'type' => 'text', 'label' => 'Button label', 'default' => $c['button'] ),
				"cause{$n}_url"      => array( 'type' => 'url', 'label' => 'Button link (donation page)', 'default' => $c['url'], 'help' => 'Opens in a new tab.' ),
				"cause{$n}_image"    => array( 'type' => 'image', 'label' => 'Main image', 'default' => $c['image'] ),
				"cause{$n}_thumbs"   => array( 'type' => 'gallery', 'label' => 'Small images under the main image', 'default' => $c['thumbs'], 'help' => 'Up to 3 look best.' ),
			),
		);
	}

	$sections += array(
		'statement' => array(
			'title'  => 'Dark banner',
			'fields' => array(
				'statement_lead'  => array( 'type' => 'text', 'label' => 'Gold line', 'default' => 'Don’t just run 26.2 miles.' ),
				'statement_lines' => array( 'type' => 'lines', 'label' => 'Big italic lines', 'default' => "Run with purpose.\nRun for change.\nRun for those who need you.", 'help' => 'One per line.' ),
				'statement_image' => array( 'type' => 'image', 'label' => 'Faint background image', 'default' => array( $img . 'gaza-10.webp' ) ),
			),
		),

		'impact' => array(
			'title'  => 'Your impact',
			'fields' => array(
				'impact_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Race day and beyond' ),
				'impact_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Your Marathon. Your Cause. Your Impact.' ),
				'impact_content' => array( 'type' => 'textarea', 'label' => 'Text', 'default' => 'Every step you take brings you closer to the finish line, but your fundraising journey can make a difference long after race day.' ),
				'impact_callout' => array( 'type' => 'textarea', 'label' => 'Dark highlighted note', 'default' => 'Together, <strong>Muslim Sports Network</strong> and <strong>Blackstone Charity</strong> are turning miles into meaningful change.', 'help' => 'Wrap gold words in <strong>…</strong>. Leave blank to hide.' ),
				'impact_button'  => array( 'type' => 'text', 'label' => 'Button label', 'default' => 'Choose Your Cause', 'help' => 'Scrolls to the causes. Leave blank to hide.' ),
				'impact_route'   => array( 'type' => 'pairs', 'label' => 'Steps', 'rows' => 5, 'default' => "flag | Choose your campaign | Pick the cause closest to your heart.\ntarget | Set your fundraising target | Decide what your 26.2 miles will raise.\nusers | Inspire your supporters | Rally friends, family and your wider community.\nmedal | Cross the finish line | Turn every mile into lasting change.", 'help' => 'One per line: icon | Title | Text. The last step is shown as "Finish". Icons: ' . implode( ', ', array_keys( bslm_icon_options() ) ) . '.' ),
			),
		),

		'cta' => array(
			'title'  => 'Closing banner',
			'fields' => array(
				'cta_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Don’t just run the London Marathon. Run for something bigger.' ),
				'cta_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Ready to take on the challenge?' ),
				'cta_text'    => array( 'type' => 'textarea', 'label' => 'Text', 'default' => 'Choose one of the three campaigns above and begin your fundraising journey for the London Marathon 2027.', 'help' => 'One button per cause is added automatically.' ),
				'cta_image'   => array( 'type' => 'image', 'label' => 'Background image', 'default' => array( $img . 'gaza-14.webp' ) ),
			),
		),
	);

	return $sections;
}

function bslm_fields() {
	static $flat = null;
	if ( null === $flat ) {
		$flat = array();
		foreach ( bslm_sections() as $s ) {
			$flat += $s['fields'];
		}
	}
	return $flat;
}

function bslm_icon_options() {
	return array(
		'bowl'   => 'Bowl (food)',
		'home'   => 'House',
		'arch'   => 'Masjid arch',
		'heart'  => 'Heart',
		'globe'  => 'Globe',
		'users'  => 'People',
		'star'   => 'Star',
		'medal'  => 'Medal',
		'flag'   => 'Flag',
		'target' => 'Target',
		'route'  => 'Route',
		'shield' => 'Shield',
	);
}

/* ---------------------------------------------------------------------------
 * Bundled photos
 *   The default photos ship with the theme in media/london-marathon-2027/.
 *   On a site where they are not in the Media Library yet (e.g. live, after
 *   uploading only the child theme), they are imported the first time the
 *   page's edit screen is opened. See bslm_import_media().
 * ------------------------------------------------------------------------- */
define( 'BSLM_MEDIA_DIR', BSA_DIR . '/media/london-marathon-2027' );
define( 'BSLM_MEDIA_OPTION', 'bslm_media_map' ); // filename => attachment ID

/** Bundled file name => alt text. */
function bslm_media_manifest() {
	$g = 'Feed the Fasting, Gaza: ';
	$m = 'Masjid project, Bangladesh: ';
	$h = 'Building homes: ';
	$p = 'london-marathon-2027-';
	return array(
		"{$p}gaza-01.webp"   => $g . 'volunteers packing hot meals',
		"{$p}gaza-02.webp"   => $g . 'a hot meal handed to a young boy',
		"{$p}gaza-03.webp"   => $g . 'hot meal delivered among the tents',
		"{$p}gaza-04.webp"   => $g . 'a girl receives a hot meal',
		"{$p}gaza-05.webp"   => $g . 'a boy receives a hot meal',
		"{$p}gaza-06.webp"   => $g . 'a young child holding a hot meal',
		"{$p}gaza-07.webp"   => $g . 'food pack delivered to a mother',
		"{$p}gaza-08.webp"   => $g . 'food pack delivered to a family',
		"{$p}gaza-09.webp"   => $g . 'food pack handed over at a tent',
		"{$p}gaza-10.webp"   => $g . 'Ramadan cooked food being prepared',
		"{$p}gaza-11.webp"   => $g . 'Ramadan cooked food handed to a boy',
		"{$p}gaza-12.webp"   => $g . 'Ramadan cooked food handed to children',
		"{$p}gaza-13.webp"   => $g . 'Ramadan cooked food handed to a girl',
		"{$p}gaza-14.webp"   => $g . 'iftar shared among the tents',
		"{$p}masjid-01.webp" => $m . 'laying the foundations',
		"{$p}masjid-02.webp" => $m . 'construction under way',
		"{$p}masjid-03.webp" => $m . 'worshippers inside the new prayer hall',
		"{$p}masjid-04.webp" => $m . 'the completed masjid and garden',
		"{$p}masjid-05.webp" => $m . 'the mihrab',
		"{$p}masjid-06.webp" => $m . 'the main prayer hall',
		"{$p}masjid-07.webp" => $m . 'the wudu area',
		"{$p}masjid-08.webp" => $m . 'the completed masjid entrance',
		"{$p}home-01.webp"   => $h . 'walls going up',
		"{$p}home-02.webp"   => $h . 'a home under construction',
		"{$p}home-03.webp"   => $h . 'a completed family home',
	);
}

/**
 * Upload path (or bundled file name) → attachment ID.
 * Checks the import map first, then the exact path and WordPress's "-scaled" copy.
 */
function bslm_path_to_id( $path ) {
	static $cache = array();
	if ( isset( $cache[ $path ] ) ) {
		return $cache[ $path ];
	}
	$id   = 0;
	$map  = (array) get_option( BSLM_MEDIA_OPTION, array() );
	$file = wp_basename( $path );
	if ( ! empty( $map[ $file ] ) && 'attachment' === get_post_type( (int) $map[ $file ] ) ) {
		$id = (int) $map[ $file ];
	}
	if ( ! $id && false !== strpos( $path, '/' ) ) {
		$id = bsa_attachment_id_from_path( $path );
		if ( ! $id ) {
			$id = bsa_attachment_id_from_path( preg_replace( '/(\.[a-z0-9]+)$/i', '-scaled$1', $path ) );
		}
	}
	if ( $id ) {
		$cache[ $path ] = $id; // Misses are not cached: the photo may be imported later in this request.
	}
	return $id;
}

/**
 * Adds any bundled photo that is not in the Media Library yet.
 * Works in batches of about 20 seconds so a slow server never times out;
 * whatever is left is imported on the next page load.
 * Returns ['imported' => n, 'failed' => [file, …], 'remaining' => n].
 */
function bslm_import_media( $time_budget = 20 ) {
	$start  = microtime( true );
	$result = array( 'imported' => 0, 'failed' => array(), 'remaining' => 0 );
	$map    = (array) get_option( BSLM_MEDIA_OPTION, array() );
	$todo   = array();

	foreach ( bslm_media_manifest() as $file => $alt ) {
		$id = bslm_path_to_id( '2026/12/' . $file );
		if ( $id ) {
			$map[ $file ] = $id; // Already there (e.g. on the site where they were first uploaded).
		} elseif ( file_exists( BSLM_MEDIA_DIR . '/' . $file ) ) {
			$todo[ $file ] = $alt;
		}
	}

	if ( $todo ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		foreach ( $todo as $file => $alt ) {
			if ( microtime( true ) - $start > $time_budget ) {
				$result['remaining']++;
				continue;
			}
			$tmp = wp_tempnam( $file );
			if ( ! $tmp || ! copy( BSLM_MEDIA_DIR . '/' . $file, $tmp ) ) {
				$result['failed'][] = $file;
				continue;
			}
			$title = 'London Marathon 2027 – ' . ucfirst( str_replace( array( 'london-marathon-2027-', '.webp', '-' ), array( '', '', ' ' ), $file ) );
			$id    = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
			if ( is_wp_error( $id ) ) {
				@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$result['failed'][] = $file . ' (' . $id->get_error_message() . ')';
				continue;
			}
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
			$map[ $file ] = $id;
			$result['imported']++;
			update_option( BSLM_MEDIA_OPTION, $map, false ); // Save as we go, in case the request times out.
		}
	}

	update_option( BSLM_MEDIA_OPTION, $map, false );
	return $result;
}

/** Field value: saved meta, or the default (image defaults become "id,id"). */
function bslm_get( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( metadata_exists( 'post', $post_id, '_bslm_' . $key ) ) {
		return (string) get_post_meta( $post_id, '_bslm_' . $key, true );
	}
	$fields = bslm_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return '';
	}
	$f = $fields[ $key ];
	if ( in_array( $f['type'], array( 'image', 'gallery' ), true ) ) {
		return implode( ',', array_filter( array_map( 'bslm_path_to_id', (array) $f['default'] ) ) );
	}
	return (string) $f['default'];
}

function bslm_is_page( $post ) {
	$post = get_post( $post );
	return $post && 'page' === $post->post_type && BSLM_TEMPLATE === get_page_template_slug( $post );
}

/** Everything the template needs, in one structure. */
function bslm_data( $post_id = null ) {
	$g      = function ( $k ) use ( $post_id ) {
		return bslm_get( $k, $post_id );
	};
	$first  = function ( $k ) use ( $g ) {
		$ids = bsa_ids( $g( $k ) );
		return $ids ? $ids[0] : 0;
	};
	$causes = array();
	for ( $n = 1; $n <= 3; $n++ ) {
		if ( '' === $g( "cause{$n}_title" ) || '' === $g( "cause{$n}_url" ) ) {
			continue;
		}
		$causes[] = array(
			'title'    => $g( "cause{$n}_title" ),
			'short'    => '' !== $g( "cause{$n}_short" ) ? $g( "cause{$n}_short" ) : $g( "cause{$n}_title" ),
			'location' => $g( "cause{$n}_location" ),
			'icon'     => $g( "cause{$n}_icon" ),
			'image'    => $first( "cause{$n}_image" ),
			'thumbs'   => bsa_ids( $g( "cause{$n}_thumbs" ) ),
			'text'     => $g( "cause{$n}_text" ),
			'tagline'  => $g( "cause{$n}_tagline" ),
			'button'   => $g( "cause{$n}_button" ),
			'url'      => $g( "cause{$n}_url" ),
		);
	}
	return array(
		'hero'      => array(
			'eyebrow'  => $g( 'hero_eyebrow' ),
			'title'    => $g( 'hero_title' ),
			'subtitle' => $g( 'hero_subtitle' ),
			'text'     => $g( 'hero_text' ),
			'button'   => $g( 'hero_button' ),
			'button2'  => $g( 'hero_button2' ),
			'slides'   => bsa_ids( $g( 'hero_slides' ) ),
		),
		'bib'       => array(
			'event' => $g( 'bib_event' ),
			'year'  => $g( 'bib_year' ),
			'miles' => $g( 'bib_miles' ),
			'team'  => $g( 'bib_team' ),
		),
		'intro'     => array(
			'eyebrow'    => $g( 'intro_eyebrow' ),
			'heading'    => $g( 'intro_heading' ),
			'lead'       => $g( 'intro_lead' ),
			'content'    => $g( 'intro_content' ),
			'closing'    => $g( 'intro_closing' ),
			'image'      => $first( 'intro_image' ),
			'inset'      => $first( 'intro_inset' ),
			'badge'      => $g( 'intro_badge' ),
			'badge_text' => $g( 'intro_badge_text' ),
		),
		'causes_eyebrow' => $g( 'causes_eyebrow' ),
		'causes_heading' => $g( 'causes_heading' ),
		'causes_text'    => $g( 'causes_text' ),
		'causes'         => $causes,
		'statement' => array(
			'lead'  => $g( 'statement_lead' ),
			'lines' => bsa_lines( $g( 'statement_lines' ) ),
			'image' => $first( 'statement_image' ),
		),
		'impact'    => array(
			'eyebrow' => $g( 'impact_eyebrow' ),
			'heading' => $g( 'impact_heading' ),
			'content' => $g( 'impact_content' ),
			'callout' => $g( 'impact_callout' ),
			'button'  => $g( 'impact_button' ),
			'route'   => bsa_pairs( $g( 'impact_route' ) ),
		),
		'cta'       => array(
			'eyebrow' => $g( 'cta_eyebrow' ),
			'heading' => $g( 'cta_heading' ),
			'text'    => $g( 'cta_text' ),
			'image'   => $first( 'cta_image' ),
		),
	);
}

/* ---------------------------------------------------------------------------
 * Admin: meta box
 * ------------------------------------------------------------------------- */
if ( ! is_admin() ) {
	return;
}

/* Import the bundled photos when the page's edit screen is opened and some are missing. */
add_action(
	'load-post.php',
	function () {
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $post_id || ! bslm_is_page( $post_id ) || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$map = (array) get_option( BSLM_MEDIA_OPTION, array() );
		if ( ! array_diff_key( bslm_media_manifest(), array_filter( $map ) ) ) {
			return; // All photos are known.
		}
		if ( get_transient( 'bslm_importing' ) ) {
			return; // Another request is importing right now.
		}
		set_transient( 'bslm_importing', 1, 2 * MINUTE_IN_SECONDS );
		$result = bslm_import_media();
		delete_transient( 'bslm_importing' );

		if ( $result['imported'] || $result['failed'] || $result['remaining'] ) {
			add_action(
				'admin_notices',
				function () use ( $result ) {
					if ( $result['imported'] ) {
						printf( '<div class="notice notice-success is-dismissible"><p>London Marathon page: %d photo(s) were added to the Media Library.</p></div>', (int) $result['imported'] );
					}
					if ( $result['remaining'] ) {
						printf( '<div class="notice notice-warning"><p><strong>London Marathon page: %d photo(s) still to import.</strong> Reload this screen to continue (it imports a batch each time).</p></div>', (int) $result['remaining'] );
					}
					if ( $result['failed'] ) {
						printf( '<div class="notice notice-error"><p>London Marathon page: these photos could not be imported — %s. Reload this screen to try again, or pick images in the Page Content box.</p></div>', esc_html( implode( ', ', $result['failed'] ) ) );
					}
				}
			);
		}
	}
);

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		if ( bslm_is_page( $post ) ) {
			add_meta_box( 'bslm-content', 'Page Content — London Marathon 2027', 'bslm_render_metabox', 'page', 'normal', 'high' );
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! bslm_is_page( get_post() ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'bsa-admin', BSA_URL . '/assets/admin.css', array(), filemtime( BSA_DIR . '/assets/admin.css' ) );
		wp_enqueue_script( 'bsa-admin', BSA_URL . '/assets/admin.js', array( 'jquery' ), filemtime( BSA_DIR . '/assets/admin.js' ), true );
	}
);

function bslm_render_metabox( $post ) {
	wp_nonce_field( 'bslm_save', 'bslm_nonce' );
	echo '<p class="description" style="margin:0 0 12px">All the text and images on this page are edited here. The main editor content above is not used by this template.</p>';
	echo '<div class="bsa-mb"><nav class="bsa-mb__tabs">';
	$first = true;
	foreach ( bslm_sections() as $sid => $s ) {
		printf( '<button type="button" class="bsa-mb__tab%s" data-tab="%s">%s</button>', $first ? ' is-active' : '', esc_attr( $sid ), esc_html( $s['title'] ) );
		$first = false;
	}
	echo '</nav><div class="bsa-mb__panels">';
	$first = true;
	foreach ( bslm_sections() as $sid => $s ) {
		printf( '<div class="bsa-mb__panel%s" data-panel="%s">', $first ? ' is-active' : '', esc_attr( $sid ) );
		$first = false;
		foreach ( $s['fields'] as $key => $f ) {
			bslm_render_field( $post->ID, $key, $f );
		}
		echo '</div>';
	}
	echo '</div></div>';
	?>
	<script>
	jQuery( function ( $ ) {
		$( '#bslm-content' ).on( 'click', '.bsa-mb__reset', function ( e ) {
			e.preventDefault();
			var $b = $( this ), $wrap = $b.closest( '.bsa-mb__field' ).find( '.bsa-mb__media' ), $t = $wrap.find( '.bsa-mb__thumbs' ).empty();
			$wrap.find( 'input[type=hidden]' ).val( $b.data( 'ids' ) );
			$.each( $b.data( 'thumbs' ) || [], function ( i, src ) { if ( src ) { $( '<img alt="">' ).attr( 'src', src ).appendTo( $t ); } } );
			$b.remove();
		} );
	} );
	</script>
	<?php
}

function bslm_render_field( $post_id, $key, $f ) {
	$val  = bslm_get( $key, $post_id );
	$name = 'bslm[' . $key . ']';
	$id   = 'bslm_' . $key;
	echo '<div class="bsa-mb__field">';

	switch ( $f['type'] ) {
		case 'select':
			$opts = is_callable( $f['options'] ) ? call_user_func( $f['options'] ) : (array) $f['options'];
			printf( '<label class="bsa-mb__label" for="%s">%s</label><select id="%1$s" name="%s">', esc_attr( $id ), esc_html( $f['label'] ), esc_attr( $name ) );
			foreach ( $opts as $ov => $ol ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $ov ), selected( $val, $ov, false ), esc_html( $ol ) );
			}
			echo '</select>';
			break;

		case 'textarea':
		case 'lines':
		case 'pairs':
			printf(
				'<label class="bsa-mb__label" for="%1$s">%2$s</label><textarea class="widefat" id="%1$s" name="%3$s" rows="%4$d">%5$s</textarea>',
				esc_attr( $id ),
				esc_html( $f['label'] ),
				esc_attr( $name ),
				isset( $f['rows'] ) ? (int) $f['rows'] : 3,
				esc_textarea( $val )
			);
			break;

		case 'image':
		case 'gallery':
			$multi    = 'gallery' === $f['type'];
			$defaults = array_values( array_filter( array_map( 'bslm_path_to_id', (array) $f['default'] ) ) );
			$ready    = count( $defaults ) === count( (array) $f['default'] );
			if ( ! $ready && ! metadata_exists( 'post', $post_id, '_bslm_' . $key ) ) {
				// Photos still importing: show no input, so saving cannot store an incomplete list.
				printf( '<span class="bsa-mb__label">%s</span><p class="description" style="color:#b26200">The original photos for this field are still being imported. Reload this screen to finish.</p></div>', esc_html( $f['label'] ) );
				return;
			}
			printf(
				'<span class="bsa-mb__label">%s</span><div class="bsa-mb__media" data-multiple="%d"><input type="hidden" name="%s" value="%s"><div class="bsa-mb__thumbs">',
				esc_html( $f['label'] ),
				$multi ? 1 : 0,
				esc_attr( $name ),
				esc_attr( $val )
			);
			foreach ( bsa_ids( $val ) as $img_id ) {
				$src = wp_get_attachment_image_url( $img_id, 'thumbnail' );
				if ( $src ) {
					printf( '<img src="%s" alt="">', esc_url( $src ) );
				}
			}
			printf(
				'</div><button type="button" class="button bsa-mb__pick">%s</button> <button type="button" class="button-link bsa-mb__clear">Remove</button></div>',
				$multi ? 'Select images' : 'Select image'
			);
			if ( $ready && $defaults && implode( ',', $defaults ) !== $val ) {
				$thumbs = array_map(
					function ( $i ) {
						return (string) wp_get_attachment_image_url( $i, 'thumbnail' );
					},
					$defaults
				);
				printf(
					' <button type="button" class="button-link bsa-mb__reset" data-ids="%s" data-thumbs="%s">Use original images</button>',
					esc_attr( implode( ',', $defaults ) ),
					esc_attr( wp_json_encode( $thumbs ) )
				);
			}
			break;

		default: // text, url
			printf(
				'<label class="bsa-mb__label" for="%1$s">%2$s</label><input class="widefat" type="%3$s" id="%1$s" name="%4$s" value="%5$s">',
				esc_attr( $id ),
				esc_html( $f['label'] ),
				'url' === $f['type'] ? 'url' : 'text',
				esc_attr( $name ),
				esc_attr( $val )
			);
	}

	if ( ! empty( $f['help'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $f['help'] ) );
	}
	echo '</div>';
}

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['bslm_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['bslm_nonce'] ), 'bslm_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$input = isset( $_POST['bslm'] ) && is_array( $_POST['bslm'] ) ? wp_unslash( $_POST['bslm'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.

		foreach ( bslm_fields() as $key => $f ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$raw = is_string( $input[ $key ] ) ? $input[ $key ] : '';
			switch ( $f['type'] ) {
				case 'select':
					$opts  = is_callable( $f['options'] ) ? call_user_func( $f['options'] ) : (array) $f['options'];
					$clean = array_key_exists( $raw, $opts ) ? $raw : (string) $f['default'];
					break;
				case 'textarea':
					$clean = wp_kses_post( $raw );
					break;
				case 'lines':
				case 'pairs':
					$clean = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$clean = esc_url_raw( trim( $raw ) );
					break;
				case 'image':
				case 'gallery':
					$clean = implode( ',', bsa_ids( $raw ) );
					break;
				default:
					$clean = 'bib_miles' === $key ? wp_kses( $raw, array( 'b' => array() ) ) : sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, '_bslm_' . $key, $clean );
		}

		if ( function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $post_id );
		}
	}
);
