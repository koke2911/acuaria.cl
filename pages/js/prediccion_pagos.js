
        const $ = sel => document.querySelector(sel);
    const ctx = document.getElementById('chart');
    let chart;

    // ====== Color helpers (paleta + hash para color estable) ======
    function hashStr(s) {
        let h = 0;
    for (let i = 0; i < s.length; i++) {
        h = ((h << 5) - h) + s.charCodeAt(i);
    h |= 0;
            }
    return Math.abs(h);
        }

    function hexToRGBA(hex, a = 1) {
            const m = hex.replace('#', '');
    const num = parseInt(m, 16);
            const r = (num >> 16) & 255,
                g = (num >> 8) & 255,
    b = num & 255;
    return `rgba(${r},${g},${b},${a})`;
        }

    function pickColor(meta) {
            const palette = [
    getComputedStyle(document.documentElement).getPropertyValue('--c-emerald').trim() || '#10b981',
    // getComputedStyle(document.documentElement).getPropertyValue('--c-sky').trim() || '#011016ff',
    getComputedStyle(document.documentElement).getPropertyValue('--c-violet').trim() || '#8b5cf6',
    getComputedStyle(document.documentElement).getPropertyValue('--c-amber').trim() || '#f59e0b',
    getComputedStyle(document.documentElement).getPropertyValue('--c-rose').trim() || '#f43f5e',
    getComputedStyle(document.documentElement).getPropertyValue('--c-indigo').trim() || '#282933ff',
    ];
    const key = `${meta?.id_apr || ''}-${meta?.id_socio || 'all'}-pagos`;
    const idx = hashStr(key) % palette.length;
    const stroke = palette[idx];
    return {
        stroke,
        band: hexToRGBA(stroke, 0.18),
    dot: hexToRGBA(stroke, 0.28)
            };
        }

    // ===== Infobar helpers =====
    function chip(html, variant = '') {
            return `<span class="chip ${variant}">${html}</span>`;
        }

    function setLoading(on) {
            const dots = `<div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div>`;
    $('#loadingBar').innerHTML = on ? dots : '';
        }

    function renderMetaChips(meta, opts) {
            const bar = $('#metaBar');
    const parts = [];
            // $('#title').textContent = `Predicción de Pagos${meta.apr_nombre ? ' — ' + meta.apr_nombre : ''}`;
    if (meta.apr_nombre) parts.push(chip(`<strong>${meta.apr_nombre}</strong>`, 'chip--accent'));
    else if (meta.id_apr) parts.push(chip(`APR <strong>${meta.id_apr}</strong>`, 'chip--accent'));
    parts.push(chip(meta.id_socio ? `Socio <strong>${meta.id_socio}</strong>` : `Todos los socios`));
    if (typeof meta.periods !== 'undefined') parts.push(chip(`Proyección <strong>${meta.periods}</strong> meses`));
    if (meta.start_from_effective) parts.push(chip(`Inicio efectivo <strong>${meta.start_from_effective}</strong>`));
    else if (opts?.start_from) parts.push(chip(`Inicio <strong>${opts.start_from === 'now' ? 'mes actual' : opts.start_from}</strong>`));
    if (meta.growth) parts.push(chip(`Crecimiento <strong>${meta.growth}</strong>`));
    if (meta.seasonality_mode) parts.push(chip(`Estacionalidad <strong>${meta.seasonality_mode}</strong>`));
    if (typeof meta.cap !== 'undefined') parts.push(chip(`Cap <strong>${Number(meta.cap).toLocaleString('es-CL')}</strong>`));
    if (opts?.include_fitted) parts.push(chip(`Incluye fitted`));
    bar.innerHTML = parts.join('');
        }

    // ===== Chart builder =====
    function buildChart(labels, yhat, lower, upper, meta = { }) {
            if (chart) chart.destroy();
    const gridColor = getComputedStyle(document.documentElement).getPropertyValue('--border').trim() || '#202737';
    const tickColor = getComputedStyle(document.documentElement).getPropertyValue('--muted').trim() || '#a3adbb';
    const c = pickColor(meta);

    chart = new Chart(ctx, {
        type: 'line',
    data: {
        labels,
        datasets: [{
        label: 'Rango inferior (IC)',
    data: lower,
    pointRadius: 0,
    borderWidth: 0,
    hoverRadius: 0
                        },
    {
        label: 'Rango superior (IC)',
    data: upper,
    pointRadius: 0,
    borderWidth: 0,
    hoverRadius: 0,
    fill: '-1',
    backgroundColor: c.band
                        },
    {
        label: 'Pagos previstos',
    data: yhat,
    pointRadius: 3,
    borderWidth: 2,
    tension: .3,
    borderColor: c.stroke,
    backgroundColor: c.dot
                        }
    ]
                },
    options: {
        responsive: true,
    interaction: {
        mode: 'index',
    intersect: false
                    },
    plugins: {
        legend: {
        display: true,
    labels: {
        color: tickColor,
    boxWidth: 14,
    usePointStyle: true,
    pointStyle: 'circle'
                            }
                        },
    tooltip: {
        callbacks: {
        label: (ctx) => ctx.dataset.label === 'Pagos previstos' ?
    `Pagos: ${Math.round(ctx.parsed.y).toLocaleString('es-CL')}` : null,
                                afterBody: (items) => {
                                    if (!items?.length) return;
    const idx = items[0].dataIndex;
    const ds = items[0].chart.data.datasets;
                                    const up = ds.find(d => d.label === 'Rango superior (IC)')?.data?.[idx];
                                    const lo = ds.find(d => d.label === 'Rango inferior (IC)')?.data?.[idx];
    if (up == null || lo == null) return;
    return `Rango esperado: ${Math.round(lo).toLocaleString('es-CL')} – ${Math.round(up).toLocaleString('es-CL')} pagos`;
                                }
                            }
                        }
                    },
    scales: {
        x: {
        ticks: {
        color: tickColor
                            },
    grid: {
        color: gridColor
                            },
    title: {
        display: true,
    text: 'Mes',
    color: tickColor
                            }
                        },
    y: {
        beginAtZero: true,
    ticks: {
        color: tickColor,
                                callback: v => Number(v).toLocaleString('es-CL')
                            },
    grid: {
        color: gridColor
                            },
    title: {
        display: true,
    text: 'Pagos (n°)',
    color: tickColor
                            }
                        }
                    }
                }
            });
        }

    function resolveStartFrom() {
            const mode = $('#startMode').value;
    const dateVal = $('#startDate').value;
    if (mode === 'now') return 'now';
    if (mode === 'date' && dateVal) return dateVal;
    return undefined;
        }

    async function fetchAndDraw() {
        $('#err').textContent = '';
    setLoading(true);

    const apiUrl = $('#apiBase').value.trim(); // viene desde PHP
    const id_apr = Number($('#apr').value);
    const socioVal = $('#socio').value.trim();
    const id_socio = socioVal ? Number(socioVal) : undefined;
    const periods = Number($('#periods').value);
    const start_from = resolveStartFrom();
    const include_fitted = $('#includeFitted').checked;

    try {
                const payload = {
        id_apr,
        periods,
        include_fitted
    };
    if (id_socio !== undefined) payload.id_socio = id_socio;
    if (start_from !== undefined) payload.start_from = start_from;

    const res = await fetch(apiUrl, {
        method: 'POST',
    headers: {
        'Content-Type': 'application/json'
                    },
    body: JSON.stringify(payload)
                });
    if (!res.ok) throw new Error(await res.text());
    const data = await res.json();

    const rows = data.prediccion || [];
                const labels = rows.map(r => r.ds);
                const yhat = rows.map(r => r.yhat);
                const lower = rows.map(r => r.yhat_lower);
                const upper = rows.map(r => r.yhat_upper);

    buildChart(labels, yhat, lower, upper, data.meta || { });
    renderMetaChips(data.meta || { }, {
        start_from,
        include_fitted
    });

            } catch (e) {
        $('#err').textContent = String(e);
            } finally {
        setLoading(false);
            }
        }

    $('#btn').addEventListener('click', fetchAndDraw);
        $('#startMode').addEventListener('change', () => {
            const mode = $('#startMode').value;
    $('#startDate').disabled = mode !== 'date';
        });
        window.addEventListener('DOMContentLoaded', () => {
        $('#startDate').disabled = $('#startMode').value !== 'date';
    fetchAndDraw();
        });
