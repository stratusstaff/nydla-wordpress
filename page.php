<?php
/**
 * Page template — photo heroes for every destination.
 *
 * @package Nydla_Wordpress
 */

get_header();

$nydla_auto_heroes = array(
	'/wp-content/themes/nydla-wordpress/assets/images/photos/golden-hour-skyline.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/brooklyn-bridge-evening.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/nyc-innovation-hub.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/tech-networking-event.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/telecom-cloud-ai-workspace.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/remote-distance-learning.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/home/hero-hudson-yards.jpg',
	'/wp-content/themes/nydla-wordpress/assets/images/photos/aerial-hudson-yards-manhattan.jpg',
);
?>

<div class="content-area">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$content          = (string) get_post_field( 'post_content', get_the_ID() );
		$has_in_page_hero = (bool) preg_match(
			'/(nydla-page-hero|nydla-join-hero|nydla-sponsor-page__hero)/',
			$content
		);
		$hero_src         = $nydla_auto_heroes[ (int) get_the_ID() % count( $nydla_auto_heroes ) ];
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( ! $has_in_page_hero ) : ?>
			<section class="nydla-page-hero nydla-page-hero--photo nydla-page-hero--auto">
				<img
					class="nydla-page-hero__bg"
					src="<?php echo esc_url( $hero_src ); ?>"
					alt=""
					width="1600"
					height="900"
					decoding="async"
					fetchpriority="high"
				>
				<div class="nydla-page-hero__shade" aria-hidden="true"></div>
				<div class="nydla-page-hero__inner">
					<?php the_title( '<h1>', '</h1>' ); ?>
				</div>
			</section>
			<?php endif; ?>
			<div class="entry-content<?php echo $has_in_page_hero ? '' : ' entry-content--articled'; ?>">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
