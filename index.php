<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$has_sidebar = wp_tw_theme_has_sidebar();
?>
<main id="content" class="wp-tw-site-width mx-auto w-full flex-1 px-4 py-10 sm:px-6 lg:px-8">
	<div class="<?php echo esc_attr( $has_sidebar ? 'grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem]' : 'wp-tw-content-width mx-auto' ); ?>">
		<section class="min-w-0">
			<?php if ( have_posts() ) : ?>
				<div class="space-y-12">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article <?php post_class( 'wp-tw-border border-b pb-10 last:border-b-0' ); ?>>
							<header class="mb-5">
								<?php if ( is_singular() ) : ?>
									<h1 class="text-3xl font-bold tracking-tight sm:text-4xl"><?php the_title(); ?></h1>
								<?php else : ?>
									<h2 class="text-2xl font-bold tracking-tight">
										<a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>
								<?php endif; ?>
							</header>

							<div class="wp-tw-content max-w-none text-base leading-7">
								<?php
								if ( is_singular() ) {
									the_content();
									wp_link_pages( [
										'before' => '<nav class="wp-tw-muted mt-8 text-sm font-medium">' . esc_html__( 'Pages:', 'wp-tw-theme' ),
										'after'  => '</nav>',
									] );
								} else {
									the_excerpt();
								}
								?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="wp-tw-muted mt-10 text-sm font-medium">
					<?php the_posts_pagination(); ?>
				</nav>
			<?php else : ?>
				<section class="wp-tw-card border p-6">
					<h1 class="text-2xl font-bold"><?php esc_html_e( 'Nothing found', 'wp-tw-theme' ); ?></h1>
					<p class="wp-tw-muted mt-3"><?php esc_html_e( 'No content is available yet.', 'wp-tw-theme' ); ?></p>
				</section>
			<?php endif; ?>
		</section>

		<?php if ( $has_sidebar ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
