import { useState } from 'react';
import { Menu, X } from 'lucide-react';
import { VizaLogo } from './VizaLogo';

export type RouteView = 'home' | 'about' | 'project' | 'contact';

interface HeaderProps {
  currentView: RouteView;
  onNavigate: (view: RouteView, options?: { section?: string; slug?: string }) => void;
}

const NAV_ITEMS: Array<{
  label: string;
  view: RouteView;
  section?: string;
  activeWhen: RouteView[];
}> = [
  { label: 'Inicio', view: 'home', section: 'inicio', activeWhen: [] },
  { label: 'Nosotros', view: 'about', section: 'nosotros', activeWhen: ['about'] },
  { label: 'Servicios', view: 'about', section: 'servicios', activeWhen: ['about'] },
  { label: 'Proyectos', view: 'home', section: 'proyectos', activeWhen: ['project'] },
  { label: 'Políticas', view: 'home', section: 'gestion', activeWhen: [] },
  { label: 'Contacto', view: 'contact', activeWhen: ['contact'] },
];

export function Header({ currentView, onNavigate }: HeaderProps) {
  const [mobileOpen, setMobileOpen] = useState(false);

  const handleLinkClick = (
    view: RouteView,
    section?: string
  ) => {
    setMobileOpen(false);
    onNavigate(view, { section });
  };

  return (
    <header className="sticky top-0 z-40 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
      <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <button
          type="button"
          onClick={() => handleLinkClick('home', 'inicio')}
          className="text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded cursor-pointer"
          aria-label="Ir al inicio de VIZA Ingeniería SPA"
        >
          <VizaLogo variant="light" />
        </button>

        <nav
          aria-label="Navegación principal"
          className="hidden lg:flex items-center gap-gutter-xl"
        >
          {NAV_ITEMS.map((item) => {
            const isActive = item.activeWhen.includes(currentView);
            return (
              <button
                key={item.label}
                type="button"
                onClick={() => handleLinkClick(item.view, item.section)}
                className={`font-label text-label-lg whitespace-nowrap shrink-0 transition-colors duration-150 ease-out cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-light-primary rounded ${
                  isActive
                    ? 'text-light-secondary'
                    : 'text-light-on-surface hover:text-light-secondary'
                }`}
              >
                {item.label}
              </button>
            );
          })}
        </nav>

        <div className="flex items-center gap-gutter-sm shrink-0">
          <button
            type="button"
            onClick={() => handleLinkClick('contact')}
            className="inline-flex items-center justify-center px-gutter-md md:px-gutter-lg py-gutter-sm md:py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg whitespace-nowrap shrink-0 hover:bg-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary transition-colors duration-150 ease-out cursor-pointer"
          >
            Cotizar
          </button>

          <button
            type="button"
            onClick={() => setMobileOpen((prev) => !prev)}
            aria-label={mobileOpen ? 'Cerrar menú de navegación' : 'Abrir menú de navegación'}
            aria-expanded={mobileOpen}
            aria-controls="mobile-nav-drawer"
            className="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-150 ease-out cursor-pointer"
          >
            {mobileOpen ? (
              <X className="w-5 h-5" aria-hidden="true" />
            ) : (
              <Menu className="w-5 h-5" aria-hidden="true" />
            )}
          </button>
        </div>
      </div>

      {mobileOpen && (
        <div
          id="mobile-nav-drawer"
          className="lg:hidden border-t border-light-outline-variant bg-light-surface"
        >
          <nav
            aria-label="Navegación móvil"
            className="max-w-7xl mx-auto px-gutter-md py-gutter-md flex flex-col gap-gutter-sm"
          >
            {NAV_ITEMS.map((item) => {
              const isActive = item.activeWhen.includes(currentView);
              return (
                <button
                  key={item.label}
                  type="button"
                  onClick={() => handleLinkClick(item.view, item.section)}
                  className={`text-left px-gutter-sm py-gutter-sm rounded font-label text-label-lg hover:bg-light-surface-container-low transition-colors cursor-pointer ${
                    isActive ? 'text-light-secondary' : 'text-light-primary'
                  }`}
                >
                  {item.label}
                </button>
              );
            })}
          </nav>
        </div>
      )}
    </header>
  );
}
