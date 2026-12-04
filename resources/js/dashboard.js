import { STORAGE_KEYS, ROLE_PAGES } from './config.js';
import {
  loadStorage,
  saveStorage,
  loadAppState,
  persistAppState,
  resetAllDemoData,
  normalizeAmbienteCode
} from './storage.js';
import {
  $,
  $$,
  showToast,
  applyStatusBadge,
  fillTemplateFields,
  renderTable,
  openDialog,
  setupDialogBackdropClose
} from './ui.js';

function initDashboard() {
  const session = loadStorage(STORAGE_KEYS.session, null);
  const expectedRole = document.body.dataset.pageRole;

  if (!session || !ROLE_PAGES[session.role]) {
    location.replace('/');
    return;
  }

  if (expectedRole && session.role !== expectedRole) {
    location.replace(ROLE_PAGES[session.role]);
    return;
  }

  const persisted = loadAppState();
  const state = {
    role: session.role,
    sec: 'dash',
    query: '',
    ...persisted
  };

  const main = $('#contenido');
  const prefKey = `bolt_pref_${session.email}`;
  const isPending = s => s.estado !== 'Resuelta';

  function getVisibleSolicitudes() {
    if (state.role === 'TIC') {
      return state.solicitudes.filter(s => s.servicio === 'TIC');
    }
    if (state.role === 'Seguridad') {
      return state.solicitudes.filter(s => s.servicio === 'Seguridad');
    }
    return state.solicitudes;
  }

  function pushNotification(text) {
    state.notifs.unshift({ t: text, r: 0 });
    persistAppState(state);
    renderNotifBadge();
  }

  function renderNotifBadge() {
    const unread = state.notifs.filter(n => !n.r).length;
    const badge = $('#notif-count');
    badge.textContent = unread;
    badge.hidden = unread === 0;
  }

  const KPI_CALCULATORS = {
    activas: () => getVisibleSolicitudes().filter(isPending).length,
    resueltas: () => getVisibleSolicitudes().filter(s => !isPending(s)).length,
    total: () => state.solicitudes.length,
    novedad: () => state.ambientes.filter(a => a.estado === 'Con Novedad').length,
    alta: () => getVisibleSolicitudes().filter(s => s.prioridad === 'Alta' && isPending(s)).length,
    usuarios: () => state.usuarios.filter(u => u.estado === 'Activo').length,
    tic: () => state.solicitudes.filter(s => s.servicio === 'TIC').length,
    seguridad: () => state.solicitudes.filter(s => s.servicio === 'Seguridad').length,
    satisfaccion: () => {
      const rated = state.solicitudes.filter(s => s.calif);
      if (!rated.length) return 'Sin calificaciones';
      const avg = rated.reduce((sum, s) => sum + Number(s.calif), 0) / rated.length;
      return `${avg.toFixed(1)} / 5 ★`;
    }
  };

  const matchesQuery = fields => !state.query || fields.join(' ').toLowerCase().includes(state.query);

  function buildSolicitudRow(frag, sol) {
    fillTemplateFields(frag, sol);
    applyStatusBadge($('[data-f="estado"]', frag), sol.estado);
    applyStatusBadge($('[data-f="prioridad"]', frag), sol.prioridad);

    const btn = $('button', frag);
    const isStaff = state.role !== 'Instructor';
    const isResolved = sol.estado === 'Resuelta';

    btn.dataset.id = sol.id;
    btn.dataset.act = isStaff ? 'atender' : 'calificar';
    btn.textContent = isStaff
      ? (isResolved ? 'Editar' : 'Atender')
      : (isResolved ? 'Calificar ★' : 'Seguimiento');
  }

  function buildAmbienteRow(frag, amb) {
    fillTemplateFields(frag, amb);
    applyStatusBadge($('[data-f="estado"]', frag), amb.estado);

    $$('button', frag).forEach(btn => {
      btn.dataset.n = btn.dataset.act === 'apertura' ? normalizeAmbienteCode(amb.num) : amb.num;
      if (btn.dataset.act === 'apertura') {
        btn.hidden = amb.estado !== 'Disponible';
      }
    });
  }

  function buildUsuarioRow(frag, usr) {
    fillTemplateFields(frag, usr);
    applyStatusBadge($('[data-f="estado"]', frag), usr.estado);
    $$('button', frag).forEach(btn => {
      btn.dataset.c = usr.correo;
    });
  }

  function render() {
    $$('#sidebar-menu a').forEach(link => {
      const isCurrent = link.dataset.sec === state.sec;
      link.parentElement.classList.toggle('active', isCurrent);
      link.title = $('.lbl', link).textContent;
      if (isCurrent) {
        link.setAttribute('aria-current', 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    });

    $$('.vista').forEach(view => {
      view.hidden = view.id !== `v-${state.sec}`;
    });

    $$('[data-kpi]').forEach(card => {
      const calc = KPI_CALCULATORS[card.dataset.kpi];
      if (calc) $('.kpi-value', card).textContent = calc();
    });

    const filteredSolicitudes = getVisibleSolicitudes().filter(s =>
      matchesQuery([s.id, s.ambiente, s.servicio, s.estado])
    );
    renderTable('#tb-sol-dash', '#tpl-sol', filteredSolicitudes, buildSolicitudRow, 7, state.query);
    renderTable('#tb-sol', '#tpl-sol', filteredSolicitudes, buildSolicitudRow, 7, state.query);

    const filteredAmbientes = state.ambientes.filter(a =>
      matchesQuery([a.num, a.ubicacion, a.estado])
    );
    renderTable('#tb-amb', '#tpl-amb', filteredAmbientes, buildAmbienteRow, 5, state.query);

    const filteredUsuarios = state.usuarios.filter(u =>
      matchesQuery([u.nombre, u.correo, u.rol])
    );
    renderTable('#tb-usr', '#tpl-usr', filteredUsuarios, buildUsuarioRow, 5, state.query);

    $('#p-nombre').textContent = session.user;
    $('#p-correo').textContent = session.email;
    $('#p-rol').textContent = state.role;
    $('#p-notif').textContent = loadStorage(prefKey, 'Activadas');

    $('#resultados').textContent = state.query
      ? `${$$('.vista:not([hidden]) tbody tr', main).length} resultados`
      : '';
  }

  function createSolicitud(ambCode, servicio, prioridad, detalle) {
    const maxId = Math.max(0, ...state.solicitudes.map(s => parseInt(s.id.slice(1), 10) || 0));
    const id = `#${maxId + 1}`;

    state.solicitudes.unshift({
      id,
      ambiente: ambCode,
      servicio,
      estado: 'Asignada',
      prioridad,
      tiempo: '1m',
      detalle
    });

    const amb = state.ambientes.find(a => normalizeAmbienteCode(a.num) === normalizeAmbienteCode(ambCode));
    if (amb && prioridad === 'Alta') {
      amb.estado = 'Con Novedad';
    }

    pushNotification(`Solicitud ${id} registrada para el Ambiente ${ambCode}.`);
    showToast(`Solicitud ${id} enviada a ${servicio}.`);
    render();
  }

  const ACTIONS = {
    novedad: () => openDialog('dlg-novedad', {
      ambientes: state.ambientes,
      onSubmit: v => createSolicitud(v.amb, v.serv, 'Alta', v.desc)
    }),
    apertura: btn => openDialog('dlg-apertura', {
      ambientes: state.ambientes,
      values: { amb: btn.dataset.n },
      onSubmit: v => createSolicitud(v.amb, 'Seguridad', 'Media', '')
    }),
    calificar: btn => {
      const sol = state.solicitudes.find(s => s.id === btn.dataset.id);
      if (!sol) return;
      if (sol.estado !== 'Resuelta') {
        showToast(`Solicitud ${sol.id}: ${sol.estado} en ${sol.servicio}. Tiempo: ${sol.tiempo}.`);
        return;
      }
      openDialog('dlg-calificar', {
        ref: sol.id,
        values: { nota: sol.calif, comentario: sol.comentario },
        onSubmit: v => {
          sol.calif = v.nota;
          sol.comentario = v.comentario;
          persistAppState(state);
          showToast('¡Gracias por calificar!');
          render();
        }
      });
    },
    atender: btn => {
      const sol = state.solicitudes.find(s => s.id === btn.dataset.id);
      if (!sol) return;
      openDialog('dlg-atender', {
        ref: sol.id,
        values: { estado: sol.estado, obs: sol.obs },
        onSubmit: v => {
          sol.estado = v.estado;
          sol.obs = v.obs;
          persistAppState(state);
          pushNotification(`Solicitud ${sol.id} actualizada a ${v.estado}.`);
          showToast('Solicitud actualizada.');
          render();
        }
      });
    },
    crearAmb: () => openDialog('dlg-crearamb', {
      onSubmit: v => {
        const exists = state.ambientes.some(a => a.num.toLowerCase() === v.num.toLowerCase());
        if (exists) return { campo: 'num', msg: 'Ese ambiente ya existe.' };

        state.ambientes.push({
          num: v.num,
          ubicacion: v.ubi,
          capacidad: `${v.cap} Aprendices`,
          estado: 'Disponible'
        });
        persistAppState(state);
        showToast('Ambiente agregado.');
        render();
      }
    }),
    estadoAmb: btn => {
      const amb = state.ambientes.find(a => a.num === btn.dataset.n);
      if (!amb) return;
      openDialog('dlg-estadoamb', {
        ref: amb.num,
        values: { estado: amb.estado },
        onSubmit: v => {
          amb.estado = v.estado;
          persistAppState(state);
          showToast('Estado actualizado.');
          render();
        }
      });
    },
    crearUsr: () => openDialog('dlg-crearusr', {
      onSubmit: v => {
        const exists = state.usuarios.some(u => u.correo.toLowerCase() === v.cor.toLowerCase());
        if (exists) return { campo: 'cor', msg: 'Ese correo ya está registrado.' };

        state.usuarios.push({
          nombre: v.nom,
          correo: v.cor,
          rol: v.rol,
          estado: 'Activo',
          clave: v.cla
        });
        persistAppState(state);
        showToast('Usuario creado.');
        render();
      }
    }),
    editUsr: btn => {
      const usr = state.usuarios.find(u => u.correo === btn.dataset.c);
      if (!usr) return;
      openDialog('dlg-editusr', {
        ref: usr.nombre,
        values: { rol: usr.rol, estado: usr.estado },
        onSubmit: v => {
          usr.rol = v.rol;
          usr.estado = v.estado;
          persistAppState(state);
          showToast('Usuario actualizado.');
          render();
        }
      });
    },
    delUsr: btn => {
      const usr = state.usuarios.find(u => u.correo === btn.dataset.c);
      if (!usr) return;
      if (usr.correo === session.email) {
        showToast('No puede eliminar su propia cuenta.');
        return;
      }
      const adminCount = state.usuarios.filter(u => u.rol === 'Administrador').length;
      if (usr.rol === 'Administrador' && adminCount < 2) {
        showToast('Debe quedar al menos un administrador.');
        return;
      }
      openDialog('dlg-eliminar', {
        ref: usr.nombre,
        onSubmit: () => {
          state.usuarios = state.usuarios.filter(u => u !== usr);
          persistAppState(state);
          showToast('Usuario eliminado.');
          render();
        }
      });
    },
    delAmb: btn => {
      const amb = state.ambientes.find(a => a.num === btn.dataset.n);
      if (!amb) return;
      const ambCode = normalizeAmbienteCode(amb.num);
      const hasPending = state.solicitudes.some(s =>
        isPending(s) && (normalizeAmbienteCode(s.ambiente) === ambCode || s.ambiente === amb.num)
      );
      if (hasPending) {
        showToast('No se puede eliminar: el ambiente tiene solicitudes pendientes.');
        return;
      }
      openDialog('dlg-eliminar', {
        ref: amb.num,
        onSubmit: () => {
          state.ambientes = state.ambientes.filter(a => a !== amb);
          persistAppState(state);
          showToast('Ambiente eliminado.');
          render();
        }
      });
    },
    clave: () => openDialog('dlg-clave', {
      onSubmit: v => {
        const usr = state.usuarios.find(u => u.correo === session.email);
        if (!usr || usr.clave !== v.actual) {
          return { campo: 'actual', msg: 'La contraseña actual es incorrecta.' };
        }
        if (v.nueva !== v.repetir) {
          return { campo: 'repetir', msg: 'Las contraseñas no coinciden.' };
        }
        usr.clave = v.nueva;
        persistAppState(state);
        showToast('Contraseña actualizada.');
      }
    }),
    correo: () => openDialog('dlg-correo', {
      values: { pref: loadStorage(prefKey, 'Activadas') },
      onSubmit: v => {
        saveStorage(prefKey, v.pref);
        showToast(`Notificaciones ${v.pref.toLowerCase()}.`);
        render();
      }
    }),
    reset: () => openDialog('dlg-reset', {
      onSubmit: () => {
        resetAllDemoData();
        location.replace('/');
      }
    }),
    exportar: () => {
      const header = 'ID,Ambiente,Servicio,Estado,Prioridad,Tiempo';
      const rows = state.solicitudes.map(s =>
        [s.id, s.ambiente, s.servicio, s.estado, s.prioridad, s.tiempo].join(',')
      );
      const blob = new Blob([`\ufeff${[header, ...rows].join('\n')}`], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = 'reporte_bolt.csv';
      link.click();
      URL.revokeObjectURL(url);
      showToast('Reporte descargado.');
    }
  };

  main.addEventListener('click', event => {
    const btn = event.target.closest('[data-act]');
    if (btn && ACTIONS[btn.dataset.act]) {
      ACTIONS[btn.dataset.act](btn);
    }
  });

  $('#sidebar-menu').addEventListener('click', event => {
    const link = event.target.closest('[data-sec]');
    if (!link) return;
    event.preventDefault();
    state.sec = link.dataset.sec;
    state.query = '';
    $('#buscar').value = '';
    render();
    main.focus();
  });

  const layout = $('.layout-container');
  const btnMenu = $('#btn-menu');
  function setSidebarCollapsed(collapsed) {
    layout.classList.toggle('sidebar-collapsed', collapsed);
    btnMenu.setAttribute('aria-expanded', String(!collapsed));
    btnMenu.setAttribute('aria-label', collapsed ? 'Desplegar menú lateral' : 'Contraer menú lateral');
    saveStorage(STORAGE_KEYS.sidebarCollapsed, collapsed ? '1' : '0');
  }
  btnMenu.addEventListener('click', () => {
    setSidebarCollapsed(!layout.classList.contains('sidebar-collapsed'));
  });
  setSidebarCollapsed(loadStorage(STORAGE_KEYS.sidebarCollapsed, '0') === '1');

  const menuItems = {
    perfil: () => {
      state.sec = 'perfil';
      state.query = '';
      render();
      main.focus();
    },
    clave: ACTIONS.clave,
    correo: ACTIONS.correo,
    reset: ACTIONS.reset
  };

  const btnUser = $('#btn-user');
  const menuUser = $('#menu-ajustes');
  const getMenuButtons = () => $$('button', menuUser);

  function setUserMenuOpen(open, restoreFocus = false) {
    menuUser.hidden = !open;
    btnUser.setAttribute('aria-expanded', String(open));
    if (open) {
      getMenuButtons()[0]?.focus();
    } else if (restoreFocus) {
      btnUser.focus();
    }
  }

  btnUser.addEventListener('click', () => setUserMenuOpen(menuUser.hidden));
  menuUser.addEventListener('click', event => {
    const btn = event.target.closest('[data-k]');
    if (!btn) return;
    setUserMenuOpen(false);
    menuItems[btn.dataset.k]?.();
  });

  document.addEventListener('click', event => {
    if (!event.target.closest('.user-menu')) setUserMenuOpen(false);
  });

  document.addEventListener('keydown', event => {
    if (menuUser.hidden) return;
    if (event.key === 'Escape') {
      setUserMenuOpen(false, true);
      return;
    }
    const buttons = getMenuButtons();
    const idx = buttons.indexOf(document.activeElement);
    if (event.key === 'ArrowDown') {
      event.preventDefault();
      buttons[(idx + 1) % buttons.length]?.focus();
    } else if (event.key === 'ArrowUp') {
      event.preventDefault();
      buttons[(idx - 1 + buttons.length) % buttons.length]?.focus();
    } else if (event.key === 'Tab') {
      setUserMenuOpen(false);
    }
  });

  $('#buscar').addEventListener('input', event => {
    state.query = event.target.value.trim().toLowerCase();
    render();
  });
  $('.search-bar').addEventListener('submit', event => event.preventDefault());

  $('#btn-notif').addEventListener('click', () => {
    const list = $('#lista-notif');
    list.replaceChildren();
    const entries = state.notifs.length ? state.notifs : [{ t: 'Sin notificaciones.', r: 1 }];
    entries.forEach(item => {
      const frag = $('#tpl-notif').content.cloneNode(true);
      const li = $('li', frag);
      li.textContent = item.t;
      li.classList.toggle('new', !item.r);
      list.append(frag);
    });
    $('#dlg-notif').showModal();
    state.notifs.forEach(item => { item.r = 1; });
    persistAppState(state);
    renderNotifBadge();
  });

  $('#btn-logout').addEventListener('click', () => {
    localStorage.removeItem(STORAGE_KEYS.session);
    $('#form-logout').submit();
  });

  $('#display-username').textContent = session.user;
  $('#display-role').textContent = state.role;
  $('#user-avatar').textContent = session.user
    .split(' ')
    .map(w => w[0])
    .slice(0, 2)
    .join('')
    .toUpperCase();

  setupDialogBackdropClose();
  renderNotifBadge();
  render();
}

initDashboard();