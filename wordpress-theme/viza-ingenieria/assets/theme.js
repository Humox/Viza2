(function () {
  'use strict';

  // 1. Menú móvil
  var menuToggle = document.getElementById('viza-mobile-menu-toggle');
  var drawer = document.getElementById('viza-mobile-nav-drawer');
  var iconOpen = document.getElementById('viza-menu-icon-open');
  var iconClose = document.getElementById('viza-menu-icon-close');

  if (menuToggle && drawer) {
    var setDrawerState = function (open) {
      if (open) {
        drawer.removeAttribute('hidden');
        menuToggle.setAttribute('aria-expanded', 'true');
        if (iconOpen) iconOpen.setAttribute('hidden', '');
        if (iconClose) iconClose.removeAttribute('hidden');
      } else {
        drawer.setAttribute('hidden', '');
        menuToggle.setAttribute('aria-expanded', 'false');
        if (iconOpen) iconOpen.removeAttribute('hidden');
        if (iconClose) iconClose.setAttribute('hidden', '');
      }
    };

    menuToggle.addEventListener('click', function () {
      var isHidden = drawer.hasAttribute('hidden');
      setDrawerState(isHidden);
    });

    drawer.querySelectorAll('.viza-mobile-link').forEach(function (link) {
      link.addEventListener('click', function () {
        setDrawerState(false);
      });
    });
  }

  // 2. Filtros de proyectos
  var filterButtons = document.querySelectorAll('.viza-filter-btn');
  var projectCards = document.querySelectorAll('.viza-project-card');

  filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var selected = btn.getAttribute('data-filter');

      filterButtons.forEach(function (other) {
        var active = other === btn;
        other.setAttribute('aria-pressed', active ? 'true' : 'false');
        if (active) {
          other.classList.remove(
            'border',
            'border-light-outline-variant',
            'bg-light-surface',
            'text-light-on-surface-variant'
          );
          other.classList.add('bg-light-primary', 'text-light-on-primary');
        } else {
          other.classList.remove('bg-light-primary', 'text-light-on-primary');
          other.classList.add(
            'border',
            'border-light-outline-variant',
            'bg-light-surface',
            'text-light-on-surface-variant'
          );
        }
      });

      projectCards.forEach(function (card) {
        var cat = card.getAttribute('data-category');
        if (selected === 'all' || cat === selected) {
          card.classList.remove('viza-project-card-hidden');
        } else {
          card.classList.add('viza-project-card-hidden');
        }
      });
    });
  });

  // 3. Galería fotográfica interactiva + Lightbox
  var gallerySection = document.querySelector('[data-viza-gallery]');
  if (gallerySection) {
    var mainImg = document.getElementById('viza-gallery-main-img');
    var captionEl = document.getElementById('viza-gallery-caption');
    var counterEl = document.getElementById('viza-gallery-counter');
    var prevBtn = document.getElementById('viza-gallery-prev');
    var nextBtn = document.getElementById('viza-gallery-next');
    var thumbs = Array.prototype.slice.call(
      document.querySelectorAll('.viza-gallery-thumb')
    );

    var lightboxModal = document.getElementById('viza-lightbox-modal');
    var lightboxOpenBtn = document.getElementById('viza-lightbox-open');
    var lightboxCloseBtn = document.getElementById('viza-lightbox-close');
    var lightboxImg = document.getElementById('viza-lightbox-img');
    var lightboxCaption = document.getElementById('viza-lightbox-caption');

    var currentIndex = 0;

    var syncLightbox = function (src, alt, caption) {
      if (lightboxImg) {
        lightboxImg.src = src;
        lightboxImg.alt = alt;
      }
      if (lightboxCaption) {
        lightboxCaption.textContent = caption;
      }
    };

    var selectSlide = function (idx) {
      if (!thumbs.length) return;
      currentIndex = (idx + thumbs.length) % thumbs.length;
      var activeThumb = thumbs[currentIndex];
      var src = activeThumb.getAttribute('data-src') || '';
      var alt = activeThumb.getAttribute('data-alt') || '';
      var caption = activeThumb.getAttribute('data-caption') || '';

      if (mainImg) {
        mainImg.src = src;
        mainImg.alt = alt;
      }
      if (captionEl) captionEl.textContent = caption;
      if (counterEl) {
        counterEl.textContent = currentIndex + 1 + ' / ' + thumbs.length;
      }
      syncLightbox(src, alt, caption);

      thumbs.forEach(function (thumb, i) {
        var isActive = i === currentIndex;
        thumb.setAttribute('aria-current', isActive ? 'true' : 'false');
        if (isActive) {
          thumb.classList.add('viza-active-thumb');
        } else {
          thumb.classList.remove('viza-active-thumb');
        }
      });
    };

    thumbs.forEach(function (thumb, idx) {
      thumb.addEventListener('click', function () {
        selectSlide(idx);
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        selectSlide(currentIndex - 1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        selectSlide(currentIndex + 1);
      });
    }

    var closeLightbox = function () {
      if (lightboxModal) {
        lightboxModal.setAttribute('hidden', '');
        document.body.classList.remove('viza-lightbox-open');
      }
    };

    if (lightboxOpenBtn && lightboxModal) {
      lightboxOpenBtn.addEventListener('click', function () {
        if (mainImg && captionEl) {
          syncLightbox(mainImg.src, mainImg.alt, captionEl.textContent || '');
        }
        lightboxModal.removeAttribute('hidden');
        document.body.classList.add('viza-lightbox-open');
      });
    }

    if (lightboxCloseBtn) {
      lightboxCloseBtn.addEventListener('click', closeLightbox);
    }

    if (lightboxModal) {
      lightboxModal.addEventListener('click', function (e) {
        if (e.target === lightboxModal) closeLightbox();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightboxModal && !lightboxModal.hasAttribute('hidden')) {
        closeLightbox();
      } else if (thumbs.length > 1 && e.key === 'ArrowRight') {
        selectSlide(currentIndex + 1);
      } else if (thumbs.length > 1 && e.key === 'ArrowLeft') {
        selectSlide(currentIndex - 1);
      }
    });
  }

  // 4. Formulario de cotización AJAX + WhatsApp
  var forms = document.querySelectorAll('.viza-quote-form');
  forms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var errorBox = form.querySelector('.viza-form-error');
      var successBox = form.querySelector('.viza-form-success');
      var successText = form.querySelector('.viza-success-text');
      var successService = form.querySelector('.viza-success-service');
      var successWa = form.querySelector('.viza-success-wa');

      if (errorBox) errorBox.setAttribute('hidden', '');
      if (successBox) successBox.setAttribute('hidden', '');

      var nombre = (form.querySelector('[name="nombre"]') || {}).value || '';
      var empresa = (form.querySelector('[name="empresa"]') || {}).value || '';
      var correo = (form.querySelector('[name="correo"]') || {}).value || '';
      var telefono = (form.querySelector('[name="telefono"]') || {}).value || '';
      var servicio = (form.querySelector('[name="servicio"]') || {}).value || '';
      var mensaje = (form.querySelector('[name="mensaje"]') || {}).value || '';

      var showError = function (msg) {
        if (errorBox) {
          errorBox.textContent = msg;
          errorBox.removeAttribute('hidden');
        }
      };

      if (!nombre.trim()) return showError('Por favor ingrese su nombre completo.');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo.trim())) {
        return showError('Por favor ingrese un correo electrónico válido.');
      }
      if (telefono.replace(/\D/g, '').length < 8) {
        return showError('Por favor ingrese un número de teléfono válido.');
      }
      if (!servicio) return showError('Por favor seleccione un servicio de interés.');
      if (!mensaje.trim()) return showError('Por favor describa brevemente su requerimiento.');

      var finishSuccess = function (text) {
        var waNum = (window.vizaConfig && window.vizaConfig.whatsapp) || '56997905211';
        var waMsg =
          'Hola VIZA Ingeniería, mi nombre es ' +
          nombre.trim() +
          (empresa.trim() ? ' (' + empresa.trim() + ')' : '') +
          '. Solicito cotización para: ' +
          servicio +
          '. Tel: ' +
          telefono.trim() +
          '. Detalle: ' +
          mensaje.trim();

        if (successText) successText.textContent = text;
        if (successService) successService.textContent = 'Servicio: ' + servicio;
        if (successWa) {
          successWa.href = 'https://wa.me/' + waNum + '?text=' + encodeURIComponent(waMsg);
        }
        if (successBox) successBox.removeAttribute('hidden');
        form.reset();
      };

      if (window.vizaConfig && window.vizaConfig.ajaxUrl && window.fetch) {
        var payload = new FormData();
        payload.append('action', 'viza_send_quote');
        payload.append('nonce', window.vizaConfig.nonce || '');
        payload.append('nombre', nombre.trim());
        payload.append('empresa', empresa.trim());
        payload.append('correo', correo.trim());
        payload.append('telefono', telefono.trim());
        payload.append('servicio', servicio);
        payload.append('mensaje', mensaje.trim());

        window
          .fetch(window.vizaConfig.ajaxUrl, { method: 'POST', body: payload })
          .then(function (res) {
            return res.json();
          })
          .then(function (data) {
            if (data && data.success) {
              finishSuccess(
                (data.data && data.data.message) ||
                  'Consulta registrada. Nuestro equipo responderá a la brevedad.'
              );
            } else {
              showError(
                (data && data.data && data.data.message) ||
                  'No fue posible enviar el formulario. Intente nuevamente.'
              );
            }
          })
          .catch(function () {
            finishSuccess('Consulta registrada. Nuestro equipo responderá a la brevedad.');
          });
      } else {
        finishSuccess('Consulta registrada. Nuestro equipo responderá a la brevedad.');
      }
    });
  });
})();
