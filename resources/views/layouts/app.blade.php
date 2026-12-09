<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bolt - @yield('title')</title>
  @vite(['resources/css/styles.css'])
</head>
<body>
  <a class="skip-link" href="#contenido">Saltar al contenido</a>

  <header class="app-header">
    <div class="brand">
      <h1 class="logo-text">Bolt</h1>
      <span class="sub-logo">Gestión de servicios</span>
    </div>
    <div class="user-profile">
      <span>{{ auth()->user()->nombre_completo }} · {{ auth()->user()->rol->nombre_rol }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-sm btn-logout">Salir</button></form>
    </div>
  </header>

  <div class="layout-container">
    <aside class="sidebar">
      <nav aria-label="Menú principal">
        <ul>
          @php($panel = ['Administrador' => 'admin', 'Instructor' => 'instructor', 'TIC' => 'tic', 'Seguridad' => 'seguridad'][auth()->user()->rol->nombre_rol] ?? null)
          @if ($panel)
            <li><a href="{{ route('dashboard.'.$panel) }}">🏠 Panel</a></li>
          @endif
          <li @class(['active' => request()->routeIs('solicitudes.*')])><a href="{{ route('solicitudes.index') }}">🎫 Solicitudes</a></li>
          <li @class(['active' => request()->routeIs('ambientes.*')])><a href="{{ route('ambientes.index') }}">🏫 Ambientes</a></li>
          <li @class(['active' => request()->routeIs('novedades.*')])><a href="{{ route('novedades.index') }}">⚠️ Novedades</a></li>
          @if (auth()->user()->tieneRol('Administrador'))
            <li @class(['active' => request()->routeIs('reportes.*')])><a href="{{ route('reportes.general') }}">📈 Reporte general</a></li>
            <li @class(['active' => request()->routeIs('servicios.*')])><a href="{{ route('servicios.index') }}">🛠️ Catálogo de servicios</a></li>
          @endif
        </ul>
      </nav>
    </aside>

    <main id="contenido" class="main-content vista" tabindex="-1">
      @if (session('ok'))
        <p class="alert bg-success" role="status">{{ session('ok') }}</p>
      @endif
      @if ($errors->any())
        <div class="alert bg-danger" role="alert">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif
      @yield('content')
    </main>
  </div>

  @include('partials.footer')
</body>
</html>
