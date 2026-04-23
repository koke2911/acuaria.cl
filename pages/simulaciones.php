<?php
include("../config/config.php");

session_start();
if (empty($_SESSION['id_usuario'])) {
    header('Location: views/login.html');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Simulador APR | Plataforma</title>
    <link rel="stylesheet" href="../css/simulaciones.css">
</head>

<body>

    <input id="apiBase" value="<?php echo $SIMULACIONES; ?>" readonly type="hidden" />
    <input id="ID_APR" type="hidden" value="<?php echo $_SESSION["id_apr"]; ?>" />

    <div class="container">

        <div id="loading" class="loading hidden">
            <div class="spinner"></div>
            <p>Calculando escenario...</p>
        </div>

        <header>
            <div class="header-top">
                <h1>🧠 Simulador Estratégico APR</h1>
                <button class="info-btn" onclick="openInfo()">ⓘ</button>
            </div>
            <p>Planificación financiera basada en escenarios</p>
        </header>

        <!-- CONTROLES -->
        <section class="sim-controls">

            <div class="control">
                <label>Morosidad (%)</label>
                <input type="range" id="morosidad" min="-50" max="50" value="0">
                <div class="value" id="morosidadVal">0%</div>
            </div>

            <div class="control">
                <label>Consumo (%)</label>
                <input type="range" id="consumo" min="-50" max="50" value="0">
                <span id="consumoVal">0%</span>
            </div>

            <div class="control">
                <label>Tarifa (%)</label>
                <input type="range" id="tarifa" min="-50" max="50" value="0">
                <span id="tarifaVal">0%</span>
            </div>

            <div class="control">
                <label>Regularización (%)</label>
                <input type="range" id="regularizacion" min="0" max="100" value="0">
                <span id="regularizacionVal">0%</span>
            </div>



        </section>

        <!-- BOTONES RÁPIDOS -->
        <section class="sim-presets">
            <button onclick="preset('morosidad')">📉 Morosidad +10%</button>
            <button onclick="preset('invierno')">❄️ Consumo -8%</button>
            <button onclick="preset('tarifa')">💰 Tarifa +5%</button>
            <button onclick="preset('recuperacion')">🚀 Regularización 20%</button>
            <button onclick="limpiar()">🧹 Resetear</button>
        </section>

        <!-- RESULTADOS -->
        <section class="sim-result">

            <div class="kpis">
                <div class="kpi">
                    <span>Base</span>
                    <h3 id="base">$0</h3>
                </div>
                <div class="kpi">
                    <span>Simulado</span>
                    <h3 id="simulado">$0</h3>
                </div>
                <div class="kpi">
                    <span>Impacto</span>
                    <h3 id="impacto">$0</h3>
                </div>
                <div class="kpi">
                    <span>% Impacto</span>
                    <h3 id="impacto_pct">0%</h3>
                </div>
            </div>

            <table id="tabla">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Base</th>
                        <th>Simulado</th>
                        <th>Δ</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

        </section>
        
        <div id="infoModal" class="modal hidden">
            <div class="modal-content">
                <span class="close" onclick="closeInfo()">×</span>
    
                <h2>📘 ¿Cómo funciona el simulador?</h2>
    
                <h3>🔢 Variables</h3>
                <ul>
                    <li><b>Morosidad (%)</b>: Aumenta o disminuye la deuda pendiente. Más morosidad = menos ingresos.</li>
                    <li><b>Consumo (%)</b>: Variación en el uso de agua. Impacta directamente en la facturación.</li>
                    <li><b>Tarifa (%)</b>: Ajuste en el valor cobrado por consumo.</li>
                    <li><b>Regularización (%)</b>: Recuperación de deuda morosa mediante pagos atrasados o convenios.</li>
                </ul>
    
                <h3>⚙️ ¿Qué hace el sistema?</h3>
                <ul>
                    <li>Analiza ingresos históricos del APR</li>
                    <li>Proyecta ingresos futuros (modelo predictivo)</li>
                    <li>Aplica los cambios definidos en los controles</li>
                    <li>Calcula impacto económico mensual</li>
                </ul>
    
                <h3>📊 ¿Cómo interpretar?</h3>
                <ul>
                    <li><b>Base</b>: Escenario sin cambios</li>
                    <li><b>Simulado</b>: Resultado con tus ajustes</li>
                    <li><b>Impacto</b>: Diferencia entre ambos</li>
                </ul>
    
                <h3>⚠️ Consideraciones</h3>
                <ul>
                    <li>Los resultados son estimaciones</li>
                    <li>No reemplaza análisis financiero real</li>
                    <li>Útil para planificación y toma de decisiones</li>
                </ul>
    
            </div>
        </div>

    </div>

    <script src="js/simulaciones.js"></script>

</body>

</html>