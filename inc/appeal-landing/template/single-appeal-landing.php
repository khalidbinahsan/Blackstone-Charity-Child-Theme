<?php
/**
 * Template: Appeal Landing (single `appeals` post).
 * Loaded via the template_include filter in appeal-landing.php.
 * Header and footer come from the site (Elementor Theme Builder / Hello).
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$pid = get_the_ID();

	/* ---------- Data ---------- */
	$title       = bsa_get( 'hero_title' ) !== '' ? bsa_get( 'hero_title' ) : get_the_title();
	$donate_url  = bsa_get( 'donate_url' ) !== '' ? bsa_get( 'donate_url' ) : home_url( '/donate/' );
	$amounts     = bsa_amounts();
	$options     = bsa_options();
	$default_amt = (float) bsa_get( 'default_amount' );
	if ( ! in_array( $default_amt, $amounts, false ) ) {
		$default_amt = $amounts ? $amounts[ min( 1, count( $amounts ) - 1 ) ] : 0;
	}

	$slides = bsa_ids( bsa_get( 'hero_slides' ) );
	if ( ! $slides && has_post_thumbnail() ) {
		$slides = array( get_post_thumbnail_id() );
	}

	$yt_id  = bsa_youtube_id( bsa_get( 'youtube_url' ) );
	$poster = bsa_get( 'video_poster' ) ? wp_get_attachment_image_url( (int) bsa_get( 'video_poster' ), 'large' ) : '';
	if ( ! $poster && $yt_id ) {
		$poster = 'https://i.ytimg.com/vi/' . $yt_id . '/maxresdefault.jpg';
	}

	$stages = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$ids = bsa_ids( bsa_get( "stage{$i}_images" ) );
		if ( $ids ) {
			$stages[] = array( 'label' => bsa_get( "stage{$i}_label" ), 'ids' => $ids );
		}
	}

	$stats = bsa_pairs( bsa_get( 'stats' ) );
	$faqs  = bsa_faqs( bsa_get( 'faqs' ) );
	?>

