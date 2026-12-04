@extends('layouts.dashboard')

@section('title', 'Bolt - Panel de Administración')
@section('page_role', 'Administrador')
@section('nav_label', 'Menú del Administrador')
@section('search_label', 'Buscar usuario, ambiente o solicitud')
@section('search_placeholder', 'Buscar usuario, ambiente o solicitud')

@section('sidebar_items')
  <li class="active"><a href="#v-dash" data-sec="dash" aria-current="page"><span class="ico" aria-hidden="true">📊</span><span class="lbl">Panel General</span></a></li>
  <li><a href="#v-usuarios" data-sec="usuarios"><span class="ico" aria-hidden="true">👥</span><span class="lbl">Gestión de Usuarios</span></a></li>
  <li><a href="#v-ambientes" data-sec="ambientes"><span class="ico" aria-hidden="true">🏫</span><span class="lbl">Gestión de Ambientes</span></a></li>
  <li><a href="#v-reportes" data-sec="reportes"><span class="ico" aria-hidden="true">📈</span><span class="lbl">Reportes de Gestión</span></a></li>
@endsection

@section('extra_menu_items')
  <li role="none" class="sep"><button type="button" role="menuitem" data-k="reset">♻️ Restablecer datos de demostración</button></li>
@endsection

@section('content')
  <section id="v-dash" class="vista" aria-labelledby="dash-titulo">
    <h2 id="dash-titulo">Panel general de control</h2>
    <div class="metrics-grid">
      <article class="metric-card" data-kpi="total"><p class="metric-label">Total solicitudes</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="activas"><p class="metric-label">Pendientes</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="usuarios"><p class="metric-label">Usuarios activos</p><p class="metric-value kpi-value"></p></article>
    </div>
    <section class="table-section" aria-label="Consolidado de solicitudes">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Consolidado de solicitudes</caption>
          <thead>
            <tr><th scope="col">ID</th><th scope="col">Ambiente</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col">Prioridad</th><th scope="col">Tiempo</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-sol-dash"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-usuarios" class="vista" aria-labelledby="usr-titulo" hidden>
    <div class="page-head">
      <h2 id="usr-titulo">👥 Gestión de usuarios</h2>
      <button type="button" class="btn btn-primary" data-act="crearUsr">+ Crear usuario</button>
    </div>
    <section class="table-section" aria-label="Usuarios registrados">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Usuarios registrados</caption>
          <thead>
            <tr><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-usr"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-ambientes" class="vista" aria-labelledby="amb-titulo" hidden>
    <div class="page-head">
      <h2 id="amb-titulo">🏫 Gestión de ambientes</h2>
      <button type="button" class="btn btn-primary" data-act="crearAmb">+ Agregar ambiente</button>
    </div>
    <section class="table-section" aria-label="Ambientes del centro">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Ambientes del centro</caption>
          <thead>
            <tr><th scope="col">Ambiente</th><th scope="col">Ubicación</th><th scope="col">Capacidad</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-amb"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-reportes" class="vista" aria-labelledby="rep-titulo" hidden>
    <h2 id="rep-titulo">📈 Reportes de gestión</h2>
    <div class="metrics-grid">
      <article class="metric-card" data-kpi="tic"><p class="metric-label">Solicitudes TIC</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="seguridad"><p class="metric-label">Solicitudes Seguridad</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="satisfaccion"><p class="metric-label">Satisfacción</p><p class="metric-value kpi-value"></p></article>
    </div>
    <button type="button" class="btn btn-primary" data-act="exportar">📥 Descargar reporte (CSV)</button>
  </section>

  <section id="v-perfil" class="vista" aria-labelledby="perfil-titulo" hidden>
    <h2 id="perfil-titulo">👤 Mi perfil</h2>
    <div class="table-section">
      <dl class="info-list">
        <dt>Usuario</dt><dd id="p-nombre"></dd>
        <dt>Correo</dt><dd id="p-correo"></dd>
        <dt>Rol</dt><dd id="p-rol"></dd>
        <dt>Notificaciones por correo</dt><dd id="p-notif"></dd>
      </dl>
      <button type="button" class="btn btn-primary" data-act="clave">Cambiar contraseña</button>
    </div>
  </section>
@endsection

