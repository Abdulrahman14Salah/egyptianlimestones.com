<?php
/**
 * Default page template (minimal fallback — no sidebar).
 *
 * Used for any WordPress Page that does not have a specific template
 * assigned. Renders: breadcrumbs, h1 title, and full content. No sidebar.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
	<div class="post-page">
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="post-page__article">
				<?php egyptian_limestones_breadcrumbs(); ?>
				<h1 class="post-page__title">
					<?php echo esc_html( get_the_title() ); ?>
				</h1>
				<div class="post-page__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
