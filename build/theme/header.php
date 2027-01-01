<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'jiser-ai' ); ?></a>

<div class="top-bar">
	<div class="container">
		<span><span class="dashicons dashicons-groups" aria-hidden="true"></span><?php esc_html_e( 'Now forming: a non-commercial community for enterprise AI leaders.', 'jiser-ai' ); ?></span>
		<span>
			<span class="dashicons dashicons-location" aria-hidden="true"></span><?php echo esc_html( jiser_opt( 'location' ) ); ?>
			<?php if ( jiser_opt( 'contact_email' ) ) : ?>
				&nbsp;&nbsp;<span class="dashicons dashicons-email" aria-hidden="true"></span><a href="mailto:<?php echo esc_attr( jiser_opt( 'contact_email' ) ); ?>"><?php echo esc_html( jiser_opt( 'contact_email' ) ); ?></a>
			<?php endif; ?>
		</span>
	</div>
</div>

<header class="site-header">
	<div class="container">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<div>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php if ( get_bloginfo( 'description' ) ) : ?>
						<p class="site-description"><?php bloginfo( 'description' ); ?></p>
					<?php endif; ?>
				</div>
				<?php
			}
			?>
		</div>
		<button class="menu-toggle" aria-controls="site-navigation" aria-expanded="false"><?php esc_html_e( 'Menu', 'jiser-ai' ); ?></button>
		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'jiser-ai' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'jiser_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<div id="content">
