document.addEventListener("DOMContentLoaded", () => {

    let ALERTAS_ORIGINALES = [];

    const apiBase = document.getElementById("apiBase").value;
    const idApr = document.getElementById("ID_APR").value;

    const alertsList = document.getElementById("alertsList");
    const totalAlertasEl = document.querySelector("#totalAlertas .number");

    fetch(apiBase, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id_apr: idApr })
    })
        .then(res => res.json())
        .then(data => {

            ALERTAS_ORIGINALES = data.alertas || [];

            if (ALERTAS_ORIGINALES.length === 0) {
                alertsList.innerHTML = "<div class='empty'>No se detectan alertas activas</div>";
                totalAlertasEl.textContent = "0";
                return;
            }

            aplicarFiltros();
            initFiltros();
        })
        .catch(err => {
            console.error(err);
            alertsList.innerHTML = "<div class='error'>Error cargando alertas</div>";
        });

    /* ============================
       Inicializar filtros
    ============================ */

    function initFiltros() {
        document.querySelectorAll(
            "#filtroTipo, #filtroNivel, #filtroDireccion, #filtroVariacion, #filtroTexto"
        ).forEach(el => el.addEventListener("change", aplicarFiltros));

        document.getElementById("filtroTexto")
            .addEventListener("keyup", aplicarFiltros);
    }

    /* ============================
       Aplicar filtros
    ============================ */

    function aplicarFiltros() {

        const tipo = document.getElementById("filtroTipo")?.value || "";
        const nivel = document.getElementById("filtroNivel")?.value || "";
        const direccion = document.getElementById("filtroDireccion")?.value || "";
        const variacionMin = parseFloat(document.getElementById("filtroVariacion")?.value || 0);
        const texto = document.getElementById("filtroTexto")?.value.toLowerCase() || "";

        const filtradas = ALERTAS_ORIGINALES.filter(a => {

            if (tipo && a.tipo !== tipo) return false;
            if (nivel && a.nivel !== nivel) return false;

            if (texto) {
                const t = `${a.nombre || ""} ${a.id_socio || ""}`.toLowerCase();
                if (!t.includes(texto)) return false;
            }

            if (a.tipo === "consumo_anomalo" && a.detalle) {

                const v = Math.abs(a.detalle.variacion_pct || 0);

                if (variacionMin && v < variacionMin) return false;

                if (direccion === "aumento" && a.detalle.variacion_pct < 0) return false;
                if (direccion === "disminucion" && a.detalle.variacion_pct > 0) return false;
            }

            return true;
        });

        totalAlertasEl.textContent = filtradas.length;

        alertsList.innerHTML = filtradas.length
            ? filtradas.map(renderAlerta).join("")
            : "<div class='empty'>No hay alertas con los filtros aplicados</div>";
    }
});

/* ============================
   Render principal
============================ */

function renderAlerta(alerta) {
    if (alerta.tipo === "consumo_anomalo") return renderConsumo(alerta);
    if (alerta.tipo === "morosidad") return renderMorosidad(alerta);
    return "";
}

/* ============================
   Utilidades
============================ */

function formatearMes(mes) {
    if (!mes) return "—";
    const [year, month] = mes.split("-");
    const meses = [
        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
    ];
    return `${meses[parseInt(month, 10) - 1]} ${year}`;
}

/* ============================
   Consumo anómalo
============================ */

function renderConsumo(alerta) {
    const d = alerta.detalle;
    if (!d) return "";

    const esAumento = d.variacion_pct > 0;

    return `
        <div class="alert-card nivel-${alerta.nivel}">
            <h3>💧 Consumo anómalo</h3>

            <p class="socio">
                <strong>${alerta.nombre}</strong><br>
                ID Socio: ${alerta.id_socio}
            </p>

            <ul class="detalle-consumo">
                <li>📅 Mes actual: <strong>${formatearMes(d.mes_actual)}</strong></li>
                <li>💧 Consumo actual: <strong>${d.consumo_actual_m3} m³</strong></li>
                <li>📊 Promedio histórico (6 meses): <strong>${d.consumo_promedio_m3} m³</strong></li>
                <li class="${esAumento ? "up" : "down"}">
                    ${esAumento ? "▲" : "▼"} Variación:
                    <strong>${d.variacion_pct}%</strong>
                </li>
                <li>🎯 Rango esperado: ${d.rango_esperado.inferior} – ${d.rango_esperado.superior} m³</li>
                <li>📌 Eventos detectados: ${d.eventos_detectados}</li>
            </ul>

            <p class="motivo">${d.motivo}</p>
            <p class="criterio"><small>${d.criterio}</small></p>

            <div class="recomendacion">🔧 ${d.recomendacion}</div>

            <button class="btn-historico"
                onclick='abrirModalHistorico(
                    "${alerta.nombre}",
                    ${alerta.id_socio},
                    ${JSON.stringify(d.historial || [])}
                )'>
                📊 Ver histórico de consumo
            </button>
        </div>
    `;
}

/* ============================
   Morosidad
============================ */

function renderMorosidad(alerta) {
    const scorePct = Math.round((alerta.score || 0) * 100);

    return `
        <div class="alert-card nivel-${alerta.nivel}">
            <h3>💰 Alerta de Morosidad</h3>

            <p class="socio">
                <strong>${alerta.nombre}</strong><br>
                ID Socio: ${alerta.id_socio}
            </p>

            <ul class="detalle-consumo">
                <li>📊 Probabilidad estimada: <strong>${scorePct}%</strong></li>
                <li>🚦 Nivel de riesgo: <strong>${alerta.nivel.toUpperCase()}</strong></li>
            </ul>

            <p class="motivo">${alerta.mensaje}</p>

            <div class="recomendacion">
                🔧 Contactar al socio, revisar pagos y evaluar convenio.
            </div>
        </div>
    `;
}

/* ============================
   Modal histórico
============================ */

function abrirModalHistorico(nombre, idSocio, historial) {
    const modal = document.getElementById("modalHistorico");
    const titulo = document.getElementById("modalTitulo");
    const contenido = document.getElementById("modalContenido");

    titulo.innerHTML = `Histórico de consumo – ${nombre}<br><small>ID Socio: ${idSocio}</small>`;
    contenido.innerHTML = renderHistorico(historial);

    modal.style.display = "flex";
}

function renderHistorico(historial = []) {
    if (!historial.length) {
        return "<p>Sin historial disponible</p>";
    }

    return `
        <table class="tabla-historico">
            <thead>
                <tr>
                    <th>Mes</th>
                    <th>Consumo (m³)</th>
                </tr>
            </thead>
            <tbody>
                ${historial.map(h => `
                    <tr>
                        <td>${formatearMes(h.mes)}</td>
                        <td>${h.consumo}</td>
                    </tr>
                `).join("")}
            </tbody>
        </table>
    `;
}

function cerrarModal() {
    document.getElementById("modalHistorico").style.display = "none";
}
