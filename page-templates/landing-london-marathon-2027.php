<?php
/**
 * Template Name: London Marathon 2027 (MSN x BSC)
 *
 * Regular page template. Shares the look of the Appeal Landing pages
 * (fonts, colours, buttons — inc/appeal-landing/assets/appeal.css) and adds
 * its own layout in inc/appeal-landing/assets/page-london-marathon.css.
 *
 * Content is edited in WordPress admin: the "Page Content" box on the page's
 * edit screen (fields and defaults in inc/appeal-landing/marathon-page.php).
 *
 * @package hello-elementor-child
 */

defined( 'ABSPATH' ) || exit;

$css = BSA_DIR . '/assets/page-london-marathon.css';
wp_enqueue_style( 'bsa-page-london-marathon', BSA_URL . '/assets/page-london-marathon.css', array( 'bsa-appeal' ), file_exists( $css ) ? filemtime( $css ) : null );

get_header();

$page = bslm_data( get_queried_object_id() );

$img     = function ( $id, $size = 'large', $attr = array() ) {
	return $id ? wp_get_attachment_image( $id, $size, false, $attr + array( 'loading' => 'lazy' ) ) : '';
};
$img_url = function ( $id, $size = 'full' ) {
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
};
$paras   = function ( $text ) {
	return wp_kses_post( wpautop( $text ) );
};

$slides = array_values( array_filter( array_map( $img_url, $page['hero']['slides'] ) ) );
$causes = $page['causes'];
$bib    = $page['bib'];
?>

