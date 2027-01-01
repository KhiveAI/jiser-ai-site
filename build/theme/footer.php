</div><!-- #content -->

<footer class="site-footer">
	<div class="footer-widgets">
		<div class="container">
			<div class="row">
				<div class="col">
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php else : ?>
						<h3><?php bloginfo( 'name' ); ?></h3>
						<p><?php esc_html_e( 'A non-commercial, member-led community where enterprise leaders and C-level executives connect and discuss how to adopt AI in the enterprise. Now forming.', 'jiser-ai' ); ?></p>
					<?php endif; ?>
				</div>
				<div class="col">
					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<?php dynamic_sidebar( 'footer-2' ); ?>
					<?php else : ?>
						<h3><?php esc_html_e( 'Quick Links', 'jiser-ai' ); ?></h3>
						<?php
						if ( has_nav_menu( 'footer' ) ) {
							wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
						} else {
							$home = esc_url( home_url( '/' ) );
							?>
							<ul>
								<li><a href="<?php echo $home; ?>#who"><?php esc_html_e( 'Who it\'s for', 'jiser-ai' ); ?></a></li>
								<li><a href="<?php echo $home; ?>#how"><?php esc_html_e( 'What to expect', 'jiser-ai' ); ?></a></li>
								<?php if ( jiser_founders_url() ) : ?>
									<li><a href="<?php echo esc_url( jiser_founders_url() ); ?>"><?php esc_html_e( 'Founders', 'jiser-ai' ); ?></a></li>
								<?php endif; ?>
								<li><a href="<?php echo $home; ?>#join"><?php esc_html_e( 'Request to join', 'jiser-ai' ); ?></a></li>
							</ul>
							<?php
						}
						?>
					<?php endif; ?>
				</div>
				<div class="col">
					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<?php dynamic_sidebar( 'footer-3' ); ?>
					<?php else : ?>
						<h3><?php esc_html_e( 'Get in Touch', 'jiser-ai' ); ?></h3>
						<ul>
							<li><span class="dashicons dashicons-location" aria-hidden="true"></span><?php echo esc_html( jiser_opt( 'location' ) ); ?></li>
							<?php if ( jiser_opt( 'contact_email' ) ) : ?>
								<li><span class="dashicons dashicons-email" aria-hidden="true"></span><a href="mailto:<?php echo esc_attr( jiser_opt( 'contact_email' ) ); ?>"><?php echo esc_html( jiser_opt( 'contact_email' ) ); ?></a></li>
							<?php endif; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<div class="site-info">
		<div class="container">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'jiser-ai' ); ?></span>
			<span><?php esc_html_e( 'Non-commercial. Member-led.', 'jiser-ai' ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
