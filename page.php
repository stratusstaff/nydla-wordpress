<?php
/**
 * Page template.
 *
 * @package Nydla_Wordpress
 */

get_header();
?>

<div class="content-area">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$content     = (string) get_post_field( 'post_content', get_the_ID() );
		$has_in_page_hero = (bool) preg_match(
			'/(nydla-page-hero|nydla-join-hero|nydla-sponsor-page__hero)/',
			$content
		);
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( ! $has_in_page_hero ) : ?>
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			</header>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
