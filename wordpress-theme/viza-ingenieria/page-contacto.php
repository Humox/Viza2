<?php
/**
 * Template Name: Contacto y Cotización
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact_person = viza_opt( 'viza_contact_person', 'Emilio Pasten Viza' );
$phone_display  = viza_opt( 'viza_phone', '+56 9 9790 5211' );
$phone_digits   = preg_replace( '/\D/', '', $phone_display );
$whatsapp_num   = preg_replace( '/\D/', '', viza_opt( 'viza_whatsapp', '56997905211' ) );
$email          = viza_opt( 'viza_email', 'viza.constructora@gmail.com' );
$address        = viza_opt( 'viza_address', 'Tomás Bonilla 2196' );
$hours          = viza_opt( 'viza_hours', '24 horas' );
$services       = viza_get_services();
?>

<section class="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-md">
		<div class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary w-fit">
			<span class="text-safety-orange"><?php echo viza_icon( 'clock', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="font-label text-label-sm uppercase">Atención <?php echo esc_html( $hours ); ?></span>
		</div>

		<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
			Contacto y solicitud de cotización
		</h1>

		<p class="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
			Comunicación directa para requerimientos en faena minera, planta industrial y obras civiles.
		</p>
	</div>
</section>

<section id="formulario-contacto" class="bg-light-surface-container-low py-section-sm md:py-section-lg">
	<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
		<aside class="lg:col-span-5 flex flex-col gap-gutter-lg">
			<div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg flex flex-col gap-gutter-md">
				<div class="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
					<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'phone', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h2 class="font-headline text-title-lg text-light-primary">Datos de contacto</h2>
				</div>

				<div class="flex items-start gap-gutter-md">
					<span class="text-light-secondary shrink-0 mt-0.5"><?php echo viza_icon( 'user', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="flex flex-col">
						<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Contacto</span>
						<span class="font-body text-title-md text-light-primary"><?php echo esc_html( $contact_person ); ?></span>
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

				<div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
					<a href="<?php echo esc_url( 'tel:+' . $phone_digits ); ?>" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors whitespace-nowrap">
						<?php echo viza_icon( 'phone', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>Llamar ahora</span>
					</a>

					<a href="<?php echo esc_url( 'https://wa.me/' . $whatsapp_num ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-whatsapp-green text-on-whatsapp-green font-label text-label-lg hover:bg-light-primary transition-colors whitespace-nowrap">
						<span>Escribir por WhatsApp</span>
					</a>
				</div>
			</div>

			<div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg flex flex-col gap-gutter-sm">
				<h3 class="font-headline text-title-lg text-light-primary">Servicios disponibles</h3>
				<ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
					<?php foreach ( $services as $service ) : ?>
						<li class="flex items-center gap-gutter-sm">
							<span class="text-light-secondary shrink-0"><?php echo viza_icon( 'check', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $service['short_note'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</aside>

		<div class="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg md:p-gutter-xl">
			<div class="flex flex-col gap-gutter-xs mb-gutter-lg">
				<span class="font-label text-label-sm uppercase text-light-secondary">Formulario de cotización</span>
				<h2 class="font-headline text-headline-md text-light-primary">
					Envíe los antecedentes de su requerimiento
				</h2>
			</div>

			<?php get_template_part( 'template-parts/quote-form', null, array( 'rows' => 5 ) ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