@section('templates')
  <template id="tpl-sol">
    <tr>
      <td><strong class="cell-id" data-f="id"></strong></td>
      <td data-f="ambiente"></td>
      <td data-f="servicio"></td>
      <td><span class="badge-status" data-f="estado"></span></td>
      <td><span class="badge-status" data-f="prioridad"></span></td>
      <td data-f="tiempo"></td>
      <td><button type="button" class="btn-sm btn-action"></button></td>
    </tr>
  </template>
  <template id="tpl-amb">
    <tr>
      <td><strong class="cell-id" data-f="num"></strong></td>
      <td data-f="ubicacion"></td>
      <td data-f="capacidad"></td>
      <td><span class="badge-status" data-f="estado"></span></td>
      <td>
        <button type="button" class="btn-sm btn-action" data-act="estadoAmb">Cambiar estado</button>
        <button type="button" class="btn-sm btn-eliminar" data-act="delAmb">Eliminar</button>
      </td>
    </tr>
  </template>
  <template id="tpl-usr">
    <tr>
      <td><strong class="cell-id" data-f="nombre"></strong></td>
      <td data-f="correo"></td>
      <td data-f="rol"></td>
      <td><span class="badge-status" data-f="estado"></span></td>
      <td>
        <button type="button" class="btn-sm btn-action" data-act="editUsr">Editar</button>
        <button type="button" class="btn-sm btn-eliminar" data-act="delUsr">Eliminar</button>
      </td>
    </tr>
  </template>
  <template id="tpl-notif"><li></li></template>
  <template id="tpl-vacio"><tr><td><p class="msg"></p></td></tr></template>
@endsection

