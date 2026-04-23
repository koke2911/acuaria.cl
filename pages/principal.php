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
    <link rel="stylesheet" href="../css/principal.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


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
                        <div class="breadcrumbs">
                            Módulos / <strong id="crumb">Estadísticas</strong>
                        </div>
                        <h2 class="title" id="pageTitle">Estadísticas</h2>
                    </div>

                    <h1 class="apr">
                        <?php echo h($nombre_apr ?: "APR " . $id_apr); ?>
                    </h1>

                    <div class="actions">
                        <!-- DROPDOWN -->
                        <div class="dropdown">
                            <button class="btn dropdown-toggle"
                                type="button"
                                id="dropdownMenuButton"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="color: white;">
                                Alertas
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                <!-- ACTIVO -->
                                <li>
                                    <a class="dropdown-item"
                                        href="alertas.php?id_apr=<?php echo urlencode($id_apr); ?>"
                                        data-route
                                        data-title="Alertas Predictivas">
                                        🔔 Alertas Predictivas
                                    </a>
                                </li>

                                <!-- DESHABILITADOS -->
                                <li>
                                    <a class="dropdown-item"
                                        href="ranking.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route
                                        data-title="Ranking de Riesgo"
                                        disabled>
                                        🛡️ Ranking de Riesgos
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item "
                                        href="simulaciones.php?id_apr=<?php echo urlencode($id_apr); ?>" data-route
                                        data-title="Ranking de Riesgo"
                                        disabled>
                                        📊 Simulaciones
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- <button class="logout2" id="btnOpenTab" type="button" title="Abrir en pestaña nueva">
                            ↗ Abrir
                        </button> -->

                        <!-- <button class="btn logout2" id="btnReload" type="button" title="Recargar">
                            ↻ Recargar
                        </button> -->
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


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

        function moduloNoDisponible(nombre) {
            alert(`Aviso: el módulo "${nombre}" no está disponible en este momento.`);
        }
    </script>
</body>

</html>