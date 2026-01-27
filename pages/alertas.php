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
    <title>Alertas Predictivas | Plataforma APR</title>
    <link rel="stylesheet" href="../css/alertas.css">
</head>


<body>

    <input id="apiBase" value="<?php echo $ALERTAS_PREDICTIVAS; ?>" readonly type="hidden" />
    <input id="ID_APR" type="hidden" value="<?php echo $_SESSION["id_apr"]; ?>" readonly type="hidden" />

    <div class="container">
        <header>
            <h1>🔔 Alertas Predictivas</h1>
            <p>Identificación temprana de riesgos basada en datos reales del APR</p>
        </header>

        <section class="alerts-summary">
            <div class="summary-card" id="totalAlertas">
                <span class="number">–</span>
                <span class="label">Alertas activas</span>
            </div>
        </section>
        <section class="alerts-filters">
            <select id="filtroTipo">
                <option value="">Todos los tipos</option>
                <option value="consumo_anomalo">Consumo anómalo</option>
                <option value="morosidad">Morosidad</option>
            </select>

            <select id="filtroNivel">
                <option value="">Todos los niveles</option>
                <option value="alto">Alto</option>
                <option value="medio">Medio</option>
            </select>

            <select id="filtroDireccion">
                <option value="">↑↓ Consumo</option>
                <option value="aumento">Aumento</option>
                <option value="disminucion">Disminución</option>
            </select>

            <select id="filtroVariacion">
                <option value="">Variación %</option>
                <option value="40">≥ 40%</option>
                <option value="60">≥ 60%</option>
                <option value="80">≥ 80%</option>
            </select>

            <input type="text" id="filtroTexto" placeholder="Buscar socio o ID">
        </section>

        <section class="alerts-list" id="alertsList">
            <div class="loading">Analizando datos históricos…</div>
        </section>
    </div>


    <div id="modalHistorico" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitulo">Histórico de consumo</h3>
                <button class="modal-close" onclick="cerrarModal()">✖</button>
            </div>

            <div class="modal-body" id="modalContenido">
                <!-- contenido dinámico -->
            </div>
        </div>
    </div>



    <script>
        const ID_APR = <?= (int)$id_apr ?>;
    </script>
    <script src="js/alertas.js"></script>

</body>

</html>