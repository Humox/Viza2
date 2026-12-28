<?php
/**
 * Formulario reutilizable de cotización (AJAX + fallback WhatsApp).
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services     = viza_get_services();
$rows         = isset( $args['rows'] ) ? (int) $args['rows'] : 4;
$preselected  = isset( $_GET['servicio'] ) ? sanitize_text_field( wp_unslash( $_GET['servicio'] ) ) : '';
$input_cls    = 'w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary transition-colors';
?>
<form class="viza-quote-form flex flex-col gap-gutter-md" novalidate>
	<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
		<label class="flex flex-col gap-gutter-xs">
			<span class="font-label text-label-md text-light-primary">Nombre</span>
			<input type="text" name="nombre" required placeholder="Su nombre completo" class="<?php echo esc_attr( $input_cls ); ?>" />
		</label>

		<label class="flex flex-col gap-gutter-xs">
			<span class="font-label text-label-md text-light-primary">Empresa</span>
			<input type="text" name="empresa" placeholder="Nombre de su empresa o faena" class="<?php echo esc_attr( $input_cls ); ?>" />
		</label>
	</div>

	<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
		<label class="flex flex-col gap-gutter-xs">
			<span class="font-label text-label-md text-light-primary">Correo</span>
			<input type="email" name="correo" required inputmode="email" placeholder="nombre@empresa.cl" class="<?php echo esc_attr( $input_cls ); ?>" />
		</label>

		<label class="flex flex-col gap-gutter-xs">
			<span class="font-label text-label-md text-light-primary">Teléfono</span>
			<input type="tel" name="telefono" required inputmode="tel" placeholder="+56 9 XXXX XXXX" class="<?php echo esc_attr( $input_cls ); ?>" />
		</label>
	</div>

	<label class="flex flex-col gap-gutter-xs">
		<span class="font-label text-label-md text-light-primary">Servicio de interés</span>
		<select name="servicio" required class="<?php echo esc_attr( $input_cls ); ?>">
			<option value="">Seleccione un servicio</option>
			<?php foreach ( $services as $service ) : ?>
				<option value="<?php echo esc_attr( $service['title'] ); ?>" <?php selected( $preselected, $service['title'] ); ?>>
					<?php echo esc_html( $service['title'] ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</label>

	<label class="flex flex-col gap-gutter-xs">
		<span class="font-label text-label-md text-light-primary">Mensaje</span>
		<textarea name="mensaje" rows="<?php echo esc_attr( $rows ); ?>" required placeholder="Describa brevemente el alcance del proyecto, ubicación o requerimiento en faena..." class="<?php echo esc_attr( $input_cls ); ?>"></textarea>
	</label>

	<div class="viza-form-error viza-form-feedback-error rounded px-gutter-md py-gutter-sm font-body text-body-sm" role="alert" hidden></div>

	<div class="pt-gutter-xs flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
		<button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors duration-150 whitespace-nowrap shrink-0 cursor-pointer">
			<?php echo viza_icon( 'send', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>Enviar consulta</span>
		</button>
	</div>

	<div class="viza-form-success rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm" role="status" hidden>
		<div class="flex items-start gap-gutter-sm">
			<span class="text-whatsapp-green shrink-0 mt-0.5"><?php echo viza_icon( 'check', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<p class="viza-success-text font-body text-body-sm text-light-primary">Consulta registrada. Nuestro equipo responderá a la brevedad.</p>
		</div>
		<div class="pl-7 flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
			<span class="viza-success-service"></span>
			<a class="viza-success-wa font-label text-label-sm text-whatsapp-green underline hover:text-light-primary" href="#" target="_blank" rel="noopener noreferrer">
				Enviar también por WhatsApp
			</a>
		</div>
	</div>
</form>
