<?php
/**
 * Template Name: Nosotros y Servicios
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$imgs           = viza_default_images();
$services       = viza_get_services();
$contacto_url   = viza_page_url( 'contacto', '/#contacto' );
$contact_person = viza_opt( 'viza_contact_person', 'Emilio Pasten Viza' );
$phone_display  = viza_opt( 'viza_phone', '+56 9 9790 5211' );
$phone_digits   = preg_replace( '/\D/', '', $phone_display );
$hours          = viza_opt( 'viza_hours', '24 horas' );
?>

<section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-md">
		<div class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary w-fit">
			<span class="text-safety-orange"><?php echo viza_icon( 'clock', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="font-label text-label-sm uppercase">Atención <?php echo esc_html( $hours ); ?></span>
		</div>

		<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
			Nosotros y servicios especializados
		</h1>

		<p class="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
			Constructora enfocada en la calidad, seguridad y confianza para el sector industrial y minero.
		</p>
	</div>
</section>

<section id="nosotros" class="bg-light-surface py-section-sm md:py-section-lg border-b border-light-outline-variant">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
		<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
			<div class="flex flex-col gap-gutter-sm">
				<span class="font-label text-label-sm uppercase text-light-secondary">Nosotros</span>
				<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
					Calidad, confianza y trabajo en equipo en cada faena
				</h2>
				<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
					Somos una constructora enfocada en la calidad y la confianza. Trabajamos en equipo con nuestros clientes, con arquitectos, ingenieros y supervisores industriales de amplia trayectoria.
				</p>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
				<article class="h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
					<div class="flex items-center gap-gutter-sm">
						<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'flag', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="font-headline text-title-lg text-light-primary">Misión</h3>
					</div>
					<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
						Brindar proyectos de construcción que se distingan por su durabilidad, seguridad y diseño, manteniendo una relación de confianza y satisfacción con nuestros clientes.
					</p>
				</article>

				<article class="h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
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
</section>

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
					<footer class="pt-gutter-sm border-t border-light-outline-variant">
						<a href="<?php echo esc_url( add_query_arg( 'servicio', $service['title'], $contacto_url ) ); ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors whitespace-nowrap">
							<span>Solicitar cotización</span>
							<?php echo viza_icon( 'arrow_right', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</footer>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="bg-light-surface py-section-sm">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg">
		<div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg md:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
			<div class="flex flex-col gap-gutter-xs max-w-2xl">
				<span class="font-label text-label-sm uppercase text-light-secondary">Atención <?php echo esc_html( $hours ); ?></span>
				<h2 class="font-headline text-headline-md text-light-primary text-balance">
					¿Necesita cotizar obras civiles o mantenimiento en faena?
				</h2>
				<p class="font-body text-body-md text-light-on-surface-variant">
					Contacto directo con <?php echo esc_html( $contact_person ); ?> al
					<a href="<?php echo esc_url( 'tel:+' . $phone_digits ); ?>" class="tabular-nums underline hover:text-light-secondary"><?php echo esc_html( $phone_display ); ?></a>
					o mediante nuestro formulario de cotización.
				</p>
			</div>

			<div class="flex flex-wrap items-center gap-gutter-md shrink-0">
				<a href="<?php echo esc_url( $contacto_url ); ?>" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors whitespace-nowrap">
					Solicitar cotización
				</a>
				<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors whitespace-nowrap">
					Ver proyectos
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
