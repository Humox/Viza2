import { COMPANY, SERVICES } from '../data/vizaData';
import type { RouteView } from './Header';
import { VizaLogo } from './VizaLogo';

interface FooterProps {
  onNavigate: (
    view: RouteView,
    options?: { section?: string; service?: string }
  ) => void;
}

export function Footer({ onNavigate }: FooterProps) {
  return (
    <footer className="bg-light-primary text-light-on-primary border-t border-light-primary-container pb-24">
      <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-3 gap-gutter-xl">
        <div className="flex flex-col gap-gutter-md">
          <button
            type="button"
            onClick={() => onNavigate('home', { section: 'inicio' })}
            className="w-fit text-left cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-on-primary rounded"
          >
            <VizaLogo variant="dark" />
          </button>
          <p className="font-body text-body-md text-light-on-primary-container max-w-xs">
            Construcción y servicios para el sector industrial y minero.
          </p>
        </div>

        <div className="flex flex-col gap-gutter-sm">
          <h3 className="font-headline text-title-md text-light-on-primary">
            Servicios
          </h3>
          <ul className="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
            {SERVICES.map((service) => (
              <li key={service.id}>
                <button
                  type="button"
                  onClick={() => onNavigate('about', { section: 'servicios' })}
                  className="hover:text-light-on-primary transition-colors duration-150 ease-out cursor-pointer text-left"
                >
                  {service.title}
                </button>
              </li>
            ))}
          </ul>
        </div>

        <div className="flex flex-col gap-gutter-sm">
          <h3 className="font-headline text-title-md text-light-on-primary">
            Contacto
          </h3>
          <ul className="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
            <li>{COMPANY.contactPerson}</li>
            <li>
              <a
                href={COMPANY.phoneHref}
                className="hover:text-light-on-primary tabular-nums transition-colors duration-150 ease-out"
              >
                {COMPANY.phoneDisplay}
              </a>
            </li>
            <li>
              <a
                href={`mailto:${COMPANY.email}`}
                className="hover:text-light-on-primary break-all transition-colors duration-150 ease-out"
              >
                {COMPANY.email}
              </a>
            </li>
            <li>{COMPANY.address}</li>
            <li>Horario: {COMPANY.hours}</li>
          </ul>
        </div>
      </div>

      <div className="border-t border-light-primary-container">
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-light-on-primary-container">
          <span>{COMPANY.fullName} — Todos los derechos reservados.</span>
          <span>{COMPANY.hoursBadge}</span>
        </div>
      </div>
    </footer>
  );
}
