<?php
/**
 * Appeal Landing — edit-screen meta box.
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'bsa-landing', 'Appeal Landing Page', 'bsa_render_metabox', BSA_POST_TYPE, 'normal', 'high' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || BSA_POST_TYPE !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'bsa-admin', BSA_URL . '/assets/admin.css', array(), filemtime( BSA_DIR . '/assets/admin.css' ) );
		wp_enqueue_script( 'bsa-admin', BSA_URL . '/assets/admin.js', array( 'jquery' ), filemtime( BSA_DIR . '/assets/admin.js' ), true );
	}
);

function bsa_render_metabox( $post ) {
	wp_nonce_field( 'bsa_save', 'bsa_nonce' );
	$sections = bsa_sections();
	echo '<div class="bsa-mb">';

	echo '<nav class="bsa-mb__tabs">';
	$first = true;
	foreach ( $sections as $sid => $section ) {
		printf(
			'<button type="button" class="bsa-mb__tab%s" data-tab="%s">%s</button>',
			$first ? ' is-active' : '',
			esc_attr( $sid ),
			esc_html( $section['title'] )
		);
		$first = false;
	}
	echo '</nav><div class="bsa-mb__panels">';

	$first = true;
	foreach ( $sections as $sid => $section ) {
		printf( '<div class="bsa-mb__panel%s" data-panel="%s">', $first ? ' is-active' : '', esc_attr( $sid ) );
		$first = false;
		foreach ( $section['fields'] as $key => $f ) {
			bsa_render_field( $post->ID, $key, $f );
		}
		if ( 'general' === $sid ) {
			bsa_render_preset_box( $post );
		}
		echo '</div>';
	}
	echo '</div></div>';
}

/** "Load preset content" option + report of images that weren't found. */
function bsa_render_preset_box( $post ) {
	$presets = bsa_presets();
	$missing = get_post_meta( $post->ID, '_bsa_preset_missing', true );

	echo '<div class="bsa-mb__preset">';
	echo '<label class="bsa-mb__label" for="bsa_load_preset">Load ready-made content</label>';
	echo '<select id="bsa_load_preset" name="bsa_load_preset"><option value="">— None —</option>';
	foreach ( $presets as $slug => $label ) {
		printf( '<option value="%s">%s</option>', esc_attr( $slug ), esc_html( $label ) );
	}
	echo '</select>';
	echo '<p class="description"><strong>Overwrites every field in this box</strong> on the next Update / Publish. Images are matched in the Media Library automatically.</p>';

	if ( is_array( $missing ) && $missing ) {
		echo '<div class="notice notice-warning inline"><p><strong>These images were not found in the Media Library</strong> — upload them, then pick them in the right tab:</p><ul>';
		foreach ( $missing as $path ) {
			printf( '<li><code>%s</code></li>', esc_html( $path ) );
		}
		echo '</ul></div>';
	}
	echo '</div>';
}

