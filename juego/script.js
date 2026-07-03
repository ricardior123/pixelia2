/* ================================================================
   PIXELIA - script.js
   ----------------------------------------------------------------
   Maneja: navegación entre pantallas, sonido al pasar el mouse,
   música de fondo, volumen y pantalla completa.
   No toca lógica de servidor: los formularios se envían de forma
   normal a login.php / registro.php (no se interceptan con fetch).
   ================================================================ */

document.addEventListener('DOMContentLoaded', () => {

    /* ---------- Referencias ---------- */
    const body = document.body;
    const isLoggedIn = body.dataset.loggedIn === '1';

    const screens = document.querySelectorAll('.screen');
    const bgMusic = document.getElementById('bg-music');

    /* ============================================================
       Cambiar de pantalla
       ============================================================ */
    function showScreen(id){
        screens.forEach(screen => screen.classList.remove('active'));
        const target = document.getElementById(id);
        if (target){
            target.classList.add('active');
        }
    }

    // Pantalla inicial
    showScreen('screen-menu');

    /* ============================================================
       Botón JUGAR
       Si no ha iniciado sesión, lo manda a la pantalla de login.
       Si ya inició sesión, aquí puedes redirigir a tu juego real.
       ============================================================ */
    document.getElementById('btn-jugar').addEventListener('click', () => {
        if (!isLoggedIn){
            showScreen('screen-login');
        } else {
            // TODO: cambia esta URL por la de tu pantalla de juego real
            window.location.href = 'juego.php';
        }
    });

    /* ---------- Botón INICIAR SESIÓN ---------- */
    document.getElementById('btn-login').addEventListener('click', () => {
        showScreen('screen-login');
    });

    /* ---------- Botón REGISTRARSE ---------- */
    document.getElementById('btn-register').addEventListener('click', () => {
        showScreen('screen-register');
    });

    /* ---------- Enlace "Regístrate aquí" dentro del login ---------- */
    const linkToRegister = document.querySelector('.link-to-register');
    if (linkToRegister){
        linkToRegister.addEventListener('click', (e) => {
            e.preventDefault();
            showScreen('screen-register');
        });
    }

    /* ---------- Botón CONFIGURACIÓN ---------- */
    document.getElementById('btn-settings').addEventListener('click', () => {
        showScreen('screen-settings');
    });

    /* ---------- Botones "Volver" ---------- */
    document.querySelectorAll('.btn-back, [data-target]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.target || 'screen-menu';
            showScreen(target);
        });
    });

    /* ============================================================
       Botón SALIR
       Muestra confirmación; al confirmar, intenta cerrar la ventana
       o regresar a la página anterior si el navegador no lo permite.
       ============================================================ */
    document.getElementById('btn-exit').addEventListener('click', () => {
        showScreen('screen-exit');
    });

    document.getElementById('btn-exit-confirm').addEventListener('click', () => {
        window.close();
        // Si el navegador bloquea window.close() (pestañas no abiertas
        // por script), regresamos a la página anterior como respaldo.
        setTimeout(() => {
            if (!window.closed) window.history.back();
        }, 200);
    });

    /* ============================================================
       CONFIGURACIÓN: música, volumen, pantalla completa
       ============================================================ */
    const toggleMusic = document.getElementById('toggle-music');
    const volumeRange = document.getElementById('volume-range');
    const btnFullscreen = document.getElementById('btn-fullscreen');

    // Restaurar preferencias guardadas
    const savedVolume = localStorage.getItem('pixelia-volume');
    const savedMusicOn = localStorage.getItem('pixelia-music-on') === 'true';

    if (savedVolume !== null && volumeRange){
        volumeRange.value = savedVolume;
        if (bgMusic) bgMusic.volume = savedVolume / 100;
    } else if (bgMusic){
        bgMusic.volume = 0.5;
    }
    if (toggleMusic) toggleMusic.checked = savedMusicOn;

    // Activar / desactivar música
    if (toggleMusic){
        toggleMusic.addEventListener('change', () => {
            localStorage.setItem('pixelia-music-on', toggleMusic.checked);
            if (!bgMusic) return; // no hay <source> configurado todavía
            if (toggleMusic.checked){
                bgMusic.play().catch(() => {
                    /* El navegador puede bloquear autoplay hasta que
                       el usuario interactúe; no es un error crítico. */
                });
            } else {
                bgMusic.pause();
            }
        });
    }

    // Cambiar volumen
    if (volumeRange){
        volumeRange.addEventListener('input', () => {
            const value = volumeRange.value;
            localStorage.setItem('pixelia-volume', value);
            if (bgMusic) bgMusic.volume = value / 100;
        });
    }

    // Pantalla completa
    if (btnFullscreen){
        btnFullscreen.addEventListener('click', () => {
            if (!document.fullscreenElement){
                document.documentElement.requestFullscreen().catch(() => {});
                btnFullscreen.textContent = 'Desactivar';
            } else {
                document.exitFullscreen();
                btnFullscreen.textContent = 'Activar';
            }
        });
        document.addEventListener('fullscreenchange', () => {
            btnFullscreen.textContent = document.fullscreenElement ? 'Desactivar' : 'Activar';
        });
    }

    /* ============================================================
       SONIDO AL PASAR EL MOUSE SOBRE LOS BOTONES
       Coloca tu archivo en assets/audio/hover.mp3 para activarlo.
       Si el archivo no existe, simplemente no suena (sin errores).
       ============================================================ */
    const hoverSoundSrc = 'assets/audio/hover.mp3';

    document.querySelectorAll('.pixel-btn').forEach(btn => {
        btn.addEventListener('mouseenter', () => {
            try {
                const sfx = new Audio(hoverSoundSrc);
                sfx.volume = 0.3;
                sfx.play().catch(() => {});
            } catch (err) {
                /* Silencioso: el efecto de sonido es opcional */
            }
        });
    });

});