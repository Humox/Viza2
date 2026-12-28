import { useCallback, useEffect, useState } from 'react';
import { Footer } from './components/Footer';
import { Header, type RouteView } from './components/Header';
import { WhatsAppButton } from './components/WhatsAppButton';
import { PROJECTS } from './data/vizaData';
import { AboutServicesPage } from './pages/AboutServicesPage';
import { ContactPage } from './pages/ContactPage';
import { HomePage } from './pages/HomePage';
import { ProjectDetailPage } from './pages/ProjectDetailPage';

interface RouteState {
  view: RouteView;
  slug?: string;
  section?: string;
}

function parseHashRoute(): RouteState {
  const raw = window.location.hash.replace(/^#/, '');
  if (!raw || raw === '/') {
    return { view: 'home' };
  }
  if (raw.startsWith('/nosotros')) {
    const section = raw.includes('servicios') ? 'servicios' : undefined;
    return { view: 'about', section };
  }
  if (raw.startsWith('/contacto')) {
    return { view: 'contact' };
  }
  if (raw.startsWith('/proyectos/')) {
    const slug = raw.replace('/proyectos/', '').trim();
    const exists = PROJECTS.some((p) => p.slug === slug);
    if (exists) {
      return { view: 'project', slug };
    }
  }
  if (
    raw === 'inicio' ||
    raw === 'nosotros' ||
    raw === 'servicios' ||
    raw === 'proyectos' ||
    raw === 'gestion' ||
    raw === 'contacto'
  ) {
    return { view: 'home', section: raw };
  }
  return { view: 'home' };
}

export default function App() {
  const [route, setRoute] = useState<RouteState>(() => parseHashRoute());
  const [preselectedService, setPreselectedService] = useState('');

  useEffect(() => {
    const onHashChange = () => {
      setRoute(parseHashRoute());
    };
    window.addEventListener('hashchange', onHashChange);
    return () => window.removeEventListener('hashchange', onHashChange);
  }, []);

  useEffect(() => {
    if (route.section) {
      const timer = window.setTimeout(() => {
        const el = document.getElementById(route.section!);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' });
        } else {
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      }, 40);
      return () => window.clearTimeout(timer);
    }
    window.scrollTo({ top: 0, behavior: 'instant' });
  }, [route.view, route.slug, route.section]);

  const navigate = useCallback(
    (
      view: RouteView,
      options?: { section?: string; slug?: string; service?: string }
    ) => {
      if (options?.service) {
        setPreselectedService(options.service);
      } else if (view === 'contact' && options?.service === '') {
        setPreselectedService('');
      }

      if (view === 'home') {
        window.location.hash = options?.section ? options.section : '/';
        setRoute({ view: 'home', section: options?.section });
      } else if (view === 'about') {
        window.location.hash =
          options?.section === 'servicios' ? '/nosotros#servicios' : '/nosotros';
        setRoute({ view: 'about', section: options?.section });
      } else if (view === 'contact') {
        window.location.hash = '/contacto';
        setRoute({ view: 'contact' });
      } else if (view === 'project' && options?.slug) {
        window.location.hash = `/proyectos/${options.slug}`;
        setRoute({ view: 'project', slug: options.slug });
      }
    },
    []
  );

  const handleSelectProject = useCallback(
    (slug: string) => {
      navigate('project', { slug });
    },
    [navigate]
  );

  const handleRequestQuote = useCallback(
    (serviceTitle?: string) => {
      navigate('contact', { service: serviceTitle ?? '' });
    },
    [navigate]
  );

  const activeProject =
    PROJECTS.find((p) => p.slug === route.slug) || PROJECTS[0];

  return (
    <div className="min-h-screen flex flex-col bg-light-surface text-light-on-surface">
      <Header currentView={route.view} onNavigate={navigate} />

      <main className="flex-1">
        {route.view === 'home' && (
          <HomePage
            onSelectProject={handleSelectProject}
            onRequestQuote={handleRequestQuote}
          />
        )}

        {route.view === 'about' && (
          <AboutServicesPage
            onRequestQuote={handleRequestQuote}
            onViewProjects={() => navigate('home', { section: 'proyectos' })}
          />
        )}

        {route.view === 'project' && (
          <ProjectDetailPage
            project={activeProject}
            onGoHome={() => navigate('home', { section: 'inicio' })}
            onGoProjects={() => navigate('home', { section: 'proyectos' })}
            onSelectProject={handleSelectProject}
            onRequestQuote={handleRequestQuote}
          />
        )}

        {route.view === 'contact' && (
          <ContactPage initialService={preselectedService} />
        )}
      </main>

      <Footer onNavigate={navigate} />
      <WhatsAppButton />
    </div>
  );
}
