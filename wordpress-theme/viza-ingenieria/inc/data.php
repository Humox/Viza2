<?php
/**
 * Datos estructurados y utilidades SVG para VIZA Ingeniería SPA.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Obtiene un valor del Personalizador con fallback institucional.
 */
function viza_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * URLs de imágenes por defecto.
 */
function viza_default_images() {
	return array(
		'hero'        => 'https://lh3.googleusercontent.com/aida/ALJJyrDktxGyd75K8qhv5aVuCzAUgCukHHKJX8PiVdL2_JYrCr97euJCfadQO1BK446xYP7icCrTmOUTFG0HlPWgQkfXY5qYw11t_l627YCa7sYw8AsXCwJuD2njnQvlGWMHLj8tZxMjFZZBCGdNPc8AJuNaeRASmILlU9uLaONYAHpY43e0bAyE6rOBzP8r_ykJ527A7hsMwtvRh5XzU7tdZAiJ4gUJmbQQMEHN4OyqvuTRA4gfh2g',
		'about'       => 'https://lh3.googleusercontent.com/aida/ALJJyrAOSYfqGxwpjRD4pzxuKNJ0o2m-ZMoPdNIqRX1ynebPJ8y4vXKwjgS0Se6voDyTMEvHtxGkNGYoOs7oFGT4DDitibMJs8uW1Hc1BZ5kxkRdejluIOsKkh80m0ZHmh3fUevW2qGtLvYBP3SuZQhzHyFEw3obOI31DihkUP5sw_P1mgJzcP7b4JkkpSvCyd_ptV9mtFCU6ke8_cKNAXTc9HbJNQ7J21jTczJAi02Jh0siM_nsOykiyTbY0A',
		'hdpe_main'   => 'https://lh3.googleusercontent.com/aida/ALJJyrDny-BqAxqUuWDgPiZd4o-Lg_53NDFgz9DkrWcpVGxrpSQMrFueaTcmlB1Ixgop11-per8Xn7Cbp2mNeT8HcOC6xYDyqYydx8giGx_rREhH5CYY4oDQkRUtC405_lwjhYlwzykA50cypHROVzEmHWMetAXz4YWpkCJVPf9TJCXoRwm4ygw96GLm6Q2tikZtQcvmfTUdri44mgAY5VodnFarGmUhjSGHnAp3AVXtTtMeIBEu_Ape2FE',
		'hdpe_termo'  => 'https://lh3.googleusercontent.com/aida/ALJJyrDYV9v5vOcoEfKO5JfzygvHDW94F7wOEsr747ppr6YSw3au3Z8AFNgahpv9EuSjl_kKCRJqeOGTAtqwyuarrMjihhIuoEWKd-E9KgK2V4ZT1R2pBuVfuQsA3yruhuIP5QcODDxxTN7V6cidyJwuRd8cARdJTNS7HeKY9uGfDq8WB7OPfyth7ohQCvKjfubQjuw09YcjwzizhTKpzWWXQ5TojXHRxPROZgTxDUnJKZiqksn3kwrz-LnlIV_wIMg6Qr9paGQ',
		'hdpe_lamina' => 'https://lh3.googleusercontent.com/aida/ALJJyrBWyEEjpkjf0ibhB-IE36s5DzDnAiUaY-n8foF9OZQWUK4Q3KNwefM3XK0BWURd6wLeWcJndcjp6p9BmvDYgfcpeC4-cUyntkxfCc9toqCjGk16k3urkAM3-tFP8f3MBUFgJreTn80mkFr0-48j4XaZTDQ2tWFZIksI6C1VleEF0NmvBElnC65Fd-Ieoo2lfD1_0LGgV-XTN6zvwXqVZZsuicJXdiP0lGmLDN7SstH1er-Rj6nEa0QyGVojlKYk',
		'hdpe_insp'   => 'https://lh3.googleusercontent.com/aida/ALJJyrCGSwM2gS5d7uVu7S8olWq0HiFLbC5iiiaTT5Q-VS7oGD5FEgRET-Jl4HZPf-hSnj4g_b2M-7aLCVqIFkGnGKmYJrv_HsFftUjXgX3H90BIz4Z0PYuSAqVNlvwoVM7j0hRbqpAvUsxWkH09pL6k4yzMbt2jiZqaXnTLhuGBy-b_tSs2preYC1Vty7_qDyWzvEC2LE-tN-zL2MJ6sg7LeyJYvXJI1MJnOiat7NlVLMyiC2LaXjqC7TIl5r1j2OnIM6sThg',
		'baranda'     => 'https://lh3.googleusercontent.com/aida/ALJJyrC75UWy5keDv08MBo6JWPbBmEp5Qdk2_2ReR8w-wKG5a4bHaRD7EAOSEsYCr1lTKUZABqWiAvGch1r6WJqRPRsoINflOVFVv4VUzuMk6VzDCKgcEl-eHgLr9lxOLCSObMpMYxLpoUEXptnzbwAH_NklnviX7sfEeff4Wc5mOvJXdpzy2L5v_iFttgjfDfUAkZXFb6-d-_sIY9nOvMhdfpV8UObfNTECmTqnL5KaLGzmGXQlj4uy1FGRmdtm',
		'galpon'      => 'https://lh3.googleusercontent.com/aida/ALJJyrC252CZu11--rffaf3S2_gQ1UX0bCNjWwxUtVeaubbriBNzRRch-jJ5hTYDLsk3IQsGzg2yP6i7nBIY8grzFqwg3BV_zEWoiALiQ7SysRire4E0wddKWces1wyq3YH4w2-jgSgVc1ilFNgU_LP4ceB4i1Gjxl-TxI8cRPqgVyML122FcIA1dzC1QnltqyejDI3cB4eDNC4gLfUOHVcxMf4F9uVvIbxCwNgkL63Pk_6x64_Rsl1upRcDNXM',
		'muro'        => 'https://lh3.googleusercontent.com/aida/ALJJyrDKCi5_Y8PklTrvRzg05TgqoXLzHD4456-qiuP-eGXzECxEqHFNQgtwQW19-0dTYJQcm22VjIlwf7bSL9KIHyVELwAdXptUzDoFKCANFIOxkSny3g6HcfCQ-v2p7MJFEobl6YgWoFw2ZJuXJCJHUVzm87zOWOC6XoQWZb3fU3678OWthSKfhxX2WZKzoi8VXjY27ho1LZElU3zFK7dy1B41XwwVBS_UtloiElk2ickf2fPbjL9SgdH7',
		'colegio'     => 'https://lh3.googleusercontent.com/aida/ALJJyrAy5rFArReAdeWk16hxQOZxj363RFs4IQTv2Jm4PtpV9TitYziO9d0DZhAkKdx5DWvSJXPMmIE07MyAoc47WVHIvRfOrQp1xz3ek3K27RAcnrkxB3jrZY1xK2bDXRLgNk9FXwpov7gdCq-nbZdFsy6gH9VqHqF7eB7kmInYKIB4bueK-9QU2WJapLYJAYXq96S51I4wuAphwigouHlNpsGPy7XRrr9ldtVP0ENeUwob8wAto92xCvW8tB9e',
		'multicancha' => 'https://lh3.googleusercontent.com/aida/ALJJyrCMyTU2zQz4TfYmZYN3eZMrqW95rvC7jBaCRFAcbTpo2TxXd519MAhKqVXbdBRZQaO36oK0j2izutSuGMafyc-8bX5HulYny_3GRGDWpXy7hqYGHiUnBNJIgaTIXK1_mBjdINqKj005dsiXWb9VyGa_rc_QSet9TSgNJy8rrYyCv0QqhPYxailRaZXvJwNJv23jVwQNa8ViU2-QGe_uxQIL9RqZW0DNPfahBQjojifK2f5X3erGkf73AKCWt5bo3w',
	);
}

