<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wp_tw_theme_setup() {
	load_theme_textdomain( 'wp-tw-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'html5', [ 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'wp-tw-theme' ),
	] );
}
add_action( 'after_setup_theme', 'wp_tw_theme_setup' );

function wp_tw_theme_widgets_init() {
	register_sidebar( [
		'name'          => __( 'Right Sidebar', 'wp-tw-theme' ),
		'id'            => 'right-sidebar',
		'description'   => __( 'Optional right sidebar. Set custom field right-sidebar to no on a post or page to hide it.', 'wp-tw-theme' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s border-b border-slate-200 py-5 last:border-b-0">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-700">',
		'after_title'   => '</h2>',
	] );
}
add_action( 'widgets_init', 'wp_tw_theme_widgets_init' );

function wp_tw_theme_fallback_menu( $args ) {
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	$pages      = wp_list_pages( [
		'title_li' => '',
		'echo'     => false,
	] );

	if ( '' === trim( $pages ) ) {
		return;
	}

	printf(
		'<ul class="%1$s">%2$s</ul>',
		esc_attr( $menu_class ),
		$pages // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

function wp_tw_theme_enqueue_assets() {
	$deps = [];

	if ( function_exists( 'wp_lazy_lib_enqueue' ) ) {
		wp_lazy_lib_enqueue( 'tailwind' );

		if ( wp_style_is( 'wp-lazy-lib-tailwind', 'registered' ) || wp_style_is( 'wp-lazy-lib-tailwind', 'enqueued' ) ) {
			$deps[] = 'wp-lazy-lib-tailwind';
		}
	}

	wp_enqueue_style(
		'wp-tw-theme',
		get_stylesheet_uri(),
		$deps,
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'wp_tw_theme_enqueue_assets', 20 );

function wp_tw_theme_admin_notice_missing_lazy_lib() {
	if ( function_exists( 'wp_lazy_lib_enqueue' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'WP TW Theme requires the WP Lazy Lib plugin for Tailwind utilities.', 'wp-tw-theme' )
	);
}
add_action( 'admin_notices', 'wp_tw_theme_admin_notice_missing_lazy_lib' );

function wp_tw_theme_has_sidebar() {
	if ( is_singular() ) {
		$value = strtolower( trim( (string) get_post_meta( get_queried_object_id(), 'right-sidebar', true ) ) );

		if ( in_array( $value, [ 'no', 'false', '0', 'off' ], true ) ) {
			return false;
		}
	}

	return true;
}
