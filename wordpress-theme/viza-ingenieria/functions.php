<?php
/**
 * Funciones principales del tema VIZA Ingeniería SPA.
 *
 * @package VIZA_Ingenieria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/data.php';

/**
 * Configuración inicial del tema.
 */
function viza_theme_setup() {
	load_theme_textdomain( 'viza-ingenieria', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	register_nav_menus(
		array(
			'primary' => __( 'Navegación principal', 'viza-ingenieria' ),
		)
	);
}
add_action( 'after_setup_theme', 'viza_theme_setup' );

/**
 * Favicon oficial VIZA en pestaña del navegador.
 */
function viza_favicon_tag() {
	$logo_path = get_template_directory() . '/assets/viza-logo.png';
	if ( file_exists( $logo_path ) ) {
		printf(
			'<link rel="icon" type="image/png" href="%s" />' . "\n",
			esc_url( get_template_directory_uri() . '/assets/viza-logo.png' )
		);
	}
}
add_action( 'wp_head', 'viza_favicon_tag' );

/**
 * Encola fuentes Google, CSS compilado de Tailwind v4 y JavaScript interactivo.
 */
function viza_enqueue_assets() {
	wp_enqueue_style(
		'viza-google-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700&family=Commissioner:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap',
		array(),
		null
	);

	$theme_version = wp_get_theme()->get( 'Version' );
	if ( empty( $theme_version ) ) {
		$theme_version = '1.0.1';
	}

	$css_path = get_template_directory() . '/assets/theme.css';
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'viza-tailwind',
			get_template_directory_uri() . '/assets/theme.css',
			array( 'viza-google-fonts' ),
			$theme_version
		);
		$style_deps = array( 'viza-tailwind' );
	} else {
		$style_deps = array( 'viza-google-fonts' );
	}

	wp_enqueue_style(
		'viza-style',
		get_stylesheet_uri(),
		$style_deps,
		$theme_version
	);

	$js_path = get_template_directory() . '/assets/theme.js';
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'viza-scripts',
			get_template_directory_uri() . '/assets/theme.js',
			array(),
			$theme_version,
			true
		);

		wp_localize_script(
			'viza-scripts',
			'vizaConfig',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'viza_quote_nonce' ),
				'whatsapp' => preg_replace( '/\D/', '', viza_opt( 'viza_whatsapp', '56997905211' ) ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'viza_enqueue_assets' );

/**
 * Registra Custom Post Type de Proyectos y Taxonomía de Categorías.
 */