/**
 * Logo oficial reutilizable.
 */
function viza_logo_svg( $dark = false ) {
	$logo_url  = get_template_directory_uri() . '/assets/viza-logo.png';
	$title_cls = $dark ? 'text-light-on-primary' : 'text-light-primary';
	$sub_cls   = $dark ? 'text-light-on-primary-container' : 'text-steel-gray';
	$box_cls   = $dark ? 'w-13 h-13 bg-white p-1' : 'w-12 h-12 bg-white';

	ob_start();
	?>
	<span class="flex items-center gap-gutter-sm shrink-0">
		<span class="inline-flex items-center justify-center shrink-0 overflow-hidden rounded <?php echo esc_attr( $box_cls ); ?>">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="Logo VIZA Ingeniería SPA" class="w-full h-full object-contain" />
		</span>
		<span class="flex flex-col leading-none">
			<span class="font-headline text-title-lg tracking-tight <?php echo esc_attr( $title_cls ); ?>">VIZA</span>
			<span class="font-label text-label-sm uppercase <?php echo esc_attr( $sub_cls ); ?>">Ingeniería SPA</span>
		</span>
	</span>
	<?php
	return ob_get_clean();
}

/**
 * Íconos SVG inline livianos para no depender de fuentes de íconos externas.
 */
