<?php
// principal.php
session_start();
if (empty($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$id_usuario   = (int)($_SESSION['id_usuario'] ?? 0);
$rut_usuario  = $_SESSION['rut_usuario'] ?? '';
$nombre_user  = $_SESSION['nombre_usuario'] ?? '';
$id_apr       = $_SESSION['id_apr'] ?? '';
$nombre_apr   = $_SESSION['nombre_apr'] ?? '';
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>AquaIA · Principal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f6f8fb;
            --sidebar-bg: rgba(28, 32, 36, 0.90);
            --sidebar-border: rgba(255, 255, 255, 0.08);
            --sidebar-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active: linear-gradient(135deg, #0ea5e9, #0369a1);
            --text: #0d1321;
            --muted: #536175;
            --accent: #0ea5e9;
            --accent-700: #0369a1;
            --accent-300: #7dd3fc;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.14);
            --radius: 14px;
            --transition: .18s ease;
            --ff: "Plus Jakarta Sans", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: var(--ff);
            height: 100%;
            -webkit-font-smoothing: antialiased;
        }

        .app {
            min-height: 100vh;
        }

        .layout {
            display: grid;
            grid-template-columns: 270px 1fr;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--sidebar-bg);
            backdrop-filter: blur(12px);
            border-right: 1px solid var(--sidebar-border);
            box-shadow: inset 0 0 0 rgba(255, 255, 255, .04);
        }

        .s-head {
            padding: 22px;
            border-bottom: 1px solid var(--sidebar-border);
            background: rgba(255, 255, 255, .02);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            color: white;
            letter-spacing: .6px;
        }

        #btnCollapse {
            margin-left: auto;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .12);
            padding: 6px 10px;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: .2s ease;
        }

        #btnCollapse:hover {
            background: rgba(255, 255, 255, .10);
        }

        .nav-title {
            padding: 16px 22px 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .55);
            letter-spacing: .14em;
        }

        nav {
            padding-bottom: 20px;
        }

        .link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 6px 12px;
            padding: 12px 16px;
            border-radius: var(--radius);
            color: #d7e1ea;
            text-decoration: none;
            background: rgba(255, 255, 255, .04);
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .link:hover {
            background: var(--sidebar-hover);
            transform: translateX(2px);
        }

        .link.active {
            background: var(--sidebar-active);
            border-color: rgba(255, 255, 255, .2);
            color: white;
            box-shadow: 0 4px 16px rgba(14, 165, 233, .35);
            transform: translateX(2px);
        }

        .ico {
            width: 20px;
            height: 20px;
        }

        /* USER BOX */
        .userbox {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-700));
            font-weight: 700;
            color: white;
        }

        .logout {
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, .2);
            padding: 6px 12px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .logout2 {
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, .2);
            padding: 6px 12px;
            border-radius: 10px;
            color: #313439;
            text-decoration: none;
            font-size: 12px;
        }

        .logout:hover {
            background: rgba(255, 255, 255, .12);
        }

        /* COLLAPSED */
        .collapsed .layout {
            grid-template-columns: 82px 1fr;
        }

        .collapsed .label,
        .collapsed .brand,
        .collapsed .nav-title {
            display: none;
        }

        .collapsed .link {
            justify-content: center;
            padding: 12px;
        }

        /* TOPBAR */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #313439;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #969799ff;
            box-shadow: var(--shadow);
            color: #afc1caff;
        }


        .title {
            font-size: 22px;
            font-weight: 700;
            margin: 4px 0 0;
        }

        .breadcrumbs {
            font-size: 13px;
            color: #6b7685;
        }

        .actions button {
            margin-left: 6px;
        }

        .content {
            padding: 16px;
        }

        .stage {
            width: 100%;
            height: calc(100vh - 94px);
            position: relative;
        }

        iframe.frame {
            width: 100%;
            height: 100%;
            border-radius: var(--radius);
            border: 1px solid #e3e7ee;
            background: white;
            box-shadow: var(--shadow);
        }

        /* LOADER */
        .loader {
            position: absolute;
            inset: 0;
            display: none;
            place-items: center;
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .65);
            backdrop-filter: blur(6px);
        }

        .dots {
            display: flex;
            gap: 8px;
        }

        .dot {
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 1.2s infinite ease-in-out;
        }

        .dot:nth-child(2) {
            animation-delay: .15s;
        }

        .dot:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: .4;
            }

            50% {
                transform: scale(1.6);
                opacity: 1;
            }
        }
    </style>
</head>