function viza_register_projects_cpt() {
	register_post_type(
		'viza_proyecto',
		array(
			'labels'       => array(
				'name'          => __( 'Proyectos', 'viza-ingenieria' ),
				'singular_name' => __( 'Proyecto', 'viza-ingenieria' ),
				'add_new_item'  => __( 'Agregar nuevo proyecto', 'viza-ingenieria' ),
				'edit_item'     => __( 'Editar proyecto', 'viza-ingenieria' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-hammer',
			'rewrite'      => array( 'slug' => 'proyectos' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'viza_categoria',
		array( 'viza_proyecto' ),
		array(
			'labels'            => array(
				'name'          => __( 'Categorías de proyectos', 'viza-ingenieria' ),
				'singular_name' => __( 'Categoría', 'viza-ingenieria' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'categoria-proyecto' ),
		)
	);
}
add_action( 'init', 'viza_register_projects_cpt' );

/**
 * Campos meta en wp-admin para editar la ficha técnica de cada proyecto.
 */
function viza_add_project_meta_boxes() {
	add_meta_box(
		'viza_project_details',
		__( 'Ficha técnica del proyecto', 'viza-ingenieria' ),
		'viza_render_project_meta_box',
		'viza_proyecto',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'viza_add_project_meta_boxes' );

function viza_render_project_meta_box( $post ) {
	wp_nonce_field( 'viza_save_project_meta', 'viza_project_meta_nonce' );
	$fields = array(
		'_viza_subtitle'  => __( 'Subtítulo / Ubicación corta', 'viza-ingenieria' ),
		'_viza_client'    => __( 'Faena / Mandante', 'viza-ingenieria' ),
		'_viza_specialty' => __( 'Especialidad', 'viza-ingenieria' ),
		'_viza_scope'     => __( 'Alcance técnico', 'viza-ingenieria' ),
		'_viza_image_url' => __( 'URL de imagen (si no usa Imagen destacada)', 'viza-ingenieria' ),
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf(
			'<tr><th><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s" class="large-text" /></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $value )
		);
	}
	$gallery_json = get_post_meta( $post->ID, '_viza_gallery_json', true );
	printf(
		'<tr><th><label for="_viza_gallery_json">%s</label></th><td><textarea id="_viza_gallery_json" name="_viza_gallery_json" rows="4" class="large-text code">%s</textarea><p class="description">Formato JSON opcional: [{"src":"...","alt":"...","caption":"...","label":"..."}]</p></td></tr>',
		esc_html__( 'Galería fotográfica (JSON)', 'viza-ingenieria' ),
		esc_textarea( $gallery_json )
	);
	echo '</tbody></table>';
}

function viza_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['viza_project_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['viza_project_meta_nonce'] ) ), 'viza_save_project_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$text_keys = array( '_viza_subtitle', '_viza_client', '_viza_specialty', '_viza_scope' );
	foreach ( $text_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_viza_image_url'] ) ) {
		update_post_meta( $post_id, '_viza_image_url', esc_url_raw( wp_unslash( $_POST['_viza_image_url'] ) ) );
	}
	if ( isset( $_POST['_viza_gallery_json'] ) ) {
		update_post_meta( $post_id, '_viza_gallery_json', wp_slash( wp_unslash( $_POST['_viza_gallery_json'] ) ) );
	}
}
add_action( 'save_post_viza_proyecto', 'viza_save_project_meta' );

/**
 * Crea categorías, proyectos y páginas iniciales al activar el tema.
 */
function viza_seed_initial_content() {
	viza_register_projects_cpt();

	// Categorías.
	$cats = array(
		'mineria'               => 'Minería',
		'obras-civiles'         => 'Obras civiles',
		'educacional-municipal' => 'Educacional y municipal',
	);
	foreach ( $cats as $slug => $name ) {
		if ( ! term_exists( $slug, 'viza_categoria' ) ) {
			wp_insert_term( $name, 'viza_categoria', array( 'slug' => $slug ) );
		}
	}

	// Proyectos por defecto (idempotente).
	$existing = get_posts(
		array(
			'post_type'      => 'viza_proyecto',
			'posts_per_page' => 1,
			'post_status'    => 'any',
		)
	);
	if ( empty( $existing ) ) {
		$order = 1;
		foreach ( viza_get_default_projects() as $proj ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'viza_proyecto',
					'post_status'  => 'publish',
					'post_name'    => $proj['slug'],
					'post_title'   => $proj['title'],
					'post_content' => $proj['summary'],
					'menu_order'   => $order++,
				)
			);
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				wp_set_object_terms( $post_id, $proj['category_slug'], 'viza_categoria' );
				update_post_meta( $post_id, '_viza_subtitle', $proj['subtitle'] );
				update_post_meta( $post_id, '_viza_client', $proj['client'] );
				update_post_meta( $post_id, '_viza_specialty', $proj['specialty'] );
				update_post_meta( $post_id, '_viza_scope', $proj['scope'] );
				update_post_meta( $post_id, '_viza_image_url', $proj['image'] );
				update_post_meta( $post_id, '_viza_image_alt', $proj['image_alt'] );
				update_post_meta( $post_id, '_viza_featured', $proj['featured'] );
				update_post_meta( $post_id, '_viza_gallery_json', wp_slash( wp_json_encode( $proj['gallery'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ) );
			}
		}
	}

	// Páginas Nosotros y Contacto.
	$pages = array(
		array(
			'slug'     => 'nosotros',
			'title'    => 'Nosotros y Servicios',
			'template' => 'page-nosotros.php',
		),
		array(
			'slug'     => 'contacto',
			'title'    => 'Contacto y Cotización',
			'template' => 'page-contacto.php',
		),
	);
	foreach ( $pages as $p ) {
		$found = get_page_by_path( $p['slug'] );
		if ( ! $found ) {
			$page_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => $p['slug'],
					'post_title'  => $p['title'],
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $p['template'] );
			}
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'viza_seed_initial_content' );

/**
 * Opciones del Personalizador de WordPress (Apariencia → Personalizar).
 */
function viza_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'viza_company_info',
		array(
			'title'    => __( 'VIZA Ingeniería — Datos corporativos', 'viza-ingenieria' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'viza_hero_title'     => array( 'Título portada', 'Ingeniería y construcción para la industria y la minería' ),
		'viza_hero_subtitle'  => array( 'Subtítulo portada', 'Proyectos que se distinguen por su durabilidad, seguridad y diseño.' ),
		'viza_contact_person' => array( 'Contacto directo', 'Emilio Pasten Viza' ),
		'viza_rut'            => array( 'RUT empresa', '76.391.673-1' ),
		'viza_phone'          => array( 'Teléfono visible', '+56 9 9790 5211' ),
		'viza_whatsapp'       => array( 'Número WhatsApp (solo dígitos)', '56997905211' ),
		'viza_email'          => array( 'Correo corporativo', 'viza.constructora@gmail.com' ),
		'viza_address'        => array( 'Dirección', 'Tomás Bonilla 2196' ),
		'viza_hours'          => array( 'Horario', '24 horas' ),
	);

	foreach ( $settings as $key => $meta ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $meta[0],
				'section' => 'viza_company_info',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'viza_customize_register' );

/**
 * Manejador AJAX para envío del formulario de cotización vía wp_mail().
 */
function viza_handle_quote_form() {
	check_ajax_referer( 'viza_quote_nonce', 'nonce' );

	$nombre   = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$empresa  = isset( $_POST['empresa'] ) ? sanitize_text_field( wp_unslash( $_POST['empresa'] ) ) : '';
	$correo   = isset( $_POST['correo'] ) ? sanitize_email( wp_unslash( $_POST['correo'] ) ) : '';
	$telefono = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$servicio = isset( $_POST['servicio'] ) ? sanitize_text_field( wp_unslash( $_POST['servicio'] ) ) : '';
	$mensaje  = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';

	if ( empty( $nombre ) || ! is_email( $correo ) || empty( $telefono ) || empty( $servicio ) || empty( $mensaje ) ) {
		wp_send_json_error( array( 'message' => 'Por favor complete todos los campos obligatorios correctamente.' ), 400 );
	}

	$to      = viza_opt( 'viza_email', 'viza.constructora@gmail.com' );
	$subject = sprintf( 'Nueva solicitud de cotización: %s — %s', $servicio, $nombre );
	$body    = "Nombre: {$nombre}\n";
	$body   .= "Empresa: {$empresa}\n";
	$body   .= "Correo: {$correo}\n";
	$body   .= "Teléfono: {$telefono}\n";
	$body   .= "Servicio: {$servicio}\n\n";
	$body   .= "Mensaje:\n{$mensaje}\n";
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		"Reply-To: {$nombre} <{$correo}>",
	);

	wp_mail( $to, $subject, $body, $headers );

	wp_send_json_success(
		array( 'message' => 'Consulta registrada. Nuestro equipo responderá a la brevedad.' )
	);
}
add_action( 'wp_ajax_viza_send_quote', 'viza_handle_quote_form' );
add_action( 'wp_ajax_nopriv_viza_send_quote', 'viza_handle_quote_form' );
