<?php
/* ============================================================
   INICIO.PHP - Pantalla de selección de mapa
   ------------------------------------------------------------
   No se modificó ninguna lógica de sesión. Se mantiene la misma
   comprobación que ya tenías: si no hay sesión iniciada, se
   redirige a index.php (pantalla principal).
   ============================================================ */
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

$nombre = isset($_SESSION["nombre"]) ? $_SESSION["nombre"] : "Jugador";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pixelia - Selecciona un mapa</title>

<!-- Reutilizamos el mismo stylesheet del index para mantener fuentes y colores -->
<link rel="stylesheet" href="style.css">

<style>
/* ============================================================
   Estilos propios de la pantalla de mapa
   (usan las mismas variables --wood, --accent, --text ya
   definidas en style.css)
   ============================================================ */

html, body{
    overflow:auto;
    background:linear-gradient(180deg, var(--sky-top) 0%, var(--sky-mid) 60%, var(--sky-horizon) 100%);
    min-height:100vh;
}

.map-topbar{
    position:sticky;
    top:0;
    z-index:5;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:1rem 1.5rem;
    background:linear-gradient(180deg, rgba(43,29,14,.9), rgba(43,29,14,.6));
    border-bottom:4px solid var(--text-dark);
}
.map-title{
    font-family:'Press Start 2P', monospace;
    font-size:clamp(.9rem, 2.2vw, 1.4rem);
    color:var(--text-light);
    text-shadow:2px 2px 0 var(--text-dark);
}
.map-player{
    font-size:1.2rem;
    color:var(--accent-gold);
}

.btn-logout-map{
    display:inline-flex;
    align-items:center;
    gap:.5rem;
    font-family:'Press Start 2P', monospace;
    font-size:.65rem;
    color:var(--text-light);
    background:var(--accent-red);
    padding:.7rem .9rem;
    border:3px solid var(--text-dark);
    box-shadow:
        inset -3px -3px 0 rgba(0,0,0,.35),
        inset 3px 3px 0 rgba(255,255,255,.25),
        3px 3px 0 rgba(0,0,0,.4);
    text-decoration:none;
    transition:transform .12s ease, filter .2s ease;
}
.btn-logout-map:hover{
    transform:translate(-2px,-2px);
    filter:brightness(1.1);
}
.btn-logout-map:active{
    transform:translate(1px,1px);
}

/* ---------- Contenedor del mapa ---------- */
.map-wrapper{
    display:flex;
    justify-content:center;
    padding:3vh 3vw 6vh;
}

.map-panel{
    position:relative;
    width:min(900px, 94vw);
    aspect-ratio:16/10;
    background:
        radial-gradient(circle at 20% 25%, rgba(126,168,111,.35), transparent 40%),
        radial-gradient(circle at 80% 20%, rgba(126,168,111,.3), transparent 35%),
        radial-gradient(circle at 25% 80%, rgba(126,168,111,.35), transparent 40%),
        radial-gradient(circle at 82% 75%, rgba(126,168,111,.3), transparent 35%),
        linear-gradient(160deg, var(--green-mid), var(--green-deep));
    border:var(--border-pixel);
    box-shadow:
        inset 4px 4px 0 var(--wood-light),
        inset -4px -4px 0 rgba(0,0,0,.4),
        8px 8px 0 rgba(0,0,0,.35);
    clip-path:polygon(
        14px 0,calc(100% - 14px) 0,100% 14px,100% calc(100% - 14px),
        calc(100% - 14px) 100%,14px 100%,0 calc(100% - 14px),0 14px
    );
    overflow:hidden;
}

/* Rutas que conectan los pueblos (dibujadas con SVG, coordenadas en %) */
.map-panel svg.map-paths{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
}
.map-paths line{
    stroke:var(--wood-light);
    stroke-width:0.8;
    stroke-dasharray:2.2 2;
    opacity:.75;
}

