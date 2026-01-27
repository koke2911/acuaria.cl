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
    <title>AquaIA · Estadísticas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/estadisticas.css">
</head>

<body>
    <div class="wrap">
        <div class="head">
            <div class="brand">
                <!-- Logo HiDPI -->
            </div>
        </div>

        <!-- Filtros -->
        <div class="card panel" aria-label="Filtros">
            <input id="apiBase" value="<?php echo $API_ESTADISTICA; ?>" readonly type="hidden" />
            <input id="apr" type="hidden" value="<?php echo $_SESSION["id_apr"]; ?>" />
            <div class="grid">

                <div>
                    <label for="socio">ID Socio (opcional)</label>
                    <input id="socio" type="number" placeholder="ej: 1851" />
                </div>
                <div>
                    <label for="from">Desde (YYYY-MM-DD)</label>
                    <input id="from" type="date" />
                </div>
                <div>
                    <label for="to">Hasta (YYYY-MM-DD)</label>
                    <input id="to" type="date" />
                </div>
                <div style="display:flex; align-items:end;">
                    <button id="btn" class="btn">Actualizar</button>
                </div>
                <div class="muted" id="meta" style="display:flex; align-items:end;"></div>
                <div id="loading" style="display:flex; align-items:end; gap:6px;"></div>
            </div>
            <div id="err" class="error" role="alert"></div>
        </div>

        <!-- Infobar -->
        <div class="card" style="margin-top:12px;">
            <div class="infobar-wrap">
                <div id="metaBar" class="infobar" title="Contexto"></div>
                <div id="loadingBar" style="display:flex; gap:6px; min-width:28px;"></div>
            </div>
        </div>

        <!-- KPIs -->
        <div class="kpis" aria-label="Indicadores clave">
            <div class="kpi">
                <div class="label">Variación mensual (MoM) · Total</div>
                <div class="value" id="kpi_mom_total">—</div>
            </div>
            <div class="kpi">
                <div class="label">Variación anual (YoY) · Total</div>
                <div class="value" id="kpi_yoy_total">—</div>
            </div>
            <div class="kpi">
                <div class="label">Ticket promedio (último mes)</div>
                <div class="value" id="kpi_ticket">—</div>
            </div>
            <div class="kpi">
                <div class="label">Meses promedio en mora (Top 10)</div>
                <div class="value" id="kpi_pend_meses_prom">—</div>
            </div>
        </div>

        <!-- Charts fila 1 -->
        <div class="row2">
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Total mensual (CLP)</div>
                <div class="chart-box"><canvas id="chartTotal"></canvas></div>
            </div>
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Distribución por tarifa</div>
                <div class="chart-box"><canvas id="chartTarifa"></canvas></div>
            </div>
        </div>

        <!-- Charts fila 2 -->
        <div class="row2" style="margin-top:12px;">
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Ticket promedio mensual (CLP por socio)</div>
                <div class="chart-box"><canvas id="chartTicket"></canvas></div>
            </div>
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Estacionalidad (promedio por mes calendario)</div>
                <div class="chart-box"><canvas id="chartEstacionalidad"></canvas></div>
            </div>
        </div>

        <!-- KPIs Morosidad -->
        <div class="kpis" aria-label="Morosidad">
            <div class="kpi">
                <div class="label">Deuda pendiente total (periodo)</div>
                <div class="value" id="kpi_pend_total">—</div>
            </div>
            <div class="kpi">
                <div class="label">Tasa de morosidad (periodo)</div>
                <div class="value" id="kpi_pend_tasa">—</div>
            </div>
            <div class="kpi">
                <div class="label">Morosos únicos (último mes)</div>
                <div class="value" id="kpi_pend_morosos">—</div>
            </div>
        </div>

        <!-- Charts Morosidad -->
        <div class="row2" style="margin-top:12px;">
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Deuda pendiente mensual (CLP)</div>
                <div class="chart-box"><canvas id="chartPend"></canvas></div>
            </div>
            <div class="card chartC">
                <div class="muted" style="margin-bottom:8px;">Pagado vs Pendiente (CLP por mes)</div>
                <div class="chart-box"><canvas id="chartStack"></canvas></div>
            </div>
        </div>

        <!-- Top tablas -->
        <div class="card panel" style="margin-top:12px;">
            <div class="muted" style="margin-bottom:10px;">Top 5 socios por ingresos (Pagado)</div>
            <div style="overflow:auto;">
                <table id="tablaTop">
                    <thead>
                        <tr>
                            <th>Socio</th>
                            <th>ID</th>
                            <th>Total (CLP)</th>
                            <th>Consumo (m³)</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="card panel" style="margin-top:12px;">
            <div class="muted" style="margin-bottom:10px;">Top 10 deudores (Pendiente)</div>
            <div style="overflow:auto;">
                <table id="tablaDeudores">
                    <thead>
                        <tr>
                            <th>Socio</th>
                            <th>ID</th>
                            <th>Pendiente (CLP)</th>
                            <th>Consumo (m³)</th>
                            <th>Meses en mora</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/estadisticas.js"></script>
</body>

</html>