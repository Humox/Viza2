# VIZA Ingeniería SPA

Sitio web corporativo de **VIZA Ingeniería SPA** con tres opciones listas para usar:

## 1. Tema de WordPress autoinstalable (Recomendado para WordPress)

> **Importante:** NO subas el `.zip` completo del repositorio de GitHub a WordPress (eso produce pantalla blanca). Sube únicamente **`viza-ingenieria-wp-theme.zip`**.

- Archivo listo para subir: `public/viza-ingenieria-wp-theme.zip` (o descárgalo desde `/viza-ingenieria-wp-theme.zip` en la vista previa).
- Carpeta fuente del tema: `wordpress-theme/viza-ingenieria/`.
- Pasos en WordPress:
  1. Ve a **Apariencia → Temas → Añadir nuevo tema → Subir tema**.
  2. Selecciona **`viza-ingenieria-wp-theme.zip`**, haz clic en **Instalar ahora** y **Activar**.
  3. Ve a **Ajustes → Enlaces permanentes** y haz clic en **Guardar cambios**.
  4. Edita datos de contacto y portada en **Apariencia → Personalizar → VIZA Ingeniería — Datos corporativos**.

## 2. Sitio React en GitHub Pages

El repositorio incluye:
- `base: './'` en `vite.config.ts` para que las rutas funcionen en cualquier subcarpeta de GitHub Pages.
- Workflow automático en `.github/workflows/deploy-pages.yml`.

Para publicarlo en GitHub Pages:
1. Sube los cambios a la rama `main`.
2. En GitHub ve a **Settings → Pages → Source** y selecciona **GitHub Actions**.
3. En segundos el sitio quedará compilado y publicado sin pantalla blanca.

## 3. HTML autónomo sin compilación

También se incluye `public/viza-sitio-completo.html` (CSS y JavaScript incluidos en un solo archivo), ideal para abrir directamente o insertar en bloques HTML personalizados de WordPress.
