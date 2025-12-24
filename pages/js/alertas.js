fetch(document.getElementById('apiBase').value, {
    method: "POST",
    headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify({ id_apr: document.getElementById('ID_APR').value })
})
.then(res => res.json())
.then(data => {

    document.querySelector("#totalAlertas .number").innerText =
        data.total_alertas ?? 0;

    const list = document.getElementById("alertsList");
    list.innerHTML = "";

    if (!data.alertas || data.alertas.length === 0) {
        list.innerHTML = `<div class="loading">No se detectan riesgos relevantes 🎉</div>`;
        return;
    }

    data.alertas.forEach(a => {
        const card = document.createElement("div");
        card.className = `alert-card nivel-${a.nivel}`;

        let detalleHTML = "";

        /* ================= MOROSIDAD ================= */
        if (a.tipo === "morosidad") {
            detalleHTML = `
                <div class="alert-detalle">
                    <strong>Score de riesgo:</strong> ${(a.score * 100).toFixed(0)}%
                </div>
                <div class="alert-explicacion">
                    Este socio presenta una probabilidad ${a.nivel === "alto" ? "alta" : "moderada"}
                    de incumplimiento de pago en los próximos períodos.
                </div>
            `;
        }

        /* ================= CONSUMO ANÓMALO ================= */
        if (a.tipo === "consumo_anomalo" && a.detalle) {
            detalleHTML = `
                <div class="alert-detalle">
                    <strong>Criterio:</strong> ${a.criterio}<br>
                    <strong>Período analizado:</strong> ${a.detalle.periodo_analizado}<br>
                    <strong>Eventos detectados:</strong> ${a.detalle.eventos_detectados}
                </div>

                <div class="alert-consumo-box">
                    <div>
                        <span>Consumo actual</span>
                        <strong>${a.detalle.consumo_actual}</strong>
                    </div>
                    <div>
                        <span>Promedio histórico</span>
                        <strong>${a.detalle.consumo_promedio}</strong>
                    </div>
                    <div>
                        <span>Variación</span>
                        <strong class="${a.detalle.variacion_pct < 0 ? 'negativo' : 'positivo'}">
                            ${a.detalle.variacion_pct}%
                        </strong>
                    </div>
                </div>

                <div class="alert-explicacion">
                    <strong>Motivo:</strong> ${a.detalle.motivo}
                </div>

                <div class="alert-recomendacion">
                    🔧 Recomendación: verificar posible fuga, desuso del inmueble
                    o revisión del medidor.
                </div>
            `;
        }

        /* ================= INGRESOS ================= */
        if (a.tipo === "ingresos") {
            detalleHTML = `
                <div class="alert-explicacion">
                    Se detectó una tendencia negativa sostenida en los ingresos
                    mensuales del APR.
                </div>
            `;
        }

        card.innerHTML = `
            <div class="alert-header">
                <div class="alert-type">${a.tipo.replace("_", " ")}</div>
                <span class="badge ${a.nivel}">${a.nivel}</span>
            </div>

            <div class="alert-title">${a.mensaje}</div>

            <div class="alert-meta">
                ${a.nombre ? `<strong>Socio:</strong> ${a.nombre}<br>` : ""}
                ${a.id_socio ? `<strong>ID Socio:</strong> ${a.id_socio}` : ""}
            </div>

            ${detalleHTML}
        `;

        list.appendChild(card);
    });
})
.catch(() => {
    document.getElementById("alertsList").innerHTML =
        `<div class="loading">Error al obtener alertas</div>`;
});
