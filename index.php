<?php
/**
 * The main fallback template
 *
 * WordPress uses this file when no more specific template is found
 * (e.g., single.php, page.php, archive.php). Implements the standard
 * WordPress loop inside semantic HTML5 elements with all output escaped.
 *
 * @package EgyptianLimestones
 * @version 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php if ( have_posts() ) : ?>

		<?php while ( have_posts() ) : the_post(); ?>

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

				<h2 class="entry-title">
					<a href="<?php echo esc_url( get_permalink() ); ?>">
						<?php echo esc_html( get_the_title() ); ?>
					</a>
				</h2>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

			</article>

		<?php endwhile; ?>

	<?php endif; ?>

</main>

<?php
get_sidebar();
get_footer();