<div id="bsa" class="bsa bsa-mr" style="--bsa-texture:url('<?php echo esc_url( BSA_TEXTURE ); ?>')">

	<!-- ===== Hero ===== -->
	<section class="bsa-hero bsa-mr-hero">
		<div class="bsa-hero__slides" aria-hidden="true">
			<?php foreach ( $slides as $i => $src ) : ?>
				<div class="bsa-hero__bg<?php echo 0 === $i ? ' is-active' : ''; ?>" style="background-image:url('<?php echo esc_url( $src ); ?>')"></div>
			<?php endforeach; ?>
		</div>
		<div class="bsa-hero__shade"></div>

		<div class="bsa-wrap bsa-mr-hero__inner">
			<div class="bsa-mr-hero__copy">
				<?php if ( $page['hero']['eyebrow'] ) : ?>
					<span class="bsa-eyebrow bsa-eyebrow--light"><?php echo esc_html( $page['hero']['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h1 class="bsa-hero__title"><?php echo esc_html( $page['hero']['title'] ? $page['hero']['title'] : get_the_title() ); ?></h1>
				<?php if ( $page['hero']['subtitle'] ) : ?>
					<p class="bsa-hero__sub"><?php echo esc_html( $page['hero']['subtitle'] ); ?></p>
				<?php endif; ?>
				<?php if ( $page['hero']['text'] ) : ?>
					<p class="bsa-mr-hero__text"><?php echo esc_html( $page['hero']['text'] ); ?></p>
				<?php endif; ?>
				<div class="bsa-mr-hero__btns">
					<?php if ( $page['hero']['button'] && $causes ) : ?>
						<a href="#causes" class="bsa-btn bsa-btn--gold bsa-btn--lg"><?php echo esc_html( $page['hero']['button'] ); ?> <?php echo bsa_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<?php endif; ?>
					<?php if ( $page['hero']['button2'] ) : ?>
						<a href="#about" class="bsa-btn bsa-btn--ghost bsa-btn--lg"><?php echo esc_html( $page['hero']['button2'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $bib['year'] ) : ?>
				<div class="bsa-mr-bib" aria-hidden="true">
					<span class="bsa-mr-bib__pin"></span><span class="bsa-mr-bib__pin"></span><span class="bsa-mr-bib__pin"></span><span class="bsa-mr-bib__pin"></span>
					<?php if ( $bib['event'] ) : ?>
						<span class="bsa-mr-bib__event"><?php echo esc_html( $bib['event'] ); ?></span>
					<?php endif; ?>
					<strong class="bsa-mr-bib__year"><?php echo esc_html( $bib['year'] ); ?></strong>
					<?php if ( $bib['miles'] ) : ?>
						<span class="bsa-mr-bib__miles"><?php echo wp_kses( $bib['miles'], array( 'b' => array() ) ); ?></span>
					<?php endif; ?>
					<?php if ( $bib['team'] ) : ?>
						<span class="bsa-mr-bib__team"><?php echo str_replace( '×', '<i>×</i>', esc_html( $bib['team'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- ===== Quick cause strip (overlaps hero) ===== -->
	<?php if ( $causes ) : ?>
		<nav class="bsa-wrap bsa-mr-strip" aria-label="Campaigns" style="--bsa-cols:<?php echo (int) count( $causes ); ?>">
			<?php foreach ( $causes as $i => $c ) : ?>
				<a class="bsa-mr-strip__item" href="#cause-<?php echo (int) ( $i + 1 ); ?>">
					<span class="bsa-mr-strip__icon"><?php echo bsa_icon( $c['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span class="bsa-mr-strip__text">
						<small>Campaign <?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></small>
						<strong><?php echo esc_html( $c['short'] ); ?></strong>
						<?php if ( $c['location'] ) : ?>
							<span><?php echo esc_html( $c['location'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="bsa-mr-strip__go"><?php echo bsa_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<!-- ===== About the challenge ===== -->
	<section class="bsa-section bsa-mr-about" id="about">
		<div class="bsa-wrap bsa-mr-about__grid">
			<div class="bsa-mr-about__copy bsa-reveal">
				<?php if ( $page['intro']['eyebrow'] ) : ?>
					<span class="bsa-eyebrow"><?php echo esc_html( $page['intro']['eyebrow'] ); ?></span>
				<?php endif; ?>
				<?php if ( $page['intro']['heading'] ) : ?>
					<h2 class="bsa-h2"><?php echo esc_html( $page['intro']['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $page['intro']['lead'] ) : ?>
					<p class="bsa-mr-lead"><?php echo esc_html( $page['intro']['lead'] ); ?></p>
				<?php endif; ?>
				<div class="bsa-prose"><?php echo $paras( $page['intro']['content'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php if ( $page['intro']['closing'] ) : ?>
					<p class="bsa-emphasis bsa-mr-about__closing"><?php echo esc_html( $page['intro']['closing'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $page['intro']['image'] ) : ?>
				<div class="bsa-mr-about__media bsa-reveal">
					<?php echo $img( $page['intro']['image'], 'large', array( 'class' => 'bsa-mr-about__main' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo $img( $page['intro']['inset'], 'medium_large', array( 'class' => 'bsa-mr-about__inset' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( '' !== $page['intro']['badge'] ) : ?>
						<div class="bsa-mr-about__badge">
							<strong><?php echo esc_html( $page['intro']['badge'] ); ?></strong>
							<span><?php echo esc_html( $page['intro']['badge_text'] ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- ===== Causes ===== -->
	<?php if ( $causes ) : ?>
		<section class="bsa-section bsa-pattern bsa-mr-causes" id="causes">
			<div class="bsa-wrap">
				<div class="bsa-head bsa-reveal">
					<?php if ( $page['causes_eyebrow'] ) : ?>
						<span class="bsa-eyebrow bsa-eyebrow--center"><?php echo esc_html( $page['causes_eyebrow'] ); ?></span>
					<?php endif; ?>
					<?php if ( $page['causes_heading'] ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( $page['causes_heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( $page['causes_text'] ) : ?>
						<p><?php echo esc_html( $page['causes_text'] ); ?></p>
					<?php endif; ?>
				</div>

				<?php foreach ( $causes as $i => $c ) : ?>
					<article class="bsa-mr-cause<?php echo $i % 2 ? ' bsa-mr-cause--flip' : ''; ?>" id="cause-<?php echo (int) ( $i + 1 ); ?>">
						<div class="bsa-mr-cause__media bsa-reveal">
							<div class="bsa-mr-cause__photo">
								<?php echo $img( $c['image'], 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php if ( $c['location'] ) : ?>
									<span class="bsa-mr-cause__loc"><?php echo bsa_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $c['location'] ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( $c['thumbs'] ) : ?>
								<div class="bsa-mr-cause__thumbs">
									<?php foreach ( $c['thumbs'] as $t ) : ?>
										<?php echo $img( $t, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
						<div class="bsa-mr-cause__copy bsa-reveal">
							<span class="bsa-mr-cause__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="bsa-mr-cause__icon"><?php echo bsa_icon( $c['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="bsa-mr-cause__title"><?php echo esc_html( $c['title'] ); ?></h3>
							<div class="bsa-prose"><?php echo $paras( $c['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php if ( $c['tagline'] ) : ?>
								<p class="bsa-emphasis"><?php echo esc_html( $c['tagline'] ); ?></p>
							<?php endif; ?>
							<a href="<?php echo esc_url( $c['url'] ); ?>" target="_blank" rel="noopener" class="bsa-btn bsa-btn--gold">
								<?php echo esc_html( $c['button'] ? $c['button'] : 'Support ' . $c['short'] ); ?>
								<?php echo bsa_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Statement ===== -->
	<?php if ( $page['statement']['lead'] || $page['statement']['lines'] ) : ?>
		<?php $st_bg = $img_url( $page['statement']['image'], 'large' ); ?>
		<section class="bsa-mr-statement"<?php echo $st_bg ? ' style="--bsa-st-bg:url(\'' . esc_url( $st_bg ) . '\')"' : ''; ?>>
			<div class="bsa-wrap bsa-mr-statement__inner bsa-reveal">
				<?php if ( $page['statement']['lead'] ) : ?>
					<p class="bsa-mr-statement__lead"><?php echo esc_html( $page['statement']['lead'] ); ?></p>
				<?php endif; ?>
				<?php if ( $page['statement']['lines'] ) : ?>
					<p class="bsa-mr-statement__lines">
						<?php foreach ( $page['statement']['lines'] as $line ) : ?>
							<span><?php echo esc_html( $line ); ?></span>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Your impact: route ===== -->
	<?php if ( $page['impact']['heading'] || $page['impact']['route'] ) : ?>
		<section class="bsa-section bsa-mr-impact">
			<div class="bsa-wrap bsa-mr-impact__grid">
				<div class="bsa-reveal">
					<?php if ( $page['impact']['eyebrow'] ) : ?>
						<span class="bsa-eyebrow"><?php echo esc_html( $page['impact']['eyebrow'] ); ?></span>
					<?php endif; ?>
					<?php if ( $page['impact']['heading'] ) : ?>
						<h2 class="bsa-h2"><?php echo esc_html( $page['impact']['heading'] ); ?></h2>
					<?php endif; ?>
					<div class="bsa-prose"><?php echo $paras( $page['impact']['content'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php if ( $page['impact']['callout'] ) : ?>
						<div class="bsa-callout bsa-callout--dark">
							<?php echo bsa_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<p><?php echo wp_kses( $page['impact']['callout'], array( 'strong' => array(), 'em' => array() ) ); ?></p>
						</div>
					<?php endif; ?>
					<?php if ( $page['impact']['button'] && $causes ) : ?>
						<a href="#causes" class="bsa-btn bsa-btn--dark"><?php echo esc_html( $page['impact']['button'] ); ?></a>
					<?php endif; ?>
				</div>
				<?php $route = $page['impact']['route']; ?>
				<?php if ( $route ) : ?>
					<ol class="bsa-mr-route bsa-reveal">
						<?php foreach ( $route as $i => $r ) : ?>
							<li class="bsa-mr-route__step">
								<span class="bsa-mr-route__dot"><?php echo bsa_icon( $r[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div>
									<small><?php echo count( $route ) - 1 === $i && $i > 0 ? 'Finish' : esc_html( 'Step ' . ( $i + 1 ) ); ?></small>
									<strong><?php echo esc_html( isset( $r[1] ) ? $r[1] : '' ); ?></strong>
									<?php if ( ! empty( $r[2] ) ) : ?>
										<span><?php echo esc_html( $r[2] ); ?></span>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- ===== Closing banner ===== -->
	<?php if ( $page['cta']['heading'] ) : ?>
		<?php $cta_bg = $img_url( $page['cta']['image'] ); ?>
		<section class="bsa-cta"<?php echo $cta_bg ? ' style="background-image:url(\'' . esc_url( $cta_bg ) . '\')"' : ''; ?>>
			<div class="bsa-cta__shade"></div>
			<div class="bsa-wrap bsa-cta__inner bsa-mr-cta">
				<?php if ( $page['cta']['eyebrow'] ) : ?>
					<span class="bsa-eyebrow bsa-eyebrow--light bsa-eyebrow--center"><?php echo esc_html( $page['cta']['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="bsa-cta__title"><?php echo esc_html( $page['cta']['heading'] ); ?></h2>
				<?php if ( $page['cta']['text'] ) : ?>
					<p><?php echo esc_html( $page['cta']['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( $causes ) : ?>
					<div class="bsa-cta__btns">
						<?php foreach ( $causes as $i => $c ) : ?>
							<a href="<?php echo esc_url( $c['url'] ); ?>" target="_blank" rel="noopener" class="bsa-btn <?php echo 0 === $i ? 'bsa-btn--gold' : 'bsa-btn--ghost'; ?> bsa-btn--lg">
								<?php echo bsa_icon( $c['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php echo esc_html( $c['short'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

</div><!-- #bsa -->

<?php
get_footer();
