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
    <title>Ranking de Riesgo | Plataforma APR</title>
    <link rel="stylesheet" href="../css/alertas.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .dashboard {
            padding: 30px;
            max-width: 1400px;
            margin: auto;
        }

        /* HEADER */
        .header-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .header-box h2 {
            margin: 0 0 10px 0;
        }

        /* CARDS RESUMEN */
        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 220px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card h3 {
            font-size: 14px;
            color: #777;
            margin: 0 0 10px 0;
        }

        .card span {
            font-size: 28px;
            font-weight: bold;
        }

        /* TABS */
        .tabs {
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 10px 15px;
            border: none;
            background: #ddd;
            cursor: pointer;
            margin-right: 5px;
            border-radius: 5px;
        }

        .tab-btn.active {
            background: #2c7be5;
            color: white;
        }

        /* TABLE */
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f0f2f5;
        }

        /* BADGES */
        .badge {
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 12px;
            color: white;
        }

        .CRITICO {
            background: #d90429;
        }

        .ALTO {
            background: #f77f00;
        }

        .MEDIO {
            background: #fcbf49;
            color: black;
        }

        .BAJO {
            background: #2a9d8f;
        }

        /* BARRA SCORE */
        .bar-container {
            width: 100%;
            background: #eee;
            border-radius: 5px;
            height: 8px;
            margin-top: 5px;
        }

        .bar {
            height: 8px;
            border-radius: 5px;
        }

        .danger {
            background: #d90429;
        }

        .warning {
            background: #f77f00;
        }

        .normal {
            background: #2a9d8f;
        }

        /* FILTROS */
        .filtros {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filtros input,
        .filtros select {
            padding: 6px;
        }

        .loading {
            text-align: center;
            padding: 30px;
            font-weight: bold;
        }

        .clickable {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .clickable:hover {
            transform: translateY(-3px);
            box-shadow: 0px 6px 14px rgba(0, 0, 0, 0.12);
        }

        .card.active-card {
            border: 2px solid #2c7be5;
        }

        /* POPUP AYUDA */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal {
            background: white;
            width: 700px;
            max-width: 95%;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            animation: fadeIn 0.2s ease-in-out;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal h3 {
            margin-top: 0;
        }

        .modal-close {
            float: right;
            cursor: pointer;
            font-weight: bold;
            font-size: 18px;
        }

        .btn-ayuda {
            background: #2c7be5;
            border: none;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-ayuda:hover {
            background: #1a5ed8;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .icono-detalle {
            cursor: pointer;
            font-size: 18px;
            transition: transform 0.2s ease;
        }

        .icono-detalle:hover {
            transform: scale(1.2);
        }

        /* ====== AJUSTE SOLO POPUP DETALLE ====== */
        .modal-detalle-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .modal-detalle-sub {
            font-size: 13px;
            color: #666;
            margin-top: -6px;
            margin-bottom: 16px;
        }

        .detalle-tabs {
            display: flex;
            gap: 8px;
            margin: 10px 0 15px 0;
            flex-wrap: wrap;
        }

        .detalle-tab {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: #f7f7f7;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        .detalle-tab.active {
            background: #2c7be5;
            border-color: #2c7be5;
            color: #fff;
        }

        .detalle-kpis {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 10px 0 15px 0;
        }

        .detalle-kpi {
            flex: 1;
            min-width: 180px;
            background: #f7f9fc;
            border: 1px solid #e6edf7;
            border-radius: 10px;
            padding: 12px;
        }

        .detalle-kpi .label {
            font-size: 12px;
            color: #666;
        }

        .detalle-kpi .value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 6px;
        }

        .badge-estado {
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            color: #fff;
            display: inline-block;
        }

        .badge-ok {
            background: #2a9d8f;
        }

        .badge-bad {
            background: #d90429;
        }

        .detalle-note {
            font-size: 12px;
            color: #777;
            margin-top: 12px;
        }

        .detalle-empty {
            padding: 14px;
            background: #fff7e6;
            border: 1px solid #ffe0a6;
            border-radius: 10px;
            color: #7a5a00;
            font-size: 13px;
        }

        /* ====== FIN AJUSTE SOLO POPUP DETALLE ====== */
    </style>
</head>

<body>

    <input id="apiBase" value="<?php echo $RANKING; ?>" readonly type="hidden" />
    <input id="ID_APR" type="hidden" value="<?php echo $_SESSION["id_apr"]; ?>" readonly type="hidden" />

    <div class="dashboard">

        <div class="header-box">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2>📊 Ranking Inteligente de Riesgo APR</h2>
                <button class="btn-ayuda" onclick="abrirAyuda()">❓ ¿Qué significa esto?</button>
            </div>
            <p>
                Este módulo identifica socios con mayor riesgo financiero o comportamiento irregular
                considerando morosidad, variación de consumo y estabilidad histórica.
            </p>

            <strong>Escala de riesgo:</strong><br><br>
            <span class="badge CRITICO">CRÍTICO</span>
            <span class="badge ALTO">ALTO</span>
            <span class="badge MEDIO">MEDIO</span>
            <span class="badge BAJO">BAJO</span>
        </div>

        <!-- RESUMEN -->
        <div class="cards">
            <div class="card clickable" onclick="filtrarPor('CRITICO')">
                <h3>Socios Críticos</h3>
                <span id="criticos">0</span>
            </div>

            <div class="card clickable" onclick="filtrarPor('ALTO')">
                <h3>Socios Alto Riesgo</h3>
                <span id="altos">0</span>
            </div>

            <div class="card clickable" onclick="filtrarPor('CAIDAS')">
                <h3>Caídas Extremas</h3>
                <span id="caidas">0</span>
            </div>

            <div class="card clickable" onclick="resetRanking()">
                <h3>Riesgo Promedio APR</h3>
                <span id="promedio">0</span>
            </div>
        </div>


        <!-- FILTROS -->
        <div class="filtros">
            <label>Buscar socio:</label>
            <input type="text" id="buscar" placeholder="Nombre...">

            <label>Filtrar riesgo:</label>
            <select id="filtroRiesgo">
                <option value="">Todos</option>
                <option value="CRITICO">CRITICO</option>
                <option value="ALTO">ALTO</option>
                <option value="MEDIO">MEDIO</option>
                <option value="BAJO">BAJO</option>
            </select>
        </div>

        <!-- TABS -->
        <div class="tabs">
            <button class="tab-btn active" onclick="cambiarTab(event,'ranking_combinado')">Ranking Total</button>
            <button class="tab-btn" onclick="cambiarTab(event,'top_morosidad')">Top Morosidad</button>
            <button class="tab-btn" onclick="cambiarTab(event,'top_caidas_consumo')">Top Caídas</button>
            <button class="tab-btn" onclick="cambiarTab(event,'socios_mas_inestables')">Más Inestables</button>
        </div>

        <div id="tablaContainer"></div>

    </div>

    <script>
        const apiBase = document.getElementById("apiBase").value;
        const idApr = document.getElementById("ID_APR").value;

        let ordenActual = {
            columna: null,
            asc: false
        };

        let rankingData = {};
        let tabActual = "ranking_combinado";

        async function cargarRanking() {

            document.getElementById("tablaContainer").innerHTML =
                "<div class='loading'>Cargando ranking...</div>";

            const response = await fetch(apiBase, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    id_apr: idApr
                })
            });

            const data = await response.json();

            rankingData = data.ranking;

            generarResumen(rankingData.ranking_combinado);
            renderTabla(tabActual);
        }

        function generarResumen(lista) {

            let criticos = lista.filter(s => s.nivel_riesgo === "CRITICO").length;
            let altos = lista.filter(s => s.nivel_riesgo === "ALTO").length;
            let caidas = lista.filter(s => s.variacion_negativa >= 95).length;
            let promedio = (
                lista.reduce((acc, s) => acc + s.score_total, 0) / lista.length
            ).toFixed(2);

            document.getElementById("criticos").innerText = criticos;
            document.getElementById("altos").innerText = altos;
            document.getElementById("caidas").innerText = caidas;
            document.getElementById("promedio").innerText = promedio;

            let promedioValor = parseFloat(promedio);

            let cardPromedio = document.querySelectorAll(".card")[3];

            cardPromedio.classList.remove("CRITICO", "ALTO", "MEDIO", "BAJO");

            if (promedioValor >= 0.75) {
                cardPromedio.style.borderLeft = "6px solid #d90429";
            } else if (promedioValor >= 0.5) {
                cardPromedio.style.borderLeft = "6px solid #f77f00";
            } else {
                cardPromedio.style.borderLeft = "6px solid #2a9d8f";
            }

        }

        function cambiarTab(event, tipo) {
            document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
            event.target.classList.add("active");
            tabActual = tipo;
            renderTabla(tipo);
        }

        function renderTabla(tipo) {

            let lista = rankingData[tipo];

            let filtroTexto = document.getElementById("buscar").value.toLowerCase();
            let filtroRiesgo = document.getElementById("filtroRiesgo").value;

            lista = lista.filter(s =>
                s.nombre.toLowerCase().includes(filtroTexto) &&
                (filtroRiesgo === "" || s.nivel_riesgo === filtroRiesgo)
            );

            if (ordenActual.columna) {

                lista.sort((a, b) => {
                    if (ordenActual.asc) {
                        return a[ordenActual.columna] - b[ordenActual.columna];
                    } else {
                        return b[ordenActual.columna] - a[ordenActual.columna];
                    }
                });

            }


            let html = `
    <table>
    <thead>
        <tr>
            <th>Detalle</th>
            <th>Socio</th>
            <th>Riesgo</th>
            <th onclick="ordenar('score_total')" style="cursor:pointer">Score Total ⬍</th>
            <th onclick="ordenar('score_morosidad')" style="cursor:pointer">Morosidad ⬍</th>
            <th onclick="ordenar('variacion_consumo_pct')" style="cursor:pointer">Variación % ⬍</th>
            <th onclick="ordenar('variabilidad_m3')" style="cursor:pointer">Variabilidad m³ ⬍</th>
        </tr>
    </thead>
    <tbody>`;

            lista.forEach(s => {

                let colorBar =
                    s.score_total >= 0.75 ? "danger" :
                    s.score_total >= 0.5 ? "warning" :
                    "normal";

                html += `
        <tr>
            <td>
                <span class="icono-detalle" title="Ver consumo/pagos"
                    onclick="verDetalle(${s.id_socio}, '${(s.nombre||"").replace(/'/g,"\\'")}')">📈</span>
            </td>
            <td>${s.nombre}</td>
            <td><span class="badge ${s.nivel_riesgo}">
                ${s.nivel_riesgo}
            </span></td>
            <td>
                ${(s.score_total * 100).toFixed(1)}%
                <div class="bar-container">
                    <div class="bar ${colorBar}" 
                         style="width:${s.score_total*100}%"></div>
                </div>
            </td>
            <td>${s.score_morosidad}</td>
            <td>${s.variacion_consumo_pct}%</td>
            <td>${s.variabilidad_m3}</td>
        </tr>`;
            });

            html += "</tbody></table>";

            document.getElementById("tablaContainer").innerHTML = html;
        }

        function filtrarPor(tipo) {

            document.querySelectorAll(".card").forEach(c => c.classList.remove("active-card"));
            event.currentTarget.classList.add("active-card");

            let lista = rankingData.ranking_combinado;

            if (tipo === "CRITICO") {
                lista = lista.filter(s => s.nivel_riesgo === "CRITICO");
            }

            if (tipo === "ALTO") {
                lista = lista.filter(s => s.nivel_riesgo === "ALTO");
            }

            if (tipo === "CAIDAS") {
                lista = lista.filter(s => s.variacion_negativa >= 95);
            }

            renderTablaPersonalizada(lista);
        }

        function renderTablaPersonalizada(lista) {

            let html = `
    <table>
        <thead>
            <tr>
                <th>Detalle</th>
                <th>Socio</th>
                <th>Riesgo</th>
                <th onclick="ordenar('score_total')" style="cursor:pointer">Score Total ⬍</th>
                <th onclick="ordenar('score_morosidad')" style="cursor:pointer">Morosidad ⬍</th>
                <th onclick="ordenar('variacion_consumo_pct')" style="cursor:pointer">Variación % ⬍</th>
                <th onclick="ordenar('variabilidad_m3')" style="cursor:pointer">Variabilidad m³ ⬍</th>
            </tr>
        </thead>
        <tbody>
    `;

            lista.forEach(s => {

                let colorBar =
                    s.score_total >= 0.75 ? "danger" :
                    s.score_total >= 0.5 ? "warning" :
                    "normal";

                html += `
        <tr>
            <td>
                <span class="icono-detalle" title="Ver consumo/pagos"
                    onclick="verDetalle(${s.id_socio}, '${(s.nombre||"").replace(/'/g,"\\'")}')">📈</span>
            </td>
            <td>${s.nombre}</td>
            <td><span class="badge ${s.nivel_riesgo}">${s.nivel_riesgo}</span></td>
            <td>
                ${(s.score_total * 100).toFixed(1)}%
                <div class="bar-container">
                    <div class="bar ${colorBar}" style="width:${s.score_total*100}%"></div>
                </div>
            </td>
            <td>${s.score_morosidad}</td>
            <td>${s.variacion_consumo_pct}%</td>
            <td>${s.variabilidad_m3}</td>
        </tr>
        `;
            });

            html += "</tbody></table>";

            document.getElementById("tablaContainer").innerHTML = html;
        }

        function resetRanking() {
            document.querySelectorAll(".card").forEach(c => c.classList.remove("active-card"));
            renderTabla("ranking_combinado");
        }

        function ordenar(columna) {

            if (ordenActual.columna === columna) {
                ordenActual.asc = !ordenActual.asc;
            } else {
                ordenActual.columna = columna;
                ordenActual.asc = false;
            }

            renderTabla(tabActual);
        }

        document.getElementById("buscar").addEventListener("input", () => renderTabla(tabActual));
        document.getElementById("filtroRiesgo").addEventListener("change", () => renderTabla(tabActual));

        cargarRanking();

        function abrirAyuda() {
            document.getElementById("modalAyuda").style.display = "flex";
        }

        function cerrarAyuda() {
            document.getElementById("modalAyuda").style.display = "none";
        }

        window.onclick = function(event) {
            const modal = document.getElementById("modalAyuda");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }

        /* ====== AJUSTE SOLO POPUP DETALLE (JS) ====== */
        let detalleTabActiva = "consumo";

        function abrirDetalleModal(nombre) {
            document.getElementById("modalDetalle").style.display = "flex";
            document.getElementById("tituloDetalle").innerText = "Histórico de " + nombre;
            detalleTabActiva = "consumo";
            pintarTabsDetalle();
        }

        function pintarTabsDetalle() {
            const t1 = document.getElementById("tabConsumo");
            const t2 = document.getElementById("tabPagos");
            if (!t1 || !t2) return;
            t1.classList.toggle("active", detalleTabActiva === "consumo");
            t2.classList.toggle("active", detalleTabActiva === "pagos");
        }

        function cambiarDetalleTab(tab) {
            detalleTabActiva = tab;
            pintarTabsDetalle();
            // vuelves a renderizar con lo último cargado
            renderDetalleContenido(window.__detalleCache || {
                consumo: [],
                pagos: []
            });
        }

        function fmtNumero(n) {
            const num = Number(n);
            if (Number.isNaN(num)) return (n ?? "");
            return num.toLocaleString("es-CL");
        }

        function resumenConsumo(consumo) {
            if (!consumo || consumo.length === 0) return {
                ultimo: null,
                prom: null
            };
            const vals = consumo.map(c => Number(c.consumo)).filter(v => !Number.isNaN(v));
            if (vals.length === 0) return {
                ultimo: null,
                prom: null
            };
            const ultimo = vals[vals.length - 1];
            const prom = vals.reduce((a, b) => a + b, 0) / vals.length;
            return {
                ultimo,
                prom
            };
        }

        function resumenPagos(pagos) {
            if (!pagos || pagos.length === 0) return {
                pagados: 0,
                noPagados: 0
            };
            let pagados = 0,
                noPagados = 0;
            pagos.forEach(p => (p.pagado ? pagados++ : noPagados++));
            return {
                pagados,
                noPagados
            };
        }

        function renderDetalleContenido(detalle) {
            const consumo = detalle.consumo || [];
            const pagos = detalle.pagos || [];

            const rC = resumenConsumo(consumo);
            const rP = resumenPagos(pagos);

            const kpisHtml = `
                <div class="detalle-kpis">
                    <div class="detalle-kpi">
                        <div class="label">Último consumo (m³)</div>
                        <div class="value">${rC.ultimo === null ? "-" : fmtNumero(rC.ultimo)}</div>
                    </div>
                    <div class="detalle-kpi">
                        <div class="label">Promedio período (m³)</div>
                        <div class="value">${rC.prom === null ? "-" : fmtNumero(rC.prom.toFixed(2))}</div>
                    </div>
                    <div class="detalle-kpi">
                        <div class="label">Pagos (período)</div>
                        <div class="value">
                            <span class="badge-estado badge-ok">Pagados: ${rP.pagados}</span>
                            &nbsp;
                            <span class="badge-estado badge-bad">Impagos: ${rP.noPagados}</span>
                        </div>
                    </div>
                </div>
            `;

            let bodyHtml = "";

            if (detalleTabActiva === "consumo") {
                if (consumo.length === 0) {
                    bodyHtml = `<div class="detalle-empty">Sin datos de consumo para este socio.</div>`;
                } else {
                    bodyHtml = `
                        <h4>📊 Consumo últimos meses</h4>
                        <table>
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Consumo (m³)</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${consumo.map(c => `
                                    <tr>
                                        <td>${c.mes ?? "-"}</td>
                                        <td>${fmtNumero(c.consumo)}</td>
                                    </tr>
                                `).join("")}
                            </tbody>
                        </table>
                        <div class="detalle-note">* El consumo está expresado en m³ según registros históricos.</div>
                    `;
                }
            } else {
                if (pagos.length === 0) {
                    bodyHtml = `<div class="detalle-empty">Sin historial de pagos para este socio.</div>`;
                } else {
                    bodyHtml = `
                        <h4>💳 Historial de Pagos</h4>
                        <table>
                            <thead>
                                <tr>
                                    <th>Mes</th>
                                    <th>Estado</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${pagos.map(p => `
                                    <tr>
                                        <td>${p.mes ?? "-"}</td>
                                        <td>${p.pagado ? `<span class="badge-estado badge-ok">Pagado</span>` : `<span class="badge-estado badge-bad">No pagado</span>`}</td>
                                        <td>${fmtNumero(p.total)}</td>
                                    </tr>
                                `).join("")}
                            </tbody>
                        </table>
                        <div class="detalle-note">* “Total” corresponde al monto registrado para el período (si aplica).</div>
                    `;
                }
            }

            document.getElementById("detalleContenido").innerHTML = `
                ${kpisHtml}
                <div class="detalle-tabs">
                    <button id="tabConsumo" class="detalle-tab" onclick="cambiarDetalleTab('consumo')">📊 Consumo</button>
                    <button id="tabPagos" class="detalle-tab" onclick="cambiarDetalleTab('pagos')">💳 Pagos</button>
                </div>
                ${bodyHtml}
            `;

            pintarTabsDetalle();
        }

        async function verDetalle(idSocio, nombre) {
            abrirDetalleModal(nombre);

            document.getElementById("detalleContenido").innerHTML = "Cargando información...";

            try {
                const response = await fetch(apiBase, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        id_apr: idApr,
                        id_socio_detalle: idSocio
                    })
                });

                const data = await response.json();

                if (data.error) {
                    document.getElementById("detalleContenido").innerHTML = `<div class="detalle-empty">${data.error}</div>`;
                    return;
                }

                const detalle = (data.detalle) ? data.detalle : {
                    consumo: [],
                    pagos: []
                };
                window.__detalleCache = detalle; // cache para alternar tabs sin re-fetch
                renderDetalleContenido(detalle);

            } catch (error) {
                document.getElementById("detalleContenido").innerHTML =
                    `<div class="detalle-empty">Error al cargar historial</div>`;
            }
        }

        function cerrarDetalle() {
            document.getElementById("modalDetalle").style.display = "none";
        }
        /* ====== FIN AJUSTE SOLO POPUP DETALLE (JS) ====== */
    </script>

    <!-- MODAL EXPLICATIVO -->
    <div class="modal-overlay" id="modalAyuda">
        <div class="modal">
            <span class="modal-close" onclick="cerrarAyuda()">✖</span>

            <h3>📘 Explicación del Ranking de Riesgo</h3>

            <p>
                Este módulo permite identificar socios con mayor probabilidad de generar
                riesgo financiero para el APR.
            </p>

            <hr>

            <h4>🔢 Score Total</h4>
            <p>
                Es el nivel global de riesgo del socio (escala 0 a 1).
                Mientras más cercano a 1, mayor probabilidad de problema financiero.
            </p>

            <h4>💳 Score Morosidad</h4>
            <p>
                Probabilidad estimada de atraso en pagos según comportamiento histórico.
            </p>

            <h4>📉 Variación %</h4>
            <p>
                Cambio porcentual del consumo actual respecto al promedio de los últimos 6 meses.
                Caídas extremas pueden indicar:
            <ul>
                <li>Medidor defectuoso</li>
                <li>Corte de suministro</li>
                <li>Desocupación del inmueble</li>
            </ul>
            </p>

            <h4>📊 Variabilidad</h4>
            <p>
                Mide qué tan inestable es el consumo del socio.
                Alta variabilidad puede indicar:
            <ul>
                <li>Fugas intermitentes</li>
                <li>Manipulación</li>
                <li>Uso irregular</li>
            </ul>
            </p>

            <h4>🚦 Niveles de Riesgo</h4>
            <ul>
                <li><b style="color:#d90429;">CRÍTICO:</b> Requiere acción inmediata</li>
                <li><b style="color:#f77f00;">ALTO:</b> Monitoreo cercano</li>
                <li><b style="color:#fcbf49;">MEDIO:</b> Riesgo moderado</li>
                <li><b style="color:#2a9d8f;">BAJO:</b> Comportamiento normal</li>
            </ul>

            <hr>

            <p style="font-size:13px; color:#666;">
                Este análisis es automatizado y sirve como herramienta de apoyo
                para decisiones del directorio APR.
            </p>

        </div>
    </div>

    <!-- MODAL DETALLE (MISMA ESTRUCTURA, SOLO CONTENIDO SE RENDERIZA CON TABS/KPIS) -->
    <div class="modal-overlay" id="modalDetalle">
        <div class="modal" style="width:800px;">
            <span class="modal-close" onclick="cerrarDetalle()">✖</span>

            <div class="modal-detalle-header">
                <h3 id="tituloDetalle">Histórico del Socio</h3>
            </div>
            <div class="modal-detalle-sub">
                Aquí puedes revisar el comportamiento histórico de consumo y el estado de pagos del socio.
            </div>

            <div id="detalleContenido">
                Cargando información...
            </div>
        </div>
    </div>

</body>

</html>