function viza_icon( $name, $class = 'w-5 h-5' ) {
	$paths = array(
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'menu'          => '<line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>',
		'x'             => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'flag'          => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/>',
		'eye'           => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
		'target'        => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
		'handshake'     => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
		'check'         => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
		'badge'         => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
		'shield'        => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'policy'        => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/>',
		'leaf'          => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
		'foundation'    => '<line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/>',
		'architecture'  => '<circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/>',
		'wrench'        => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'layers'        => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'factory'       => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>',
		'arrow_right'   => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'arrow_left'    => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
		'chevron_left'  => '<polyline points="15 18 9 12 15 6"/>',
		'chevron_right' => '<polyline points="9 18 15 12 9 6"/>',
		'user'          => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'          => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'map_pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'send'          => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
		'assignment'    => '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>',
		'maximize'      => '<polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/>',
	);

	$svg_inner = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['check'];

	return sprintf(
		'<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		esc_attr( $class ),
		$svg_inner
	);
}

/**
 * Servicios principales.
 */
function viza_get_services() {
	return array(
		array(
			'id'          => 'obras-civiles',
			'title'       => 'Obras civiles',
			'description' => 'Radieres, fundaciones, losas, muros, carpintería y terminaciones.',
			'short_note'  => 'Obras civiles',
			'icon'        => 'foundation',
			'wide'        => false,
		),
		array(
			'id'          => 'ingenieria-detalle',
			'title'       => 'Ingeniería de detalle',
			'description' => 'Desarrollo técnico y planos para la ejecución de proyectos.',
			'short_note'  => 'Ingeniería de detalle',
			'icon'        => 'architecture',
			'wide'        => false,
		),
		array(
			'id'          => 'soldadura-hdpe',
			'title'       => 'Soldadura de HDPE',
			'description' => 'Termofusión y electrofusión de tuberías hasta 630 mm y soldadura de láminas.',
			'short_note'  => 'Soldadura de HDPE (hasta 630 mm y láminas)',
			'icon'        => 'wrench',
			'wide'        => false,
		),
		array(
			'id'          => 'fibra-frp',
			'title'       => 'Fibra de vidrio FRP',
			'description' => 'Soluciones en FRP para ambientes industriales exigentes.',
			'short_note'  => 'Fibra de vidrio FRP',
			'icon'        => 'layers',
			'wide'        => true,
		),
		array(
			'id'          => 'mantenimiento-minero',
			'title'       => 'Mantenimiento minero',
			'description' => 'Reparación y mantención de piezas, estanques, piping y líneas en faena.',
			'short_note'  => 'Mantenimiento minero',
			'icon'        => 'factory',
			'wide'        => true,
		),
	);
}

/**
 * Objetivos estratégicos y compromiso corporativo.
 */
function viza_get_objectives() {
	return array(
		'code'  => 'R-SDG-VIZA-23',
		'title' => 'Objetivos estratégicos',
		'items' => array(
			'Ser un referente confiable y comprometido con el desarrollo productivo regional y en todo Chile.',
			'Administrar nuestros recursos para un desarrollo económico y financiero sustentable, perfeccionando los estándares del rubro.',
			'Fomentar un clima laboral de respeto, confianza, trabajo en equipo, autocuidado, capacitación y competencia profesional.',
			'Cumplir con una organización orientada al cliente mediante la mejora continua de procesos bajo normas internacionales.',
		),
	);
}

function viza_get_commitment() {
	return array(
		'code'  => 'R-SDG-VIZA-24',
		'title' => 'Compromiso corporativo',
		'items' => array(
			'Promover un ambiente de trabajo seguro y saludable, reconociendo el valor y desarrollo personal de cada trabajador.',
			'Practicar el mejoramiento continuo asegurando un desempeño de alto nivel mediante capacitaciones permanentes.',
			'Proveer servicios confiables y de calidad durante construcción, puesta en marcha y operación.',
			'Minimizar el impacto ambiental y comunitario siguiendo estándares ambientales, reglamento de higiene y seguridad y controles preventivos.',
		),
	);
}

