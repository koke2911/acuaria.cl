const api = document.getElementById("apiBase").value;
const id_apr = document.getElementById("ID_APR").value;
const loading = document.getElementById("loading");

const sliders = {
    morosidad: document.getElementById("morosidad"),
    consumo: document.getElementById("consumo"),
    tarifa: document.getElementById("tarifa"),
    regularizacion: document.getElementById("regularizacion")
};

const labels = {
    morosidad: document.getElementById("morosidadVal"),
    consumo: document.getElementById("consumoVal"),
    tarifa: document.getElementById("tarifaVal"),
    regularizacion: document.getElementById("regularizacionVal")
};

// ====== EVENTOS ======
Object.keys(sliders).forEach(key => {
    sliders[key].addEventListener("input", () => {
        labels[key].innerText = sliders[key].value + "%";
        simular();
    });
});

// ====== PRESETS ======
function preset(tipo) {
    if (tipo === "morosidad") sliders.morosidad.value = 10;
    if (tipo === "invierno") sliders.consumo.value = -8;
    if (tipo === "tarifa") sliders.tarifa.value = 5;
    if (tipo === "recuperacion") sliders.regularizacion.value = 20;

    Object.keys(sliders).forEach(k => {
        labels[k].innerText = sliders[k].value + "%";
    });

    simular();
}

// ====== SIMULACIÓN ======
async function simular() {

    loading.classList.remove("hidden");

    const body = {
        id_apr: parseInt(id_apr),
        morosidad_pct: parseFloat(sliders.morosidad.value),
        consumo_pct: parseFloat(sliders.consumo.value),
        tarifa_pct: parseFloat(sliders.tarifa.value),
        regularizacion_pct: parseFloat(sliders.regularizacion.value)
    };

    try {
        const res = await fetch(api, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(body)
        });

        const data = await res.json();
        render(data);

    } catch (e) {
        console.error("Error simulación", e);
    } finally {
        loading.classList.add("hidden");
    }
}

function limpiar() {
    Object.keys(sliders).forEach(k => {
        sliders[k].value = 0;
        labels[k].innerText = "0%";
    });

    simular();
}

// ====== RENDER ======
function render(data) {

    document.getElementById("base").innerText =
        "$" + format(data.resumen.ingreso_base_total);

    document.getElementById("simulado").innerText =
        "$" + format(data.resumen.ingreso_simulado_total);

    const impactoEl = document.getElementById("impacto");
    impactoEl.innerText = "$" + format(data.resumen.impacto_total);

    impactoEl.style.color =
        data.resumen.impacto_total >= 0 ? "green" : "red";

    // tabla
    const tbody = document.querySelector("#tabla tbody");
    tbody.innerHTML = "";

    data.proyeccion.forEach(row => {
        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${row.fecha}</td>
            <td>$${format(row.baseline)}</td>
            <td>$${format(row.simulado)}</td>
            <td style="color:${row.delta >= 0 ? 'green' : 'red'}">
                $${format(row.delta)}
            </td>
        `;

        tbody.appendChild(tr);
    });
}

// ====== UTIL ======
function format(num) {
    return Math.round(num).toLocaleString("es-CL");
}

function openInfo() {
    document.getElementById("infoModal").classList.remove("hidden");
}

function closeInfo() {
    document.getElementById("infoModal").classList.add("hidden");
}

window.onclick = function (e) {
    const modal = document.getElementById("infoModal");
    if (e.target === modal) {
        modal.classList.add("hidden");
    }
}

function pintarResumen(resumen) {
    document.getElementById("base").innerText = "$" + resumen.ingreso_base_total;
    document.getElementById("simulado").innerText = "$" + resumen.ingreso_simulado_total;

    const impacto = resumen.impacto_total;
    const impactoPct = resumen.impacto_pct;

    const impactoEl = document.getElementById("impacto");
    const pctEl = document.getElementById("impacto_pct");

    impactoEl.innerText = "$" + impacto;
    pctEl.innerText = impactoPct + "%";

    // 🔥 colores pro
    if (impacto > 0) {
        impactoEl.style.color = "green";
        pctEl.style.color = "green";
    } else if (impacto < 0) {
        impactoEl.style.color = "red";
        pctEl.style.color = "red";
    } else {
        impactoEl.style.color = "#333";
        pctEl.style.color = "#333";
    }
}

// primera carga
simular();