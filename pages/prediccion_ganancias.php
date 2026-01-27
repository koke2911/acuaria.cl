<?php
include("../config/config.php");


session_start();
if (empty($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Predicción de Ganancias (Chart.js)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Fuente -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/pred_ganancias.css">
</head>

<body>
    <div class="wrap">
        <div class="head">
            <div class="brand">
                <!-- <div class="logo"></div>
                <h1 id="title">Predicción de Ganancias CLP$</h1> -->
            </div>
            <!-- <span class="pill">Dashboard</span> -->
        </div>

        <!-- Filtros -->
        <div class="card panel" style="margin-bottom:12px;">
            <input id="apiBase" value="<?php echo $API_GANANCIAS; ?>" readonly type="hidden" />
            <input id="apr" type="hidden" value="<?php echo $_SESSION["id_apr"]; ?>" />
            <div class="grid">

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

        <!-- Meta + gráfico -->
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
    <script src="js/prediccion_ganancias.js"></script>
</body>

</html>