function bsa_render_field( $post_id, $key, $f ) {
	$val  = bsa_get( $key, $post_id );
	$name = 'bsa[' . $key . ']';
	$id   = 'bsa_' . $key;

	echo '<div class="bsa-mb__field bsa-mb__field--' . esc_attr( $f['type'] ) . '">';

	switch ( $f['type'] ) {
		case 'checkbox':
			printf(
				'<label class="bsa-mb__check"><input type="hidden" name="%1$s" value=""><input type="checkbox" id="%2$s" name="%1$s" value="1" %3$s> %4$s</label>',
				esc_attr( $name ),
				esc_attr( $id ),
				checked( $val, '1', false ),
				esc_html( $f['label'] )
			);
			break;

		case 'select':
			$opts = is_callable( $f['options'] ) ? call_user_func( $f['options'] ) : (array) $f['options'];
			printf( '<label class="bsa-mb__label" for="%s">%s</label><select id="%1$s" name="%s">', esc_attr( $id ), esc_html( $f['label'] ), esc_attr( $name ) );
			foreach ( $opts as $ov => $ol ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $ov ), selected( $val, $ov, false ), esc_html( $ol ) );
			}
			echo '</select>';
			break;

		case 'editor':
			printf( '<label class="bsa-mb__label" for="%s">%s</label>', esc_attr( $id ), esc_html( $f['label'] ) );
			wp_editor(
				$val,
				$id,
				array(
					'textarea_name' => $name,
					'textarea_rows' => 8,
					'media_buttons' => false,
					'tinymce'       => false,
					'quicktags'     => array( 'buttons' => 'strong,em,link,ul,ol,li' ),
				)
			);
			break;

		case 'textarea':
		case 'lines':
		case 'pairs':
		case 'faq':
			$rows = 'faq' === $f['type'] ? 12 : 4;
			printf(
				'<label class="bsa-mb__label" for="%1$s">%2$s</label><textarea class="widefat" id="%1$s" name="%3$s" rows="%4$d">%5$s</textarea>',
				esc_attr( $id ),
				esc_html( $f['label'] ),
				esc_attr( $name ),
				$rows,
				esc_textarea( $val )
			);
			break;

		case 'image':
		case 'gallery':
			$multi = 'gallery' === $f['type'];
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
			break;

		default: // text, url, email, number
			$type = in_array( $f['type'], array( 'url', 'email', 'number' ), true ) ? $f['type'] : 'text';
			printf(
				'<label class="bsa-mb__label" for="%1$s">%2$s</label><input class="widefat" type="%3$s" id="%1$s" name="%4$s" value="%5$s" placeholder="%6$s">',
				esc_attr( $id ),
				esc_html( $f['label'] ),
				esc_attr( $type ),
				esc_attr( $name ),
				esc_attr( $val ),
				'hero_title' === $key ? esc_attr( get_the_title( $post_id ) ) : ''
			);
	}

	if ( ! empty( $f['help'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $f['help'] ) );
	}
	echo '</div>';
}

add_action(
	'save_post_' . BSA_POST_TYPE,
	function ( $post_id ) {
		if ( ! isset( $_POST['bsa_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['bsa_nonce'] ), 'bsa_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$input = isset( $_POST['bsa'] ) && is_array( $_POST['bsa'] ) ? wp_unslash( $_POST['bsa'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.

		foreach ( bsa_fields() as $key => $f ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$raw = is_string( $input[ $key ] ) ? $input[ $key ] : '';
			switch ( $f['type'] ) {
				case 'checkbox':
					$clean = '1' === $raw ? '1' : '';
					break;
				case 'select':
					$opts  = is_callable( $f['options'] ) ? call_user_func( $f['options'] ) : (array) $f['options'];
					$clean = array_key_exists( $raw, $opts ) ? $raw : (string) $f['default'];
					break;
				case 'editor':
				case 'textarea':
					$clean = wp_kses_post( $raw );
					break;
				case 'lines':
				case 'pairs':
				case 'faq':
					$clean = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$clean = esc_url_raw( trim( $raw ) );
					break;
				case 'email':
					$clean = sanitize_email( $raw );
					break;
				case 'number':
					$clean = '' === trim( $raw ) ? '' : (string) absint( $raw );
					break;
				case 'image':
				case 'gallery':
					$clean = implode( ',', bsa_ids( $raw ) );
					break;
				default:
					$clean = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, '_bsa_' . $key, $clean );
		}

		// Ready-made content (runs after the fields, so it wins).
		$preset = isset( $_POST['bsa_load_preset'] ) ? sanitize_key( wp_unslash( $_POST['bsa_load_preset'] ) ) : '';
		if ( $preset && array_key_exists( $preset, bsa_presets() ) ) {
			$missing = bsa_apply_preset( $post_id, $preset );
			if ( $missing ) {
				update_post_meta( $post_id, '_bsa_preset_missing', $missing );
			} else {
				delete_post_meta( $post_id, '_bsa_preset_missing' );
			}
		}
	}
);
