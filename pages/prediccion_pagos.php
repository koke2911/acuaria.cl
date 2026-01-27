<?php
include("../config/config.php");
session_start();
if (empty($_SESSION['id_usuario'])) {
    header('Location: views/login.html');
    exit();
}

// URL del endpoint de pagos (puedes definir $API_PAGOS en tu config).
$API_PAGOS_URL = isset($API_PAGOS) && $API_PAGOS
    ? rtrim($API_PAGOS, "/")                     // p.ej. https://aquaia.gestionapr.cl/predicciones/pagos
    : "http://127.0.0.1:5000/predicciones/pagos";

$id_apr_sesion = isset($_SESSION["id_apr"]) ? (int)$_SESSION["id_apr"] : 7;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>AquaIA · Predicción de Pagos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/pred_pagos.css">

</head>

<body>
    <div class="wrap">
        <div class="head">
            <div class="brand">
                <!-- <h1 id="title">Predicción de Pagos</h1> -->
            </div>
            <span class="chip chip--accent">AquaIA · Dashboard</span>
        </div>

        <!-- Panel de filtros -->
        <div class="card panel" style="margin-bottom:12px;">
            <input id="apiBase" value="<?php echo htmlspecialchars($API_PAGOS_URL, ENT_QUOTES, 'UTF-8'); ?>" type="hidden" />
            <div class="grid">
                <div>
                    <label for="apr">ID del APR</label>
                    <input id="apr" type="number" value="<?php echo (int)$id_apr_sesion; ?>" readonly />
                </div>
                <div>
                    <label for="socio">ID del Socio (opcional)</label>
                    <input id="socio" type="number" placeholder="ej: 1851" />
                </div>
                <div>
                    <label for="periods">Meses a proyectar</label>
                    <input id="periods" type="number" value="8" />
                </div>
                <div>
                    <label for="startMode">Inicio de proyección</label>
                    <select id="startMode">
                        <option value="default">Siguiente al último histórico (por defecto)</option>
                        <option value="now">Desde ahora (mes actual)</option>
                    </select>
                </div>
                <div style="display:none">
                    <label for="startDate">Fecha específica (YYYY-MM-DD)</label>
                    <input id="startDate" type="date" placeholder="YYYY-MM-DD" />
                </div>
                <div class="checkbox">
                    <input id="includeFitted" type="checkbox" />
                    <label for="includeFitted">Incluir histórico (fitted) si el inicio cae dentro del histórico</label>
                </div>
                <div class="actions">
                    <button id="btn" class="btn">Actualizar gráfico</button>
                </div>
            </div>
        </div>

        <!-- Meta (infobar) + gráfico -->
        <div class="card">
            <div class="infobar-wrap">
                <div id="metaBar" class="infobar"></div>
                <div id="loadingBar" style="display:flex; gap:6px; min-width:28px;"></div>
            </div>
            <div class="chart-wrap">
                <canvas id="chart"></canvas>
                <div id="err" class="error" style="margin-top:8px;"></div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/prediccion_pagos.js"></script>
</body>

</html>