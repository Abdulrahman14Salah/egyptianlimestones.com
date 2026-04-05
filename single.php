<?php
/**
 * Default single post template.
 *
 * Fallback for any single post not matched by a type-specific template
 * (e.g. single-product.php handles the 'product' CPT). Renders: breadcrumbs,
 * h1 title, date + author meta, featured image, content, tag list,
 * previous/next post navigation, comments, sidebar.
 *
 * @package Egyptian_Limestones
 */
get_header();
?>
<main id="main" class="site-main">
	<div class="post-single">
		<div class="post-single__main">

			<?php while ( have_posts() ) : the_post(); ?>
				<article class="post-single__article">

					<?php egyptian_limestones_breadcrumbs(); ?>

					<h1 class="post-single__title">
						<?php echo esc_html( get_the_title() ); ?>
					</h1>

					<p class="post-single__meta">
						<time
							class="post-single__date"
							datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
						><?php echo esc_html( get_the_date() ); ?></time>
						<span class="post-single__author">
							<?php echo esc_html( get_the_author() ); ?>
						</span>
					</p>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-single__featured-image">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>

					<div class="post-single__content">
						<?php the_content(); ?>
					</div>

					<?php
					$tags = get_the_tags();
					if ( $tags && ! is_wp_error( $tags ) ) :
						?>
						<div class="post-single__tags">
							<?php foreach ( $tags as $tag ) : ?>
								<a
									class="post-single__tag"
									href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"
								><?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<nav
						class="post-single__nav"
						aria-label="<?php esc_attr_e( 'Post navigation', 'egyptian-limestones' ); ?>"
					>
						<?php
						$prev = get_previous_post();
						$next = get_next_post();
						if ( $prev ) :
							?>
							<a
								class="post-single__nav-link post-single__nav-link--prev"
								href="<?php echo esc_url( get_permalink( $prev ) ); ?>"
							><?php esc_html_e( '« Previous', 'egyptian-limestones' ); ?></a>
						<?php endif; ?>
						<?php if ( $next ) : ?>
							<a
								class="post-single__nav-link post-single__nav-link--next"
								href="<?php echo esc_url( get_permalink( $next ) ); ?>"
							><?php esc_html_e( 'Next »', 'egyptian-limestones' ); ?></a>
						<?php endif; ?>
					</nav>

					<?php comments_template(); ?>

				</article>
			<?php endwhile; ?>

		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php get_footer(); ?>
