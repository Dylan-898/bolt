export const STORAGE_KEYS = {
  users: 'bolt_usuarios',
  session: 'bolt_session',
  solicitudes: 'bolt_solicitudes',
  ambientes: 'bolt_ambientes',
  notifs: 'bolt_notifs',
  sidebarCollapsed: 'bolt_sidebar_collapsed'
};

export const ROLE_PAGES = {
  Instructor: '/dashboard/instructor',
  Seguridad: '/dashboard/seguridad',
  TIC: '/dashboard/tic',
  Administrador: '/dashboard/admin'
};

export const SEED_USERS = [
  { nombre: 'María Vargas', correo: 'mvargas@sena.edu.co', rol: 'Instructor', estado: 'Activo', clave: 'Bolt2026' },
  { nombre: 'Carlos Ramírez', correo: 'cseguridad@sena.edu.co', rol: 'Seguridad', estado: 'Activo', clave: 'Bolt2026' },
  { nombre: 'Michael Valderrama', correo: 'mvalderrama@sena.edu.co', rol: 'TIC', estado: 'Activo', clave: 'Bolt2026' },
  { nombre: 'Mateo López Ávila', correo: 'mlopez@sena.edu.co', rol: 'Administrador', estado: 'Activo', clave: 'Bolt2026' }
];

export const SEED_SOLICITUDES = [
  { id: '#108', ambiente: '401', servicio: 'TIC', estado: 'Asignada', prioridad: 'Alta', tiempo: '15m' },
  { id: '#107', ambiente: '305', servicio: 'Seguridad', estado: 'Resuelta', prioridad: 'Media', tiempo: '1h' },
  { id: '#106', ambiente: '401', servicio: 'TIC', estado: 'En Proceso', prioridad: 'Alta', tiempo: '30m' },
  { id: '#105', ambiente: '303', servicio: 'Seguridad', estado: 'Resuelta', prioridad: 'Baja', tiempo: '2h' }
];

export const SEED_AMBIENTES = [
  { num: 'Ambiente 401', ubicacion: 'Piso 4 - Torre A', capacidad: '35 Aprendices', estado: 'Con Novedad' },
  { num: 'Ambiente 305', ubicacion: 'Piso 3 - Torre B', capacidad: '30 Aprendices', estado: 'Disponible' },
  { num: 'Ambiente 303', ubicacion: 'Piso 3 - Torre A', capacidad: '40 Aprendices', estado: 'Disponible' },
  { num: 'Ambiente 201', ubicacion: 'Piso 2 - Torre A', capacidad: '25 Aprendices', estado: 'Disponible' }
];

export const SEED_NOTIFS = [
  { t: 'Novedad asignada en Ambiente 401.', r: 0 },
  { t: 'Solicitud #107 resuelta por Seguridad.', r: 0 },
  { t: 'Mantenimiento programado el viernes.', r: 0 }
];