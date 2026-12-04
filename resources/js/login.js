import { STORAGE_KEYS, ROLE_PAGES } from './config.js';
import { getUsers, saveStorage } from './storage.js';
import { validateForm } from './validation.js';
import { $ } from './ui.js';

const formLogin = $('#form-login');

if (formLogin) {
  formLogin.addEventListener('submit', event => {
    event.preventDefault();
    const loginErrorEl = $('#login-error');
    loginErrorEl.textContent = '';

    const data = validateForm(formLogin);
    if (!data) return;

    const user = getUsers().find(u => u.correo.toLowerCase() === data.email.toLowerCase());
    const isAuthenticated = user
      && user.clave === data.password
      && user.rol === data.role
      && user.estado === 'Activo';

    if (!isAuthenticated) {
      loginErrorEl.textContent = 'Credenciales o rol incorrectos, o usuario inactivo.';
      return;
    }

    saveStorage(STORAGE_KEYS.session, {
      user: user.nombre,
      email: user.correo,
      role: user.rol
    });

    location.href = ROLE_PAGES[user.rol] || '/';
  });
}