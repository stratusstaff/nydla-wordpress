<?php
/**
 * Theme footer — curated association close (brand + explore + get involved).
 *
 * @package Nydla_Wordpress
 */

$giving_label = (string) nydla_wp_mod( 'nydla_giving_label', __( 'Giving back', 'nydla-wordpress' ) );
$g1_label     = (string) nydla_wp_mod( 'nydla_giving_1_label', __( 'Interfaith Food Pantry', 'nydla-wordpress' ) );
$g1_url       = (string) nydla_wp_mod( 'nydla_giving_1_url', 'https://mcifp.org/' );
$g2_label     = (string) nydla_wp_mod( 'nydla_giving_2_label', __( "Alice's Kids", 'nydla-wordpress' ) );
$g2_url       = (string) nydla_wp_mod( 'nydla_giving_2_url', 'https://nydla.org/alices-kids/' );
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
	<div class="site-footer__grid">
		<div class="site-footer__brand">
			<p class="site-footer__mark">NYDLA</p>
			<p class="site-footer__tagline"><?php esc_html_e( 'New York and North American Distance Learning Associations — live, learn, work, and play in the clouds.', 'nydla-wordpress' ); ?></p>
			<p class="site-footer__email"><a href="mailto:info@NYDLA.org">info@NYDLA.org</a></p>
			<p class="site-footer__cta-row">
				<a class="nydla-btn nydla-btn--amber" href="<?php echo esc_url( nydla_wp_join_utility_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( nydla_wp_join_utility_label() ); ?></a>
				<a class="nydla-btn nydla-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'nydla-wordpress' ); ?></a>
			</p>
		</div>

		<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Explore', 'nydla-wordpress' ); ?>">
			<p class="site-footer__heading"><?php esc_html_e( 'Explore', 'nydla-wordpress' ); ?></p>
			<ul class="site-footer__list">
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/sponsors/' ) ); ?>"><?php esc_html_e( 'Sponsors', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/podcasts/' ) ); ?>"><?php esc_html_e( 'Podcasts', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><?php esc_html_e( 'Events', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'nydla-wordpress' ); ?></a></li>
			</ul>
		</nav>

		<nav class="site-footer__col" aria-label="<?php esc_attr_e( 'Get involved', 'nydla-wordpress' ); ?>">
			<p class="site-footer__heading"><?php esc_html_e( 'Get involved', 'nydla-wordpress' ); ?></p>
			<ul class="site-footer__list">
				<li><a href="<?php echo esc_url( nydla_wp_join_utility_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Join / Membership', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/sponsorship-plans/' ) ); ?>"><?php esc_html_e( 'Sponsorship Plans', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/from-the-ceo/' ) ); ?>"><?php esc_html_e( 'From the CEO', 'nydla-wordpress' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/internship/' ) ); ?>"><?php esc_html_e( 'Internship', 'nydla-wordpress' ); ?></a></li>
				<?php if ( $show_more ) : ?>
					<?php foreach ( $more_links as $item ) : ?>
						<?php
						if ( '' === trim( $item['label'] ) || '' === trim( $item['url'] ) ) {
							continue;
						}
						?>
						<li><a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $item['label'] ); ?></a></li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
		</nav>
	</div>

	<div class="site-footer__base">
		<?php if ( $show_giving ) : ?>
			<div class="site-footer__giving">
				<span class="site-footer__giving-label"><?php echo esc_html( $giving_label ); ?></span>
				<?php if ( $g1_label ) : ?>
					<span class="site-footer__sep" aria-hidden="true">·</span>
					<a href="<?php echo esc_url( $g1_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $g1_label ); ?></a>
				<?php endif; ?>
				<?php if ( $g2_label ) : ?>
					<span class="site-footer__sep" aria-hidden="true">·</span>
					<a href="<?php echo esc_url( $g2_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $g2_label ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="site-footer__end">
			<?php if ( $show_social && $social_url ) : ?>
				<a class="site-footer__social" href="<?php echo esc_url( $social_url ); ?>" rel="noopener noreferrer" target="_blank"><?php echo esc_html( $social_label ); ?></a>
				<span class="site-footer__sep" aria-hidden="true">·</span>
			<?php endif; ?>
			<span class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $copy_name ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
