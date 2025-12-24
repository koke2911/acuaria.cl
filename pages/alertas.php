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

    <section class="alerts-list" id="alertsList">
        <div class="loading">Analizando datos históricos…</div>
    </section>
</div>

<script>
    const ID_APR = <?= (int)$id_apr ?>;
</script>
<script src="js/alertas.js"></script>

</body>
</html>
