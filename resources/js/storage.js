import {
  STORAGE_KEYS,
  SEED_USERS,
  SEED_SOLICITUDES,
  SEED_AMBIENTES,
  SEED_NOTIFS
} from './config.js';

export function loadStorage(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    return raw ? JSON.parse(raw) : structuredClone(fallback);
  } catch {
    return structuredClone(fallback);
  }
}

export function saveStorage(key, value) {
  localStorage.setItem(key, JSON.stringify(value));
}

export function getUsers() {
  return loadStorage(STORAGE_KEYS.users, SEED_USERS).map(user => ({
    ...user,
    clave: user.clave || 'Bolt2026'
  }));
}

export function loadAppState() {
  return {
    solicitudes: loadStorage(STORAGE_KEYS.solicitudes, SEED_SOLICITUDES),
    ambientes: loadStorage(STORAGE_KEYS.ambientes, SEED_AMBIENTES),
    usuarios: getUsers(),
    notifs: loadStorage(STORAGE_KEYS.notifs, SEED_NOTIFS)
  };
}

export function persistAppState(state) {
  saveStorage(STORAGE_KEYS.solicitudes, state.solicitudes);
  saveStorage(STORAGE_KEYS.ambientes, state.ambientes);
  saveStorage(STORAGE_KEYS.usuarios, state.usuarios);
  saveStorage(STORAGE_KEYS.notifs, state.notifs);
}

export function resetAllDemoData() {
  Object.values(STORAGE_KEYS).forEach(key => localStorage.removeItem(key));
}

export function normalizeAmbienteCode(nombreAmbiente = '') {
  return String(nombreAmbiente).replace(/^ambiente\s+/i, '').trim();
}