import {
  CheckCircle2,
  Clock,
  Contact,
  Mail,
  MapPin,
  Phone,
  User,
} from 'lucide-react';
import { COMPANY, SERVICES } from '../data/vizaData';
import { QuoteForm } from '../components/QuoteForm';

interface ContactPageProps {
  initialService?: string;
}

export function ContactPage({ initialService = '' }: ContactPageProps) {
  return (
    <>
      {/* Encabezado institucional de Contacto */}
      <section className="bg-light-primary text-light-on-primary py-section-sm border-b border-light-primary-container">
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-md">
          <div className="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary w-fit">
            <Clock className="w-4 h-4 text-safety-orange" aria-hidden="true" />
            <span className="font-label text-label-sm uppercase">
              {COMPANY.hoursBadge}
            </span>
          </div>

          <h1 className="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-3xl">
            Contacto y solicitud de cotización
          </h1>

          <p className="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
            Comunicación directa para requerimientos en faena minera, planta
            industrial y obras civiles.
          </p>
        </div>
      </section>

      {/* Sección principal: Datos directos + Formulario */}
      <section
        id="formulario-contacto"
        className="bg-light-surface-container-low py-section-sm md:py-section-lg"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          {/* Datos de contacto directos */}
          <aside className="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div className="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg flex flex-col gap-gutter-md">
              <div className="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                <Contact
                  className="w-5 h-5 text-light-secondary shrink-0"
                  aria-hidden="true"
                />
                <h2 className="font-headline text-title-lg text-light-primary">
                  Datos de contacto
                </h2>
              </div>

              <div className="flex items-start gap-gutter-md">
                <User
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    Contacto
                  </span>
                  <span className="font-body text-title-md text-light-primary">
                    {COMPANY.contactPerson}
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-gutter-md">
                <Phone
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    Teléfono
                  </span>
                  <a
                    href={COMPANY.phoneHref}
                    className="font-body text-title-md text-light-primary hover:text-light-secondary tabular-nums transition-colors duration-150 ease-out"
                  >
                    {COMPANY.phoneDisplay}
                  </a>
                </div>
              </div>

              <div className="flex items-start gap-gutter-md">
                <Mail
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    Correo
                  </span>
                  <a
                    href={`mailto:${COMPANY.email}`}
                    className="font-body text-title-md text-light-primary hover:text-light-secondary break-all transition-colors duration-150 ease-out"
                  >
                    {COMPANY.email}
                  </a>
                </div>
              </div>

              <div className="flex items-start gap-gutter-md">
                <MapPin
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    Dirección
                  </span>
                  <span className="font-body text-title-md text-light-primary">
                    {COMPANY.address}
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-gutter-md">
                <Clock
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    Horario
                  </span>
                  <span className="font-body text-title-md text-light-primary">
                    {COMPANY.hours}
                  </span>
                </div>
              </div>

              <div className="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
                <a
                  href={COMPANY.phoneHref}
                  className="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-150 ease-out whitespace-nowrap"
                >
                  <Phone className="w-4 h-4" aria-hidden="true" />
                  <span>Llamar ahora</span>
                </a>

                <a
                  href={COMPANY.whatsappHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-whatsapp-green text-on-whatsapp-green font-label text-label-lg hover:bg-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-whatsapp-green transition-colors duration-150 ease-out whitespace-nowrap"
                >
                  <span>Escribir por WhatsApp</span>
                </a>
              </div>
            </div>

            {/* Resumen de especialidades */}
            <div className="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg flex flex-col gap-gutter-sm">
              <h3 className="font-headline text-title-lg text-light-primary">
                Servicios disponibles
              </h3>
              <ul className="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
                {SERVICES.map((service) => (
                  <li key={service.id} className="flex items-center gap-gutter-sm">
                    <CheckCircle2
                      className="w-4 h-4 text-light-secondary shrink-0"
                      aria-hidden="true"
                    />
                    <span>{service.shortNote || service.title}</span>
                  </li>
                ))}
              </ul>
            </div>
          </aside>

          {/* Formulario de cotización */}
          <div className="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg md:p-gutter-xl">
            <div className="flex flex-col gap-gutter-xs mb-gutter-lg">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Formulario de cotización
              </span>
              <h2 className="font-headline text-headline-md text-light-primary">
                Envíe los antecedentes de su requerimiento
              </h2>
            </div>

            <QuoteForm initialService={initialService} rows={5} />
          </div>
        </div>
      </section>
    </>
  );
}
