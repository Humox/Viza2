import { COMPANY } from '../data/vizaData';

export function WhatsAppButton() {
  return (
    <a
      href={COMPANY.whatsappHref}
      target="_blank"
      rel="noopener noreferrer"
      aria-label={`Contactar por WhatsApp al ${COMPANY.phoneDisplay}`}
      className="whatsapp-pulse fixed bottom-6 right-6 z-50 inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-whatsapp-green text-on-whatsapp-green font-label text-label-lg border border-light-surface shadow-[0_12px_28px_-6px_rgba(21,128,61,0.55),0_8px_12px_-6px_rgba(0,0,0,0.28)] hover:bg-light-primary hover:-translate-y-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-whatsapp-green transition-all duration-150 ease-out whitespace-nowrap"
    >
      <svg
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="currentColor"
        aria-hidden="true"
      >
        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM12.05 20.16C10.58 20.16 9.13 19.76 7.86 19.01L7.56 18.83L4.44 19.65L5.27 16.61L5.07 16.3C4.24 14.98 3.8 13.46 3.8 11.91C3.81 7.37 7.5 3.68 12.05 3.68C14.25 3.68 16.32 4.54 17.87 6.1C19.42 7.65 20.28 9.72 20.28 11.92C20.27 16.46 16.58 20.16 12.05 20.16ZM16.57 13.99C16.32 13.87 15.11 13.27 14.88 13.19C14.65 13.11 14.49 13.07 14.32 13.32C14.15 13.57 13.68 14.13 13.54 14.29C13.4 14.46 13.25 14.48 13.01 14.35C12.76 14.23 11.96 13.96 11.01 13.12C10.27 12.46 9.77 11.65 9.63 11.4C9.49 11.15 9.61 11.02 9.74 10.89C9.85 10.78 9.99 10.6 10.11 10.46C10.23 10.32 10.27 10.21 10.36 10.05C10.44 9.88 10.4 9.74 10.34 9.62C10.28 9.49 9.78 8.28 9.57 7.78C9.37 7.3 9.16 7.36 9.01 7.36C8.87 7.35 8.7 7.35 8.54 7.35C8.37 7.35 8.11 7.41 7.88 7.66C7.65 7.91 7.01 8.51 7.01 9.72C7.01 10.93 7.89 12.1 8.01 12.26C8.14 12.43 9.77 14.94 12.27 16.02C12.87 16.28 13.33 16.43 13.69 16.55C14.29 16.74 14.84 16.71 15.27 16.65C15.75 16.58 16.75 16.05 16.96 15.46C17.17 14.88 17.17 14.38 17.11 14.28C17.04 14.17 16.82 14.11 16.57 13.99Z" />
      </svg>
      <span>WhatsApp</span>
    </a>
  );
}
