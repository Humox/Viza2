import { useState } from 'react';
import {
  Activity,
  Award,
  BadgeCheck,
  CheckCircle2,
  ClipboardCheck,
  Clock,
  Cog,
  Eye,
  Factory,
  FileCheck2,
  Flag,
  Handshake,
  HardHat,
  Leaf,
  Lightbulb,
  Mail,
  MapPin,
  Phone,
  Scale,
  Shield,
  ShieldCheck,
  Target,
  User,
  Users,
  Zap,
} from 'lucide-react';
import {
  COMPANY,
  CORPORATE_COMMITMENT,
  MANAGEMENT_POLICIES,
  PROJECT_FILTERS,
  PROJECTS,
  SERVICES,
  STRATEGIC_OBJECTIVES,
  type PolicyCardItem,
  type ProjectCategory,
} from '../data/vizaData';
import { ResilientImage } from '../components/ResilientImage';
import { ServiceCard } from '../components/ServiceCard';
import { ProjectCard } from '../components/ProjectCard';
import { QuoteForm } from '../components/QuoteForm';

interface HomePageProps {
  onSelectProject: (slug: string) => void;
  onRequestQuote: (serviceTitle?: string) => void;
}

function renderPolicyHeaderIcon(icon: PolicyCardItem['icon']) {
  const cls = 'w-6 h-6';
  switch (icon) {
    case 'policy':
      return <FileCheck2 className={cls} aria-hidden="true" />;
    case 'safety':
      return <ShieldCheck className={cls} aria-hidden="true" />;
    case 'energy':
      return <Leaf className={cls} aria-hidden="true" />;
  }
}

function renderBulletIcon(name: string) {
  const cls = 'w-4 h-4 text-light-secondary shrink-0 mt-1';
  switch (name) {
    case 'gavel':
      return <Scale className={cls} aria-hidden="true" />;
    case 'bolt':
      return <Zap className={cls} aria-hidden="true" />;
    case 'groups':
      return <Users className={cls} aria-hidden="true" />;
    case 'eco':
      return <Leaf className={cls} aria-hidden="true" />;
    case 'engineering':
      return <HardHat className={cls} aria-hidden="true" />;
    case 'workspace_premium':
      return <Award className={cls} aria-hidden="true" />;
    case 'shield':
      return <Shield className={cls} aria-hidden="true" />;
    case 'assignment_turned_in':
      return <ClipboardCheck className={cls} aria-hidden="true" />;
    case 'settings_suggest':
      return <Cog className={cls} aria-hidden="true" />;
    case 'precision_manufacturing':
      return <Factory className={cls} aria-hidden="true" />;
    case 'lightbulb':
      return <Lightbulb className={cls} aria-hidden="true" />;
    case 'monitoring':
      return <Activity className={cls} aria-hidden="true" />;
    default:
      return <CheckCircle2 className={cls} aria-hidden="true" />;
  }
}

