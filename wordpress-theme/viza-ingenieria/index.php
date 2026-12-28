<?php
/**
 * Plantilla principal de respaldo.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_home() || is_front_page() ) {
	locate_template( 'front-page.php', true );
	return;
}

get_header();
?>
<section class="bg-light-surface py-section-sm md:py-section-lg">
	<div class="max-w-4xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-lg">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'flex flex-col gap-gutter-md' ); ?>>
					<h1 class="font-headline text-headline-lg text-light-primary"><?php the_title(); ?></h1>
					<div class="font-body text-body-md text-light-on-surface-variant"><?php the_content(); ?></div>
				</article>
				<?php
			endwhile;
		endif;
		?>
	</div>
</section>
<?php
get_footer();
