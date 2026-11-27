import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatNumber,
  formatDate,
  formatCompetence,
  formatScore,
  average,
  ageFrom,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const SC = () => window.SC || {};
const _SC_PEOPLE = ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'];
function _scHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
const photo = (seed) => `https://images.unsplash.com/photo-${_SC_PEOPLE[_scHash('sc-' + seed) % _SC_PEOPLE.length]}?w=160&h=160&fit=crop&q=70&auto=format`;

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch reactive `ui.lang` inside each magic so x-text/x-bind re-run on language change.
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('competence', () => (c) => {
  touchLang();
  return formatCompetence(c, i18n.lang);
});
Alpine.magic('score', () => (s) => formatScore(s));
Alpine.magic('age', () => (iso) => ageFrom(iso));
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});

// ─── UI store — key: sc-ui (theme, sidebar, toasts, cookies, lang) ───────────
let toastId = 0;
const savedUi = load('sc-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('sc-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: sc-auth ───────────────────────────────────────────────
Alpine.store('auth', {
  user: load('sc-auth', { user: null }).user ?? null,

  init() {
    if (SC().user && !this.user) this.user = SC().user;
    Alpine.effect(() => {
      this.user;
      save('sc-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── School store — key: sc-school ───────────────────────────────────────────
// Mirrors school/react stores/school.ts: domain data + filters, with the same
// add/set/register mutations. Seeds from window.SC (the PHP ScData class) the
// way the zustand store seeds from data/mock.ts; persists the mutable slices.
let seq = 1000;
const nextId = () => ++seq;
const DEFAULT_FILTERS = { query: '', classId: '', status: '' };
const savedSchool = load('sc-school', {});

Alpine.store('school', {
  students: savedSchool.students ?? SC().students ?? [],
  classes: savedSchool.classes ?? SC().classes ?? [],
  teachers: savedSchool.teachers ?? SC().teachers ?? [],
  subjects: SC().subjects ?? [],
  grades: savedSchool.grades ?? SC().grades ?? [],
  attendance: savedSchool.attendance ?? SC().attendance ?? [],
  tuition: savedSchool.tuition ?? SC().tuition ?? [],
  announcements: SC().announcements ?? [],
  filters: savedSchool.filters ?? { ...DEFAULT_FILTERS },

  init() {
    Alpine.effect(() => {
      // touch the persisted slices so any mutation triggers a save
      this.students.length;
      this.classes.length;
      this.teachers.length;
      this.grades.length;
      this.attendance.length;
      this.tuition.length;
      this.filters.query;
      this.filters.classId;
      this.filters.status;
      save('sc-school', {
        students: this.students,
        classes: this.classes,
        teachers: this.teachers,
        grades: this.grades,
        attendance: this.attendance,
        tuition: this.tuition,
        filters: this.filters,
      });
    });
  },

  // Students
  addStudent(s) {
    const id = nextId();
    const student = { ...s, id, photo: photo(`s${id}`) };
    this.students = [student, ...this.students];
    return student;
  },
  updateStudent(id, patch) {
    this.students = this.students.map((s) => (s.id === id ? { ...s, ...patch } : s));
  },
  removeStudent(id) {
    this.students = this.students.filter((s) => s.id !== id);
  },

  // Classes
  addClass(c) {
    const id = nextId();
    const cls = { ...c, id };
    this.classes = [...this.classes, cls];
    return cls;
  },
  updateClass(id, patch) {
    this.classes = this.classes.map((c) => (c.id === id ? { ...c, ...patch } : c));
  },

  // Teachers
  addTeacher(t) {
    const id = nextId();
    const teacher = { ...t, id, photo: photo(`t${id}`) };
    this.teachers = [teacher, ...this.teachers];
    return teacher;
  },
  updateTeacher(id, patch) {
    this.teachers = this.teachers.map((t) => (t.id === id ? { ...t, ...patch } : t));
  },
  removeTeacher(id) {
    this.teachers = this.teachers.filter((t) => t.id !== id);
  },

  // Grades
  setGrade(studentId, subjectId, bimester, score) {
    const exists = this.grades.some(
      (g) => g.studentId === studentId && g.subjectId === subjectId && g.bimester === bimester
    );
    if (exists) {
      this.grades = this.grades.map((g) =>
        g.studentId === studentId && g.subjectId === subjectId && g.bimester === bimester
          ? { ...g, score }
          : g
      );
    } else {
      this.grades = [...this.grades, { studentId, subjectId, bimester, score }];
    }
  },

  // Attendance
  setAttendance(studentId, date, status) {
    const exists = this.attendance.some((a) => a.studentId === studentId && a.date === date);
    if (exists) {
      this.attendance = this.attendance.map((a) =>
        a.studentId === studentId && a.date === date ? { ...a, status } : a
      );
    } else {
      this.attendance = [...this.attendance, { studentId, date, status }];
    }
  },

  // Tuition
  registerPayment(tuitionId) {
    const today = new Date().toISOString().slice(0, 10);
    this.tuition = this.tuition.map((tt) =>
      tt.id === tuitionId ? { ...tt, status: 'paid', paidAt: today } : tt
    );
  },

  // Filters
  setFilters(patch) {
    this.filters = { ...this.filters, ...patch };
  },
  resetFilters() {
    this.filters = { ...DEFAULT_FILTERS };
  },
});

// ─── Shared helpers (port of data/query.ts) — window.scHelpers ───────────────
const PASSING_AVERAGE = 6;

function studentsInClass(students, classId) {
  return students.filter((s) => s.classId === classId);
}
function findGrade(grades, studentId, subjectId, bimester) {
  return grades.find((g) => g.studentId === studentId && g.subjectId === subjectId && g.bimester === bimester);
}
function subjectAverage(grades, studentId, subjectId) {
  const scores = grades
    .filter((g) => g.studentId === studentId && g.subjectId === subjectId && g.score != null)
    .map((g) => g.score);
  return average(scores);
}
function studentOverall(grades, studentId) {
  const scores = grades.filter((g) => g.studentId === studentId && g.score != null).map((g) => g.score);
  return average(scores);
}
function attendanceRate(attendance, studentId) {
  const list = studentId != null ? attendance.filter((a) => a.studentId === studentId) : attendance;
  if (list.length === 0) return 0;
  const present = list.filter((a) => a.status === 'present').length;
  return Math.round((present / list.length) * 100);
}
function defaultRate(tuition, students) {
  if (students.length === 0) return 0;
  const inDebt = new Set(tuition.filter((tt) => tt.status === 'overdue').map((tt) => tt.studentId));
  return Math.round((inDebt.size / students.length) * 100);
}

window.scHelpers = {
  PASSING_AVERAGE,
  className: (classes, id) => classes.find((c) => c.id === id)?.name ?? '—',
  teacherName: (teachers, id) => teachers.find((t) => t.id === id)?.name ?? '—',
  subjectName: (subjects, id) => subjects.find((s) => s.id === id)?.name ?? '—',
  studentName: (students, id) => students.find((s) => s.id === id)?.name ?? '—',
  studentsInClass,

  filterStudents(list, f) {
    let out = list;
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (s) =>
          s.name.toLowerCase().includes(q) ||
          s.registration.toLowerCase().includes(q) ||
          s.guardian.name.toLowerCase().includes(q)
      );
    }
    if (f.classId !== undefined && f.classId !== '') {
      const cid = Number(f.classId);
      out = out.filter((s) => s.classId === cid);
    }
    if (f.status) out = out.filter((s) => s.status === f.status);
    return out;
  },

  paginate: (list, page, pageSize) => list.slice((page - 1) * pageSize, (page - 1) * pageSize + pageSize),

  classGrades(grades, students, classId, subjectId, bimester) {
    return studentsInClass(students, classId).map((student) => ({
      student,
      grade: findGrade(grades, student.id, subjectId, bimester),
    }));
  },
  subjectAverage,
  studentOverall,

  reportCard(grades, student, cls, subjects) {
    return cls.subjectIds.map((subjectId) => {
      const subject = subjects.find((s) => s.id === subjectId);
      const byBimester = {};
      [1, 2, 3, 4].forEach((b) => {
        byBimester[b] = findGrade(grades, student.id, subjectId, b)?.score ?? null;
      });
      const avg = subjectAverage(grades, student.id, subjectId);
      return { subject, byBimester, average: avg, passing: avg >= PASSING_AVERAGE };
    });
  },

  subjectAverageSeries(grades, subjects) {
    return subjects.map((subject) => {
      const scores = grades.filter((g) => g.subjectId === subject.id && g.score != null).map((g) => g.score);
      return { subject: subject.name, average: average(scores) };
    });
  },

  attendanceByClass(attendance, students, classId, date) {
    return studentsInClass(students, classId).map((student) => ({
      student,
      record: attendance.find((a) => a.studentId === student.id && a.date === date),
    }));
  },
  attendanceForStudent: (attendance, studentId) =>
    attendance.filter((a) => a.studentId === studentId).sort((a, b) => (a.date < b.date ? 1 : -1)),
  attendanceRate,

  tuitionForStudent: (tuition, studentId) =>
    tuition.filter((tt) => tt.studentId === studentId).sort((a, b) => (a.competence < b.competence ? 1 : -1)),
  overdueTuition: (tuition) => tuition.filter((tt) => tt.status === 'overdue'),
  defaultRate,
  revenue: (tuition, status) =>
    tuition.filter((tt) => (status ? tt.status === status : true)).reduce((s, tt) => s + tt.amount, 0),

  computeMetrics(students, classes, attendance, grades, tuition) {
    const overallScores = grades.filter((g) => g.score != null).map((g) => g.score);
    return {
      activeStudents: students.filter((s) => s.status === 'active' || s.status === 'overdue').length,
      classes: classes.length,
      avgAttendance: attendanceRate(attendance),
      defaultRate: defaultRate(tuition, students),
      overallAverage: average(overallScores),
    };
  },

  average,
  formatScore,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompetence: (c) => formatCompetence(c, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  ageFrom,
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
