<?php
/* ============================================================
   PIXELIA - Pantalla principal
   ------------------------------------------------------------
   NOTA IMPORTANTE:
   No se modificó ninguna lógica de conexión a base de datos,
   registro ni login. Los formularios apuntan exactamente a los
   mismos archivos que ya tenías: registro.php y login.php, con
   los mismos "name" en cada campo.

   Se agregó SOLO esta comprobación de sesión para que el botón
   "Jugar" sepa si el usuario ya inició sesión. Ajusta el nombre
   de la variable de sesión ($_SESSION['usuario']) al que uses
   realmente en tu login.php si es distinto.
   ============================================================ */
session_start();
$isLoggedIn = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pixelia</title>

<!-- Enlace al CSS separado -->
<link rel="stylesheet" href="style.css">
</head>
<!--
  data-logged-in le dice a script.js si el usuario ya inició sesión,
  sin mezclar PHP dentro del archivo .js
-->
<body data-logged-in="<?php echo $isLoggedIn ? '1' : '0'; ?>">

<!-- ============================================================
     ESCENA DE FONDO PIXEL ART (montañas, árboles, césped, cielo)
     Todo generado con CSS puro, sin imágenes externas.
     ============================================================ -->
<div class="pixel-scene" aria-hidden="true">
    <div class="sky"></div>
    <div class="sun"></div>

    <div class="cloud cloud-1"></div>
    <div class="cloud cloud-2"></div>
    <div class="cloud cloud-3"></div>

    <div class="mountains mountains-back"></div>
    <div class="mountains mountains-front"></div>

    <div class="tree-line">
        <div class="tree tree-1"></div>
        <div class="tree tree-2"></div>
        <div class="tree tree-3"></div>
        <div class="tree tree-4"></div>
        <div class="tree tree-5"></div>
    </div>

    <div class="grass"></div>

    <!-- Partículas flotantes (luciérnagas / hojas) -->
    <div class="particles">
        <span class="particle p1"></span>
        <span class="particle p2"></span>
        <span class="particle p3"></span>
        <span class="particle p4"></span>
        <span class="particle p5"></span>
        <span class="particle p6"></span>
        <span class="particle p7"></span>
        <span class="particle p8"></span>
    </div>
</div>

<!-- ============================================================
     MÚSICA DE FONDO (opcional, desactivada por defecto)
     Descomenta el <source> y coloca tu archivo en assets/audio/
     ============================================================ -->
<audio id="bg-music" loop>
    <!-- <source src="assets/audio/musica-fondo.mp3" type="audio/mpeg"> -->
</audio>

<!-- ============================================================
     CONTENEDOR PRINCIPAL DE INTERFAZ
     ============================================================ -->
<div class="game-container">

    <!-- Logo -->
    <header class="logo-container">
        <h1 class="game-logo"><span class="logo-pixel">PIXEL</span><span class="logo-accent">IA</span></h1>
        <p class="game-subtitle">Una aventura en bloques te espera</p>
    </header>

    <!-- ============================================================
         PANTALLA: MENÚ PRINCIPAL
         ============================================================ -->
    <main id="screen-menu" class="screen menu-panel active">
        <ul class="menu-buttons">
            <li>
                <button type="button" id="btn-jugar" class="pixel-btn btn-play">
                    <span class="btn-icon">🎮</span><span class="btn-label">Entrar</span>
                </button>
            </li>

            <?php if (!$isLoggedIn): ?>
            <li>
                <button type="button" id="btn-login" class="pixel-btn btn-login">
                    <span class="btn-icon">👤</span><span class="btn-label">Iniciar sesión</span>
                </button>
            </li>
            <li>
                <button type="button" id="btn-register" class="pixel-btn btn-register">
                    <span class="btn-icon">📝</span><span class="btn-label">Registrarse</span>
                </button>
            </li>
            <?php else: ?>
            <li>
                <!-- Enlace normal a logout.php: destruye la sesión y vuelve aquí -->
                <a href="logout.php" class="pixel-btn btn-logout">
                    <span class="btn-icon">🚪</span><span class="btn-label">Cerrar sesión</span>
                </a>
            </li>
            <?php endif; ?>

            <li>
                <button type="button" id="btn-settings" class="pixel-btn btn-settings">
                    <span class="btn-icon">⚙️</span><span class="btn-label">Configuración</span>
                </button>
            </li>
            <li>
                <button type="button" id="btn-exit" class="pixel-btn btn-exit">
                    <span class="btn-icon">❌</span><span class="btn-label">Salir</span>
                </button>
            </li>
        </ul>
    </main>

    <!-- ============================================================
         PANTALLA: INICIAR SESIÓN
         Formulario y action/method/name IDÉNTICOS a los originales
         ============================================================ -->
    <section id="screen-login" class="screen modal-panel">
        <button type="button" class="btn-back" data-target="screen-menu">← Volver</button>
        <h2 class="panel-title">Iniciar sesión</h2>

        <form action="login.php" method="POST" class="pixel-form">

            <label>Correo:</label>
            <input type="email" name="correo" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Entrar" class="pixel-btn btn-submit">
        </form>

        <p class="switch-link">
            ¿No tienes cuenta?
            <a href="#" class="link-to-register">Regístrate aquí</a>
        </p>
    </section>

    <!-- ============================================================
         PANTALLA: REGISTRO
         Formulario y action/method/name IDÉNTICOS a los originales
         ============================================================ -->
    <section id="screen-register" class="screen modal-panel">
        <button type="button" class="btn-back" data-target="screen-menu">← Volver</button>
        <h2 class="panel-title">Registro</h2>

        <form action="registro.php" method="POST" class="pixel-form">

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Edad:</label>
            <input type="number" name="edad" required>

            <label>Género:</label>
            <select name="genero" required>
                <option value="">Seleccione</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>

            <label>Correo:</label>
            <input type="email" name="correo" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Registrarse" class="pixel-btn btn-submit">
        </form>
    </section>

    <!-- ============================================================
         PANTALLA: CONFIGURACIÓN
         (solo frontend: música, volumen, pantalla completa)
         ============================================================ -->
    <section id="screen-settings" class="screen modal-panel">
        <button type="button" class="btn-back" data-target="screen-menu">← Volver</button>
        <h2 class="panel-title">Configuración</h2>

        <div class="settings-row">
            <label for="toggle-music">Música de fondo</label>
            <label class="pixel-switch">
                <input type="checkbox" id="toggle-music">
                <span class="switch-track"></span>
            </label>
        </div>

        <div class="settings-row">
            <label for="volume-range">Volumen</label>
            <input type="range" id="volume-range" min="0" max="100" value="50" class="pixel-range">
        </div>

        <div class="settings-row">
            <label for="btn-fullscreen">Pantalla completa</label>
            <button type="button" id="btn-fullscreen" class="pixel-btn btn-fullscreen">Activar</button>
        </div>
    </section>

    <!-- ============================================================
         CONFIRMACIÓN DE SALIDA
         ============================================================ -->
    <section id="screen-exit" class="screen modal-panel modal-small">
        <h2 class="panel-title">¿Salir del juego?</h2>
        <div class="exit-buttons">
            <button type="button" id="btn-exit-confirm" class="pixel-btn btn-exit">Sí, salir</button>
            <button type="button" class="pixel-btn btn-back-menu" data-target="screen-menu">Cancelar</button>
        </div>
    </section>

</div>

<!-- Enlace al JavaScript separado -->
<script src="script.js"></script>
</body>
</html>