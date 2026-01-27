    
  
        const $ = s => document.querySelector(s);
        let chartTotal, chartTicket, chartTarifa, chartEst, chartPend, chartStack;

        const fmtCLP = v => v == null ? '—' : '$ ' + Number(v).toLocaleString('es-CL');
        const pct = v => v == null ? '—' : (v * 100).toFixed(1).replace('.', ',') + '%';
        const destroy = c => {
            if (c) c.destroy();
        };

        // ===== Charts helpers (ahora con maintainAspectRatio:false) =====
        function makeLineChart(el, labels, data) {
            const cs = getComputedStyle(document.documentElement);
            const border = cs.getPropertyValue('--border').trim();
            const accent = cs.getPropertyValue('--accent').trim();
            const muted = cs.getPropertyValue('--muted').trim();
            return new Chart(el, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Total',
                        data,
                        tension: .25,
                        borderWidth: 2,
                        pointRadius: 2,
                        borderColor: accent,
                        backgroundColor: 'rgba(15,118,110,.12)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted
                            }
                        },
                        y: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted,
                                callback: v => fmtCLP(v)
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => fmtCLP(ctx.parsed.y)
                            }
                        }
                    }
                }
            });
        }

        function makeBarChart(el, labels, data) {
            const cs = getComputedStyle(document.documentElement);
            const border = cs.getPropertyValue('--border').trim();
            const accent = cs.getPropertyValue('--accent').trim();
            const muted = cs.getPropertyValue('--muted').trim();
            return new Chart(el, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Ticket',
                        data,
                        borderWidth: 1,
                        borderColor: accent,
                        backgroundColor: 'rgba(14,165,233,.35)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted
                            }
                        },
                        y: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted,
                                callback: v => fmtCLP(v)
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => 'Ticket: ' + fmtCLP(ctx.parsed.y)
                            }
                        }
                    }
                }
            });
        }

        function makePieChart(el, labels, values) {
            return new Chart(el, {
                type: 'pie',
                data: {
                    labels,
                    datasets: [{
                        data: values
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const v = ctx.parsed;
                                    const t = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const p = t ? (v / t * 100) : 0;
                                    return `${ctx.label}: ${fmtCLP(v)} (${p.toFixed(1)}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        function makeDualLine(el, labels, serieCLP, serieM3) {
            const cs = getComputedStyle(document.documentElement);
            const border = cs.getPropertyValue('--border').trim();
            const muted = cs.getPropertyValue('--muted').trim();
            return new Chart(el, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                            label: 'CLP prom',
                            data: serieCLP,
                            tension: .25,
                            borderWidth: 2,
                            pointRadius: 2
                        },
                        {
                            label: 'm³ prom',
                            data: serieM3,
                            tension: .25,
                            borderWidth: 2,
                            pointRadius: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted
                            }
                        },
                        y: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted,
                                callback: v => v.toLocaleString('es-CL')
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.dataset.label.includes('CLP') ? ('CLP: ' + fmtCLP(ctx.parsed.y)) : `m³: ${ctx.parsed.y.toLocaleString('es-CL')}`
                            }
                        }
                    }
                }
            });
        }

        function makeAreaChart(el, labels, data) {
            const cs = getComputedStyle(document.documentElement);
            const border = cs.getPropertyValue('--border').trim();
            const accent = cs.getPropertyValue('--accent').trim();
            const muted = cs.getPropertyValue('--muted').trim();
            return new Chart(el, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendiente',
                        data,
                        tension: .25,
                        borderWidth: 2,
                        pointRadius: 2,
                        borderColor: accent,
                        backgroundColor: 'rgba(239,68,68,.18)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted
                            }
                        },
                        y: {
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted,
                                callback: v => fmtCLP(v)
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => fmtCLP(ctx.parsed.y)
                            }
                        }
                    }
                }
            });
        }

        function makeStackedBar(el, labels, paid, pend) {
            const cs = getComputedStyle(document.documentElement);
            const border = cs.getPropertyValue('--border').trim();
            const muted = cs.getPropertyValue('--muted').trim();
            return new Chart(el, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                            label: 'Pagado',
                            data: paid,
                            stack: 't',
                            backgroundColor: 'rgba(34,197,94,.65)'
                        },
                        {
                            label: 'Pendiente',
                            data: pend,
                            stack: 't',
                            backgroundColor: 'rgba(239,68,68,.65)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: true,
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted
                            }
                        },
                        y: {
                            stacked: true,
                            grid: {
                                color: border
                            },
                            ticks: {
                                color: muted,
                                callback: v => fmtCLP(v)
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Infobar chips
        function chip(html, variant = '') {
            return `<span class="chip ${variant}" title="${html.replace(/<[^>]*>/g, '')}">${html}</span>`
        }

        function renderMetaChips(meta) {
            const bar = $('#metaBar');
            const parts = [];
            if (meta?.apr_nombre) parts.push(chip(`<strong>${meta.apr_nombre}</strong>`, 'chip--accent'));
            else if (meta?.id_apr) parts.push(chip(`APR <strong>${meta.id_apr}</strong>`, 'chip--accent'));
            parts.push(chip(meta?.id_socio ? `Socio <strong>${meta.id_socio}</strong>` : `Todos los socios`));
            if (meta?.from) parts.push(chip(`Desde <strong>${meta.from}</strong>`));
            if (meta?.to) parts.push(chip(`Hasta <strong>${meta.to}</strong>`));
            parts.push(chip(`Base: <strong>PAGADO</strong>`));
            parts.push(chip(`Morosidad: <strong>PENDIENTE</strong>`, 'chip--warn'));
            bar.innerHTML = parts.join('');
        }

        function setLoading(on) {
            const dots = `<div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div>`;
            $('#loading').innerHTML = on ? dots : '';
            $('#loadingBar').innerHTML = on ? dots : '';
        }

        // === Fetch & render ===
        async function fetchEstadisticas() {
            $('#err').textContent = '';
            setLoading(true);

            const base = $('#apiBase').value.trim().replace(/\/+$/, '');
            const id_apr = Number($('#apr').value);
            const socioV = $('#socio').value.trim();
            const id_socio = socioV ? Number(socioV) : undefined;
            const from = $('#from').value || undefined;
            const to = $('#to').value || undefined;

            const payload = {
                id_apr
            };
            if (id_socio !== undefined) payload.id_socio = id_socio;
            if (from) payload.from = from;
            if (to) payload.to = to;

            try {
                const res = await fetch(`${base}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                if (!res.ok) throw new Error(await res.text());
                const data = await res.json();

                const m = data.meta || {};
                // $('#title').textContent = `Estadísticas${m.apr_nombre ? ' — ' + m.apr_nombre : ''}`;
                // $('#meta').textContent = `APR: ${m.id_apr}${m.id_socio ? ' — Socio: ' + m.id_socio : ''}${m.from ? ' — Desde: ' + m.from : ''}${m.to ? ' — Hasta: ' + m.to : ''}`;
        renderMetaChips(m);

        // Resumen mensual (Pagado)
        const mensual = data.resumen_mensual || [];
                const labelsM = mensual.map(r => r.ds);
                const totalM = mensual.map(r => r.total_mensual || 0);
        destroy(chartTotal);
        chartTotal = makeLineChart($('#chartTotal'), labelsM, totalM);

                // Ticket
                const tickets = (data.ticket_promedio_mensual || []).map(r => r.ticket_promedio || 0);
        destroy(chartTicket);
        chartTicket = makeBarChart($('#chartTicket'), labelsM, tickets);

        // Distribución tarifa
        const dist = data.distribucion_tarifa || [];
        destroy(chartTarifa);
                chartTarifa = makePieChart($('#chartTarifa'), dist.map(r => r.tarifa || '—'), dist.map(r => r.total_sum || 0));

        // Estacionalidad
        const est = data.estacionalidad || [];
                const labelsE = est.map(r => (['', 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'][r.mes_calendario] || r.mes_calendario));
                const estCLP = est.map(r => r.total_prom || 0);
                const estM3 = est.map(r => r.consumo_prom || 0);
        destroy(chartEst);
        chartEst = makeDualLine($('#chartEstacionalidad'), labelsE, estCLP, estM3);

        // KPIs (Pagado)
        const vari = data.variacion || { };
        $('#kpi_mom_total').textContent = pct(vari.MoM_total);
        $('#kpi_yoy_total').textContent = pct(vari.YoY_total);
        const lastTicket = tickets.length ? tickets[tickets.length - 1] : null;
        $('#kpi_ticket').textContent = fmtCLP(lastTicket);

        // Top socios (Pagado)
        const top = data.top_socios || [];
        const tbody = $('#tablaTop tbody');
        tbody.innerHTML = '';
                top.forEach(r => {
                    const tr = document.createElement('tr');
        tr.innerHTML = `<td>${(r.nombre || '').toString().trim()}</td>
        <td>${r.id_socio ?? '—'}</td>
        <td>${fmtCLP(r.total_sum)}</td>
        <td>${(r.consumo_sum ?? 0).toLocaleString('es-CL')}</td>`;
        tbody.appendChild(tr);
                });

        // Morosidad
        const kpis = data.kpis_morosidad || { };
        $('#kpi_pend_total').textContent = fmtCLP(kpis.total_pendiente_periodo);
        $('#kpi_pend_tasa').textContent = pct(kpis.tasa_morosidad_periodo);
        $('#kpi_pend_morosos').textContent = kpis.morosos_unicos_ultimo_mes ?? '—';

        const mor = data.morosidad_mensual || [];
                const labelsPend = mor.map(r => r.ds);
                const pendVals = mor.map(r => r.pendiente_mensual || 0);
        destroy(chartPend);
        chartPend = makeAreaChart($('#chartPend'), labelsPend, pendVals);

        const mix = data.pagado_vs_pendiente_mensual || [];
                const labelsMix = mix.map(r => r.ds);
                const paidMix = mix.map(r => r.pagado_mensual || 0);
                const pendMix = mix.map(r => r.pendiente_mensual || 0);
        destroy(chartStack);
        chartStack = makeStackedBar($('#chartStack'), labelsMix, paidMix, pendMix);

        const deud = data.top_deudores || [];
        const tbodyD = $('#tablaDeudores tbody');
        tbodyD.innerHTML = '';
                deud.forEach(r => {
                    const tr = document.createElement('tr');
        tr.innerHTML = `<td>${(r.nombre || '').toString().trim()}</td>
        <td>${r.id_socio ?? '—'}</td>
        <td>${fmtCLP(r.pendiente_sum)}</td>
        <td>${(r.consumo_sum ?? 0).toLocaleString('es-CL')}</td>
        <td>${r.meses_morosidad ?? 0}</td>`;
        tbodyD.appendChild(tr);
                });
        if (deud.length) {
                    const avg = deud.reduce((a, b) => a + (b.meses_morosidad || 0), 0) / deud.length;
        $('#kpi_pend_meses_prom').textContent = (Math.round(avg * 10) / 10).toString().replace('.', ',');
                } else {
            $('#kpi_pend_meses_prom').textContent = '—';
                }
            } catch (e) {
            $('#err').textContent = String(e);
            } finally {
            setLoading(false);
            }
        }

        // Auto-resize charts al cambiar el tamaño del contenedor
        const ro = new ResizeObserver(() => {
            [chartTotal, chartTicket, chartTarifa, chartEst, chartPend, chartStack].forEach(c => c && c.resize());
        });
        document.querySelectorAll('.chart-box').forEach(box => ro.observe(box));

        $('#btn').addEventListener('click', fetchEstadisticas);
        window.addEventListener('DOMContentLoaded', fetchEstadisticas);
    