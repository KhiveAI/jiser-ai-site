<?php
/**
 * Blog, archives and search results.
 */

get_header();
?>
<div class="page-header">
	<div class="container">
		<h1>
			<?php
			if ( is_search() ) {
				/* translators: %s: search term */
				printf( esc_html__( 'Search results for: %s', 'jiser-ai' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Insights', 'jiser-ai' );
			}
			?>
		</h1>
	</div>
</div>

<div class="content-area">
	<div class="container">
		<div class="row">
			<main class="site-main">
				<?php if ( have_posts() ) : ?>
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'large' ); ?></a>
							<?php endif; ?>
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
							<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'jiser-ai' ); ?> &rarr;</a>
						</article>
					<?php endwhile; ?>
					<?php the_posts_pagination(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Nothing found yet.', 'jiser-ai' ); ?></p>
					<?php get_search_form(); ?>
				<?php endif; ?>
			</main>
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>
<?php
get_footer();
