export type ServiceId =
  | 'obras-civiles'
  | 'ingenieria-detalle'
  | 'soldadura-hdpe'
  | 'fibra-frp'
  | 'mantenimiento-minero';

export type ProjectCategory =
  | 'all'
  | 'mineria'
  | 'obras-civiles'
  | 'educacional-municipal';

export interface ServiceItem {
  id: ServiceId;
  title: string;
  description: string;
  shortNote?: string;
  icon: 'foundation' | 'architecture' | 'plumbing' | 'layers' | 'manufacturing';
  wide?: boolean;
}

export interface GallerySlide {
  src: string;
  alt: string;
  caption: string;
  label: string;
}

export interface ProjectItem {
  slug: string;
  title: string;
  subtitle: string;
  client: string;
  category: Exclude<ProjectCategory, 'all'>;
  categoryLabel: string;
  specialty: string;
  summary: string;
  scope: string;
  image: string;
  imageAlt: string;
  gallery: GallerySlide[];
  featuredDetail?: boolean;
}

export interface PolicyCardItem {
  code: string;
  title: string;
  subtitle: string;
  icon: 'policy' | 'safety' | 'energy';
  footerLabel: string;
  highlight?: boolean;
  bullets: Array<{
    icon: string;
    text: string;
  }>;
}

export const COMPANY = {
  brandTop: 'VIZA',
  brandBottom: 'Ingeniería SPA',
  fullName: 'VIZA INGENIERÍA SPA',
  rut: '76.391.673-1',
  contactPerson: 'Emilio Pasten Viza',
  phoneDisplay: '+56 9 9790 5211',
  phoneHref: 'tel:+56997905211',
  whatsappHref: 'https://wa.me/56997905211',
  email: 'viza.constructora@gmail.com',
  address: 'Tomás Bonilla 2196',
  hours: '24 horas',
  hoursBadge: 'Atención 24 horas',
  heroImage:
    'https://lh3.googleusercontent.com/aida/ALJJyrDktxGyd75K8qhv5aVuCzAUgCukHHKJX8PiVdL2_JYrCr97euJCfadQO1BK446xYP7icCrTmOUTFG0HlPWgQkfXY5qYw11t_l627YCa7sYw8AsXCwJuD2njnQvlGWMHLj8tZxMjFZZBCGdNPc8AJuNaeRASmILlU9uLaONYAHpY43e0bAyE6rOBzP8r_ykJ527A7hsMwtvRh5XzU7tdZAiJ4gUJmbQQMEHN4OyqvuTRA4gfh2g',
  heroImageAlt:
    'Faena de construcción industrial y minera en el norte de Chile',
  aboutImage:
    'https://lh3.googleusercontent.com/aida/ALJJyrAOSYfqGxwpjRD4pzxuKNJ0o2m-ZMoPdNIqRX1ynebPJ8y4vXKwjgS0Se6voDyTMEvHtxGkNGYoOs7oFGT4DDitibMJs8uW1Hc1BZ5kxkRdejluIOsKkh80m0ZHmh3fUevW2qGtLvYBP3SuZQhzHyFEw3obOI31DihkUP5sw_P1mgJzcP7b4JkkpSvCyd_ptV9mtFCU6ke8_cKNAXTc9HbJNQ7J21jTczJAi02Jh0siM_nsOykiyTbY0A',
  aboutImageAlt:
    'Ingenieros y supervisores industriales de VIZA Ingeniería revisando planos en obra',
};

export const SERVICES: ServiceItem[] = [
  {
    id: 'obras-civiles',
    title: 'Obras civiles',
    description:
      'Radieres, fundaciones, losas, muros, carpintería y terminaciones.',
    icon: 'foundation',
  },
  {
    id: 'ingenieria-detalle',
    title: 'Ingeniería de detalle',
    description:
      'Desarrollo técnico y planos para la ejecución de proyectos.',
    icon: 'architecture',
  },
  {
    id: 'soldadura-hdpe',
    title: 'Soldadura de HDPE',
    description:
      'Termofusión y electrofusión de tuberías hasta 630 mm y soldadura de láminas.',
    shortNote: 'Soldadura de HDPE (hasta 630 mm y láminas)',
    icon: 'plumbing',
  },
  {
    id: 'fibra-frp',
    title: 'Fibra de vidrio FRP',
    description:
      'Soluciones en FRP para ambientes industriales exigentes.',
    icon: 'layers',
    wide: true,
  },
  {
    id: 'mantenimiento-minero',
    title: 'Mantenimiento minero',
    description:
      'Reparación y mantención de piezas, estanques, piping y líneas en faena.',
    icon: 'manufacturing',
    wide: true,
  },
];

