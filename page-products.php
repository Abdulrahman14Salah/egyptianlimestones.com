<?php
/**
 * Template Name: Products
 *
 * Page template for the Products listing page. Displays the page hero,
 * then delegates to the products content template part.
 *
 * Admin setup: Create a WordPress Page, assign this template, publish.
 * Note: The CPT archive at /products/ is a separate URL (Phase 8).
 *
 * @package Egyptian_Limestones
 */

get_header();
?>
<main id="main" class="site-main">
	<div class="page-wrapper">
		<?php get_template_part( 'template-parts/pages/page-hero' ); ?>
		<?php get_template_part( 'template-parts/pages/products/content-products' ); ?>
	</div>
</main>
<?php
get_footer();
