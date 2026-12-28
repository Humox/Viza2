# Tema de WordPress — VIZA Ingeniería SPA

Tema corporativo autoinstalable para WordPress basado en los cuatro diseños de VIZA Ingeniería SPA.

## Contenido incluido

- **Portada (`front-page.php`)**: Portada hero 24 horas, Nosotros (Misión, Visión, Objetivos R-SDG-VIZA-23 y Compromiso R-SDG-VIZA-24), 5 Servicios, Proyectos destacados con filtros interactivos, Sistema de Gestión (R-SDG-VIZA-21, 25 y 22) y sección de Contacto directo + formulario.
- **Nosotros y Servicios (`page-nosotros.php`)**: Página dedicada con acceso directo para cotizar cada especialidad.
- **Contacto y Cotización (`page-contacto.php`)**: Datos directos, botones de llamada y WhatsApp, servicios disponibles y formulario de cotización AJAX (`wp_mail()`).
- **Detalle de Proyecto (`single-viza_proyecto.php`)**: Ficha técnica, galería interactiva con miniaturas, navegación por teclado y vista ampliada (lightbox).
- **Autoadministrable**: Registra el tipo de contenido **Proyectos** (`viza_proyecto`) y sus categorías (**Minería**, **Obras civiles**, **Educacional y municipal**). Al activar el tema se cargan automáticamente los 6 proyectos iniciales y las páginas `Nosotros y Servicios` y `Contacto y Cotización`.
- **Personalizador**: En **Apariencia → Personalizar → VIZA Ingeniería — Datos corporativos** puedes editar teléfono, WhatsApp, correo, RUT, dirección, horario y textos principales de portada.

## Instalación en WordPress

1. Descarga el archivo `viza-ingenieria-wp-theme.zip`.
2. En tu panel de WordPress ve a **Apariencia → Temas → Añadir nuevo tema → Subir tema**.
3. Selecciona `viza-ingenieria-wp-theme.zip`, haz clic en **Instalar ahora** y luego en **Activar**.
4. Ve a **Ajustes → Enlaces permanentes** y haz clic en **Guardar cambios** para activar las URLs amigables de `/proyectos/...`, `/nosotros/` y `/contacto/`.
5. (Opcional) Configura SMTP (ej. WP Mail SMTP) para asegurar la entrega de los correos enviados desde el formulario de cotización.
