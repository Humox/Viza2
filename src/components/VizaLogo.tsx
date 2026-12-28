interface VizaLogoProps {
  variant?: 'light' | 'dark';
}

const LOGO_SRC = './assets/aistudio/image_a5c5d700.png';

export function VizaLogo({ variant = 'light' }: VizaLogoProps) {
  const isDark = variant === 'dark';

  return (
    <span className="flex items-center gap-gutter-sm shrink-0">
      <span
        className={`inline-flex items-center justify-center shrink-0 overflow-hidden rounded ${
          isDark ? 'w-13 h-13 bg-white p-1' : 'w-12 h-12 bg-white'
        }`}
      >
        <img
          src={LOGO_SRC}
          alt="Logo VIZA Ingeniería SPA"
          className="w-full h-full object-contain"
        />
      </span>
      <span className="flex flex-col leading-none">
        <span
          className={`font-headline text-title-lg tracking-tight ${
            isDark ? 'text-light-on-primary' : 'text-light-primary'
          }`}
        >
          VIZA
        </span>
        <span
          className={`font-label text-label-sm uppercase ${
            isDark ? 'text-light-on-primary-container' : 'text-steel-gray'
          }`}
        >
          Ingeniería SPA
        </span>
      </span>
    </span>
  );
}