/**
 * Políticas del sistema de gestión (R-SDG-VIZA 21, 25, 22).
 */
function viza_get_policies() {
	return array(
		array(
			'code'      => 'R-SDG-VIZA-21',
			'title'     => 'Políticas corporativas',
			'subtitle'  => 'Gestión de calidad, entorno y mejora continua.',
			'icon'      => 'policy',
			'footer'    => 'Difusión interna y externa permanente',
			'highlight' => false,
			'bullets'   => array(
				'Cumplimiento estricto de la legislación y reglamentación vigente aplicable a nuestros servicios.',
				'Respuesta ágil y conforme a especificaciones técnicas para satisfacer a cada cliente.',
				'Respeto mutuo, confianza, capacitación continua y retroalimentación con nuestro equipo.',
				'Evaluación periódica de procesos, preservación ambiental y seguridad comunitaria.',
			),
		),
		array(
			'code'      => 'R-SDG-VIZA-25',
			'title'     => 'Prevención de riesgos',
			'subtitle'  => 'Seguridad e higiene ocupacional en terreno.',
			'icon'      => 'shield',
			'footer'    => 'Estándar legal de salud y seguridad',
			'highlight' => true,
			'bullets'   => array(
				'Capacitación programada y gestión directa de experto en prevención de riesgos.',
				'Reconocimiento mensual a trabajadores por cumplimiento de normas de seguridad e higiene.',
				'Ítem presupuestario dedicado a integridad física, salud e implementos de seguridad.',
				'Reuniones de procedimientos operacionales, charlas de seguridad y control de riesgos.',
			),
		),
		array(
			'code'      => 'R-SDG-VIZA-22',
			'title'     => 'Eficiencia energética',
			'subtitle'  => 'Uso responsable de energía sin afectar calidad.',
			'icon'      => 'leaf',
			'footer'    => 'Desarrollo sostenible en operación',
			'highlight' => false,
			'bullets'   => array(
				'Integración de la eficiencia energética en la estrategia corporativa y planificación.',
				'Incorporación de tecnología para lograr procesos más limpios, eficientes y competitivos.',
				'Uso consciente de la energía, optimización de actividades e insumos entre trabajadores.',
				'Sistemas de gestión y control con indicadores de eficiencia energética y monitoreo continuo.',
			),
		),
	);
}

/**
 * Proyectos iniciales por defecto (se cargan como CPT viza_proyecto al activar el tema).
 */
