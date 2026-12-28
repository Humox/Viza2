import { useEffect, useState } from 'react';
import {
  ArrowLeft,
  ArrowRight,
  ChevronLeft,
  ChevronRight,
  ClipboardList,
  Clock,
  Maximize2,
  X,
} from 'lucide-react';
import { COMPANY, PROJECTS, type ProjectItem } from '../data/vizaData';
import { ResilientImage } from '../components/ResilientImage';
import { ProjectCard } from '../components/ProjectCard';

interface ProjectDetailPageProps {
  project: ProjectItem;
  onGoHome: () => void;
  onGoProjects: () => void;
  onSelectProject: (slug: string) => void;
  onRequestQuote: (serviceTitle?: string) => void;
}

export function ProjectDetailPage({
  project,
  onGoHome,
  onGoProjects,
  onSelectProject,
  onRequestQuote,
}: ProjectDetailPageProps) {
  const [slideIndex, setSlideIndex] = useState(0);
  const [lightboxOpen, setLightboxOpen] = useState(false);

  const slides = project.gallery;
  const currentSlide = slides[slideIndex] || slides[0];
  const hasMultipleSlides = slides.length > 1;

  useEffect(() => {
    setSlideIndex(0);
    setLightboxOpen(false);
  }, [project.slug]);

  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape' && lightboxOpen) {
        setLightboxOpen(false);
      } else if (hasMultipleSlides && e.key === 'ArrowRight') {
        setSlideIndex((prev) => (prev + 1) % slides.length);
      } else if (hasMultipleSlides && e.key === 'ArrowLeft') {
        setSlideIndex((prev) => (prev - 1 + slides.length) % slides.length);
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [hasMultipleSlides, lightboxOpen, slides.length]);

  const relatedProjects = PROJECTS.filter((p) => p.slug !== project.slug).slice(
    0,
    3
  );

  const goPrev = () =>
    setSlideIndex((prev) => (prev - 1 + slides.length) % slides.length);
  const goNext = () => setSlideIndex((prev) => (prev + 1) % slides.length);

  return (
    <>
      {/* Barra contextual de retorno y ruta */}
      <section className="bg-light-surface-container-low border-b border-light-outline-variant">
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
          <nav
            aria-label="Ruta de navegación"
            className="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant"
          >
            <button
              type="button"
              onClick={onGoHome}
              className="hover:text-light-primary transition-colors cursor-pointer"
            >
              Inicio
            </button>
            <span aria-hidden="true">/</span>
            <button
              type="button"
              onClick={onGoProjects}
              className="hover:text-light-primary transition-colors cursor-pointer"
            >
              Proyectos
            </button>
            <span aria-hidden="true">/</span>
            <span className="text-light-primary">{project.title}</span>
          </nav>

          <button
            type="button"
            onClick={onGoProjects}
            className="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors duration-150 cursor-pointer whitespace-nowrap"
          >
            <ArrowLeft className="w-4 h-4" aria-hidden="true" />
            <span>Volver a proyectos</span>
          </button>
        </div>
      </section>

      {/* Encabezado y ficha técnica del proyecto */}
      <section className="bg-light-surface py-section-sm border-b border-light-outline-variant">
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div className="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div className="flex flex-wrap items-center gap-gutter-sm">
              <span className="inline-flex items-center px-gutter-md py-gutter-xs rounded bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm uppercase">
                {project.categoryLabel}
              </span>
              <span className="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary font-label text-label-sm uppercase">
                <Clock
                  className="w-3.5 h-3.5 text-light-secondary"
                  aria-hidden="true"
                />
                {COMPANY.hoursBadge}
              </span>
            </div>

            <div className="flex flex-col gap-gutter-sm">
              <h1 className="font-headline text-display-lg-mobile md:text-display-lg text-light-primary text-balance">
                {project.title}
              </h1>
              <p className="font-headline text-headline-sm text-steel-gray">
                {project.client}
              </p>
            </div>

            <p className="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
              {project.summary}
            </p>

            <div className="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
              <button
                type="button"
                onClick={() => onRequestQuote(project.specialty)}
                className="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap"
              >
                Solicitar cotización
              </button>

              <button
                type="button"
                onClick={() =>
                  document
                    .getElementById('galeria')
                    ?.scrollIntoView({ behavior: 'smooth' })
                }
                className="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-primary bg-light-surface text-light-primary font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap"
              >
                Ver galería de obra
              </button>
            </div>
          </div>

          {/* Ficha técnica del proyecto */}
          <aside className="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg flex flex-col gap-gutter-md">
            <div className="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
              <ClipboardList
                className="w-5 h-5 text-light-secondary shrink-0"
                aria-hidden="true"
              />
              <h2 className="font-headline text-title-lg text-light-primary">
                Ficha técnica
              </h2>
            </div>

            <dl className="flex flex-col gap-gutter-md">
              <div className="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
                <dt className="font-label text-label-sm uppercase text-light-on-surface-variant">
                  Faena / Mandante
                </dt>
                <dd className="font-body text-title-md text-light-primary">
                  {project.client}
                </dd>
              </div>

              <div className="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
                <dt className="font-label text-label-sm uppercase text-light-on-surface-variant">
                  Categoría
                </dt>
                <dd className="font-body text-title-md text-light-primary">
                  {project.categoryLabel}
                </dd>
              </div>

              <div className="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
                <dt className="font-label text-label-sm uppercase text-light-on-surface-variant">
                  Especialidad
                </dt>
                <dd className="font-body text-title-md text-light-primary">
                  {project.specialty}
                </dd>
              </div>

              <div className="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
                <dt className="font-label text-label-sm uppercase text-light-on-surface-variant">
                  Alcance técnico
                </dt>
                <dd className="font-body text-body-md text-light-on-surface">
                  {project.scope}
                </dd>
              </div>

              <div className="flex flex-col gap-gutter-xs">
                <dt className="font-label text-label-sm uppercase text-light-on-surface-variant">
                  Contacto directo
                </dt>
                <dd className="font-body text-body-md text-light-primary">
                  {COMPANY.contactPerson} —{' '}
                  <a
                    href={COMPANY.phoneHref}
                    className="tabular-nums underline hover:text-light-secondary"
                  >
                    {COMPANY.phoneDisplay}
                  </a>
                </dd>
              </div>
            </dl>
          </aside>
        </div>
      </section>

      {/* Galería fotográfica interactiva */}
      <section
        id="galeria"
        className="bg-light-surface-container-low py-section-sm md:py-section-lg border-b border-light-outline-variant"
      >
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-lg">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div className="flex flex-col gap-gutter-xs">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Registro en faena
              </span>
              <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">
                Galería fotográfica
              </h2>
            </div>

            {hasMultipleSlides && (
              <div className="flex items-center gap-gutter-sm">
                <span className="font-label text-label-sm text-light-on-surface-variant tabular-nums px-gutter-sm">
                  {slideIndex + 1} / {slides.length}
                </span>
                <button
                  type="button"
                  onClick={goPrev}
                  aria-label="Fotografía anterior"
                  className="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-150 ease-out cursor-pointer"
                >
                  <ChevronLeft className="w-5 h-5" aria-hidden="true" />
                </button>
                <button
                  type="button"
                  onClick={goNext}
                  aria-label="Siguiente fotografía"
                  className="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-150 ease-out cursor-pointer"
                >
                  <ChevronRight className="w-5 h-5" aria-hidden="true" />
                </button>
              </div>
            )}
          </div>

          <figure className="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface">
            <div className="relative aspect-video w-full bg-light-primary overflow-hidden group">
              <ResilientImage
                src={currentSlide.src}
                alt={currentSlide.alt}
                fallbackLabel={currentSlide.label}
                className="w-full h-full object-cover"
              />
              <button
                type="button"
                onClick={() => setLightboxOpen(true)}
                aria-label="Ampliar fotografía en pantalla completa"
                className="absolute bottom-4 right-4 inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary/85 text-light-on-primary font-label text-label-sm hover:bg-light-secondary transition-colors cursor-pointer"
              >
                <Maximize2 className="w-4 h-4" aria-hidden="true" />
                <span>Ampliar</span>
              </button>
            </div>
            <figcaption className="px-gutter-lg py-gutter-md bg-light-surface border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
              <span className="font-body text-body-md text-light-primary">
                {currentSlide.caption}
              </span>
              <span className="font-label text-label-sm uppercase text-light-on-surface-variant shrink-0">
                {project.client}
              </span>
            </figcaption>
          </figure>

          {hasMultipleSlides && (
            <div
              className="grid grid-cols-2 md:grid-cols-4 gap-gutter-md"
              role="list"
              aria-label="Miniaturas de la galería"
            >
              {slides.map((slide, idx) => {
                const isActive = idx === slideIndex;
                return (
                  <button
                    key={slide.label}
                    type="button"
                    aria-current={isActive ? 'true' : 'false'}
                    onClick={() => setSlideIndex(idx)}
                    className={`group text-left rounded-md overflow-hidden bg-light-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors cursor-pointer ${
                      isActive
                        ? 'border-2 border-light-secondary'
                        : 'border border-light-outline-variant hover:border-light-primary'
                    }`}
                  >
                    <div className="aspect-video w-full overflow-hidden">
                      <ResilientImage
                        src={slide.src}
                        alt={slide.alt}
                        fallbackLabel={slide.label}
                        className="w-full h-full object-cover"
                      />
                    </div>
                    <div className="px-gutter-sm py-gutter-xs">
                      <span className="font-label text-label-sm text-light-primary">
                        {slide.label}
                      </span>
                    </div>
                  </button>
                );
              })}
            </div>
          )}
        </div>
      </section>

      {/* Otros proyectos relacionados */}
      <section className="bg-light-surface py-section-sm md:py-section-lg">
        <div className="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div className="flex flex-col gap-gutter-xs">
              <span className="font-label text-label-sm uppercase text-light-secondary">
                Portafolio de obras
              </span>
              <h2 className="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">
                Otros proyectos destacados
              </h2>
            </div>

            <button
              type="button"
              onClick={onGoProjects}
              className="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-150 cursor-pointer whitespace-nowrap w-fit"
            >
              <span>Ver todos los proyectos</span>
              <ArrowRight className="w-5 h-5" aria-hidden="true" />
            </button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            {relatedProjects.map((related) => (
              <ProjectCard
                key={related.slug}
                project={related}
                onSelectProject={onSelectProject}
                showActionLink={false}
              />
            ))}
          </div>
        </div>
      </section>

      {/* Modal lightbox */}
      {lightboxOpen && (
        <div
          role="dialog"
          aria-modal="true"
          aria-label={`Vista ampliada: ${currentSlide.label}`}
          className="fixed inset-0 z-50 bg-light-scrim/95 flex flex-col items-center justify-center p-gutter-md md:p-gutter-xl"
          onClick={() => setLightboxOpen(false)}
        >
          <button
            type="button"
            onClick={() => setLightboxOpen(false)}
            aria-label="Cerrar vista ampliada"
            className="absolute top-6 right-6 w-11 h-11 rounded-full bg-light-primary text-light-on-primary border border-light-on-primary-container/30 flex items-center justify-center hover:bg-light-secondary transition-colors cursor-pointer"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>

          <div
            className="relative w-full max-w-5xl flex flex-col gap-gutter-md"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="relative rounded-md overflow-hidden bg-light-primary border border-light-on-primary-container/20">
              <ResilientImage
                src={currentSlide.src}
                alt={currentSlide.alt}
                fallbackLabel={currentSlide.label}
                className="w-full max-h-[75vh] object-contain mx-auto"
              />
            </div>
            <div className="flex items-center justify-between gap-gutter-md text-light-on-primary">
              <p className="font-body text-body-md text-light-on-primary-container">
                {currentSlide.caption}
              </p>
              {hasMultipleSlides && (
                <div className="flex items-center gap-gutter-sm shrink-0">
                  <button
                    type="button"
                    onClick={goPrev}
                    aria-label="Anterior"
                    className="w-10 h-10 rounded border border-light-on-primary-container/30 flex items-center justify-center hover:bg-light-secondary cursor-pointer"
                  >
                    <ChevronLeft className="w-5 h-5" aria-hidden="true" />
                  </button>
                  <span className="font-label text-label-sm tabular-nums">
                    {slideIndex + 1} / {slides.length}
                  </span>
                  <button
                    type="button"
                    onClick={goNext}
                    aria-label="Siguiente"
                    className="w-10 h-10 rounded border border-light-on-primary-container/30 flex items-center justify-center hover:bg-light-secondary cursor-pointer"
                  >
                    <ChevronRight className="w-5 h-5" aria-hidden="true" />
                  </button>
                </div>
              )}
            </div>
          </div>
        </div>
      )}
    </>
  );
}
