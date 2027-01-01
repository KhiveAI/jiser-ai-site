<?php
/**
 * Blog sidebar.
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'jiser-ai' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
