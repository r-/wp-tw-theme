<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'wp-tw-shell min-h-screen antialiased' ); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks flex min-h-screen flex-col">
	<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'wp-tw-theme' ); ?></a>

	<header class="wp-tw-site-header border-b">
		<div class="wp-tw-site-width mx-auto flex items-center justify-between gap-6 px-4 py-5 sm:px-6 lg:px-8">
			<div class="shrink-0">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="text-xl font-bold tracking-tight no-underline hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<nav class="wp-tw-muted hidden text-sm font-medium md:block" aria-label="<?php esc_attr_e( 'Primary menu', 'wp-tw-theme' ); ?>">
				<?php
				wp_nav_menu( [
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'm-0 flex list-none flex-wrap items-center justify-end gap-x-5 gap-y-2 p-0',
					'fallback_cb'    => 'wp_tw_theme_fallback_menu',
					'depth'          => 2,
				] );
				?>
			</nav>

			<details class="group relative md:hidden">
				<summary class="wp-tw-menu-toggle flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg border shadow-sm marker:hidden">
					<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'wp-tw-theme' ); ?></span>
					<span class="relative block h-5 w-5" aria-hidden="true">
						<span class="wp-tw-menu-toggle-line absolute left-0 top-1 block h-0.5 w-5 rounded-full transition group-open:top-1/2 group-open:-translate-y-1/2 group-open:rotate-45"></span>
						<span class="wp-tw-menu-toggle-line absolute left-0 top-1/2 block h-0.5 w-5 -translate-y-1/2 rounded-full transition group-open:opacity-0"></span>
						<span class="wp-tw-menu-toggle-line absolute bottom-1 left-0 block h-0.5 w-5 rounded-full transition group-open:bottom-auto group-open:top-1/2 group-open:-translate-y-1/2 group-open:-rotate-45"></span>
					</span>
				</summary>
				<nav class="wp-tw-mobile-menu absolute right-0 z-20 mt-3 w-64 rounded-lg border p-4 text-base font-medium shadow-sm" aria-label="<?php esc_attr_e( 'Mobile menu', 'wp-tw-theme' ); ?>">
					<?php
					wp_nav_menu( [
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'm-0 grid list-none gap-3 p-0',
						'fallback_cb'    => 'wp_tw_theme_fallback_menu',
						'depth'          => 1,
					] );
					?>
				</nav>
			</details>
		</div>
	</header>
