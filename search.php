<?php
/**
 * Search results template.
 *
 * Renders: h1 with escaped query, result count, search form (pre-populated),
 * paginated list of matching items as cards, or a no-results message.
 *
 * @package Egyptian_Limestones
 */
get_header();

$search_query = get_search_query();
global $wp_query;
$result_count = (int) $wp_query->found_posts;
?>
<main id="main" class="site-main">
	<div class="search-results">

		<h1 class="search-results__title">
			<?php
			printf(
				/* translators: %s: search query wrapped in a span element */
				esc_html__( 'Search Results for: %s', 'egyptian-limestones' ),
				'<span class="search-results__query">' . esc_html( $search_query ) . '</span>'
			);
			?>
		</h1>

		<?php if ( $result_count > 0 ) : ?>
			<p class="search-results__count">
				<?php
				printf(
					esc_html( _n( '%d result', '%d results', $result_count, 'egyptian-limestones' ) ),
					$result_count
				);
				?>
			</p>
		<?php endif; ?>

		<?php get_search_form(); ?>

		<?php if ( have_posts() ) : ?>
			<div class="search-results__list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="search-card">
						<h2 class="search-card__title">
							<a class="search-card__link" href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</h2>
						<p class="search-card__excerpt">
							<?php echo esc_html( get_the_excerpt() ); ?>
						</p>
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
			<p class="search-results__empty">
				<?php esc_html_e( 'No results found. Try a different search term.', 'egyptian-limestones' ); ?>
			</p>
			<?php get_search_form(); ?>
		<?php endif; ?>

	</div>
</main>
<?php get_footer(); ?>