@section('dialogs')
  <dialog id="dlg-notif" aria-labelledby="t-notif">
    <h2 id="t-notif">🔔 Notificaciones</h2>
    <ul id="lista-notif" class="note-list"></ul>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-close>Cerrar</button></div>
  </dialog>

  <dialog id="dlg-atender" aria-labelledby="t-atender">
    <h2 id="t-atender">Gestionar solicitud <span class="ref"></span></h2>
    <form novalidate>
      <div class="form-group">
        <label for="atender-estado">Estado *</label>
        <select id="atender-estado" name="estado" required aria-describedby="error-atender-estado">
          <option value="">-- Seleccione --</option>
          <option value="Asignada">Asignada</option>
          <option value="En Proceso">En Proceso</option>
          <option value="Resuelta">Resuelta</option>
        </select>
        <span class="error-message" id="error-atender-estado" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="atender-obs">Observaciones *</label>
        <textarea id="atender-obs" name="obs" rows="3" required minlength="5" aria-describedby="error-atender-obs"></textarea>
        <span class="error-message" id="error-atender-obs" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-crearamb" aria-labelledby="t-crearamb">
    <h2 id="t-crearamb">Agregar ambiente</h2>
    <form novalidate>
      <div class="form-group">
        <label for="crearamb-num">Nombre (ej. Ambiente 501) *</label>
        <input id="crearamb-num" name="num" type="text" required minlength="2" aria-describedby="error-crearamb-num">
        <span class="error-message" id="error-crearamb-num" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="crearamb-ubi">Ubicación *</label>
        <input id="crearamb-ubi" name="ubi" type="text" required aria-describedby="error-crearamb-ubi">
        <span class="error-message" id="error-crearamb-ubi" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="crearamb-cap">Capacidad (aprendices) *</label>
        <input id="crearamb-cap" name="cap" type="number" required min="1" max="100" aria-describedby="error-crearamb-cap">
        <span class="error-message" id="error-crearamb-cap" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-estadoamb" aria-labelledby="t-estadoamb">
    <h2 id="t-estadoamb">Estado del ambiente <span class="ref"></span></h2>
    <form novalidate>
      <div class="form-group">
        <label for="estadoamb-estado">Estado *</label>
        <select id="estadoamb-estado" name="estado" required aria-describedby="error-estadoamb-estado">
          <option value="">-- Seleccione --</option>
          <option value="Disponible">Disponible</option>
          <option value="Con Novedad">Con Novedad</option>
          <option value="Cerrado">Cerrado</option>
        </select>
        <span class="error-message" id="error-estadoamb-estado" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-crearusr" aria-labelledby="t-crearusr">
    <h2 id="t-crearusr">Crear usuario</h2>
    <form novalidate>
      <div class="form-group">
        <label for="crearusr-nom">Nombre completo *</label>
        <input id="crearusr-nom" name="nom" type="text" required minlength="3" aria-describedby="error-crearusr-nom">
        <span class="error-message" id="error-crearusr-nom" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="crearusr-cor">Correo institucional *</label>
        <input id="crearusr-cor" name="cor" type="email" required pattern="[^\s@]+@sena\.edu\.co" data-msg="Use un correo @sena.edu.co válido." aria-describedby="error-crearusr-cor">
        <span class="error-message" id="error-crearusr-cor" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="crearusr-rol">Rol *</label>
        <select id="crearusr-rol" name="rol" required aria-describedby="error-crearusr-rol">
          <option value="">-- Seleccione --</option>
          <option value="Instructor">Instructor</option>
          <option value="Seguridad">Seguridad</option>
          <option value="TIC">TIC</option>
          <option value="Administrador">Administrador</option>
        </select>
        <span class="error-message" id="error-crearusr-rol" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="crearusr-cla">Contraseña temporal *</label>
        <input id="crearusr-cla" name="cla" type="password" required pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-msg="Mínimo 8 caracteres, con letras y números." aria-describedby="error-crearusr-cla">
        <span class="error-message" id="error-crearusr-cla" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Crear</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-editusr" aria-labelledby="t-editusr">
    <h2 id="t-editusr">Editar usuario <span class="ref"></span></h2>
    <form novalidate>
      <div class="form-group">
        <label for="editusr-rol">Rol *</label>
        <select id="editusr-rol" name="rol" required aria-describedby="error-editusr-rol">
          <option value="">-- Seleccione --</option>
          <option value="Instructor">Instructor</option>
          <option value="Seguridad">Seguridad</option>
          <option value="TIC">TIC</option>
          <option value="Administrador">Administrador</option>
        </select>
        <span class="error-message" id="error-editusr-rol" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="editusr-estado">Estado *</label>
        <select id="editusr-estado" name="estado" required aria-describedby="error-editusr-estado">
          <option value="">-- Seleccione --</option>
          <option value="Activo">Activo</option>
          <option value="Inactivo">Inactivo</option>
        </select>
        <span class="error-message" id="error-editusr-estado" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-eliminar" aria-labelledby="t-eliminar">
    <h2 id="t-eliminar">Confirmar eliminación</h2>
    <form novalidate>
      <p>¿Desea eliminar <strong class="ref"></strong>? Esta acción no se puede deshacer.</p>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-urgent">Eliminar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-clave" aria-labelledby="t-clave">
    <h2 id="t-clave">Cambiar contraseña</h2>
    <form novalidate>
      <div class="form-group">
        <label for="clave-actual">Contraseña actual *</label>
        <input id="clave-actual" name="actual" type="password" required aria-describedby="error-clave-actual">
        <span class="error-message" id="error-clave-actual" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="clave-nueva">Nueva contraseña *</label>
        <input id="clave-nueva" name="nueva" type="password" required pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-msg="Mínimo 8 caracteres, con letras y números." aria-describedby="error-clave-nueva">
        <span class="error-message" id="error-clave-nueva" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="clave-repetir">Confirmar nueva contraseña *</label>
        <input id="clave-repetir" name="repetir" type="password" required aria-describedby="error-clave-repetir">
        <span class="error-message" id="error-clave-repetir" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Actualizar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-correo" aria-labelledby="t-correo">
    <h2 id="t-correo">Notificaciones por correo</h2>
    <form novalidate>
      <div class="form-group">
        <label for="correo-pref">Estado *</label>
        <select id="correo-pref" name="pref" required aria-describedby="error-correo-pref">
          <option value="">-- Seleccione --</option>
          <option value="Activadas">Activadas</option>
          <option value="Desactivadas">Desactivadas</option>
        </select>
        <span class="error-message" id="error-correo-pref" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-reset" aria-labelledby="t-reset">
    <h2 id="t-reset">Restablecer datos de demostración</h2>
    <form novalidate>
      <div class="form-group">
        <label for="reset-confirmar">Escriba RESTABLECER para confirmar *</label>
        <input id="reset-confirmar" name="confirmar" type="text" required pattern="RESTABLECER" data-msg="Escriba exactamente RESTABLECER." aria-describedby="error-reset-confirmar">
        <span class="error-message" id="error-reset-confirmar" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Restablecer</button>
      </div>
    </form>
  </dialog>
@endsection