export const STRATEGIC_OBJECTIVES = {
  code: 'R-SDG-VIZA-23',
  title: 'Objetivos estratégicos',
  items: [
    'Ser un referente confiable y comprometido con el desarrollo productivo regional y en todo Chile.',
    'Administrar nuestros recursos para un desarrollo económico y financiero sustentable, perfeccionando los estándares del rubro.',
    'Fomentar un clima laboral de respeto, confianza, trabajo en equipo, autocuidado, capacitación y competencia profesional.',
    'Cumplir con una organización orientada al cliente mediante la mejora continua de procesos bajo normas internacionales.',
  ],
};

export const CORPORATE_COMMITMENT = {
  code: 'R-SDG-VIZA-24',
  title: 'Compromiso corporativo',
  items: [
    'Promover un ambiente de trabajo seguro y saludable, reconociendo el valor y desarrollo personal de cada trabajador.',
    'Practicar el mejoramiento continuo asegurando un desempeño de alto nivel mediante capacitaciones permanentes.',
    'Proveer servicios confiables y de calidad durante construcción, puesta en marcha y operación.',
    'Minimizar el impacto ambiental y comunitario siguiendo estándares ambientales, reglamento de higiene y seguridad y controles preventivos.',
  ],
};

export const MANAGEMENT_POLICIES: PolicyCardItem[] = [
  {
    code: 'R-SDG-VIZA-21',
    title: 'Políticas corporativas',
    subtitle: 'Gestión de calidad, entorno y mejora continua.',
    icon: 'policy',
    footerLabel: 'Difusión interna y externa permanente',
    bullets: [
      {
        icon: 'gavel',
        text: 'Cumplimiento estricto de la legislación y reglamentación vigente aplicable a nuestros servicios.',
      },
      {
        icon: 'bolt',
        text: 'Respuesta ágil y conforme a especificaciones técnicas para satisfacer a cada cliente.',
      },
      {
        icon: 'groups',
        text: 'Respeto mutuo, confianza, capacitación continua y retroalimentación con nuestro equipo.',
      },
      {
        icon: 'eco',
        text: 'Evaluación periódica de procesos, preservación ambiental y seguridad comunitaria.',
      },
    ],
  },
  {
    code: 'R-SDG-VIZA-25',
    title: 'Prevención de riesgos',
    subtitle: 'Seguridad e higiene ocupacional en terreno.',
    icon: 'safety',
    footerLabel: 'Estándar legal de salud y seguridad',
    highlight: true,
    bullets: [
      {
        icon: 'engineering',
        text: 'Capacitación programada y gestión directa de experto en prevención de riesgos.',
      },
      {
        icon: 'workspace_premium',
        text: 'Reconocimiento mensual a trabajadores por cumplimiento de normas de seguridad e higiene.',
      },
      {
        icon: 'shield',
        text: 'Ítem presupuestario dedicado a integridad física, salud e implementos de seguridad.',
      },
      {
        icon: 'assignment_turned_in',
        text: 'Reuniones de procedimientos operacionales, charlas de seguridad y control de riesgos.',
      },
    ],
  },
  {
    code: 'R-SDG-VIZA-22',
    title: 'Eficiencia energética',
    subtitle: 'Uso responsable de energía sin afectar calidad.',
    icon: 'energy',
    footerLabel: 'Desarrollo sostenible en operación',
    bullets: [
      {
        icon: 'settings_suggest',
        text: 'Integración de la eficiencia energética en la estrategia corporativa y planificación.',
      },
      {
        icon: 'precision_manufacturing',
        text: 'Incorporación de tecnología para lograr procesos más limpios, eficientes y competitivos.',
      },
      {
        icon: 'lightbulb',
        text: 'Uso consciente de la energía, optimización de actividades e insumos entre trabajadores.',
      },
      {
        icon: 'monitoring',
        text: 'Sistemas de gestión y control con indicadores de eficiencia energética y monitoreo continuo.',
      },
    ],
  },
];

