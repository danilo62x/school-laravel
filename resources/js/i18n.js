// ─── i18n — mirrors school/react src/i18n + lib/format ──────────────────────
// Same pt-BR/en/es bundles, i18next-style {{x}} interpolation, exposed as a
// vanilla helper (data-i18n attrs) and as Alpine magics ($t/$tArray + the
// number/date/currency formatters) so Blade templates localize reactively.
import ptBR from './locales/pt-BR.json';
import en from './locales/en.json';
import es from './locales/es.json';

export const LANGUAGES = [
  { code: 'pt-BR', label: 'Português', flag: '🇧🇷' },
  { code: 'en', label: 'English', flag: '🇺🇸' },
  { code: 'es', label: 'Español', flag: '🇪🇸' },
];

const RESOURCES = { 'pt-BR': ptBR, en, es };
const FALLBACK = 'pt-BR';

function detect() {
  try {
    const stored = localStorage.getItem('lang');
    if (stored && RESOURCES[stored]) return stored;
    const nav = (navigator.language || '').toLowerCase();
    if (nav.startsWith('pt')) return 'pt-BR';
    if (nav.startsWith('es')) return 'es';
    if (nav.startsWith('en')) return 'en';
  } catch (_) {}
  return FALLBACK;
}

function lookup(dict, key) {
  return key.split('.').reduce((o, k) => (o && o[k] != null ? o[k] : undefined), dict);
}

function interpolate(str, params) {
  return str.replace(/\{\{\s*(\w+)\s*\}\}/g, (_, name) =>
    params[name] != null ? String(params[name]) : ''
  );
}

const LOCALE_MAP = {
  'pt-BR': { locale: 'pt-BR', currency: 'BRL' },
  en: { locale: 'en-US', currency: 'USD' },
  es: { locale: 'es-ES', currency: 'EUR' },
};

function cfg(lang) {
  return LOCALE_MAP[lang] || LOCALE_MAP[FALLBACK];
}

// ─── format helpers — mirror school/react src/lib/format.ts ─────────────────
export function formatCurrency(value, lang) {
  return new Intl.NumberFormat(cfg(lang).locale, {
    style: 'currency',
    currency: cfg(lang).currency,
    maximumFractionDigits: value % 1 === 0 ? 0 : 2,
  }).format(value);
}

export function formatCompact(value, lang) {
  return new Intl.NumberFormat(cfg(lang).locale, { notation: 'compact', maximumFractionDigits: 1 }).format(value);
}

export function formatNumber(value, lang) {
  return new Intl.NumberFormat(cfg(lang).locale).format(value);
}

export function formatDate(iso, lang) {
  return new Intl.DateTimeFormat(cfg(lang).locale, { dateStyle: 'medium' }).format(new Date(iso));
}

/** "YYYY-MM" competence string -> localized "month year" (e.g. "mai. 2026"). */
export function formatCompetence(competence, lang) {
  const [y, m] = competence.split('-').map(Number);
  return new Intl.DateTimeFormat(cfg(lang).locale, { month: 'short', year: 'numeric' }).format(new Date(y, m - 1, 1));
}

/** Average of a numeric list, rounded to one decimal. Empty -> 0. */
export function average(values) {
  if (values.length === 0) return 0;
  return Math.round((values.reduce((s, v) => s + v, 0) / values.length) * 10) / 10;
}

/** Format a grade score (0–10) with one decimal, or an em dash when null. */
export function formatScore(score) {
  if (score == null) return '—';
  return Number(score).toFixed(1);
}

/** Person age in whole years from an ISO birth date. */
export function ageFrom(iso) {
  const birth = new Date(iso);
  const now = new Date();
  let age = now.getFullYear() - birth.getFullYear();
  const m = now.getMonth() - birth.getMonth();
  if (m < 0 || (m === 0 && now.getDate() < birth.getDate())) age--;
  return age;
}

class I18n {
  constructor() {
    this.lang = detect();
    this.dict = RESOURCES[this.lang] || RESOURCES[FALLBACK];
    this.fallbackDict = RESOURCES[FALLBACK];
  }

  t(key, params = {}) {
    let realKey = key;
    if (params && typeof params.count === 'number' && params.count !== 1) {
      if (lookup(this.dict, `${key}_other`) != null) realKey = `${key}_other`;
    }
    let val = lookup(this.dict, realKey);
    if (val == null) val = lookup(this.fallbackDict, realKey);
    if (typeof val !== 'string') return key;
    return interpolate(val, params);
  }

  tArray(key) {
    let val = lookup(this.dict, key);
    if (val == null) val = lookup(this.fallbackDict, key);
    return Array.isArray(val) ? val : [];
  }

  setLang(lang) {
    if (!RESOURCES[lang]) return;
    this.lang = lang;
    this.dict = RESOURCES[lang];
    try {
      localStorage.setItem('lang', lang);
    } catch (_) {}
    document.documentElement.lang = lang;
    this.applyDom(document);
    document.dispatchEvent(new CustomEvent('i18n:changed', { detail: { lang } }));
  }

  applyDom(root) {
    (root || document).querySelectorAll('[data-i18n]').forEach((el) => {
      const v = this.t(el.getAttribute('data-i18n'));
      if (typeof v === 'string') el.textContent = v;
    });
    (root || document).querySelectorAll('[data-i18n-ph]').forEach((el) => {
      const v = this.t(el.getAttribute('data-i18n-ph'));
      if (typeof v === 'string') el.setAttribute('placeholder', v);
    });
  }
}

const i18n = new I18n();
window.I18n = i18n;
document.documentElement.lang = i18n.lang;

export default i18n;
