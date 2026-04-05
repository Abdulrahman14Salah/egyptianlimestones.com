<?php
/**
 * Default archive template.
 *
 * Fallback for category, tag, author, and date archives — anything not
 * matched by a more specific template. Renders: archive title, description,
 * breadcrumbs, paginated post card list, sidebar.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
	<div class="post-archive">
		<div class="post-archive__main">

			<header class="post-archive__header">
				<h1 class="post-archive__title"><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="post-archive__description">', '</div>' ); ?>
				<?php egyptian_limestones_breadcrumbs(); ?>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="post-archive__list">
					<?php while ( have_posts() ) : the_post(); ?>
						<article class="post-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<a
									class="post-card__image-link"
									href="<?php echo esc_url( get_permalink() ); ?>"
									tabindex="-1"
									aria-hidden="true"
								>
									<?php the_post_thumbnail( 'medium', array( 'class' => 'post-card__image' ) ); ?>
								</a>
							<?php endif; ?>
							<div class="post-card__body">
								<h2 class="post-card__title">
									<a class="post-card__title-link" href="<?php echo esc_url( get_permalink() ); ?>">
										<?php echo esc_html( get_the_title() ); ?>
									</a>
								</h2>
								<p class="post-card__meta">
									<time
										class="post-card__date"
										datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
									><?php echo esc_html( get_the_date() ); ?></time>
									<span class="post-card__author"><?php echo esc_html( get_the_author() ); ?></span>
								</p>
								<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php
								get_template_part(
									'template-parts/components/button',
									null,
									array(
										'text'  => __( 'Read More', 'egyptian-limestones' ),
										'url'   => get_permalink(),
										'style' => 'secondary',
										'size'  => 'sm',
									)
								);
								?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'prev_text' => __( '« Previous', 'egyptian-limestones' ),
						'next_text' => __( 'Next »', 'egyptian-limestones' ),
					)
				);
				?>

			<?php else : ?>
				<p class="post-archive__empty">
					<?php esc_html_e( 'No posts found.', 'egyptian-limestones' ); ?>
				</p>
			<?php endif; ?>

		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php get_footer(); ?>
