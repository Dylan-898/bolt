<header class="app-header">
  <div class="header-left">
    <button type="button" id="btn-menu" class="menu-toggle" aria-label="Ocultar menú lateral" aria-expanded="true" aria-controls="sidebar">
      <span aria-hidden="true">☰</span>
    </button>
    <div class="brand">
      <h1 class="logo-text">Bolt</h1>
      <span class="sub-logo">Centro de Servicios Financieros</span>
    </div>
  </div>

  <form class="search-bar" role="search">
    <label for="buscar" class="sr-only">@yield('search_label', 'Buscar en el sistema')</label>
    <input type="search" id="buscar" placeholder="@yield('search_placeholder', 'Buscar ambiente o solicitud')">
  </form>

  <div class="user-profile">
    <button type="button" class="icon-btn" id="btn-notif" aria-label="Ver notificaciones">
      <span aria-hidden="true">🔔</span><span class="badge" id="notif-count">0</span>
    </button>
    <div class="user-menu">
      <button type="button" id="btn-user" class="user-btn" aria-label="Configuración de la cuenta" aria-haspopup="menu" aria-expanded="false" aria-controls="menu-ajustes">
        <span class="avatar" id="user-avatar" aria-hidden="true">--</span>
        <span class="user-info">
          <span class="user-name" id="display-username">Cargando...</span>
          <span class="user-role" id="display-role">@yield('page_role')</span>
        </span>
        <span aria-hidden="true">▾</span>
      </button>
      <ul id="menu-ajustes" class="dropdown" role="menu" aria-label="Configuración" hidden>
        <li role="none"><button type="button" role="menuitem" data-k="perfil">👤 Mi perfil</button></li>
        <li role="none"><button type="button" role="menuitem" data-k="clave">🔑 Cambiar contraseña</button></li>
        <li role="none"><button type="button" role="menuitem" data-k="correo">📧 Notificaciones por correo</button></li>
        @yield('extra_menu_items')
      </ul>
    </div>
    <button type="button" id="btn-logout" class="btn-sm btn-logout">Salir</button>
  </div>
</header>