const HDPE_MAIN =
  'https://lh3.googleusercontent.com/aida/ALJJyrDny-BqAxqUuWDgPiZd4o-Lg_53NDFgz9DkrWcpVGxrpSQMrFueaTcmlB1Ixgop11-per8Xn7Cbp2mNeT8HcOC6xYDyqYydx8giGx_rREhH5CYY4oDQkRUtC405_lwjhYlwzykA50cypHROVzEmHWMetAXz4YWpkCJVPf9TJCXoRwm4ygw96GLm6Q2tikZtQcvmfTUdri44mgAY5VodnFarGmUhjSGHnAp3AVXtTtMeIBEu_Ape2FE';
const HDPE_TERMOFUSION =
  'https://lh3.googleusercontent.com/aida/ALJJyrDYV9v5vOcoEfKO5JfzygvHDW94F7wOEsr747ppr6YSw3au3Z8AFNgahpv9EuSjl_kKCRJqeOGTAtqwyuarrMjihhIuoEWKd-E9KgK2V4ZT1R2pBuVfuQsA3yruhuIP5QcODDxxTN7V6cidyJwuRd8cARdJTNS7HeKY9uGfDq8WB7OPfyth7ohQCvKjfubQjuw09YcjwzizhTKpzWWXQ5TojXHRxPROZgTxDUnJKZiqksn3kwrz-LnlIV_wIMg6Qr9paGQ';
const HDPE_LAMINA =
  'https://lh3.googleusercontent.com/aida/ALJJyrBWyEEjpkjf0ibhB-IE36s5DzDnAiUaY-n8foF9OZQWUK4Q3KNwefM3XK0BWURd6wLeWcJndcjp6p9BmvDYgfcpeC4-cUyntkxfCc9toqCjGk16k3urkAM3-tFP8f3MBUFgJreTn80mkFr0-48j4XaZTDQ2tWFZIksI6C1VleEF0NmvBElnC65Fd-Ieoo2lfD1_0LGgV-XTN6zvwXqVZZsuicJXdiP0lGmLDN7SstH1er-Rj6nEa0QyGVojlKYk';
const HDPE_INSPECCION =
  'https://lh3.googleusercontent.com/aida/ALJJyrCGSwM2gS5d7uVu7S8olWq0HiFLbC5iiiaTT5Q-VS7oGD5FEgRET-Jl4HZPf-hSnj4g_b2M-7aLCVqIFkGnGKmYJrv_HsFftUjXgX3H90BIz4Z0PYuSAqVNlvwoVM7j0hRbqpAvUsxWkH09pL6k4yzMbt2jiZqaXnTLhuGBy-b_tSs2preYC1Vty7_qDyWzvEC2LE-tN-zL2MJ6sg7LeyJYvXJI1MJnOiat7NlVLMyiC2LaXjqC7TIl5r1j2OnIM6sThg';

const BARANDA_IMG =
  'https://lh3.googleusercontent.com/aida/ALJJyrC75UWy5keDv08MBo6JWPbBmEp5Qdk2_2ReR8w-wKG5a4bHaRD7EAOSEsYCr1lTKUZABqWiAvGch1r6WJqRPRsoINflOVFVv4VUzuMk6VzDCKgcEl-eHgLr9lxOLCSObMpMYxLpoUEXptnzbwAH_NklnviX7sfEeff4Wc5mOvJXdpzy2L5v_iFttgjfDfUAkZXFb6-d-_sIY9nOvMhdfpV8UObfNTECmTqnL5KaLGzmGXQlj4uy1FGRmdtm';
const GALPON_IMG =
  'https://lh3.googleusercontent.com/aida/ALJJyrC252CZu11--rffaf3S2_gQ1UX0bCNjWwxUtVeaubbriBNzRRch-jJ5hTYDLsk3IQsGzg2yP6i7nBIY8grzFqwg3BV_zEWoiALiQ7SysRire4E0wddKWces1wyq3YH4w2-jgSgVc1ilFNgU_LP4ceB4i1Gjxl-TxI8cRPqgVyML122FcIA1dzC1QnltqyejDI3cB4eDNC4gLfUOHVcxMf4F9uVvIbxCwNgkL63Pk_6x64_Rsl1upRcDNXM';
const MURO_IMG =
  'https://lh3.googleusercontent.com/aida/ALJJyrDKCi5_Y8PklTrvRzg05TgqoXLzHD4456-qiuP-eGXzECxEqHFNQgtwQW19-0dTYJQcm22VjIlwf7bSL9KIHyVELwAdXptUzDoFKCANFIOxkSny3g6HcfCQ-v2p7MJFEobl6YgWoFw2ZJuXJCJHUVzm87zOWOC6XoQWZb3fU3678OWthSKfhxX2WZKzoi8VXjY27ho1LZElU3zFK7dy1B41XwwVBS_UtloiElk2ickf2fPbjL9SgdH7';