/* ---------- Nodo de pueblo ---------- */
.town-node{
    position:absolute;
    transform:translate(-50%, -50%);
    display:flex;
    flex-direction:column;
    align-items:center;
    text-decoration:none;
    gap:.4rem;
    z-index:2;
}

.town-icon{
    width:56px;
    height:56px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.6rem;
    background:var(--wood-mid);
    border:3px solid var(--text-dark);
    box-shadow:
        inset -3px -3px 0 rgba(0,0,0,.35),
        inset 3px 3px 0 rgba(255,255,255,.2),
        3px 3px 0 rgba(0,0,0,.4);
    transition:transform .15s ease, filter .2s ease, box-shadow .15s ease;
}
.town-node:hover .town-icon{
    transform:translateY(-4px) scale(1.08);
    filter:brightness(1.15);
    box-shadow:
        inset -3px -3px 0 rgba(0,0,0,.35),
        inset 3px 3px 0 rgba(255,255,255,.25),
        5px 6px 0 rgba(0,0,0,.45);
}
.town-node:active .town-icon{
    transform:translateY(1px) scale(.97);
}

.town-label{
    font-family:'Press Start 2P', monospace;
    font-size:.62rem;
    color:var(--text-light);
    text-align:center;
    text-shadow:2px 2px 0 var(--text-dark);
    white-space:nowrap;
}

/* Colores distintos por pueblo, mismo lenguaje visual que los botones del menú */
.town-peak .town-icon{ background:var(--slate); }
.town-sentosa .town-icon{ background:var(--accent-blue); }
.town-pochinok .town-icon{ background:var(--accent-green); }
.town-factori .town-icon{ background:var(--accent-grey); }
.town-clocktower .town-icon{ background:var(--accent-gold); color:var(--text-dark); }

@media (max-width:600px){
    .town-icon{ width:44px; height:44px; font-size:1.3rem; }
    .town-label{ font-size:.5rem; }
}
</style>
</head>
<body>

<!-- ============================================================
     BARRA SUPERIOR: nombre del jugador + cerrar sesión
     ============================================================ -->
<header class="map-topbar">
    <div>
        <div class="map-title">Selecciona un mapa</div>
        <div class="map-player">👤 <?php echo htmlspecialchars($nombre); ?></div>
    </div>

    <a href="logout.php" class="btn-logout-map">
        <span>🚪</span><span>Cerrar sesión</span>
    </a>
</header>

<!-- ============================================================
     MAPA CON LOS PUEBLOS
     Cada pueblo es un enlace directo a su archivo .php
     ============================================================ -->
<div class="map-wrapper">
    <div class="map-panel">

        <!-- Rutas punteadas que conectan los pueblos con Clock Tower (nodo central) -->
        <svg class="map-paths" viewBox="0 0 100 100" preserveAspectRatio="none">
            <line x1="50" y1="45" x2="15" y2="20"></line>
            <line x1="50" y1="45" x2="80" y2="15"></line>
            <line x1="50" y1="45" x2="20" y2="78"></line>
            <line x1="50" y1="45" x2="82" y2="72"></line>
        </svg>

        <a href="peak.html" class="town-node town-peak" style="left:15%; top:20%;">
            <div class="town-icon">⛰️</div>
            <div class="town-label">Peak</div>
        </a>

        <a href="sentosa.php" class="town-node town-sentosa" style="left:80%; top:15%;">
            <div class="town-icon">🏝️</div>
            <div class="town-label">Sentosa</div>
        </a>

        <a href="clocktower.php" class="town-node town-clocktower" style="left:50%; top:45%;">
            <div class="town-icon">🕰️</div>
            <div class="town-label">Clock Tower</div>
        </a>

        <a href="pochinok.php" class="town-node town-pochinok" style="left:20%; top:78%;">
            <div class="town-icon">🏘️</div>
            <div class="town-label">Pochinok</div>
        </a>

        <a href="factori.php" class="town-node town-factori" style="left:82%; top:72%;">
            <div class="town-icon">🏭</div>
            <div class="town-label">Factori</div>
        </a>

    </div>
</div>

</body>
</html>