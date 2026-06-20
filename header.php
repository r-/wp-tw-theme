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
<body <?php body_class( 'min-h-screen bg-slate-50 text-slate-950 antialiased' ); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks flex min-h-screen flex-col">
	<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'wp-tw-theme' ); ?></a>

	<header class="border-b border-slate-200 bg-white">
		<div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-5 sm:px-6 lg:px-8">
			<div class="shrink-0">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="text-xl font-bold tracking-tight text-slate-950 no-underline hover:text-slate-700" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<nav class="hidden text-sm font-medium text-slate-700 md:block" aria-label="<?php esc_attr_e( 'Primary menu', 'wp-tw-theme' ); ?>">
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
				<summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-950 shadow-sm marker:hidden">
					<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'wp-tw-theme' ); ?></span>
					<span class="relative block h-5 w-5" aria-hidden="true">
						<span class="absolute left-0 top-1 block h-0.5 w-5 rounded-full bg-slate-950 transition group-open:top-1/2 group-open:-translate-y-1/2 group-open:rotate-45"></span>
						<span class="absolute left-0 top-1/2 block h-0.5 w-5 -translate-y-1/2 rounded-full bg-slate-950 transition group-open:opacity-0"></span>
						<span class="absolute bottom-1 left-0 block h-0.5 w-5 rounded-full bg-slate-950 transition group-open:bottom-auto group-open:top-1/2 group-open:-translate-y-1/2 group-open:-rotate-45"></span>
					</span>
				</summary>
				<nav class="absolute right-0 z-20 mt-3 w-64 rounded-lg border border-slate-200 bg-white p-4 text-base font-medium text-slate-800 shadow-sm" aria-label="<?php esc_attr_e( 'Mobile menu', 'wp-tw-theme' ); ?>">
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
