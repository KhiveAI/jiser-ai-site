<?php
/**
 * Page not found.
 */

get_header();
?>
<div class="page-header">
	<div class="container">
		<h1><?php esc_html_e( 'Page Not Found', 'jiser-ai' ); ?></h1>
	</div>
</div>
<div class="content-area">
	<div class="container" style="text-align:center">
		<p><?php esc_html_e( 'The page you are looking for is not here.', 'jiser-ai' ); ?></p>
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'jiser-ai' ); ?></a>
	</div>
</div>
<?php
get_footer();
