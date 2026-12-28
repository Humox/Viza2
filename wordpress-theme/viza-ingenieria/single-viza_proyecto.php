<?php
/**
 * Detalle individual de proyecto y galería fotográfica interactiva.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$post_id        = get_the_ID();
$title          = get_the_title();
$terms          = get_the_terms( $post_id, 'viza_categoria' );
$category_label = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Obras civiles';
$client         = get_post_meta( $post_id, '_viza_client', true );
$specialty      = get_post_meta( $post_id, '_viza_specialty', true );
$scope          = get_post_meta( $post_id, '_viza_scope', true );
$thumb_url      = get_the_post_thumbnail_url( $post_id, 'large' ) ?: get_post_meta( $post_id, '_viza_image_url', true );
$gallery_json   = get_post_meta( $post_id, '_viza_gallery_json', true );
$slides         = $gallery_json ? json_decode( $gallery_json, true ) : array();
if ( empty( $slides ) && $thumb_url ) {
	$slides = array(
		array(
			'src'     => $thumb_url,
			'alt'     => $title,
			'caption' => $client ? $title . ' — ' . $client : $title,
			'label'   => $title,
		),
	);
}

$contact_person = viza_opt( 'viza_contact_person', 'Emilio Pasten Viza' );
$phone_display  = viza_opt( 'viza_phone', '+56 9 9790 5211' );
$phone_digits   = preg_replace( '/\D/', '', $phone_display );
$hours          = viza_opt( 'viza_hours', '24 horas' );
$contacto_url   = viza_page_url( 'contacto', '/#contacto' );
$all_projects   = viza_get_projects();
$related        = array_slice(
	array_values(
		array_filter(
			$all_projects,
			function ( $p ) use ( $post_id ) {
				return isset( $p['id'] ) ? (int) $p['id'] !== (int) $post_id : true;
			}
		)
	),
	0,
	3
);
?>

<section class="bg-light-surface-container-low border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
		<nav aria-label="Ruta de navegación" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
			<a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>" class="hover:text-light-primary transition-colors">Inicio</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="hover:text-light-primary transition-colors">Proyectos</a>
			<span aria-hidden="true">/</span>
			<span class="text-light-primary"><?php echo esc_html( $title ); ?></span>
		</nav>

		<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors whitespace-nowrap">
			<?php echo viza_icon( 'arrow_left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>Volver a proyectos</span>
		</a>
	</div>
</section>

<section class="bg-light-surface py-section-sm border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
		<div class="lg:col-span-7 flex flex-col gap-gutter-lg">
			<div class="flex flex-wrap items-center gap-gutter-sm">
				<span class="inline-flex items-center px-gutter-md py-gutter-xs rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase">
					<?php echo esc_html( $category_label ); ?>
				</span>
				<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary font-label text-label-sm uppercase">
					<span class="text-light-secondary"><?php echo viza_icon( 'clock', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					Atención <?php echo esc_html( $hours ); ?>
				</span>
			</div>

			<div class="flex flex-col gap-gutter-sm">
				<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-primary text-balance"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $client ) : ?>
					<p class="font-headline text-headline-sm text-steel-gray"><?php echo esc_html( $client ); ?></p>
				<?php endif; ?>
			</div>

			<div class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
				<?php the_content(); ?>
			</div>

			<div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
				<a href="<?php echo esc_url( add_query_arg( 'servicio', $specialty, $contacto_url ) ); ?>" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors whitespace-nowrap">
					Solicitar cotización
				</a>
				<a href="#galeria" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors whitespace-nowrap">
					Ver galería de obra
				</a>
			</div>
		</div>

		<aside class="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg flex flex-col gap-gutter-md">
			<div class="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
				<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'assignment', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="font-headline text-title-lg text-light-primary">Ficha técnica</h2>
			</div>

			<dl class="flex flex-col gap-gutter-md">
				<?php if ( $client ) : ?>
					<div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
						<dt class="font-label text-label-sm uppercase text-light-on-surface-variant">Faena / Mandante</dt>
						<dd class="font-body text-title-md text-light-primary"><?php echo esc_html( $client ); ?></dd>
					</div>
				<?php endif; ?>

				<div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
					<dt class="font-label text-label-sm uppercase text-light-on-surface-variant">Categoría</dt>
					<dd class="font-body text-title-md text-light-primary"><?php echo esc_html( $category_label ); ?></dd>
				</div>

				<?php if ( $specialty ) : ?>
					<div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
						<dt class="font-label text-label-sm uppercase text-light-on-surface-variant">Especialidad</dt>
						<dd class="font-body text-title-md text-light-primary"><?php echo esc_html( $specialty ); ?></dd>
					</div>
				<?php endif; ?>

				<?php if ( $scope ) : ?>
					<div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
						<dt class="font-label text-label-sm uppercase text-light-on-surface-variant">Alcance técnico</dt>
						<dd class="font-body text-body-md text-light-on-surface"><?php echo esc_html( $scope ); ?></dd>
					</div>
				<?php endif; ?>

				<div class="flex flex-col gap-gutter-xs">
					<dt class="font-label text-label-sm uppercase text-light-on-surface-variant">Contacto directo</dt>
					<dd class="font-body text-body-md text-light-primary">
						<?php echo esc_html( $contact_person ); ?> —
						<a href="<?php echo esc_url( 'tel:+' . $phone_digits ); ?>" class="tabular-nums underline hover:text-light-secondary"><?php echo esc_html( $phone_display ); ?></a>
					</dd>
				</div>
			</dl>
		</aside>
	</div>
</section>

<?php if ( ! empty( $slides ) ) : ?>
	<section id="galeria" class="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant" data-viza-gallery>
		<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-lg">
			<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
				<div class="flex flex-col gap-gutter-xs">
					<span class="font-label text-label-sm uppercase text-light-secondary">Registro en faena</span>
					<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Galería fotográfica</h2>
				</div>

				<?php if ( count( $slides ) > 1 ) : ?>
					<div class="flex items-center gap-gutter-sm">
						<span id="viza-gallery-counter" class="font-label text-label-sm text-light-on-surface-variant tabular-nums px-gutter-sm">1 / <?php echo esc_html( count( $slides ) ); ?></span>
						<button id="viza-gallery-prev" type="button" aria-label="Fotografía anterior" class="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container transition-colors cursor-pointer">
							<?php echo viza_icon( 'chevron_left', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
						<button id="viza-gallery-next" type="button" aria-label="Siguiente fotografía" class="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container transition-colors cursor-pointer">
							<?php echo viza_icon( 'chevron_right', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</div>
				<?php endif; ?>
			</div>

			<figure class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface">
				<div class="relative aspect-video w-full bg-light-primary overflow-hidden">
					<img id="viza-gallery-main-img" src="<?php echo esc_url( $slides[0]['src'] ); ?>" alt="<?php echo esc_attr( $slides[0]['alt'] ); ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover" />
					<button id="viza-lightbox-open" type="button" aria-label="Ampliar fotografía en pantalla completa" class="absolute bottom-4 right-4 inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary/85 text-light-on-primary font-label text-label-sm hover:bg-light-secondary transition-colors cursor-pointer">
						<?php echo viza_icon( 'maximize', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Ampliar</span>
					</button>
				</div>
				<figcaption class="px-gutter-lg py-gutter-md bg-light-surface border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
					<span id="viza-gallery-caption" class="font-body text-body-md text-light-primary"><?php echo esc_html( $slides[0]['caption'] ); ?></span>
					<span class="font-label text-label-sm uppercase text-light-on-surface-variant shrink-0"><?php echo esc_html( $client ); ?></span>
				</figcaption>
			</figure>

			<?php if ( count( $slides ) > 1 ) : ?>
				<div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-md" role="list" aria-label="Miniaturas de la galería">
					<?php foreach ( $slides as $idx => $slide ) : ?>
						<button type="button" data-index="<?php echo esc_attr( $idx ); ?>" data-src="<?php echo esc_url( $slide['src'] ); ?>" data-alt="<?php echo esc_attr( $slide['alt'] ); ?>" data-caption="<?php echo esc_attr( $slide['caption'] ); ?>" aria-current="<?php echo 0 === $idx ? 'true' : 'false'; ?>" class="viza-gallery-thumb group text-left rounded-md overflow-hidden bg-light-surface border border-light-outline-variant hover:border-light-primary transition-colors cursor-pointer <?php echo 0 === $idx ? 'viza-active-thumb' : ''; ?>">
							<div class="aspect-video w-full overflow-hidden">
								<img src="<?php echo esc_url( $slide['src'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover" />
							</div>
							<div class="px-gutter-sm py-gutter-xs">
								<span class="font-label text-label-sm text-light-primary"><?php echo esc_html( $slide['label'] ); ?></span>
							</div>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<div id="viza-lightbox-modal" role="dialog" aria-modal="true" hidden class="fixed inset-0 z-50 bg-light-scrim/95 flex flex-col items-center justify-center p-gutter-md md:p-gutter-xl">
		<button id="viza-lightbox-close" type="button" aria-label="Cerrar vista ampliada" class="absolute top-6 right-6 w-11 h-11 rounded-full bg-light-primary text-light-on-primary border border-light-on-primary-container/30 flex items-center justify-center hover:bg-light-secondary transition-colors cursor-pointer">
			<?php echo viza_icon( 'x', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
		<div class="relative w-full max-w-5xl flex flex-col gap-gutter-md">
			<div class="relative rounded-md overflow-hidden bg-light-primary border border-light-on-primary-container/20">
				<img id="viza-lightbox-img" src="<?php echo esc_url( $slides[0]['src'] ); ?>" alt="<?php echo esc_attr( $slides[0]['alt'] ); ?>" referrerpolicy="no-referrer" class="w-full max-h-[75vh] object-contain mx-auto" />
			</div>
			<p id="viza-lightbox-caption" class="font-body text-body-md text-light-on-primary-container text-center"><?php echo esc_html( $slides[0]['caption'] ); ?></p>
		</div>
	</div>
<?php endif; ?>

<?php if ( ! empty( $related ) ) : ?>
	<section class="bg-light-surface py-section-sm md:py-section-lg">
		<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
			<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
				<div class="flex flex-col gap-gutter-xs">
					<span class="font-label text-label-sm uppercase text-light-secondary">Portafolio de obras</span>
					<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Otros proyectos destacados</h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors whitespace-nowrap w-fit">
					<span>Ver todos los proyectos</span>
					<?php echo viza_icon( 'arrow_right', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
				<?php foreach ( $related as $rel ) : ?>
					<article class="card-elevate h-full flex flex-col rounded-md border border-light-outline-variant bg-light-surface overflow-hidden hover:border-light-primary">
						<a href="<?php echo esc_url( $rel['url'] ); ?>" class="flex flex-col h-full">
							<div class="aspect-[4/3] w-full bg-light-surface-container-low overflow-hidden">
								<img src="<?php echo esc_url( $rel['image'] ); ?>" alt="<?php echo esc_attr( $rel['image_alt'] ); ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover" />
							</div>
							<div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
								<span class="font-label text-label-sm uppercase text-light-secondary"><?php echo esc_html( $rel['category_label'] ); ?></span>
								<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $rel['title'] ); ?></h3>
								<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $rel['subtitle'] ); ?></p>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
