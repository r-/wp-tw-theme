<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! wp_tw_theme_has_sidebar() ) {
	return;
}
?>
<aside class="border-t border-slate-200 pt-8 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0" aria-label="<?php esc_attr_e( 'Sidebar', 'wp-tw-theme' ); ?>">
	<?php if ( is_active_sidebar( 'right-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'right-sidebar' ); ?>
	<?php endif; ?>
</aside>
