import {
  ArrowRight,
  Compass,
  Factory,
  Layers,
  Landmark,
  Wrench,
} from 'lucide-react';
import type { ServiceItem } from '../data/vizaData';

interface ServiceCardProps {
  service: ServiceItem;
  showQuoteLink?: boolean;
  onRequestQuote?: (serviceTitle: string) => void;
}

function renderServiceIcon(icon: ServiceItem['icon']) {
  const cls = 'w-6 h-6';
  switch (icon) {
    case 'foundation':
      return <Landmark className={cls} aria-hidden="true" />;
    case 'architecture':
      return <Compass className={cls} aria-hidden="true" />;
    case 'plumbing':
      return <Wrench className={cls} aria-hidden="true" />;
    case 'layers':
      return <Layers className={cls} aria-hidden="true" />;
    case 'manufacturing':
      return <Factory className={cls} aria-hidden="true" />;
  }
}

export function ServiceCard({
  service,
  showQuoteLink = false,
  onRequestQuote,
}: ServiceCardProps) {
  const spanClasses = service.wide
    ? 'md:col-span-2 lg:col-span-3'
    : 'lg:col-span-2';

  return (
    <article
      className={`card-elevate ${spanClasses} h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md border border-light-outline-variant bg-light-surface hover:border-light-primary`}
    >
      <div className="flex flex-col gap-gutter-md">
        <header className="flex flex-col gap-gutter-md">
          <div className="w-12 h-12 rounded bg-light-surface-container flex items-center justify-center text-light-primary">
            {renderServiceIcon(service.icon)}
          </div>
          <h3 className="font-headline text-title-lg text-light-primary">
            {service.title}
          </h3>
        </header>
        <p className="font-body text-body-md text-light-on-surface-variant">
          {service.description}
        </p>
      </div>

      {showQuoteLink && onRequestQuote && (
        <footer className="pt-gutter-sm border-t border-light-outline-variant">
          <button
            type="button"
            onClick={() => onRequestQuote(service.title)}
            className="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-light-primary transition-colors duration-150 ease-out cursor-pointer whitespace-nowrap"
          >
            <span>Solicitar cotización</span>
            <ArrowRight className="w-4 h-4" aria-hidden="true" />
          </button>
        </footer>
      )}
    </article>
  );
}