function viza_get_default_projects() {
	$imgs = viza_default_images();

	return array(
		array(
			'slug'           => 'soldadura-tuberia-hdpe',
			'title'          => 'Soldadura de tubería y lámina HDPE',
			'subtitle'       => 'Minera Lomas Bayas',
			'client'         => 'Minera Lomas Bayas',
			'category_slug'  => 'mineria',
			'category_label' => 'Minería',
			'specialty'      => 'Soldadura de HDPE',
			'summary'        => 'Ejecución de trabajos en terreno para termofusión y electrofusión de tuberías HDPE de hasta 630 mm, junto con soldadura de láminas de revestimiento en faena minera, priorizando la durabilidad, seguridad y continuidad operativa.',
			'scope'          => 'Termofusión y electrofusión de tuberías hasta 630 mm y soldadura de láminas.',
			'image'          => $imgs['hdpe_main'],
			'image_alt'      => 'Soldadura de tubería y lámina HDPE en Minera Lomas Bayas',
			'featured'       => '1',
			'gallery'        => array(
				array(
					'src'     => $imgs['hdpe_main'],
					'alt'     => 'Soldadura de tubería y lámina HDPE en Minera Lomas Bayas',
					'caption' => 'Unión de tubería HDPE de gran diámetro mediante equipo de termofusión en faena.',
					'label'   => 'Línea principal HDPE',
				),
				array(
					'src'     => $imgs['hdpe_termo'],
					'alt'     => 'Equipo de termofusión uniendo tuberías HDPE en faena minera',
					'caption' => 'Proceso de termofusión controlada para tuberías HDPE hasta 630 mm.',
					'label'   => 'Termofusión en faena',
				),
				array(
					'src'     => $imgs['hdpe_lamina'],
					'alt'     => 'Instalación y soldadura de lámina HDPE en piscina de contención',
					'caption' => 'Instalación y soldadura de láminas HDPE para revestimiento industrial.',
					'label'   => 'Soldadura de láminas',
				),
				array(
					'src'     => $imgs['hdpe_insp'],
					'alt'     => 'Tendido de tubería HDPE con uniones por electrofusión en zanja minera',
					'caption' => 'Tendido de líneas de piping y uniones por electrofusión en terreno.',
					'label'   => 'Línea y electrofusión',
				),
			),
		),
		array(
			'slug'           => 'baranda-de-balsa',
			'title'          => 'Baranda de balsa',
			'subtitle'       => 'Lomas Bayas',
			'client'         => 'Minera Lomas Bayas',
			'category_slug'  => 'mineria',
			'category_label' => 'Minería',
			'specialty'      => 'Mantenimiento minero',
			'summary'        => 'Fabricación e instalación de barandas de seguridad perimetral en balsa de operación minera, cumpliendo estándares de seguridad industrial y resistencia a ambientes exigentes en faena.',
			'scope'          => 'Montaje estructural de baranda de protección, anclajes en plataforma y verificación de seguridad en faena.',
			'image'          => $imgs['baranda'],
			'image_alt'      => 'Instalación de baranda de balsa en Lomas Bayas',
			'featured'       => '0',
			'gallery'        => array(
				array(
					'src'     => $imgs['baranda'],
					'alt'     => 'Instalación de baranda de balsa en Lomas Bayas',
					'caption' => 'Baranda perimetral instalada sobre balsa de operación minera en Lomas Bayas.',
					'label'   => 'Baranda de balsa',
				),
			),
		),
		array(
			'slug'           => 'galpon-metalico',
			'title'          => 'Galpón metálico',
			'subtitle'       => 'Alto Hospicio',
			'client'         => 'Alto Hospicio',
			'category_slug'  => 'obras-civiles',
			'category_label' => 'Obras civiles',
			'specialty'      => 'Obras civiles',
			'summary'        => 'Construcción integral de galpón metálico industrial en Alto Hospicio, abarcando fundaciones, radieres, montaje de estructura principal, cubierta y cerramientos perimetrales.',
			'scope'          => 'Fundaciones de hormigón, montaje de estructura metálica, revestimiento y terminaciones industriales.',
			'image'          => $imgs['galpon'],
			'image_alt'      => 'Construcción de galpón metálico en Alto Hospicio',
			'featured'       => '0',
			'gallery'        => array(
				array(
					'src'     => $imgs['galpon'],
					'alt'     => 'Construcción de galpón metálico en Alto Hospicio',
					'caption' => 'Estructura metálica y obra civil ejecutada en Alto Hospicio.',
					'label'   => 'Galpón metálico',
				),
			),
		),
		array(
			'slug'           => 'muro-de-contencion',
			'title'          => 'Muro de contención de hormigón armado',
			'subtitle'       => 'Obra civil estructural',
			'client'         => 'Obra civil estructural',
			'category_slug'  => 'obras-civiles',
			'category_label' => 'Obras civiles',
			'specialty'      => 'Obras civiles',
			'summary'        => 'Ejecución de muro de contención en hormigón armado diseñado para estabilización de taludes y soporte estructural de plataformas industriales.',
			'scope'          => 'Excavación, moldajes, enfierradura estructural, hormigonado vibrado y curado controlado.',
			'image'          => $imgs['muro'],
			'image_alt'      => 'Muro de contención de hormigón armado',
			'featured'       => '0',
			'gallery'        => array(
				array(
					'src'     => $imgs['muro'],
					'alt'     => 'Muro de contención de hormigón armado',
					'caption' => 'Ejecución estructural de muro de contención en hormigón armado.',
					'label'   => 'Hormigón armado',
				),
			),
		),
		array(
			'slug'           => 'remodelacion-colegio-mamina',
			'title'          => 'Remodelación Colegio Mamiña',
			'subtitle'       => 'Infraestructura educacional',
			'client'         => 'Colegio Mamiña',
			'category_slug'  => 'educacional-municipal',
			'category_label' => 'Educacional y municipal',
			'specialty'      => 'Obras civiles',
			'summary'        => 'Obras de remodelación, rehabilitación de espacios y terminaciones en infraestructura educacional, asegurando durabilidad, confort y seguridad para la comunidad escolar.',
			'scope'          => 'Obras civiles interiores y exteriores, carpintería, revestimientos y terminaciones generales.',
			'image'          => $imgs['colegio'],
			'image_alt'      => 'Remodelación de infraestructura en Colegio Mamiña',
			'featured'       => '0',
			'gallery'        => array(
				array(
					'src'     => $imgs['colegio'],
					'alt'     => 'Remodelación de infraestructura en Colegio Mamiña',
					'caption' => 'Intervención integral y terminaciones en Colegio Mamiña.',
					'label'   => 'Colegio Mamiña',
				),
			),
		),
		array(
			'slug'           => 'pintura-epoxica-multicancha',
			'title'          => 'Pintura epóxica de multicancha',
			'subtitle'       => 'Municipalidad de Arica',
			'client'         => 'Municipalidad de Arica',
			'category_slug'  => 'educacional-municipal',
			'category_label' => 'Educacional y municipal',
			'specialty'      => 'Obras civiles',
			'summary'        => 'Preparación de superficie, sellado y aplicación de pintura epóxica de alto tráfico y demarcación reglamentaria para multicancha municipal en Arica.',
			'scope'          => 'Limpieza y preparación de losa, sistema de recubrimiento epóxico y demarcación deportiva.',
			'image'          => $imgs['multicancha'],
			'image_alt'      => 'Pintura epóxica de multicancha para la Municipalidad de Arica',
			'featured'       => '0',
			'gallery'        => array(
				array(
					'src'     => $imgs['multicancha'],
					'alt'     => 'Pintura epóxica de multicancha para la Municipalidad de Arica',
					'caption' => 'Recubrimiento epóxico y demarcación de multicancha en Arica.',
					'label'   => 'Multicancha Arica',
				),
			),
		),
	);
}