<body>
    <div class="app" id="app">
        <div class="layout">
            <!-- ===== SIDEBAR ===== -->
            <aside class="sidebar" role="navigation" aria-label="Menú principal">
                <div class="s-head">
                    <!-- <div class="logo" aria-hidden="true"></div> -->
                    <div class="brand-wrap">
                        <div class="brand">AcuarIA</div>
                        <!-- <div class="apr"><?php echo h($nombre_apr ?: "APR " . $id_apr); ?></div> -->
                    </div>
                    <button class="collapse btn--white" style="color: white;" id="btnCollapse" type="button" title="Contraer/expandir">☰</button>
                </div>

                <div class="nav-title">Módulos</div>
                <nav>
                    <a class="link active" href="estadisticas.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route data-title="Estadísticas" title="Estadísticas">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3v18h18" />
                            <rect x="7" y="10" width="3" height="7" />
                            <rect x="12" y="6" width="3" height="11" />
                            <rect x="17" y="13" width="3" height="4" />
                        </svg>
                        <span class="label">Estadísticas</span>
                    </a>

                    <a class="link" href="prediccion_consumo.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route data-title="Predicción de consumo" title="Predicción de consumo">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 3v18h18" />
                            <path d="M19 9l-5 5-4-4-4 4" />
                        </svg>
                        <span class="label">Predicción de consumo</span>
                    </a>

                    <a class="link" href="prediccion_ganancias.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route data-title="Predicción de ganancias" title="Predicción de ganancias">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M16 8s-1.5-2-4-2-4 1.79-4 4c0 4 8 2 8 6 0 2-1.5 4-4 4s-4-2-4-2" />
                        </svg>
                        <span class="label">Predicción de ganancias</span>
                    </a>
                    <a class="link" href="prediccion_morosidad.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route data-title="Predicción de Morosidad" title="Predicción de Morosidad">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M16 8s-1.5-2-4-2-4 1.79-4 4c0 4 8 2 8 6 0 2-1.5 4-4 4s-4-2-4-2" />
                        </svg>
                        <span class="label">Predicción de Morosidad</span>
                    </a>
                    <a class="link" href="prediccion_pagos.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route data-title="Predicción de Morosidad" title="Pred-Cantidad Pago">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M16 8s-1.5-2-4-2-4 1.79-4 4c0 4 8 2 8 6 0 2-1.5 4-4 4s-4-2-4-2" />
                        </svg>
                        <span class="label">Pred-Cantidad Pagos</span>
                    </a>
                </nav>

                <div class="userbox">
                    <div class="avatar" aria-hidden="true"><?php echo strtoupper(mb_substr($nombre_user, 0, 1, 'UTF-8')); ?></div>
                    <div>
                        <div style="font-weight:600; max-width:120px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;color:white"><?php echo h($nombre_user); ?></div>
                        <div class="u-meta">RUT: <?php echo h($rut_usuario); ?></div>
                    </div>
                    <a class="logout" href="../model/logout.php" title="Cerrar sesión">Salir</a>
                </div>
            </aside>

            <!-- ===== MAIN ===== -->
            <main class="main">
                <div class="topbar">
                    <div>
                        <div class="breadcrumbs">Módulos / <strong id="crumb">Estadísticas</strong></div>
                        <h2 class="title" id="pageTitle">Estadísticas</h2>
                    </div>
                    <h1 class="apr"><?php echo h($nombre_apr ?: "APR " . $id_apr); ?></h1>
                    <div class="actions">
                        <button class="logout2" id="btnOpenTab" type="button" title="Abrir en pestaña nueva">↗ Abrir</button>
                        <button class="btn logout2" id="btnReload" type="button" title="Recargar">↻ Recargar</button>
                    </div>
                </div>


                <div class="content">
                    <div class="stage">
                        <div id="loader" class="loader" aria-hidden="true">
                            <div class="dots" aria-label="Cargando módulo">
                                <div class="dot"></div>
                                <div class="dot"></div>
                                <div class="dot"></div>
                            </div>
                        </div>
                        <iframe id="view" class="frame" title="Módulo AquaIA"
                            src="estadisticas.php?id_apr=<?php echo urlencode($id_apr); ?>"
                            referrerpolicy="same-origin" loading="eager"></iframe>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const $ = s => document.querySelector(s);
        const app = $('#app');
        const frame = $('#view');
        const loader = $('#loader');
        const title = $('#pageTitle');
        const crumb = $('#crumb');

        function showLoader(on) {
            loader.style.display = on ? 'grid' : 'none';
        }

        // Mostrar loader hasta que cargue el iframe inicial
        showLoader(true);
        frame.addEventListener('load', () => showLoader(false));

        // Navegación: cargar en iframe, marcar activo y actualizar título/breadcrumb
        document.querySelectorAll('[data-route]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const url = link.getAttribute('href');
                const ttl = link.getAttribute('data-title') || 'AquaIA';

                showLoader(true);
                frame.src = url;
                title.textContent = ttl;
                crumb.textContent = ttl;

                document.querySelectorAll('[data-route].active').forEach(a => a.classList.remove('active'));
                link.classList.add('active');

                try {
                    localStorage.setItem('aquaia:last_route', url);
                    localStorage.setItem('aquaia:last_title', ttl);
                } catch {}
            });
        });

        // Restaurar última ruta si existe
        window.addEventListener('DOMContentLoaded', () => {
            try {
                const last = localStorage.getItem('aquaia:last_route');
                const ttl = localStorage.getItem('aquaia:last_title');
                if (last) {
                    showLoader(true);
                    frame.src = last;
                    title.textContent = ttl || title.textContent;
                    crumb.textContent = ttl || crumb.textContent;
                    document.querySelectorAll('[data-route]').forEach(a => {
                        if (a.getAttribute('href') === last) a.classList.add('active');
                        else a.classList.remove('active');
                    });
                }
            } catch {}
        });

        // Acciones topbar
        $('#btnReload').addEventListener('click', () => {
            showLoader(true);
            if (frame.contentWindow) frame.contentWindow.location.reload();
            else frame.src = frame.src;
        });
        $('#btnOpenTab').addEventListener('click', () => {
            try {
                window.open(frame.src, '_blank');
            } catch {}
        });

        // Colapsar sidebar y recordar
        const btnCol = $('#btnCollapse');

        function applyCollapsed(on) {
            if (on) app.classList.add('collapsed');
            else app.classList.remove('collapsed');
        }
        btnCol.addEventListener('click', () => {
            const on = !app.classList.contains('collapsed');
            applyCollapsed(on);
            try {
                localStorage.setItem('aquaia:sidebar_collapsed', on ? '1' : '0');
            } catch {}
        });
        try {
            applyCollapsed(localStorage.getItem('aquaia:sidebar_collapsed') === '1');
        } catch {}
    </script>
</body>

</html>