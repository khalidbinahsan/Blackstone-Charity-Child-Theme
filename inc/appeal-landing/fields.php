<?php
/**
 * Appeal Landing — field schema.
 *
 * Every field is stored as its own post meta key: `_bsa_{key}`.
 * A field that has never been saved returns its `default`.
 *
 * Types:
 *   checkbox | text | textarea | editor | url | email | number | image | gallery
 *   lines   — one item per line
 *   pairs   — one item per line, parts separated by "|"
 *   faq     — blocks separated by a blank line; first line = question, rest = answer
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

function bsa_sections() {
	return array(

		'general' => array(
			'title'  => 'General',
			'fields' => array(
				'enabled'    => array( 'type' => 'checkbox', 'label' => 'Use a custom design for this appeal', 'default' => '', 'help' => 'When unticked, this appeal keeps rendering with Elementor exactly as before.' ),
				'design'     => array( 'type' => 'select', 'label' => 'Design', 'default' => 'landing', 'options' => 'bsa_designs', 'help' => 'Each design is a template file in inc/appeal-landing/template/ (single-appeal-{design}.php).' ),
				'donate_url' => array( 'type' => 'url', 'label' => 'Donation app URL', 'default' => '', 'help' => 'e.g. https://app.blackstonecharity.co.uk/appeal/build-a-masjid-educate-a-generation-change-lives — the page adds ?amount=…&type=…&location=… automatically.' ),
			),
		),

		'hero' => array(
			'title'  => 'Hero',
			'fields' => array(
				'hero_eyebrow'  => array( 'type' => 'text', 'label' => 'Small label above title', 'default' => '' ),
				'hero_title'    => array( 'type' => 'text', 'label' => 'Title', 'default' => '', 'help' => 'Leave blank to use the appeal title.' ),
				'hero_subtitle' => array( 'type' => 'text', 'label' => 'Subtitle (gold)', 'default' => '' ),
				'hero_tagline'  => array( 'type' => 'textarea', 'label' => 'Tagline (italic)', 'default' => '' ),
				'hero_points'   => array( 'type' => 'lines', 'label' => 'Tick points', 'default' => '', 'help' => 'One per line.' ),
				'hero_slides'   => array( 'type' => 'gallery', 'label' => 'Background slideshow images', 'default' => '', 'help' => 'Fades every 5 seconds. Falls back to the featured image.' ),
			),
		),

		'widget' => array(
			'title'  => 'Donation box',
			'fields' => array(
				'widget_title'     => array( 'type' => 'text', 'label' => 'Box title', 'default' => 'Give towards this appeal' ),
				'widget_subtitle'  => array( 'type' => 'text', 'label' => 'Box subtitle', 'default' => 'Choose a project, then select your amount' ),
				'tab_contribute'   => array( 'type' => 'text', 'label' => 'Tab 1 label (any amount)', 'default' => 'Contribute' ),
				'amounts'          => array( 'type' => 'text', 'label' => 'Preset amounts', 'default' => '50, 100, 250, 500, 1000, 2500', 'help' => 'Comma separated, whole pounds.' ),
				'default_amount'   => array( 'type' => 'number', 'label' => 'Pre-selected amount', 'default' => '100' ),
				'tab_full'         => array( 'type' => 'text', 'label' => 'Tab 2 label (fixed-price projects)', 'default' => 'Fund a Full Project', 'help' => 'Tab 2 only shows when there is at least one project option below.' ),
				'full_options'     => array( 'type' => 'pairs', 'label' => 'Project options', 'default' => '', 'help' => 'One per line: Location | Amount | Short code (optional). e.g. Pakistan | 10000 | PK' ),
				'full_note'        => array( 'type' => 'text', 'label' => 'Note under project options', 'default' => '' ),
			),
		),

		'steps' => array(
			'title'  => 'How it works',
			'fields' => array(
				'steps_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Your journey with us' ),
				'steps_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'How It Works' ),
				'steps_text'    => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => 'A simple, transparent and meaningful process. From your intention to a completed Masjid or Water Well, we guide you every step of the way, so you can build a Sadaqah Jariyah that keeps giving for years to come.' ),
				'steps'         => array( 'type' => 'pairs', 'label' => 'Steps', 'default' => 'pin | Choose Your Project | Pick a Masjid or Water Well to suit your budget.
wallet | Flexible Payments | Spread the cost in easy instalments.
plaque | Add a Plaque Name | Dedicate it in a loved one’s name.
clock | Request Received | Our on-ground team begins preparations.
tools | Construction Begins | Resources are allocated and work starts.
chat | Donor Care Updates | Regular progress updates from our team.
report | Final Impact Report | A report with photos once complete.', 'help' => 'One per line: icon | Title | Text. Keep text short (about 40 characters) so it fits on two lines. Icons: pin, wallet, plaque, clock, tools, chat, report, sparkle, shield, heart, home, check, mail, globe, users, star, arch.' ),
			),
		),

		'intro' => array(
			'title'  => 'Intro + video',
			'fields' => array(
				'intro_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'About this appeal' ),
				'intro_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'intro_content' => array( 'type' => 'editor', 'label' => 'Text', 'default' => '' ),
				'intro_callout' => array( 'type' => 'textarea', 'label' => 'Highlighted note (envelope icon)', 'default' => '', 'help' => 'Email addresses become links automatically.' ),
				'youtube_url'   => array( 'type' => 'url', 'label' => 'YouTube URL', 'default' => '' ),
				'video_poster'  => array( 'type' => 'image', 'label' => 'Video cover image', 'default' => '', 'help' => 'Optional — YouTube thumbnail is used if empty.' ),
				'video_label'   => array( 'type' => 'text', 'label' => 'Video label', 'default' => 'Watch the video' ),
			),
		),

		'cards' => array(
			'title'  => 'Project cards',
			'fields' => array(
				'cards_eyebrow'     => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Choose your project' ),
				'cards_heading'     => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Building cost by location', 'help' => 'Cards are generated from "Project options" in the Donation box tab. Section hides when there are none.' ),
				'cards_text'        => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => '' ),
				'cards_label'       => array( 'type' => 'text', 'label' => 'Small label on each card', 'default' => 'Full project' ),
				'cards_desc'        => array( 'type' => 'text', 'label' => 'Description on each card', 'default' => '' ),
				'cards_any'         => array( 'type' => 'checkbox', 'label' => 'Add the dark "Any amount" card', 'default' => '1' ),
				'cards_any_title'   => array( 'type' => 'text', 'label' => '"Any amount" card title', 'default' => 'Contribute' ),
				'cards_any_text'    => array( 'type' => 'text', 'label' => '"Any amount" card text', 'default' => 'Give any amount towards this appeal.' ),
			),
		),

		'stats' => array(
			'title'  => 'Stats band',
			'fields' => array(
				'stats'       => array( 'type' => 'pairs', 'label' => 'Stats', 'default' => '', 'help' => 'One per line: Number | Label. e.g. 100–120 | Worshippers per Masjid' ),
				'stats_image' => array( 'type' => 'image', 'label' => 'Faint background image', 'default' => '' ),
			),
		),

		'split1' => array(
			'title'  => 'Story 1 (image left)',
			'fields' => array(
				'split1_eyebrow'  => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Why it matters' ),
				'split1_heading'  => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'split1_content'  => array( 'type' => 'editor', 'label' => 'Text', 'default' => '' ),
				'split1_emphasis' => array( 'type' => 'text', 'label' => 'Closing line (gold italic)', 'default' => '' ),
				'split1_image'    => array( 'type' => 'image', 'label' => 'Image', 'default' => '' ),
				'split1_caption'  => array( 'type' => 'text', 'label' => 'Image caption pill', 'default' => '' ),
				'split1_button'   => array( 'type' => 'text', 'label' => 'Button label', 'default' => 'Donate Now', 'help' => 'Leave blank to hide.' ),
			),
		),

		'quote' => array(
			'title'  => 'Quote / Hadith',
			'fields' => array(
				'quote_intro' => array( 'type' => 'text', 'label' => 'Intro line', 'default' => '' ),
				'quote_text'  => array( 'type' => 'textarea', 'label' => 'Quote', 'default' => '' ),
				'quote_cite'  => array( 'type' => 'text', 'label' => 'Source', 'default' => '' ),
			),
		),

		'split2' => array(
			'title'  => 'Story 2 (image right)',
			'fields' => array(
				'split2_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Our approach' ),
				'split2_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'split2_content' => array( 'type' => 'editor', 'label' => 'Text', 'default' => '' ),
				'split2_callout' => array( 'type' => 'textarea', 'label' => 'Dark highlighted note', 'default' => '', 'help' => 'Basic HTML allowed, e.g. <strong>Sadaqah Jariyah</strong>.' ),
				'split2_image'   => array( 'type' => 'image', 'label' => 'Main image', 'default' => '' ),
				'split2_inset'   => array( 'type' => 'image', 'label' => 'Small overlapping image', 'default' => '' ),
			),
		),

		'gallery' => array(
			'title'  => 'Gallery',
			'fields' => array(
				'gallery_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Project journey' ),
				'gallery_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'gallery_text'    => array( 'type' => 'text', 'label' => 'Intro text', 'default' => '' ),
				'stage1_label'    => array( 'type' => 'text', 'label' => 'Tab 1 label', 'default' => 'Before' ),
				'stage1_images'   => array( 'type' => 'gallery', 'label' => 'Tab 1 images', 'default' => '' ),
				'stage2_label'    => array( 'type' => 'text', 'label' => 'Tab 2 label', 'default' => 'During' ),
				'stage2_images'   => array( 'type' => 'gallery', 'label' => 'Tab 2 images', 'default' => '' ),
				'stage3_label'    => array( 'type' => 'text', 'label' => 'Tab 3 label', 'default' => 'After' ),
				'stage3_images'   => array( 'type' => 'gallery', 'label' => 'Tab 3 images', 'default' => '' ),
			),
		),

		'budget' => array(
			'title'  => 'Proposal box',
			'fields' => array(
				'budget_eyebrow'    => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Tailored proposals' ),
				'budget_heading'    => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'budget_content'    => array( 'type' => 'editor', 'label' => 'Text', 'default' => '' ),
				'budget_list_title' => array( 'type' => 'text', 'label' => 'Box title', 'default' => '' ),
				'budget_list'       => array( 'type' => 'lines', 'label' => 'Checklist', 'default' => '', 'help' => 'One per line.' ),
				'budget_label'      => array( 'type' => 'text', 'label' => 'Label above button', 'default' => 'Enquire today:' ),
				'budget_email'      => array( 'type' => 'email', 'label' => 'Enquiry email', 'default' => BSA_EMAIL ),
			),
		),

		'faq' => array(
			'title'  => 'FAQs',
			'fields' => array(
				'faq_eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'FAQs' ),
				'faq_heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Your questions, answered' ),
				'faq_text'    => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => 'Can’t find what you’re looking for? Email ' . BSA_EMAIL . '.' ),
				'faqs'        => array( 'type' => 'faq', 'label' => 'Questions', 'default' => '', 'help' => "First line = question, following line(s) = answer. Leave a blank line between FAQs." ),
			),
		),

		'cta' => array(
			'title'  => 'Closing banner',
			'fields' => array(
				'cta_heading'   => array( 'type' => 'text', 'label' => 'Heading', 'default' => '' ),
				'cta_text'      => array( 'type' => 'textarea', 'label' => 'Text', 'default' => '' ),
				'cta_image'     => array( 'type' => 'image', 'label' => 'Background image', 'default' => '' ),
				'cta_button'    => array( 'type' => 'text', 'label' => 'Main button label', 'default' => 'Donate Now' ),
				'cta_secondary' => array( 'type' => 'text', 'label' => 'Second button label', 'default' => 'Request a proposal', 'help' => 'Leave blank to hide.' ),
				'cta_secondary_url' => array( 'type' => 'text', 'label' => 'Second button link', 'default' => 'mailto:' . BSA_EMAIL ),
			),
		),

		'sticky' => array(
			'title'  => 'Mobile bar',
			'fields' => array(
				'sticky_sub' => array( 'type' => 'text', 'label' => 'Small text under the title', 'default' => '' ),
			),
		),
	);
}

/** Flat map of key => field definition. */
function bsa_fields() {
	static $flat = null;
	if ( null === $flat ) {
		$flat = array();
		foreach ( bsa_sections() as $section ) {
			$flat += $section['fields'];
		}
	}
	return $flat;
}