<div id="bsa" class="bsa" style="--bsa-texture:url('<?php echo esc_url( BSA_TEXTURE ); ?>')">

	<!-- ===== Hero + donation box ===== -->
	<section class="bsa-hero">
		<div class="bsa-hero__slides" aria-hidden="true">
			<?php foreach ( $slides as $i => $img_id ) : ?>
				<div class="bsa-hero__bg<?php echo 0 === $i ? ' is-active' : ''; ?>" style="background-image:url('<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'full' ) ); ?>')"></div>
			<?php endforeach; ?>
		</div>
		<div class="bsa-hero__shade"></div>
		<?php if ( count( $slides ) > 1 ) : ?>
			<div class="bsa-hero__dots" role="group" aria-label="Background slides">
				<?php foreach ( $slides as $i => $img_id ) : ?>
					<button type="button" class="<?php echo 0 === $i ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( 'Show slide %d', $i + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="bsa-wrap bsa-hero__inner">
			<div class="bsa-hero__copy">
				<?php if ( bsa_get( 'hero_eyebrow' ) ) : ?>
					<span class="bsa-eyebrow bsa-eyebrow--light"><?php echo esc_html( bsa_get( 'hero_eyebrow' ) ); ?></span>
				<?php endif; ?>
				<h1 class="bsa-hero__title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( bsa_get( 'hero_subtitle' ) ) : ?>
					<p class="bsa-hero__sub"><?php echo esc_html( bsa_get( 'hero_subtitle' ) ); ?></p>
				<?php endif; ?>
				<?php if ( bsa_get( 'hero_tagline' ) ) : ?>
					<p class="bsa-hero__tag"><?php echo esc_html( bsa_get( 'hero_tagline' ) ); ?></p>
				<?php endif; ?>
				<?php $points = bsa_lines( bsa_get( 'hero_points' ) ); ?>
				<?php if ( $points ) : ?>
					<ul class="bsa-hero__points">
						<?php foreach ( $points as $pt ) : ?>
							<li><?php echo bsa_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $pt ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<aside class="bsa-donate" id="donate" aria-labelledby="bsa-donate-title"
				data-currency="<?php echo esc_attr( BSA_CURRENCY ); ?>">
				<div class="bsa-donate__head">
					<h2 id="bsa-donate-title" class="bsa-donate__title"><?php echo esc_html( bsa_get( 'widget_title' ) ); ?></h2>
					<?php if ( bsa_get( 'widget_subtitle' ) ) : ?>
						<p><?php echo esc_html( bsa_get( 'widget_subtitle' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $options ) : ?>
					<div class="bsa-donate__tabs" role="tablist">
						<button type="button" role="tab" class="is-active" aria-selected="true" data-mode="contribute"><?php echo esc_html( bsa_get( 'tab_contribute' ) ); ?></button>
						<button type="button" role="tab" aria-selected="false" data-mode="full"><?php echo esc_html( bsa_get( 'tab_full' ) ); ?></button>
					</div>
				<?php endif; ?>

				<div class="bsa-donate__panel" data-panel="contribute">
					<?php if ( $amounts ) : ?>
						<div class="bsa-amounts">
							<?php foreach ( $amounts as $amt ) : ?>
								<button type="button" class="bsa-amount<?php echo $amt == $default_amt ? ' is-active' : ''; ?>" data-amount="<?php echo esc_attr( $amt ); ?>"><?php echo esc_html( bsa_money( $amt ) ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<label class="bsa-custom">
						<span><?php echo esc_html( BSA_CURRENCY ); ?></span>
						<input type="number" min="1" step="1" inputmode="numeric" placeholder="Other amount" aria-label="Other amount">
					</label>
				</div>

				<?php if ( $options ) : ?>
					<div class="bsa-donate__panel" data-panel="full" hidden>
						<div class="bsa-locations">
							<?php foreach ( $options as $i => $opt ) : ?>
								<button type="button" class="bsa-loc<?php echo 0 === $i ? ' is-active' : ''; ?>" data-amount="<?php echo esc_attr( $opt['amount'] ); ?>" data-location="<?php echo esc_attr( $opt['name'] ); ?>">
									<span class="bsa-loc__flag"><?php echo esc_html( $opt['code'] ); ?></span>
									<span class="bsa-loc__name"><?php echo esc_html( $opt['name'] ); ?></span>
									<span class="bsa-loc__price"><?php echo esc_html( bsa_money( $opt['amount'] ) ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
						<?php if ( bsa_get( 'full_note' ) ) : ?>
							<p class="bsa-donate__note"><?php echo esc_html( bsa_get( 'full_note' ) ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<a class="bsa-btn bsa-btn--gold bsa-btn--block bsa-btn--lg bsa-donate__go" href="<?php echo esc_url( $donate_url ); ?>"
					data-base="<?php echo esc_url( $donate_url ); ?>"
					data-default="<?php echo esc_attr( $default_amt ); ?>">
					Donate <span class="bsa-donate__total"><?php echo esc_html( $default_amt ? bsa_money( $default_amt ) : '' ); ?></span>
					<?php echo bsa_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>

				<div class="bsa-donate__foot">
					<?php echo bsa_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					Secure donation &middot; Registered Charity <?php echo esc_html( BSA_CHARITY_NO ); ?>
				</div>
			</aside>
		</div>
	</section>

	<!-- ===== How it works ===== -->
	<?php $steps = bsa_pairs( bsa_get( 'steps' ) ); ?>
	<?php if ( $steps ) : ?>
		<section class="bsa-section bsa-steps">
			<div class="bsa-wrap">
				<div class="bsa-head bsa-steps__head bsa-reveal">
					<?php if ( bsa_get( 'steps_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow bsa-eyebrow--center"><?php echo esc_html( bsa_get( 'steps_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'steps_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'steps_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( bsa_get( 'steps_text' ) ) : ?>
						<p><?php echo esc_html( bsa_get( 'steps_text' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bsa-steps__carousel">
					<ol class="bsa-steps__grid">
						<?php foreach ( $steps as $i => $s ) : ?>
							<li class="bsa-step">
								<span class="bsa-step__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<span class="bsa-step__icon"><?php echo bsa_icon( $s[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div class="bsa-step__text">
									<strong><?php echo esc_html( isset( $s[1] ) ? $s[1] : '' ); ?></strong>
									<?php if ( ! empty( $s[2] ) ) : ?>
										<span><?php echo esc_html( $s[2] ); ?></span>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
					<button type="button" class="bsa-steps__btn bsa-steps__btn--prev" aria-label="Previous steps"><?php echo bsa_icon( 'prev' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					<button type="button" class="bsa-steps__btn bsa-steps__btn--next" aria-label="Next steps"><?php echo bsa_icon( 'next' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				</div>
				<div class="bsa-steps__dots"></div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Intro + video ===== -->
	<?php if ( bsa_get( 'intro_heading' ) || bsa_get( 'intro_content' ) || $yt_id ) : ?>
		<section class="bsa-section">
			<div class="bsa-wrap bsa-intro<?php echo $yt_id ? '' : ' bsa-intro--solo'; ?>">
				<div class="bsa-intro__copy bsa-reveal">
					<?php if ( bsa_get( 'intro_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( bsa_get( 'intro_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'intro_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'intro_heading' ) ); ?></h2>
					<?php endif; ?>
					<div class="bsa-prose"><?php echo wp_kses_post( wpautop( bsa_get( 'intro_content' ) ) ); ?></div>
					<?php if ( bsa_get( 'intro_callout' ) ) : ?>
						<div class="bsa-callout">
							<?php echo bsa_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<p><?php echo bsa_link_emails( esc_html( bsa_get( 'intro_callout' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						</div>
					<?php endif; ?>
					<a href="#donate" class="bsa-btn bsa-btn--dark">Donate Now</a>
				</div>
				<?php if ( $yt_id ) : ?>
					<div class="bsa-video bsa-reveal" data-yt="<?php echo esc_attr( $yt_id ); ?>">
						<button type="button" class="bsa-video__poster" aria-label="<?php echo esc_attr( 'Play video: ' . bsa_get( 'video_label' ) ); ?>">
							<img src="<?php echo esc_url( $poster ); ?>" alt="" loading="lazy">
							<span class="bsa-video__play"><?php echo bsa_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="bsa-video__label"><?php echo esc_html( bsa_get( 'video_label' ) ); ?></span>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Project cards ===== -->
	<?php if ( $options ) : ?>
		<section class="bsa-section bsa-pattern">
			<div class="bsa-wrap">
				<div class="bsa-head bsa-reveal">
					<?php if ( bsa_get( 'cards_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow bsa-eyebrow--center"><?php echo esc_html( bsa_get( 'cards_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'cards_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'cards_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( bsa_get( 'cards_text' ) ) : ?>
						<p><?php echo esc_html( bsa_get( 'cards_text' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bsa-cards">
					<?php foreach ( $options as $i => $opt ) : ?>
						<article class="bsa-card bsa-reveal">
							<div class="bsa-card__icon"><?php echo bsa_icon( 'arch' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php if ( bsa_get( 'cards_label' ) ) : ?>
								<span class="bsa-card__label"><?php echo esc_html( bsa_get( 'cards_label' ) ); ?></span>
							<?php endif; ?>
							<h3 class="bsa-card__title"><?php echo esc_html( $opt['name'] ); ?></h3>
							<p class="bsa-card__price"><?php echo esc_html( bsa_money( $opt['amount'] ) ); ?></p>
							<p class="bsa-card__desc"><?php echo esc_html( bsa_get( 'cards_desc' ) ); ?></p>
							<button type="button" class="bsa-btn bsa-btn--gold bsa-btn--block" data-quick="<?php echo esc_attr( $i ); ?>">Donate <?php echo esc_html( bsa_money( $opt['amount'] ) ); ?></button>
						</article>
					<?php endforeach; ?>
					<?php if ( bsa_get( 'cards_any' ) ) : ?>
						<article class="bsa-card bsa-card--dark bsa-reveal">
							<div class="bsa-card__icon"><?php echo bsa_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<span class="bsa-card__label">Any amount</span>
							<h3 class="bsa-card__title"><?php echo esc_html( bsa_get( 'cards_any_title' ) ); ?></h3>
							<p class="bsa-card__price bsa-card__price--sm">Your choice</p>
							<p class="bsa-card__desc"><?php echo esc_html( bsa_get( 'cards_any_text' ) ); ?></p>
							<a href="#donate" class="bsa-btn bsa-btn--light bsa-btn--block">Choose amount</a>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Stats ===== -->
	<?php if ( $stats ) : ?>
		<?php $stats_bg = bsa_get( 'stats_image' ) ? wp_get_attachment_image_url( (int) bsa_get( 'stats_image' ), 'large' ) : ''; ?>
		<section class="bsa-stats"<?php echo $stats_bg ? ' style="--bsa-stats-bg:url(\'' . esc_url( $stats_bg ) . '\')"' : ''; ?>>
			<div class="bsa-wrap bsa-stats__grid" style="--bsa-cols:<?php echo (int) min( 4, count( $stats ) ); ?>">
				<?php foreach ( $stats as $s ) : ?>
					<div class="bsa-stat">
						<strong><?php echo esc_html( $s[0] ); ?></strong>
						<span><?php echo esc_html( isset( $s[1] ) ? $s[1] : '' ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Story 1 ===== -->
	<?php if ( bsa_get( 'split1_heading' ) || bsa_get( 'split1_content' ) ) : ?>
		<section class="bsa-section">
			<div class="bsa-wrap bsa-split">
				<?php if ( bsa_get( 'split1_image' ) ) : ?>
					<figure class="bsa-split__media bsa-reveal">
						<?php echo wp_get_attachment_image( (int) bsa_get( 'split1_image' ), 'large', false, array( 'loading' => 'lazy' ) ); ?>
						<?php if ( bsa_get( 'split1_caption' ) ) : ?>
							<figcaption><?php echo esc_html( bsa_get( 'split1_caption' ) ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
				<div class="bsa-split__copy bsa-reveal">
					<?php if ( bsa_get( 'split1_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( bsa_get( 'split1_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'split1_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'split1_heading' ) ); ?></h2>
					<?php endif; ?>
					<div class="bsa-prose"><?php echo wp_kses_post( wpautop( bsa_get( 'split1_content' ) ) ); ?></div>
					<?php if ( bsa_get( 'split1_emphasis' ) ) : ?>
						<p class="bsa-emphasis"><?php echo esc_html( bsa_get( 'split1_emphasis' ) ); ?></p>
					<?php endif; ?>
					<?php if ( bsa_get( 'split1_button' ) ) : ?>
						<a href="#donate" class="bsa-btn bsa-btn--gold"><?php echo esc_html( bsa_get( 'split1_button' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Quote ===== -->
	<?php if ( bsa_get( 'quote_text' ) ) : ?>
		<section class="bsa-quote">
			<div class="bsa-wrap bsa-quote__inner">
				<?php echo bsa_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( bsa_get( 'quote_intro' ) ) : ?>
					<p class="bsa-quote__intro"><?php echo esc_html( bsa_get( 'quote_intro' ) ); ?></p>
				<?php endif; ?>
				<blockquote>&ldquo;<?php echo esc_html( trim( bsa_get( 'quote_text' ), " \t\n\r\"“”" ) ); ?>&rdquo;</blockquote>
				<?php if ( bsa_get( 'quote_cite' ) ) : ?>
					<cite><?php echo esc_html( trim( bsa_get( 'quote_cite' ), '() ' ) ); ?></cite>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Story 2 ===== -->
	<?php if ( bsa_get( 'split2_heading' ) || bsa_get( 'split2_content' ) ) : ?>
		<section class="bsa-section">
			<div class="bsa-wrap bsa-split bsa-split--reverse">
				<?php if ( bsa_get( 'split2_image' ) ) : ?>
					<figure class="bsa-split__media bsa-reveal<?php echo bsa_get( 'split2_inset' ) ? ' bsa-split__media--stack' : ''; ?>">
						<?php echo wp_get_attachment_image( (int) bsa_get( 'split2_image' ), 'large', false, array( 'loading' => 'lazy', 'class' => 'bsa-split__main' ) ); ?>
						<?php if ( bsa_get( 'split2_inset' ) ) : ?>
							<?php echo wp_get_attachment_image( (int) bsa_get( 'split2_inset' ), 'medium_large', false, array( 'loading' => 'lazy', 'class' => 'bsa-split__inset' ) ); ?>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
				<div class="bsa-split__copy bsa-reveal">
					<?php if ( bsa_get( 'split2_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( bsa_get( 'split2_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'split2_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'split2_heading' ) ); ?></h2>
					<?php endif; ?>
					<div class="bsa-prose"><?php echo wp_kses_post( wpautop( bsa_get( 'split2_content' ) ) ); ?></div>
					<?php if ( bsa_get( 'split2_callout' ) ) : ?>
						<div class="bsa-callout bsa-callout--dark">
							<?php echo bsa_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<p><?php echo wp_kses( bsa_get( 'split2_callout' ), array( 'strong' => array(), 'em' => array(), 'a' => array( 'href' => array() ) ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Gallery ===== -->
	<?php if ( $stages ) : ?>
		<section class="bsa-section bsa-gallery">
			<div class="bsa-wrap">
				<div class="bsa-head bsa-reveal">
					<?php if ( bsa_get( 'gallery_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow bsa-eyebrow--center"><?php echo esc_html( bsa_get( 'gallery_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'gallery_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'gallery_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( bsa_get( 'gallery_text' ) ) : ?>
						<p><?php echo esc_html( bsa_get( 'gallery_text' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( count( $stages ) > 1 ) : ?>
					<div class="bsa-gtabs" role="tablist">
						<?php foreach ( $stages as $i => $st ) : ?>
							<button type="button" role="tab" class="<?php echo 0 === $i ? 'is-active' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-stage="<?php echo (int) $i; ?>">
								<span><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php echo esc_html( $st['label'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="bsa-slider">
					<button type="button" class="bsa-slider__btn bsa-slider__btn--prev" aria-label="Previous images"><?php echo bsa_icon( 'prev' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					<div class="bsa-slider__track">
						<?php foreach ( $stages as $i => $st ) : ?>
							<?php foreach ( $st['ids'] as $n => $img_id ) : ?>
								<?php
								$alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
								$alt = $alt ? $alt : sprintf( '%s — %s (%d of %d)', $title, $st['label'], $n + 1, count( $st['ids'] ) );
								?>
								<button type="button" class="bsa-slide" data-stage="<?php echo (int) $i; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'full' ) ); ?>" data-alt="<?php echo esc_attr( $alt ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
									<?php echo wp_get_attachment_image( $img_id, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => $alt ) ); ?>
								</button>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</div>
					<button type="button" class="bsa-slider__btn bsa-slider__btn--next" aria-label="Next images"><?php echo bsa_icon( 'next' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Proposal box ===== -->
	<?php if ( bsa_get( 'budget_heading' ) || bsa_get( 'budget_list' ) ) : ?>
		<?php $email = bsa_get( 'budget_email' ); ?>
		<section class="bsa-section bsa-pattern">
			<div class="bsa-wrap bsa-budget">
				<div class="bsa-reveal">
					<?php if ( bsa_get( 'budget_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( bsa_get( 'budget_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'budget_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'budget_heading' ) ); ?></h2>
					<?php endif; ?>
					<div class="bsa-prose"><?php echo wp_kses_post( wpautop( bsa_get( 'budget_content' ) ) ); ?></div>
				</div>
				<div class="bsa-proposal bsa-reveal">
					<?php if ( bsa_get( 'budget_list_title' ) ) : ?>
						<h3 class="bsa-proposal__title"><?php echo esc_html( bsa_get( 'budget_list_title' ) ); ?></h3>
					<?php endif; ?>
					<?php $list = bsa_lines( bsa_get( 'budget_list' ) ); ?>
					<?php if ( $list ) : ?>
						<ul class="bsa-checks">
							<?php foreach ( $list as $li ) : ?>
								<li><?php echo esc_html( $li ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<?php if ( bsa_get( 'budget_label' ) ) : ?>
							<p class="bsa-proposal__label"><?php echo esc_html( bsa_get( 'budget_label' ) ); ?></p>
						<?php endif; ?>
						<a class="bsa-btn bsa-btn--dark bsa-btn--block" href="<?php echo esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( $title . ' proposal' ) ); ?>">
							<?php echo bsa_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php echo esc_html( $email ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== FAQ ===== -->
	<?php if ( $faqs ) : ?>
		<section class="bsa-section">
			<div class="bsa-wrap bsa-faq">
				<div class="bsa-reveal">
					<?php if ( bsa_get( 'faq_eyebrow' ) ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( bsa_get( 'faq_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<?php if ( bsa_get( 'faq_heading' ) ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( bsa_get( 'faq_heading' ) ); ?></h2>
					<?php endif; ?>
					<?php if ( bsa_get( 'faq_text' ) ) : ?>
						<p><?php echo bsa_link_emails( esc_html( bsa_get( 'faq_text' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<?php endif; ?>
				</div>
				<div class="bsa-accordion bsa-reveal">
					<?php foreach ( $faqs as $i => $faq ) : ?>
						<details<?php echo 0 === $i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $faq['q'] ); ?></summary>
							<div class="bsa-accordion__a"><?php echo wp_kses_post( wpautop( bsa_link_emails( esc_html( $faq['a'] ) ) ) ); ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Closing banner ===== -->
	<?php if ( bsa_get( 'cta_heading' ) ) : ?>
		<?php
		$cta_bg = bsa_get( 'cta_image' ) ? wp_get_attachment_image_url( (int) bsa_get( 'cta_image' ), 'full' ) : '';
		if ( ! $cta_bg && $slides ) {
			$cta_bg = wp_get_attachment_image_url( $slides[0], 'full' );
		}
		?>
		<section class="bsa-cta"<?php echo $cta_bg ? ' style="background-image:url(\'' . esc_url( $cta_bg ) . '\')"' : ''; ?>>
			<div class="bsa-cta__shade"></div>
			<div class="bsa-wrap bsa-cta__inner">
				<h2 class="bsa-cta__title"><?php echo esc_html( bsa_get( 'cta_heading' ) ); ?></h2>
				<?php if ( bsa_get( 'cta_text' ) ) : ?>
					<p><?php echo esc_html( bsa_get( 'cta_text' ) ); ?></p>
				<?php endif; ?>
				<div class="bsa-cta__btns">
					<?php if ( bsa_get( 'cta_button' ) ) : ?>
						<a href="#donate" class="bsa-btn bsa-btn--gold bsa-btn--lg"><?php echo esc_html( bsa_get( 'cta_button' ) ); ?></a>
					<?php endif; ?>
					<?php if ( bsa_get( 'cta_secondary' ) && bsa_get( 'cta_secondary_url' ) ) : ?>
						<a href="<?php echo esc_url( bsa_get( 'cta_secondary_url' ) ); ?>" class="bsa-btn bsa-btn--ghost bsa-btn--lg"><?php echo esc_html( bsa_get( 'cta_secondary' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Mobile sticky donate bar ===== -->
	<div class="bsa-sticky">
		<div>
			<strong><?php echo esc_html( $title ); ?></strong>
			<?php if ( bsa_get( 'sticky_sub' ) ) : ?>
				<span><?php echo esc_html( bsa_get( 'sticky_sub' ) ); ?></span>
			<?php endif; ?>
		</div>
		<a href="#donate" class="bsa-btn bsa-btn--gold">Donate Now</a>
	</div>

	<!-- ===== Lightbox ===== -->
	<div class="bsa-lightbox" hidden>
		<button type="button" class="bsa-lightbox__close" aria-label="Close">&times;</button>
		<button type="button" class="bsa-lightbox__nav bsa-lightbox__nav--prev" aria-label="Previous"><?php echo bsa_icon( 'prev' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<img alt="">
		<button type="button" class="bsa-lightbox__nav bsa-lightbox__nav--next" aria-label="Next"><?php echo bsa_icon( 'next' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<p class="bsa-lightbox__cap"></p>
	</div>

</div><!-- #bsa -->

	<?php
endwhile;

get_footer();
