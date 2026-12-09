<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bolt - Panel')</title>
  {{-- Los paneles de demostración leen la sesión desde localStorage: se copia la sesión real. --}}
  <script>
    try {
      localStorage.setItem('bolt_session', JSON.stringify(@js([
        'user' => auth()->user()->nombre_completo,
        'email' => auth()->user()->correo,
        'role' => auth()->user()->rol->nombre_rol,
      ])));
    } catch (e) {}
  </script>
  @vite(['resources/css/styles.css', 'resources/js/dashboard.js'])
</head>
<body data-page-role="@yield('page_role')">
  <a class="skip-link" href="#contenido">Saltar al contenido</a>

  @include('partials.header')

  <div class="layout-container">
    <aside class="sidebar" id="sidebar">
      <nav aria-label="@yield('nav_label', 'Menú principal')">
        <ul id="sidebar-menu">
          @yield('sidebar_items')
          <li><a href="{{ route('solicitudes.index') }}"><span class="ico" aria-hidden="true">🛠️</span><span class="lbl">Gestión de servicios</span></a></li>
          <li><a href="{{ route('ambientes.index') }}"><span class="ico" aria-hidden="true">🏫</span><span class="lbl">Gestión de ambientes</span></a></li>
        </ul>
      </nav>
    </aside>

    <main id="contenido" class="main-content" tabindex="-1">
      @yield('content')
    </main>
  </div>

  <form id="form-logout" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>

  @include('partials.footer')

  @yield('templates')
  @yield('dialogs')
</body>
</html>