<?php
/**
 * Template Name: Founders
 *
 * Used automatically for the page whose slug is "founders". Founder names,
 * roles, bios and photos are set in Appearance > Customize > Jiser.AI Founders.
 */

get_header();

$bring = array(
	array( 'dashicons-awards', __( 'Proven Innovation', 'jiser-ai' ), __( 'We are proven innovators, and we bring that experience to every conversation.', 'jiser-ai' ) ),
	array( 'dashicons-lightbulb', __( 'New Technology and AI Concepts', 'jiser-ai' ), __( 'We will bring new technology and new AI concepts to the community.', 'jiser-ai' ) ),
	array( 'dashicons-admin-tools', __( 'Real Business Problems', 'jiser-ai' ), __( 'Everything we bring is aimed at solving problems enterprises actually have.', 'jiser-ai' ) ),
	array( 'dashicons-heart', __( 'Giving Back', 'jiser-ai' ), __( 'This community is our contribution to society, run for its members.', 'jiser-ai' ) ),
);
?>

<div class="page-header">
	<div class="container">
		<h1><?php esc_html_e( 'Founders', 'jiser-ai' ); ?></h1>
	</div>
</div>

<section class="section">
	<div class="container">
		<?php jiser_section_title( __( 'A Note from the Founders', 'jiser-ai' ), __( 'Why We Started Jiser.AI', 'jiser-ai' ) ); ?>
		<div class="letter">
			<p><?php esc_html_e( 'We are proven innovators, and we are starting Jiser.AI to put that to work for others. We will bring new technology and new AI concepts to the table, with one purpose: to solve real business problems alongside the leaders who face them.', 'jiser-ai' ); ?></p>
			<p><?php esc_html_e( 'As founders, we are happy to start this community. It is our way of contributing to society: a place where enterprise leaders can connect, learn from one another and shape what comes next in AI together.', 'jiser-ai' ); ?></p>
			<p><?php esc_html_e( 'We look forward to welcoming you.', 'jiser-ai' ); ?></p>
			<p class="signature"><?php echo esc_html( jiser_opt( 'founder1_name' ) ); ?> &amp; <?php echo esc_html( jiser_opt( 'founder2_name' ) ); ?><br><span><?php esc_html_e( 'Co-founders, Jiser.AI', 'jiser-ai' ); ?></span></p>
		</div>
	</div>
</section>

<section class="section section-grey">
	<div class="container">
		<?php jiser_section_title( __( 'What We Bring', 'jiser-ai' ), __( 'Our Commitment to the Community', 'jiser-ai' ) ); ?>
		<div class="row gap">
			<?php foreach ( $bring as $b ) : ?>
				<div class="col col-4">
					<div class="icon-box">
						<span class="icon"><span class="dashicons <?php echo esc_attr( $b[0] ); ?>" aria-hidden="true"></span></span>
						<h3><?php echo esc_html( $b[1] ); ?></h3>
						<p><?php echo esc_html( $b[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php jiser_section_title( __( 'The Team', 'jiser-ai' ), __( 'Meet the Co-founders', 'jiser-ai' ) ); ?>
		<div class="row gap founders">
			<?php for ( $i = 1; $i <= 2; $i++ ) : ?>
				<?php
				$name  = jiser_opt( 'founder' . $i . '_name' );
				$photo = jiser_opt( 'founder' . $i . '_photo' );
				?>
				<div class="col col-2">
					<div class="founder-card">
						<?php if ( $photo ) : ?>
							<img class="avatar" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $name ); ?>">
						<?php else : ?>
							<div class="avatar" aria-hidden="true"><?php echo esc_html( jiser_initials( $name ) ); ?></div>
						<?php endif; ?>
						<h3><?php echo esc_html( $name ); ?></h3>
						<span class="role"><?php echo esc_html( jiser_opt( 'founder' . $i . '_role' ) ); ?></span>
						<?php if ( jiser_opt( 'founder' . $i . '_bio' ) ) : ?>
							<div class="bio"><?php echo wp_kses_post( wpautop( esc_html( jiser_opt( 'founder' . $i . '_bio' ) ) ) ); ?></div>
						<?php endif; ?>
						<?php if ( jiser_opt( 'founder' . $i . '_linkedin' ) ) : ?>
							<?php /* translators: %s: person's name */ ?>
							<a class="linkedin" href="<?php echo esc_url( jiser_opt( 'founder' . $i . '_linkedin' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( '%s on LinkedIn', 'jiser-ai' ), $name ) ); ?>"><span class="dashicons dashicons-linkedin" aria-hidden="true"></span><?php esc_html_e( 'LinkedIn', 'jiser-ai' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container">
		<div>
			<h2><?php esc_html_e( 'Membership is now open.', 'jiser-ai' ); ?></h2>
			<p><?php esc_html_e( 'Join us and help shape the community from the start.', 'jiser-ai' ); ?></p>
		</div>
		<a class="btn btn-light" href="<?php echo esc_url( home_url( '/' ) ); ?>#join"><?php esc_html_e( 'Request to Join', 'jiser-ai' ); ?></a>
	</div>
</section>

<?php
get_footer();
