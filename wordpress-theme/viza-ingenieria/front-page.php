<?php
/**
 * Página de inicio corporativa — VIZA Ingeniería SPA.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$imgs           = viza_default_images();
$services       = viza_get_services();
$objectives     = viza_get_objectives();
$commitment     = viza_get_commitment();
$policies       = viza_get_policies();
$projects       = viza_get_projects();
$hero_title     = viza_opt( 'viza_hero_title', 'Ingeniería y construcción para la industria y la minería' );
$hero_subtitle  = viza_opt( 'viza_hero_subtitle', 'Proyectos que se distinguen por su durabilidad, seguridad y diseño.' );
$contact_person = viza_opt( 'viza_contact_person', 'Emilio Pasten Viza' );
$rut            = viza_opt( 'viza_rut', '76.391.673-1' );
$phone_display  = viza_opt( 'viza_phone', '+56 9 9790 5211' );
$phone_digits   = preg_replace( '/\D/', '', $phone_display );
$email          = viza_opt( 'viza_email', 'viza.constructora@gmail.com' );
$address        = viza_opt( 'viza_address', 'Tomás Bonilla 2196' );
$hours          = viza_opt( 'viza_hours', '24 horas' );
?>

<!-- 2. Portada -->
<section id="inicio" class="relative w-full overflow-hidden bg-light-primary">
	<img src="<?php echo esc_url( $imgs['hero'] ); ?>" alt="Faena de construcción industrial y minera en el norte de Chile" referrerpolicy="no-referrer" class="absolute inset-0 w-full h-full object-cover hero-slow-zoom" />
	<div class="absolute inset-0 bg-gradient-to-r from-light-scrim/90 via-light-scrim/75 to-light-scrim/55" aria-hidden="true"></div>

	<div class="relative z-10 max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-section-sm md:py-section-lg min-h-[540px] md:min-h-[620px] flex flex-col justify-center">
		<div class="max-w-3xl flex flex-col items-start gap-gutter-lg">
			<div class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary">
				<span class="text-safety-orange"><?php echo viza_icon( 'clock', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="font-label text-label-sm uppercase">Atención <?php echo esc_html( $hours ); ?></span>
			</div>

			<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
				<?php echo esc_html( $hero_title ); ?>
			</h1>

			<p class="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
				<?php echo esc_html( $hero_subtitle ); ?>
			</p>

			<div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
				<a href="#contacto" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 whitespace-nowrap">
					Solicitar cotización
				</a>
				<a href="#proyectos" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-on-primary bg-light-primary/60 text-light-on-primary font-label text-label-lg hover:bg-light-surface hover:text-light-primary transition-colors duration-150 whitespace-nowrap">
					Ver proyectos
				</a>
			</div>
		</div>
	</div>
</section>

<!-- 3. Nosotros -->
<section id="nosotros" class="bg-light-surface py-section-sm md:py-section-lg border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
			<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
				<div class="flex flex-col gap-gutter-sm">
					<span class="font-label text-label-sm uppercase text-light-secondary">Nosotros — Ingeniería, topografía y construcción</span>
					<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
						Calidad, confianza y trabajo en equipo en cada faena
					</h2>
					<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
						Somos una constructora enfocada en la calidad y la confianza. Trabajamos en equipo con nuestros clientes, con arquitectos, ingenieros y supervisores industriales de amplia trayectoria en todo Chile.
					</p>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
					<article class="card-elevate h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-secondary flex flex-col gap-gutter-sm">
						<div class="flex items-center gap-gutter-sm">
							<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'flag', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="font-headline text-title-lg text-light-primary">Misión</h3>
						</div>
						<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
							Brindar proyectos de construcción que se distingan por su durabilidad, seguridad y diseño, manteniendo una relación de confianza y satisfacción con nuestros clientes.
						</p>
					</article>

					<article class="card-elevate h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-primary flex flex-col gap-gutter-sm">
						<div class="flex items-center gap-gutter-sm">
							<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'eye', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="font-headline text-title-lg text-light-primary">Visión</h3>
						</div>
						<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
							Establecer relaciones duraderas con nuestros clientes y ser la opción preferida en el sector industrial, por nuestra solidez, transparencia y excelencia.
						</p>
					</article>
				</div>
			</div>

			<div class="lg:col-span-6">
				<div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
					<img src="<?php echo esc_url( $imgs['about'] ); ?>" alt="Ingenieros y supervisores industriales de VIZA Ingeniería revisando planos en obra" referrerpolicy="no-referrer" class="w-full aspect-[4/3] object-cover" />
				</div>
			</div>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
			<article class="card-elevate h-full p-gutter-lg md:p-gutter-xl rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-primary flex flex-col gap-gutter-md">
				<div class="flex items-center justify-between gap-gutter-sm flex-wrap">
					<div class="flex items-center gap-gutter-sm">
						<span class="text-light-primary shrink-0"><?php echo viza_icon( 'target', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $objectives['title'] ); ?></h3>
					</div>
					<span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums"><?php echo esc_html( $objectives['code'] ); ?></span>
				</div>
				<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
					<?php foreach ( $objectives['items'] as $item ) : ?>
						<li class="flex items-start gap-gutter-sm">
							<span class="text-light-secondary shrink-0 mt-1"><?php echo viza_icon( 'check', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</article>

			<article class="card-elevate h-full p-gutter-lg md:p-gutter-xl rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-secondary flex flex-col gap-gutter-md">
				<div class="flex items-center justify-between gap-gutter-sm flex-wrap">
					<div class="flex items-center gap-gutter-sm">
						<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'handshake', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $commitment['title'] ); ?></h3>
					</div>
					<span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums"><?php echo esc_html( $commitment['code'] ); ?></span>
				</div>
				<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
					<?php foreach ( $commitment['items'] as $item ) : ?>
						<li class="flex items-start gap-gutter-sm">
							<span class="text-light-secondary shrink-0 mt-1"><?php echo viza_icon( 'badge', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</article>
		</div>
	</div>
</section>

<!-- 4. Servicios -->
<section id="servicios" class="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
		<div class="max-w-2xl flex flex-col gap-gutter-sm">
			<span class="font-label text-label-sm uppercase text-light-secondary">Especialidades técnicas</span>
			<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
				Servicios para la industria y la minería
			</h2>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-gutter-lg items-stretch">
			<?php foreach ( $services as $service ) : ?>
				<article class="card-elevate <?php echo $service['wide'] ? 'md:col-span-2 lg:col-span-3' : 'lg:col-span-2'; ?> h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface hover:border-light-primary">
					<div class="flex flex-col gap-gutter-md">
						<header class="flex flex-col gap-gutter-md">
							<div class="w-12 h-12 rounded bg-light-surface-container flex items-center justify-center text-light-primary">
								<?php echo viza_icon( $service['icon'], 'w-6 h-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $service['title'] ); ?></h3>
						</header>
						<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $service['description'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. Proyectos destacados -->
<section id="proyectos" class="bg-light-surface py-section-sm md:py-section-lg border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
			<div class="flex flex-col gap-gutter-sm">
				<span class="font-label text-label-sm uppercase text-light-secondary">Experiencia en terreno</span>
				<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
					Proyectos destacados
				</h2>
			</div>

			<div role="group" aria-label="Filtrar proyectos por categoría" class="flex flex-wrap items-center gap-gutter-sm">
				<button type="button" data-filter="all" aria-pressed="true" class="viza-filter-btn inline-flex items-center px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-md transition-colors cursor-pointer whitespace-nowrap shrink-0">Todos</button>
				<button type="button" data-filter="mineria" aria-pressed="false" class="viza-filter-btn inline-flex items-center px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-label-md hover:border-light-primary hover:text-light-primary transition-colors cursor-pointer whitespace-nowrap shrink-0">Minería</button>
				<button type="button" data-filter="obras-civiles" aria-pressed="false" class="viza-filter-btn inline-flex items-center px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-label-md hover:border-light-primary hover:text-light-primary transition-colors cursor-pointer whitespace-nowrap shrink-0">Obras civiles</button>
				<button type="button" data-filter="educacional-municipal" aria-pressed="false" class="viza-filter-btn inline-flex items-center px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant font-label text-label-md hover:border-light-primary hover:text-light-primary transition-colors cursor-pointer whitespace-nowrap shrink-0">Educacional y municipal</button>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
			<?php foreach ( $projects as $project ) : ?>
				<article data-category="<?php echo esc_attr( $project['category_slug'] ); ?>" class="viza-project-card card-elevate group h-full flex flex-col rounded-md border border-light-outline-variant bg-light-surface overflow-hidden hover:border-light-primary">
					<a href="<?php echo esc_url( $project['url'] ); ?>" class="flex flex-col h-full">
						<div class="aspect-[4/3] w-full bg-light-surface-container-low overflow-hidden">
							<img src="<?php echo esc_url( $project['image'] ); ?>" alt="<?php echo esc_attr( $project['image_alt'] ); ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
						</div>
						<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
							<div class="flex flex-col gap-gutter-xs">
								<span class="font-label text-label-sm uppercase text-light-secondary"><?php echo esc_html( $project['category_label'] ); ?></span>
								<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $project['title'] ); ?></h3>
								<p class="font-body text-body-md text-light-on-surface-variant"><?php echo esc_html( $project['subtitle'] ); ?></p>
							</div>
							<span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary group-hover:text-light-primary pt-gutter-xs transition-colors">
								<span><?php echo '1' === (string) $project['featured'] ? 'Ver detalle y galería' : 'Ver ficha técnica'; ?></span>
								<?php echo viza_icon( 'arrow_right', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 6. Sistema de Gestión -->
<section id="gestion" class="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
			<div class="max-w-2xl flex flex-col gap-gutter-sm">
				<span class="font-label text-label-sm uppercase text-light-secondary">Sistema de gestión</span>
				<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
					Políticas, prevención de riesgos y eficiencia energética
				</h2>
				<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
					Estándares internos vigentes para asegurar cumplimiento normativo, seguridad en faena y procesos sostenibles en cada proyecto.
				</p>
			</div>
			<div class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface shrink-0 w-fit">
				<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'shield', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="font-mono text-label-sm text-light-primary tabular-nums whitespace-nowrap">RUT <?php echo esc_html( $rut ); ?> · R-SDG-VIZA 21–25</span>
			</div>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
			<?php foreach ( $policies as $policy ) : ?>
				<article class="card-elevate h-full p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface flex flex-col justify-between gap-gutter-md <?php echo $policy['highlight'] ? 'border-t-4 border-t-light-secondary' : ''; ?>">
					<div class="flex flex-col gap-gutter-md">
						<header class="flex items-start justify-between gap-gutter-sm">
							<div class="w-12 h-12 rounded bg-light-surface-container flex items-center justify-center shrink-0 <?php echo $policy['highlight'] ? 'text-light-secondary' : 'text-light-primary'; ?>">
								<?php echo viza_icon( $policy['icon'], 'w-6 h-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums"><?php echo esc_html( $policy['code'] ); ?></span>
						</header>
						<div class="flex flex-col gap-gutter-xs">
							<h3 class="font-headline text-title-lg text-light-primary"><?php echo esc_html( $policy['title'] ); ?></h3>
							<p class="font-body text-body-sm text-light-on-surface-variant"><?php echo esc_html( $policy['subtitle'] ); ?></p>
						</div>
						<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
							<?php foreach ( $policy['bullets'] as $bullet ) : ?>
								<li class="flex items-start gap-gutter-sm">
									<span class="text-light-secondary shrink-0 mt-1"><?php echo viza_icon( 'check', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span><?php echo esc_html( $bullet ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<div class="pt-gutter-sm border-t border-light-outline-variant font-label text-label-sm uppercase <?php echo $policy['highlight'] ? 'text-light-secondary' : 'text-light-primary'; ?>">
						<?php echo esc_html( $policy['footer'] ); ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 7. Contacto -->
<section id="contacto" class="bg-light-surface py-section-sm md:py-section-lg">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
		<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
			<div class="flex flex-col gap-gutter-sm">
				<span class="font-label text-label-sm uppercase text-light-secondary">Contacto directo</span>
				<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
					Solicite su cotización técnica
				</h2>
				<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
					Atención continua para requerimientos en planta, faena minera y obras civiles.
				</p>
			</div>

			<div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg flex flex-col gap-gutter-md">
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'user', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Contacto</span>
						<span class="font-body text-title-md text-light-primary"><?php echo esc_html( $contact_person ); ?></span>
					</div>
				</div>
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'badge', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">RUT</span>
						<span class="font-body text-title-md text-light-primary tabular-nums"><?php echo esc_html( $rut ); ?></span>
					</div>
				</div>
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'phone', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Teléfono</span>
						<a href="<?php echo esc_url( 'tel:+' . $phone_digits ); ?>" class="font-body text-title-md text-light-primary hover:text-light-secondary tabular-nums transition-colors"><?php echo esc_html( $phone_display ); ?></a>
					</div>
				</div>
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'mail', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Correo</span>
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" class="font-body text-title-md text-light-primary hover:text-light-secondary break-all transition-colors"><?php echo esc_html( $email ); ?></a>
					</div>
				</div>
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'map_pin', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Dirección</span>
						<span class="font-body text-title-md text-light-primary"><?php echo esc_html( $address ); ?></span>
					</div>
				</div>
				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'clock', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Horario</span>
						<span class="font-body text-title-md text-light-primary"><?php echo esc_html( $hours ); ?></span>
					</div>
				</div>
			</div>
		</div>

		<div class="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg md:p-gutter-xl">
			<?php get_template_part( 'template-parts/quote-form', null, array( 'rows' => 4 ) ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
