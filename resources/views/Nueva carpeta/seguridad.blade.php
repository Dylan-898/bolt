@extends('layouts.dashboard')

@section('title', 'Bolt - Panel de Seguridad')
@section('page_role', 'Seguridad')
@section('nav_label', 'Menú de Seguridad')
@section('search_label', 'Buscar ambiente o solicitud de seguridad')
@section('search_placeholder', 'Buscar ambiente o solicitud (ej. 305 / #107)')

@section('sidebar_items')
  <li class="active"><a href="#v-dash" data-sec="dash" aria-current="page"><span class="ico" aria-hidden="true">🛡️</span><span class="lbl">Control y Aperturas</span></a></li>
  <li><a href="#v-solicitudes" data-sec="solicitudes"><span class="ico" aria-hidden="true">📋</span><span class="lbl">Solicitudes de Seguridad</span></a></li>
  <li><a href="#v-ambientes" data-sec="ambientes"><span class="ico" aria-hidden="true">🔑</span><span class="lbl">Estado de Ambientes</span></a></li>
@endsection

@section('content')
  <section id="v-dash" class="vista" aria-labelledby="dash-titulo">
    <h2 id="dash-titulo">Atención de aperturas y novedades de seguridad</h2>
    <div class="metrics-grid">
      <article class="metric-card" data-kpi="alta"><p class="metric-label">Urgentes (Prioridad Alta)</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="activas"><p class="metric-label">Aperturas / casos activos</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="resueltas"><p class="metric-label">Atendidas</p><p class="metric-value kpi-value"></p></article>
    </div>
    <section class="table-section" aria-label="Solicitudes asignadas a Seguridad">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Solicitudes asignadas a Seguridad</caption>
          <thead>
            <tr><th scope="col">ID</th><th scope="col">Ambiente</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col">Prioridad</th><th scope="col">Tiempo</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-sol-dash"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-solicitudes" class="vista" aria-labelledby="sol-titulo" hidden>
    <h2 id="sol-titulo">📋 Historial de solicitudes de Seguridad</h2>
    <section class="table-section" aria-label="Historial de solicitudes de Seguridad">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Todas las solicitudes de Seguridad</caption>
          <thead>
            <tr><th scope="col">ID</th><th scope="col">Ambiente</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col">Prioridad</th><th scope="col">Tiempo</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-sol"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-ambientes" class="vista" aria-labelledby="amb-titulo" hidden>
    <h2 id="amb-titulo">🔑 Disponibilidad y cierre de ambientes</h2>
    <section class="table-section" aria-label="Control físico de ambientes">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Control físico de ambientes</caption>
          <thead>
            <tr><th scope="col">Ambiente</th><th scope="col">Ubicación</th><th scope="col">Capacidad</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-amb"></tbody>
        </table>
      </div>
    </section>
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
      <td><button type="button" class="btn-sm btn-action" data-act="estadoAmb">Cambiar estado</button></td>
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
    <h2 id="t-atender">Atender solicitud de seguridad <span class="ref"></span></h2>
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
        <label for="atender-obs">Observaciones de seguridad *</label>
        <textarea id="atender-obs" name="obs" rows="3" required minlength="5" aria-describedby="error-atender-obs"></textarea>
        <span class="error-message" id="error-atender-obs" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-estadoamb" aria-labelledby="t-estadoamb">
    <h2 id="t-estadoamb">Estado físico del ambiente <span class="ref"></span></h2>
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
@endsection