/**
 * Obtiene la lista de proyectos desde el CPT o fallback por defecto.
 */
function viza_get_projects() {
	$posts = get_posts(
		array(
			'post_type'      => 'viza_proyecto',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);

	if ( empty( $posts ) ) {
		return array_map(
			function ( $item ) {
				$item['url'] = home_url( '/#proyectos' );
				return $item;
			},
			viza_get_default_projects()
		);
	}

	$results = array();
	foreach ( $posts as $post ) {
		$terms          = get_the_terms( $post->ID, 'viza_categoria' );
		$category_slug  = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'obras-civiles';
		$category_label = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Obras civiles';

		$thumb_url = get_the_post_thumbnail_url( $post->ID, 'large' );
		if ( ! $thumb_url ) {
			$thumb_url = get_post_meta( $post->ID, '_viza_image_url', true );
		}

		$gallery_json = get_post_meta( $post->ID, '_viza_gallery_json', true );
		$gallery      = $gallery_json ? json_decode( $gallery_json, true ) : array();
		if ( empty( $gallery ) && $thumb_url ) {
			$gallery = array(
				array(
					'src'     => $thumb_url,
					'alt'     => get_the_title( $post->ID ),
					'caption' => get_post_meta( $post->ID, '_viza_subtitle', true ) ?: get_the_title( $post->ID ),
					'label'   => get_the_title( $post->ID ),
				),
			);
		}

		$results[] = array(
			'id'             => $post->ID,
			'slug'           => $post->post_name,
			'url'            => get_permalink( $post->ID ),
			'title'          => get_the_title( $post->ID ),
			'subtitle'       => get_post_meta( $post->ID, '_viza_subtitle', true ),
			'client'         => get_post_meta( $post->ID, '_viza_client', true ),
			'category_slug'  => $category_slug,
			'category_label' => $category_label,
			'specialty'      => get_post_meta( $post->ID, '_viza_specialty', true ),
			'summary'        => $post->post_content,
			'scope'          => get_post_meta( $post->ID, '_viza_scope', true ),
			'image'          => $thumb_url,
			'image_alt'      => get_post_meta( $post->ID, '_viza_image_alt', true ) ?: get_the_title( $post->ID ),
			'featured'       => get_post_meta( $post->ID, '_viza_featured', true ),
			'gallery'        => $gallery,
		);
	}

	return $results;
}

/**
 * URLs amigables hacia las páginas creadas automáticamente.
 */
function viza_page_url( $slug, $fallback_anchor = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	return $fallback_anchor ? home_url( $fallback_anchor ) : home_url( '/' );
}
