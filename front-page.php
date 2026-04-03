<?php
/**
 * The template for the homepage (static front page).
 *
 * @package Egyptian_Limestones
 */

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part( 'template-parts/sections/hero' );
	get_template_part( 'template-parts/sections/about' );
	get_template_part( 'template-parts/sections/products' );
	get_template_part( 'template-parts/sections/why-choose-us' );
	get_template_part( 'template-parts/sections/cta' );
	get_template_part( 'template-parts/sections/contact-preview' );
	?>
</main>
<?php
get_footer();
