import { ArrowRight } from 'lucide-react';
import type { ProjectItem } from '../data/vizaData';
import { ResilientImage } from './ResilientImage';

interface ProjectCardProps {
  project: ProjectItem;
  onSelectProject: (slug: string) => void;
  showActionLink?: boolean;
}

export function ProjectCard({
  project,
  onSelectProject,
  showActionLink = true,
}: ProjectCardProps) {
  return (
    <article
      onClick={() => onSelectProject(project.slug)}
      className="project-card card-elevate group h-full flex flex-col rounded-md border border-light-outline-variant bg-light-surface overflow-hidden cursor-pointer hover:border-light-primary"
    >
      <div className="aspect-[4/3] w-full bg-light-surface-container-low overflow-hidden">
        <ResilientImage
          src={project.image}
          alt={project.imageAlt}
          fallbackLabel={project.title}
          className="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
        />
      </div>
      <div className="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
        <div className="flex flex-col gap-gutter-xs">
          <span className="font-label text-label-sm uppercase text-light-secondary">
            {project.categoryLabel}
          </span>
          <h3 className="font-headline text-title-lg text-light-primary">
            {project.title}
          </h3>
          <p className="font-body text-body-md text-light-on-surface-variant">
            {project.subtitle}
          </p>
        </div>

        {showActionLink && (
          <button
            type="button"
            onClick={(e) => {
              e.stopPropagation();
              onSelectProject(project.slug);
            }}
            className="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary group-hover:text-light-primary pt-gutter-xs transition-colors duration-150 cursor-pointer w-fit whitespace-nowrap"
          >
            <span>
              {project.featuredDetail
                ? 'Ver detalle y galería'
                : 'Ver ficha técnica'}
            </span>
            <ArrowRight className="w-4 h-4" aria-hidden="true" />
          </button>
        )}
      </div>
    </article>
  );
}
