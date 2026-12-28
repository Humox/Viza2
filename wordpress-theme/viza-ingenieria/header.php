<?php
/**
 * Encabezado del tema VIZA Ingeniería SPA.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nosotros_url = viza_page_url( 'nosotros', '/#nosotros' );
$contacto_url = viza_page_url( 'contacto', '/#contacto' );
$is_nosotros  = is_page( 'nosotros' ) || is_page_template( 'page-nosotros.php' );
$is_contacto  = is_page( 'contacto' ) || is_page_template( 'page-contacto.php' );
$is_proyecto  = is_singular( 'viza_proyecto' );
?>
<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-light-surface text-light-on-surface font-body antialiased viza-theme-root' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
?>
<div class="min-h-screen flex flex-col">

	<header class="viza-sticky-header sticky top-0 z-40 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
		<div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
			<a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>" class="rounded viza-focus-ring shrink-0" aria-label="Ir al inicio de VIZA Ingeniería SPA">
				<?php echo viza_logo_svg( false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<nav aria-label="Navegación principal" class="hidden lg:flex items-center gap-gutter-xl">
				<a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 text-light-on-surface hover:text-light-secondary transition-colors duration-150">Inicio</a>
				<a href="<?php echo esc_url( $nosotros_url ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 <?php echo $is_nosotros ? 'text-light-secondary' : 'text-light-on-surface hover:text-light-secondary'; ?>">Nosotros</a>
				<a href="<?php echo esc_url( $nosotros_url . '#servicios' ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 <?php echo $is_nosotros ? 'text-light-secondary' : 'text-light-on-surface hover:text-light-secondary'; ?>">Servicios</a>
				<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 <?php echo $is_proyecto ? 'text-light-secondary' : 'text-light-on-surface hover:text-light-secondary'; ?>">Proyectos</a>
				<a href="<?php echo esc_url( home_url( '/#gestion' ) ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 text-light-on-surface hover:text-light-secondary transition-colors duration-150">Políticas</a>
				<a href="<?php echo esc_url( $contacto_url ); ?>" class="font-label text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 <?php echo $is_contacto ? 'text-light-secondary' : 'text-light-on-surface hover:text-light-secondary'; ?>">Contacto</a>
			</nav>

			<div class="flex items-center gap-gutter-sm shrink-0">
				<a href="<?php echo esc_url( $contacto_url ); ?>" class="inline-flex items-center justify-center px-gutter-md md:px-gutter-lg py-gutter-sm md:py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg whitespace-nowrap shrink-0 hover:bg-light-primary transition-colors duration-150">
					Cotizar
				</a>

				<button id="viza-mobile-menu-toggle" type="button" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="viza-mobile-nav-drawer" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors cursor-pointer">
					<span id="viza-menu-icon-open"><?php echo viza_icon( 'menu', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span id="viza-menu-icon-close" hidden><?php echo viza_icon( 'x', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>

		<div id="viza-mobile-nav-drawer" hidden class="lg:hidden border-t border-light-outline-variant bg-light-surface">
			<nav aria-label="Navegación móvil" class="max-w-7xl mx-auto px-gutter-md py-gutter-md flex flex-col gap-gutter-sm">
				<a href="<?php echo esc_url( home_url( '/#inicio' ) ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">Inicio</a>
				<a href="<?php echo esc_url( $nosotros_url ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg <?php echo $is_nosotros ? 'text-light-secondary' : 'text-light-primary'; ?> hover:bg-light-surface-container-low">Nosotros</a>
				<a href="<?php echo esc_url( $nosotros_url . '#servicios' ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg <?php echo $is_nosotros ? 'text-light-secondary' : 'text-light-primary'; ?> hover:bg-light-surface-container-low">Servicios</a>
				<a href="<?php echo esc_url( home_url( '/#proyectos' ) ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg <?php echo $is_proyecto ? 'text-light-secondary' : 'text-light-primary'; ?> hover:bg-light-surface-container-low">Proyectos</a>
				<a href="<?php echo esc_url( home_url( '/#gestion' ) ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg text-light-primary hover:bg-light-surface-container-low">Políticas</a>
				<a href="<?php echo esc_url( $contacto_url ); ?>" class="viza-mobile-link px-gutter-sm py-gutter-sm rounded font-label text-label-lg <?php echo $is_contacto ? 'text-light-secondary' : 'text-light-primary'; ?> hover:bg-light-surface-container-low">Contacto</a>
			</nav>
		</div>
	</header>

	<main class="flex-1">