export function HomePage({ onSelectProject, onRequestQuote }: HomePageProps) {
  const [selectedFilter, setSelectedFilter] = useState<ProjectCategory>('all');

  const filteredProjects =
    selectedFilter === 'all'
      ? PROJECTS
      : PROJECTS.filter((project) => project.category === selectedFilter);

  const scrollToSection = (id: string) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
  };

  return (
    <>
      {/* 2. Portada */}
      <section
        id="inicio"
        className="relative w-full overflow-hidden bg-light-primary"
      >
        <ResilientImage
          src={COMPANY.heroImage}
          alt={COMPANY.heroImageAlt}
          fallbackLabel={COMPANY.fullName}
          className="absolute inset-0 w-full h-full object-cover hero-slow-zoom"
        />
        <div
          className="absolute inset-0 bg-gradient-to-r from-light-scrim/90 via-light-scrim/75 to-light-scrim/55"
          aria-hidden="true"
        />

        <div className="relative z-10 max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-section-sm md:py-section-lg min-h-[540px] md:min-h-[620px] flex flex-col justify-center">
          <div className="max-w-3xl flex flex-col items-start gap-gutter-lg">
            <div className="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary">
              <Clock className="w-4 h-4 text-safety-orange" aria-hidden="true" />
              <span className="font-label text-label-sm uppercase">
                {COMPANY.hoursBadge}
              </span>
            </div>

            <h1 className="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
              Ingeniería y construcción para la industria y la minería
            </h1>

            <p className="font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
              Proyectos que se distinguen por su durabilidad, seguridad y diseño.
            </p>

            <div className="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
              <button
                type="button"
                onClick={() => scrollToSection('contacto')}
                className="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap"
              >
                Solicitar cotización
              </button>

              <button
                type="button"
                onClick={() => scrollToSection('proyectos')}
                className="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-on-primary bg-light-primary/60 text-light-on-primary font-label text-label-lg hover:bg-light-surface hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-on-primary transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap"
              >
                Ver proyectos
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* 3. Nosotros */}
      <section
        id="nosotros"
        className="bg-light-surface py-section-sm md:py-section-lg border-b border-light-outline-variant"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div className="lg:col-span-6 flex flex-col gap-gutter-lg">
              <div className="flex flex-col gap-gutter-sm">
                <span className="font-label text-label-sm uppercase text-light-secondary">
                  Nosotros — Ingeniería, topografía y construcción
                </span>
                <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                  Calidad, confianza y trabajo en equipo en cada faena
                </h2>
                <p className="font-body text-body-lg text-light-on-surface-variant text-pretty">
                  Somos una constructora enfocada en la calidad y la confianza.
                  Trabajamos en equipo con nuestros clientes, con arquitectos,
                  ingenieros y supervisores industriales de amplia trayectoria en
                  todo Chile.
                </p>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                <article className="card-elevate h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-secondary flex flex-col gap-gutter-sm">
                  <div className="flex items-center gap-gutter-sm">
                    <Flag
                      className="w-5 h-5 text-light-secondary shrink-0"
                      aria-hidden="true"
                    />
                    <h3 className="font-headline text-title-lg text-light-primary">
                      Misión
                    </h3>
                  </div>
                  <p className="font-body text-body-md text-light-on-surface-variant text-pretty">
                    Brindar proyectos de construcción que se distingan por su
                    durabilidad, seguridad y diseño, manteniendo una relación de
                    confianza y satisfacción con nuestros clientes.
                  </p>
                </article>

                <article className="card-elevate h-full p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-primary flex flex-col gap-gutter-sm">
                  <div className="flex items-center gap-gutter-sm">
                    <Eye
                      className="w-5 h-5 text-light-secondary shrink-0"
                      aria-hidden="true"
                    />
                    <h3 className="font-headline text-title-lg text-light-primary">
                      Visión
                    </h3>
                  </div>
                  <p className="font-body text-body-md text-light-on-surface-variant text-pretty">
                    Establecer relaciones duraderas con nuestros clientes y ser la
                    opción preferida en el sector industrial, por nuestra solidez,
                    transparencia y excelencia.
                  </p>
                </article>
              </div>
            </div>

            <div className="lg:col-span-6">
              <div className="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                <ResilientImage
                  src={COMPANY.aboutImage}
                  alt={COMPANY.aboutImageAlt}
                  fallbackLabel="Equipo técnico VIZA Ingeniería"
                  className="w-full aspect-[4/3] object-cover"
                />
              </div>
            </div>
          </div>

          {/* Objetivos y Compromiso (R-SDG-VIZA-23 & R-SDG-VIZA-24) */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
            <article className="card-elevate h-full p-gutter-lg md:p-gutter-xl rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-primary flex flex-col gap-gutter-md">
              <div className="flex items-center justify-between gap-gutter-sm flex-wrap">
                <div className="flex items-center gap-gutter-sm">
                  <Target
                    className="w-5 h-5 text-light-primary shrink-0"
                    aria-hidden="true"
                  />
                  <h3 className="font-headline text-title-lg text-light-primary">
                    {STRATEGIC_OBJECTIVES.title}
                  </h3>
                </div>
                <span className="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                  {STRATEGIC_OBJECTIVES.code}
                </span>
              </div>
              <ul className="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                {STRATEGIC_OBJECTIVES.items.map((item) => (
                  <li key={item} className="flex items-start gap-gutter-sm">
                    <CheckCircle2
                      className="w-4 h-4 text-light-secondary shrink-0 mt-1"
                      aria-hidden="true"
                    />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </article>

            <article className="card-elevate h-full p-gutter-lg md:p-gutter-xl rounded-md bg-light-surface-container-low border border-light-outline-variant border-t-2 border-t-light-secondary flex flex-col gap-gutter-md">
              <div className="flex items-center justify-between gap-gutter-sm flex-wrap">
                <div className="flex items-center gap-gutter-sm">
                  <Handshake
                    className="w-5 h-5 text-light-secondary shrink-0"
                    aria-hidden="true"
                  />
                  <h3 className="font-headline text-title-lg text-light-primary">
                    {CORPORATE_COMMITMENT.title}
                  </h3>
                </div>
                <span className="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                  {CORPORATE_COMMITMENT.code}
                </span>
              </div>
              <ul className="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                {CORPORATE_COMMITMENT.items.map((item) => (
                  <li key={item} className="flex items-start gap-gutter-sm">
                    <BadgeCheck
                      className="w-4 h-4 text-light-secondary shrink-0 mt-1"
                      aria-hidden="true"
                    />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </article>
          </div>
        </div>
      </section>

      {/* 4. Servicios */}
      <section
        id="servicios"
        className="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
          <div className="max-w-2xl flex flex-col gap-gutter-sm">
            <span className="font-label text-label-sm uppercase text-light-secondary">
              Especialidades técnicas
            </span>
            <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
              Servicios para la industria y la minería
            </h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-gutter-lg items-stretch">
            {SERVICES.map((service) => (
              <ServiceCard
                key={service.id}
                service={service}
                onRequestQuote={onRequestQuote}
              />
            ))}
          </div>
        </div>
      </section>

      {/* 5. Proyectos destacados */}
      <section
        id="proyectos"
        className="bg-light-surface py-section-sm md:py-section-lg border-b border-light-outline-variant"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div className="flex flex-col gap-gutter-sm">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Experiencia en terreno
              </span>
              <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                Proyectos destacados
              </h2>
            </div>

            <div
              role="group"
              aria-label="Filtrar proyectos por categoría"
              className="flex flex-wrap items-center gap-gutter-sm"
            >
              {PROJECT_FILTERS.map((filter) => {
                const isActive = selectedFilter === filter.id;
                return (
                  <button
                    key={filter.id}
                    type="button"
                    aria-pressed={isActive}
                    onClick={() => setSelectedFilter(filter.id)}
                    className={`inline-flex items-center px-gutter-md py-gutter-sm rounded font-label text-label-md transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap shrink-0 ${
                      isActive
                        ? 'bg-light-primary text-light-on-primary'
                        : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:border-light-primary hover:text-light-primary'
                    }`}
                  >
                    {filter.label}
                  </button>
                );
              })}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            {filteredProjects.map((project) => (
              <ProjectCard
                key={project.slug}
                project={project}
                onSelectProject={onSelectProject}
              />
            ))}
          </div>
        </div>
      </section>

      {/* 6. Sistema de Gestión, Políticas y Prevención */}
      <section
        id="gestion"
        className="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div className="max-w-2xl flex flex-col gap-gutter-sm">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Sistema de gestión
              </span>
              <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                Políticas, prevención de riesgos y eficiencia energética
              </h2>
              <p className="font-body text-body-md text-light-on-surface-variant text-pretty">
                Estándares internos vigentes para asegurar cumplimiento normativo,
                seguridad en faena y procesos sostenibles en cada proyecto.
              </p>
            </div>
            <div className="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface shrink-0 w-fit">
              <ShieldCheck
                className="w-4 h-4 text-light-secondary shrink-0"
                aria-hidden="true"
              />
              <span className="font-mono text-label-sm text-light-primary tabular-nums whitespace-nowrap">
                RUT {COMPANY.rut} · R-SDG-VIZA 21–25
              </span>
            </div>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
            {MANAGEMENT_POLICIES.map((policy) => (
              <article
                key={policy.code}
                className={`card-elevate h-full p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface flex flex-col justify-between gap-gutter-md ${
                  policy.highlight ? 'border-t-4 border-t-light-secondary' : ''
                }`}
              >
                <div className="flex flex-col gap-gutter-md">
                  <header className="flex items-start justify-between gap-gutter-sm">
                    <div
                      className={`w-12 h-12 rounded bg-light-surface-container flex items-center justify-center shrink-0 ${
                        policy.highlight
                          ? 'text-light-secondary'
                          : 'text-light-primary'
                      }`}
                    >
                      {renderPolicyHeaderIcon(policy.icon)}
                    </div>
                    <span className="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                      {policy.code}
                    </span>
                  </header>
                  <div className="flex flex-col gap-gutter-xs">
                    <h3 className="font-headline text-title-lg text-light-primary">
                      {policy.title}
                    </h3>
                    <p className="font-body text-body-sm text-light-on-surface-variant">
                      {policy.subtitle}
                    </p>
                  </div>
                  <ul className="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                    {policy.bullets.map((bullet) => (
                      <li
                        key={bullet.text}
                        className="flex items-start gap-gutter-sm"
                      >
                        {renderBulletIcon(bullet.icon)}
                        <span>{bullet.text}</span>
                      </li>
                    ))}
                  </ul>
                </div>
                <div
                  className={`pt-gutter-sm border-t border-light-outline-variant font-label text-label-sm uppercase ${
                    policy.highlight
                      ? 'text-light-secondary'
                      : 'text-light-primary'
                  }`}
                >
                  {policy.footerLabel}
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 7. Contacto */}
      <section
        id="contacto"
        className="bg-light-surface py-section-sm md:py-section-lg"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div className="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div className="flex flex-col gap-gutter-sm">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Contacto directo
              </span>
              <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                Solicite su cotización técnica
              </h2>
              <p className="font-body text-body-md text-light-on-surface-variant text-pretty">
                Atención continua para requerimientos en planta, faena minera y
                obras civiles.
              </p>
            </div>

            <div className="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg flex flex-col gap-gutter-md">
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
                <BadgeCheck
                  className="w-5 h-5 text-light-secondary shrink-0 mt-0.5"
                  aria-hidden="true"
                />
                <div className="flex flex-col">
                  <span className="font-label text-label-sm uppercase text-light-on-surface-variant">
                    RUT
                  </span>
                  <span className="font-body text-title-md text-light-primary tabular-nums">
                    {COMPANY.rut}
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
            </div>
          </div>

          <div className="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg md:p-gutter-xl">
            <QuoteForm rows={4} />
          </div>
        </div>
      </section>
    </>
  );
}
