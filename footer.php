<?php
/**
 * Theme footer — compact utility strip (Customizer-driven).
 *
 * @package Nydla_Wordpress
 */

$giving_label = (string) nydla_wp_mod( 'nydla_giving_label', __( 'Giving back', 'nydla-wordpress' ) );
$g1_label     = (string) nydla_wp_mod( 'nydla_giving_1_label', __( 'Interfaith Food Pantry', 'nydla-wordpress' ) );
$g1_url       = (string) nydla_wp_mod( 'nydla_giving_1_url', 'https://mcifp.org/' );
$g2_label     = (string) nydla_wp_mod( 'nydla_giving_2_label', __( "Alice's Kids", 'nydla-wordpress' ) );
$g2_url       = (string) nydla_wp_mod( 'nydla_giving_2_url', 'https://nydla.org/alices-kids/' );
$more_label   = (string) nydla_wp_mod( 'nydla_more_label', __( 'More', 'nydla-wordpress' ) );
$more_links   = array(
	array(
		'label' => (string) nydla_wp_mod( 'nydla_more_1_label', 'TAC-USA' ),
		'url'   => (string) nydla_wp_mod( 'nydla_more_1_url', 'https://tac-usa.com/' ),
	),
	array(
		'label' => (string) nydla_wp_mod( 'nydla_more_2_label', 'STRATUSstaff' ),
		'url'   => (string) nydla_wp_mod( 'nydla_more_2_url', 'https://stratusstaff.com/' ),
	),
	array(
		'label' => (string) nydla_wp_mod( 'nydla_more_3_label', 'NYDLA.biz' ),
		'url'   => (string) nydla_wp_mod( 'nydla_more_3_url', 'https://nydla.biz/' ),
	),
);
$social_label = (string) nydla_wp_mod( 'nydla_social_label', __( 'Connect', 'nydla-wordpress' ) );
$social_url   = (string) nydla_wp_mod( 'nydla_social_url', 'https://link.me/thomascapone' );
$copy_name    = (string) nydla_wp_mod( 'nydla_footer_copy', get_bloginfo( 'name', 'display' ) );
$show_giving  = (bool) nydla_wp_mod( 'nydla_show_giving', true );
$show_more    = (bool) nydla_wp_mod( 'nydla_show_more', true );
$show_social  = (bool) nydla_wp_mod( 'nydla_show_social', true );
?>
</main>

<footer class="site-footer" role="contentinfo">
	<div class="site-footer__inner">
		<?php if ( $show_giving ) : ?>
			<div class="site-footer__giving">
				<span class="site-footer__giving-label"><?php echo esc_html( $giving_label ); ?></span>
				<?php if ( $g1_label ) : ?>
					<span class="site-footer__sep" aria-hidden="true">|</span>
					<a href="<?php echo esc_url( $g1_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $g1_label ); ?></a>
				<?php endif; ?>
				<?php if ( $g2_label ) : ?>
					<span class="site-footer__sep" aria-hidden="true">|</span>
					<a href="<?php echo esc_url( $g2_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $g2_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $show_more ) : ?>
			<nav class="site-footer__more" aria-label="<?php echo esc_attr( $more_label ? $more_label : __( 'More', 'nydla-wordpress' ) ); ?>">
				<?php if ( $more_label ) : ?>
					<span class="site-footer__giving-label"><?php echo esc_html( $more_label ); ?></span>
				<?php endif; ?>
				<?php foreach ( $more_links as $i => $item ) : ?>
					<?php
					if ( '' === trim( $item['label'] ) || '' === trim( $item['url'] ) ) {
						continue;
					}
					?>
					<span class="site-footer__sep" aria-hidden="true">|</span>
					<a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="site-footer__end">
			<?php if ( $show_social && $social_url ) : ?>
				<a class="site-footer__social" href="<?php echo esc_url( $social_url ); ?>" rel="noopener noreferrer" target="_blank"><?php echo esc_html( $social_label ); ?></a>
				<span class="site-footer__sep" aria-hidden="true">|</span>
			<?php endif; ?>
			<span class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $copy_name ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