const COLEGIO_IMG =
  'https://lh3.googleusercontent.com/aida/ALJJyrAy5rFArReAdeWk16hxQOZxj363RFs4IQTv2Jm4PtpV9TitYziO9d0DZhAkKdx5DWvSJXPMmIE07MyAoc47WVHIvRfOrQp1xz3ek3K27RAcnrkxB3jrZY1xK2bDXRLgNk9FXwpov7gdCq-nbZdFsy6gH9VqHqF7eB7kmInYKIB4bueK-9QU2WJapLYJAYXq96S51I4wuAphwigouHlNpsGPy7XRrr9ldtVP0ENeUwob8wAto92xCvW8tB9e';
const MULTICANCHA_IMG =
  'https://lh3.googleusercontent.com/aida/ALJJyrCMyTU2zQz4TfYmZYN3eZMrqW95rvC7jBaCRFAcbTpo2TxXd519MAhKqVXbdBRZQaO36oK0j2izutSuGMafyc-8bX5HulYny_3GRGDWpXy7hqYGHiUnBNJIgaTIXK1_mBjdINqKj005dsiXWb9VyGa_rc_QSet9TSgNJy8rrYyCv0QqhPYxailRaZXvJwNJv23jVwQNa8ViU2-QGe_uxQIL9RqZW0DNPfahBQjojifK2f5X3erGkf73AKCWt5bo3w';

export const PROJECT_FILTERS: Array<{ id: ProjectCategory; label: string }> = [
  { id: 'all', label: 'Todos' },
  { id: 'mineria', label: 'Minería' },
  { id: 'obras-civiles', label: 'Obras civiles' },
  { id: 'educacional-municipal', label: 'Educacional y municipal' },
];

