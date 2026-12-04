<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bolt - Iniciar Sesión</title>
  @vite(['resources/css/styles.css', 'resources/js/login.js'])
</head>
<body class="login-body">
  <a class="skip-link" href="#form-login">Saltar al formulario</a>

  <main class="login-card">
    <header class="login-header">
      <h1 class="logo-text">Bolt</h1>
      <p class="subtitle">Centro de Servicios Financieros - SENA</p>
    </header>

    <form id="form-login" novalidate aria-labelledby="titulo-login">
      <h2 id="titulo-login" class="sr-only">Formulario de inicio de sesión</h2>

      <div class="form-group">
        <label for="email">Correo Institucional *</label>
        <input
          type="email"
          id="email"
          name="email"
          pattern="[^\s@]+@sena\.edu\.co"
          data-msg="Use un correo @sena.edu.co válido."
          placeholder="usuario@sena.edu.co"
          autocomplete="username"
          aria-describedby="error-email"
          required
        >
        <span class="error-message" id="error-email" role="alert"></span>
      </div>

      <div class="form-group">
        <label for="password">Contraseña *</label>
        <input
          type="password"
          id="password"
          name="password"
          pattern="(?=.*[A-Za-z])(?=.*\d).{8,}"
          data-msg="Mínimo 8 caracteres, con letras y números."
          placeholder="••••••••"
          autocomplete="current-password"
          aria-describedby="hint-pass error-password"
          required
        >
        <p class="hint" id="hint-pass">Mínimo 8 caracteres, con letras y números.</p>
        <span class="error-message" id="error-password" role="alert"></span>
      </div>

      <div class="form-group">
        <label for="role-select">Rol de Ingreso *</label>
        <select id="role-select" name="role" aria-describedby="error-role-select" required>
          <option value="Instructor">Instructor</option>
          <option value="Seguridad">Seguridad</option>
          <option value="TIC">Soporte TIC</option>
          <option value="Administrador">Administrador</option>
        </select>
        <span class="error-message" id="error-role-select" role="alert"></span>
      </div>

      <p class="error-message" id="login-error" role="alert"></p>
      <button type="submit" class="btn btn-login">Ingresar al Sistema</button>
    </form>

    <details class="demo">
      <summary>Cuentas de prueba (Contraseña: <strong>Bolt2026</strong>)</summary>
      <ul>
        <li><strong>Instructor:</strong> mvargas@sena.edu.co</li>
        <li><strong>Seguridad:</strong> cseguridad@sena.edu.co</li>
        <li><strong>TIC:</strong> mvalderrama@sena.edu.co</li>
        <li><strong>Administrador:</strong> mlopez@sena.edu.co</li>
      </ul>
    </details>
  </main>
</body>
</html>