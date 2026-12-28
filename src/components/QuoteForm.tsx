import { useEffect, useState, type FormEvent } from 'react';
import { CheckCircle2, Send } from 'lucide-react';
import { COMPANY, SERVICES } from '../data/vizaData';

interface QuoteFormProps {
  initialService?: string;
  rows?: number;
}

interface FormState {
  nombre: string;
  empresa: string;
  correo: string;
  telefono: string;
  servicio: string;
  mensaje: string;
}

const EMPTY_FORM: FormState = {
  nombre: '',
  empresa: '',
  correo: '',
  telefono: '',
  servicio: '',
  mensaje: '',
};

export function QuoteForm({ initialService = '', rows = 4 }: QuoteFormProps) {
  const [form, setForm] = useState<FormState>({
    ...EMPTY_FORM,
    servicio: initialService,
  });
  const [submitted, setSubmitted] = useState(false);
  const [lastSubmission, setLastSubmission] = useState<FormState | null>(null);
  const [errorMsg, setErrorMsg] = useState('');

  useEffect(() => {
    if (initialService) {
      setForm((prev) => ({ ...prev, servicio: initialService }));
    }
  }, [initialService]);

  const handleSubmit = (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    setErrorMsg('');

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!form.nombre.trim()) {
      setErrorMsg('Por favor ingrese su nombre completo.');
      return;
    }
    if (!emailRegex.test(form.correo.trim())) {
      setErrorMsg('Por favor ingrese un correo electrónico válido.');
      return;
    }
    if (form.telefono.replace(/\D/g, '').length < 8) {
      setErrorMsg('Por favor ingrese un número de teléfono válido.');
      return;
    }
    if (!form.servicio) {
      setErrorMsg('Por favor seleccione un servicio de interés.');
      return;
    }
    if (!form.mensaje.trim()) {
      setErrorMsg('Por favor describa brevemente su requerimiento.');
      return;
    }

    setLastSubmission({ ...form });
    setSubmitted(true);
    setForm(EMPTY_FORM);
  };

  const whatsappSummaryHref = lastSubmission
    ? `${COMPANY.whatsappHref}?text=${encodeURIComponent(
        `Hola VIZA Ingeniería, mi nombre es ${lastSubmission.nombre}${
          lastSubmission.empresa ? ` (${lastSubmission.empresa})` : ''
        }. Solicito cotización para: ${lastSubmission.servicio}. Tel: ${
          lastSubmission.telefono
        }. Detalle: ${lastSubmission.mensaje}`
      )}`
    : COMPANY.whatsappHref;

  const inputClasses =
    'w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus:ring-1 focus:ring-light-primary transition-colors';

  return (
    <form onSubmit={handleSubmit} noValidate className="flex flex-col gap-gutter-md">
      <div className="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label className="flex flex-col gap-gutter-xs">
          <span className="font-label text-label-md text-light-primary">
            Nombre
          </span>
          <input
            type="text"
            name="nombre"
            required
            value={form.nombre}
            onChange={(e) => setForm({ ...form, nombre: e.target.value })}
            placeholder="Su nombre completo"
            className={inputClasses}
          />
        </label>

        <label className="flex flex-col gap-gutter-xs">
          <span className="font-label text-label-md text-light-primary">
            Empresa
          </span>
          <input
            type="text"
            name="empresa"
            value={form.empresa}
            onChange={(e) => setForm({ ...form, empresa: e.target.value })}
            placeholder="Nombre de su empresa o faena"
            className={inputClasses}
          />
        </label>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label className="flex flex-col gap-gutter-xs">
          <span className="font-label text-label-md text-light-primary">
            Correo
          </span>
          <input
            type="email"
            name="correo"
            required
            inputMode="email"
            value={form.correo}
            onChange={(e) => setForm({ ...form, correo: e.target.value })}
            placeholder="nombre@empresa.cl"
            className={inputClasses}
          />
        </label>

        <label className="flex flex-col gap-gutter-xs">
          <span className="font-label text-label-md text-light-primary">
            Teléfono
          </span>
          <input
            type="tel"
            name="telefono"
            required
            inputMode="tel"
            value={form.telefono}
            onChange={(e) => setForm({ ...form, telefono: e.target.value })}
            placeholder="+56 9 XXXX XXXX"
            className={inputClasses}
          />
        </label>
      </div>

      <label className="flex flex-col gap-gutter-xs">
        <span className="font-label text-label-md text-light-primary">
          Servicio de interés
        </span>
        <select
          name="servicio"
          required
          value={form.servicio}
          onChange={(e) => setForm({ ...form, servicio: e.target.value })}
          className={inputClasses}
        >
          <option value="">Seleccione un servicio</option>
          {SERVICES.map((service) => (
            <option key={service.id} value={service.title}>
              {service.title}
            </option>
          ))}
        </select>
      </label>

      <label className="flex flex-col gap-gutter-xs">
        <span className="font-label text-label-md text-light-primary">
          Mensaje
        </span>
        <textarea
          name="mensaje"
          rows={rows}
          required
          value={form.mensaje}
          onChange={(e) => setForm({ ...form, mensaje: e.target.value })}
          placeholder="Describa brevemente el alcance del proyecto, ubicación o requerimiento en faena..."
          className={inputClasses}
        />
      </label>

      {errorMsg && (
        <p
          role="alert"
          className="font-body text-body-sm text-light-error bg-light-secondary-container/40 border border-light-error/30 rounded px-gutter-md py-gutter-sm"
        >
          {errorMsg}
        </p>
      )}

      <div className="pt-gutter-xs flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <button
          type="submit"
          className="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary transition-colors duration-150 ease-out whitespace-nowrap shrink-0 cursor-pointer"
        >
          <Send className="w-4 h-4" aria-hidden="true" />
          <span>Enviar consulta</span>
        </button>
      </div>

      {submitted && (
        <div
          role="status"
          className="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm"
        >
          <div className="flex items-start gap-gutter-sm">
            <CheckCircle2
              className="w-5 h-5 text-whatsapp-green shrink-0 mt-0.5"
              aria-hidden="true"
            />
            <p className="font-body text-body-sm text-light-primary">
              Consulta registrada. Nuestro equipo responderá a la brevedad.
            </p>
          </div>
          {lastSubmission && (
            <div className="pl-7 flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
              <span>
                Servicio: <strong className="text-light-primary">{lastSubmission.servicio}</strong>
              </span>
              <a
                href={whatsappSummaryHref}
                target="_blank"
                rel="noopener noreferrer"
                className="font-label text-label-sm text-whatsapp-green underline hover:text-light-primary"
              >
                Enviar también por WhatsApp
              </a>
            </div>
          )}
        </div>
      )}
    </form>
  );
}
