@extends('layouts.dashboard')

@section('title', 'Bolt - Panel del Instructor')
@section('page_role', 'Instructor')
@section('nav_label', 'Menú del Instructor')
@section('search_placeholder', 'Buscar ambiente o solicitud (ej. 402 / #104)')

@section('sidebar_items')
  <li class="active"><a href="#v-dash" data-sec="dash" aria-current="page"><span class="ico" aria-hidden="true">🏠</span><span class="lbl">Inicio</span></a></li>
  <li><a href="#v-ambientes" data-sec="ambientes"><span class="ico" aria-hidden="true">🏫</span><span class="lbl">Catálogo de Ambientes</span></a></li>
  <li><a href="#v-solicitudes" data-sec="solicitudes"><span class="ico" aria-hidden="true">🎫</span><span class="lbl">Mis Solicitudes</span></a></li>
  <li><a href="#v-reportes" data-sec="reportes"><span class="ico" aria-hidden="true">📊</span><span class="lbl">Mis Estadísticas</span></a></li>
@endsection

@section('content')
  <section id="v-dash" class="vista" aria-labelledby="dash-titulo">
    <h2 id="dash-titulo">Inicio del Instructor</h2>
    <div class="hero-actions">
      <button type="button" class="btn btn-urgent" data-act="novedad">🔴 Reportar novedad urgente <span class="tag">&lt; 3 clics</span></button>
      <button type="button" class="btn btn-primary" data-act="apertura">🔵 Solicitar apertura / asistencia <span class="tag">&lt; 3 clics</span></button>
    </div>
    <div class="metrics-grid">
      <article class="metric-card" data-kpi="activas"><p class="metric-label">Solicitudes activas</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="resueltas"><p class="metric-label">Solicitudes resueltas</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="novedad"><p class="metric-label">Ambientes con novedad</p><p class="metric-value kpi-value"></p></article>
    </div>
    <section class="table-section" aria-label="Solicitudes recientes">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Solicitudes recientes</caption>
          <thead>
            <tr><th scope="col">ID</th><th scope="col">Ambiente</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col">Prioridad</th><th scope="col">Tiempo</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-sol-dash"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-ambientes" class="vista" aria-labelledby="amb-titulo" hidden>
    <h2 id="amb-titulo">🏫 Catálogo y disponibilidad de ambientes</h2>
    <section class="table-section" aria-label="Catálogo de ambientes">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Ambientes de formación</caption>
          <thead>
            <tr><th scope="col">Ambiente</th><th scope="col">Ubicación</th><th scope="col">Capacidad</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-amb"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-solicitudes" class="vista" aria-labelledby="sol-titulo" hidden>
    <h2 id="sol-titulo">🎫 Historial de mis solicitudes</h2>
    <section class="table-section" aria-label="Historial de solicitudes">
      <div class="table-wrap">
        <table class="data-table">
          <caption>Solicitudes registradas</caption>
          <thead>
            <tr><th scope="col">ID</th><th scope="col">Ambiente</th><th scope="col">Servicio</th><th scope="col">Estado</th><th scope="col">Prioridad</th><th scope="col">Tiempo</th><th scope="col">Acciones</th></tr>
          </thead>
          <tbody id="tb-sol"></tbody>
        </table>
      </div>
    </section>
  </section>

  <section id="v-reportes" class="vista" aria-labelledby="rep-titulo" hidden>
    <h2 id="rep-titulo">📊 Mis estadísticas de uso</h2>
    <div class="metrics-grid">
      <article class="metric-card" data-kpi="tic"><p class="metric-label">Solicitudes a TIC</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="seguridad"><p class="metric-label">Solicitudes a Seguridad</p><p class="metric-value kpi-value"></p></article>
      <article class="metric-card" data-kpi="satisfaccion"><p class="metric-label">Mi calificación promedio</p><p class="metric-value kpi-value"></p></article>
    </div>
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
      <td><button type="button" class="btn-sm btn-primary" data-act="apertura">Solicitar apertura</button></td>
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

  <dialog id="dlg-novedad" aria-labelledby="t-novedad">
    <h2 id="t-novedad">Reportar novedad urgente</h2>
    <form novalidate>
      <div class="form-group">
        <label for="novedad-amb">Ambiente de formación *</label>
        <select id="novedad-amb" name="amb" required data-fuente="ambientes" aria-describedby="error-novedad-amb">
          <option value="">-- Seleccione --</option>
        </select>
        <span class="error-message" id="error-novedad-amb" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="novedad-serv">Área responsable *</label>
        <select id="novedad-serv" name="serv" required aria-describedby="error-novedad-serv">
          <option value="">-- Seleccione --</option>
          <option value="TIC">TIC</option>
          <option value="Seguridad">Seguridad</option>
        </select>
        <span class="error-message" id="error-novedad-serv" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="novedad-desc">Descripción de la novedad *</label>
        <textarea id="novedad-desc" name="desc" rows="3" required minlength="10" aria-describedby="error-novedad-desc"></textarea>
        <span class="error-message" id="error-novedad-desc" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Enviar novedad</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-apertura" aria-labelledby="t-apertura">
    <h2 id="t-apertura">Solicitar apertura / asistencia</h2>
    <form novalidate>
      <div class="form-group">
        <label for="apertura-amb">Ambiente *</label>
        <select id="apertura-amb" name="amb" required data-fuente="ambientes" aria-describedby="error-apertura-amb">
          <option value="">-- Seleccione --</option>
        </select>
        <span class="error-message" id="error-apertura-amb" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="apertura-hora">Hora requerida *</label>
        <input id="apertura-hora" name="hora" type="time" required aria-describedby="error-apertura-hora">
        <span class="error-message" id="error-apertura-hora" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Solicitar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlg-calificar" aria-labelledby="t-calificar">
    <h2 id="t-calificar">Calificar atención <span class="ref"></span></h2>
    <form novalidate>
      <div class="form-group">
        <label for="calificar-nota">Calificación *</label>
        <select id="calificar-nota" name="nota" required aria-describedby="error-calificar-nota">
          <option value="">-- Seleccione --</option>
          <option value="5">5 ★ Excelente</option>
          <option value="4">4 ★</option>
          <option value="3">3 ★</option>
          <option value="2">2 ★</option>
          <option value="1">1 ★ Deficiente</option>
        </select>
        <span class="error-message" id="error-calificar-nota" role="alert"></span>
      </div>
      <div class="form-group">
        <label for="calificar-comentario">Comentario</label>
        <textarea id="calificar-comentario" name="comentario" rows="3" aria-describedby="error-calificar-comentario"></textarea>
        <span class="error-message" id="error-calificar-comentario" role="alert"></span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-close>Cancelar</button>
        <button type="submit" class="btn btn-primary">Enviar</button>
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