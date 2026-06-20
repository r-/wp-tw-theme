<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<footer class="mt-auto border-t border-slate-200 bg-white">
		<div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-8 text-sm text-slate-600 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
			<p><?php esc_html_e( 'Powered by WordPress.', 'wp-tw-theme' ); ?></p>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
