<?php
/**
 * Single posts and pages.
 */

get_header();
?>
<?php
while ( have_posts() ) :
	the_post();
	?>
	<div class="page-header">
		<div class="container">
			<h1><?php the_title(); ?></h1>
		</div>
	</div>

	<div class="content-area">
		<div class="container">
			<div class="row">
				<main class="site-main">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
						<?php if ( is_single() ) : ?>
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div>
						<?php endif; ?>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="thumb"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
						<div class="entry-content">
							<?php the_content(); ?>
							<?php wp_link_pages(); ?>
						</div>
					</article>
					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</main>
			</div>
		</div>
	</div>
<?php endwhile; ?>
<?php
get_footer();