export const PROJECTS: ProjectItem[] = [
  {
    slug: 'soldadura-tuberia-hdpe',
    title: 'Soldadura de tubería y lámina HDPE',
    subtitle: 'Minera Lomas Bayas',
    client: 'Minera Lomas Bayas',
    category: 'mineria',
    categoryLabel: 'Minería',
    specialty: 'Soldadura de HDPE',
    summary:
      'Ejecución de trabajos en terreno para termofusión y electrofusión de tuberías HDPE de hasta 630 mm, junto con soldadura de láminas de revestimiento en faena minera, priorizando la durabilidad, seguridad y continuidad operativa.',
    scope:
      'Termofusión y electrofusión de tuberías hasta 630 mm y soldadura de láminas.',
    image: HDPE_MAIN,
    imageAlt: 'Soldadura de tubería y lámina HDPE en Minera Lomas Bayas',
    featuredDetail: true,
    gallery: [
      {
        src: HDPE_MAIN,
        alt: 'Soldadura de tubería y lámina HDPE en Minera Lomas Bayas',
        caption:
          'Unión de tubería HDPE de gran diámetro mediante equipo de termofusión en faena.',
        label: 'Línea principal HDPE',
      },
      {
        src: HDPE_TERMOFUSION,
        alt: 'Equipo de termofusión uniendo tuberías HDPE en faena minera',
        caption:
          'Proceso de termofusión controlada para tuberías HDPE hasta 630 mm.',
        label: 'Termofusión en faena',
      },
      {
        src: HDPE_LAMINA,
        alt: 'Instalación y soldadura de lámina HDPE en piscina de contención',
        caption:
          'Instalación y soldadura de láminas HDPE para revestimiento industrial.',
        label: 'Soldadura de láminas',
      },
      {
        src: HDPE_INSPECCION,
        alt: 'Tendido de tubería HDPE con uniones por electrofusión en zanja minera',
        caption:
          'Tendido de líneas de piping y uniones por electrofusión en terreno.',
        label: 'Línea y electrofusión',
      },
    ],
  },
  {
    slug: 'baranda-de-balsa',
    title: 'Baranda de balsa',
    subtitle: 'Lomas Bayas',
    client: 'Minera Lomas Bayas',
    category: 'mineria',
    categoryLabel: 'Minería',
    specialty: 'Mantenimiento minero',
    summary:
      'Fabricación e instalación de barandas de seguridad perimetral en balsa de operación minera, cumpliendo estándares de seguridad industrial y resistencia a ambientes exigentes en faena.',
    scope:
      'Montaje estructural de baranda de protección, anclajes en plataforma y verificación de seguridad en faena.',
    image: BARANDA_IMG,
    imageAlt: 'Instalación de baranda de balsa en Lomas Bayas',
    gallery: [
      {
        src: BARANDA_IMG,
        alt: 'Instalación de baranda de balsa en Lomas Bayas',
        caption: 'Baranda perimetral instalada sobre balsa de operación minera en Lomas Bayas.',
        label: 'Baranda de balsa',
      },
    ],
  },
  {
    slug: 'galpon-metalico',
    title: 'Galpón metálico',
    subtitle: 'Alto Hospicio',
    client: 'Alto Hospicio',
    category: 'obras-civiles',
    categoryLabel: 'Obras civiles',
    specialty: 'Obras civiles',
    summary:
      'Construcción integral de galpón metálico industrial en Alto Hospicio, abarcando fundaciones, radieres, montaje de estructura principal, cubierta y cerramientos perimetrales.',
    scope:
      'Fundaciones de hormigón, montaje de estructura metálica, revestimiento y terminaciones industriales.',
    image: GALPON_IMG,
    imageAlt: 'Construcción de galpón metálico en Alto Hospicio',
    gallery: [
      {
        src: GALPON_IMG,
        alt: 'Construcción de galpón metálico en Alto Hospicio',
        caption: 'Estructura metálica y obra civil ejecutada en Alto Hospicio.',
        label: 'Galpón metálico',
      },
    ],
  },
  {
    slug: 'muro-de-contencion',
    title: 'Muro de contención de hormigón armado',
    subtitle: 'Obra civil estructural',
    client: 'Obra civil estructural',
    category: 'obras-civiles',
    categoryLabel: 'Obras civiles',
    specialty: 'Obras civiles',
    summary:
      'Ejecución de muro de contención en hormigón armado diseñado para estabilización de taludes y soporte estructural de plataformas industriales.',
    scope:
      'Excavación, moldajes, enfierradura estructural, hormigonado vibrado y curado controlado.',
    image: MURO_IMG,
    imageAlt: 'Muro de contención de hormigón armado',
    gallery: [
      {
        src: MURO_IMG,
        alt: 'Muro de contención de hormigón armado',
        caption: 'Ejecución estructural de muro de contención en hormigón armado.',
        label: 'Hormigón armado',
      },
    ],
  },
  {
    slug: 'remodelacion-colegio-mamina',
    title: 'Remodelación Colegio Mamiña',
    subtitle: 'Infraestructura educacional',
    client: 'Colegio Mamiña',
    category: 'educacional-municipal',
    categoryLabel: 'Educacional y municipal',
    specialty: 'Obras civiles',
    summary:
      'Obras de remodelación, rehabilitación de espacios y terminaciones en infraestructura educacional, asegurando durabilidad, confort y seguridad para la comunidad escolar.',
    scope:
      'Obras civiles interiores y exteriores, carpintería, revestimientos y terminaciones generales.',
    image: COLEGIO_IMG,
    imageAlt: 'Remodelación de infraestructura en Colegio Mamiña',
    gallery: [
      {
        src: COLEGIO_IMG,
        alt: 'Remodelación de infraestructura en Colegio Mamiña',
        caption: 'Intervención integral y terminaciones en Colegio Mamiña.',
        label: 'Colegio Mamiña',
      },
    ],
  },
  {
    slug: 'pintura-epoxica-multicancha',
    title: 'Pintura epóxica de multicancha',
    subtitle: 'Municipalidad de Arica',
    client: 'Municipalidad de Arica',
    category: 'educacional-municipal',
    categoryLabel: 'Educacional y municipal',
    specialty: 'Obras civiles',
    summary:
      'Preparación de superficie, sellado y aplicación de pintura epóxica de alto tráfico y demarcación reglamentaria para multicancha municipal en Arica.',
    scope:
      'Limpieza y preparación de losa, sistema de recubrimiento epóxico y demarcación deportiva.',
    image: MULTICANCHA_IMG,
    imageAlt: 'Pintura epóxica de multicancha para la Municipalidad de Arica',
    gallery: [
      {
        src: MULTICANCHA_IMG,
        alt: 'Pintura epóxica de multicancha para la Municipalidad de Arica',
        caption: 'Recubrimiento epóxico y demarcación de multicancha en Arica.',
        label: 'Multicancha Arica',
      },
    ],
  },
];
