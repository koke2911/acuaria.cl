<?php
session_start();
if (!empty($_SESSION['id_usuario'])) {
    header('Location: principal.php');
    exit();
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AcuarIA · Inteligencia Predictiva para APR</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0d1b2a;
            --card: #142b3f;
            --text: #f1f5f9;
            --muted: #9ca3af;
            --accent: #00b3b3;
            --accent-light: #4fd1c5;
            --accent-dark: #006d77;
            --radius: 18px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #0d1b2a 0%, #1e3a5f 50%, #142b3f 100%);
            overflow-x: hidden;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 60px;
            position: relative;
            z-index: 2;
        }

        header img.logo {
            height: 50px;
        }

        header a.btn-login {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
            text-decoration: none;
            padding: 12px 26px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 8px 22px rgba(0, 179, 179, 0.35);
        }

        header a.btn-login:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        /* Hero section */
        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 100px 10%;
            gap: 60px;
            flex-wrap: wrap;
        }

        .hero-text {
            flex: 1 1 480px;
            z-index: 2;
        }

        .hero-text h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: clamp(36px, 5vw, 56px);
            margin-bottom: 16px;
            background: linear-gradient(135deg, var(--accent-light), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            color: var(--muted);
            font-size: 18px;
            line-height: 1.6;
            max-width: 520px;
            margin-bottom: 30px;
        }

        .hero-text a.cta {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 14px;
            font-weight: 600;
            box-shadow: 0 10px 24px rgba(0, 179, 179, 0.35);
            transition: 0.3s ease;
        }

        .hero-text a.cta:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .hero img.hero-img {
            flex: 1 1 500px;
            max-width: 600px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        /* Features */
        .features {
            padding: 80px 10%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            background: rgba(255, 255, 255, 0.02);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 30px;
            text-align: left;
            transition: 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-light);
        }

        .card img.icon {
            width: 42px;
            margin-bottom: 18px;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }

        .card h3 {
            color: var(--accent-light);
            margin-bottom: 10px;
            font-size: 20px;
            font-weight: 600;
        }

        .card p {
            color: var(--muted);
            line-height: 1.6;
            font-size: 15px;
        }

        /* CTA final */
        .cta-section {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, var(--accent-dark), var(--accent));
        }

        .cta-section h2 {
            font-size: clamp(28px, 4vw, 42px);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .cta-section p {
            font-size: 18px;
            margin-bottom: 32px;
            color: #e6f8f8;
        }

        .cta-section a {
            background: #fff;
            color: var(--accent-dark);
            padding: 14px 32px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: 0.2s ease-in-out;
        }

        .cta-section a:hover {
            background: #f1f5f9;
        }

        .cta-buttons {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
        }

        /* BOTÓN PRINCIPAL */
        .cta-main {
            background: #ffffff;
            color: var(--accent-dark);
            padding: 14px 38px;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.25s ease;
            box-shadow: 0 10px 24px rgba(255, 255, 255, 0.25);
        }

        .cta-main:hover {
            background: #f0f4f5;
            transform: translateY(-2px);
        }

        /* BOTÓN DE MARCA */
        .cta-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            opacity: 0.9;
            transition: 0.25s ease;
        }

        .cta-brand:hover {
            opacity: 1;
            transform: translateY(-2px);
        }

        .brand-logo {
            height: 28px;
            filter: brightness(1.1) drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
        }

        footer {
            text-align: center;
            padding: 24px;
            font-size: 14px;
            color: var(--muted);
            background: #0b1624;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        footer a {
            color: var(--accent-light);
            text-decoration: none;
        }

        @media (max-width: 960px) {
            header {
                padding: 20px 24px;
            }

            .hero {
                flex-direction: column;
                padding: 80px 24px;
                text-align: center;
            }

            .hero img.hero-img {
                margin-top: 40px;
            }

            .hero-text a.cta {
                padding: 12px 28px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div><img src="images/LOGO3.png" alt="AcuarIA" class="logo">
            <h2>AcuarIA</h2>
        </div>
        <a href="pages/login.php" class="btn-login">Iniciar sesión</a>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>AcuarIA: inteligencia predictiva para APR</h1>
            <p>
                Plataforma desarrollada por <strong>GestionAPR.cl</strong> que transforma los datos de tu APR en información
                útil, con modelos predictivos de consumo, ingresos y morosidad.
                Anticípate a los próximos meses y toma decisiones basadas en datos reales.
            </p>
            <a href="pages/login.php" class="cta">Ingresar a la plataforma</a>
        </div>

        <img src="images/Panel.png" alt="Panel AcuarIA" class="hero-img">
    </section>

    <section class="features">
        <div class="card">
            <img src="images/icon-analytics.png" alt="Predicción de consumo" class="icon">
            <h3>Predicción de Consumo</h3>
            <p>Analiza tendencias históricas y proyecta el consumo mensual por socio o por sistema. Detecta aumentos, caídas y estacionalidad.</p>
        </div>

        <div class="card">
            <img src="images/icon-finance.png" alt="Proyección financiera" class="icon">
            <h3>Proyección de Ganancias</h3>
            <p>Simula tus ingresos futuros y estima la facturación mensual según los patrones históricos de consumo y tarifas actuales.</p>
        </div>

        <div class="card">
            <img src="images/icon-alert.png" alt="Morosidad" class="icon">
            <h3>Predicción de Morosidad</h3>
            <p>Identifica socios o sectores con mayor riesgo de impago y toma medidas anticipadas de gestión y cobranza.</p>
        </div>

        <div class="card">
            <img src="images/icon-ai.png" alt="Modelo IA" class="icon">
            <h3>Inteligencia Artificial Integrada</h3>
            <p>Basado en modelos Prophet de aprendizaje automático, optimizados para los patrones reales de cada APR.</p>
        </div>
    </section>

    <section class="cta-section">
        <h2>Optimiza la gestión de tu APR con datos reales</h2>
        <p>Usa predicciones confiables para planificar el consumo, proyectar ingresos y reducir morosidad.</p>

        <div class="cta-buttons">
            <!-- <a href="pages/login.php" class="cta-main">Comenzar ahora</a> -->

            <a href="https://medidorinteligente.cl" target="_blank" class="cta-brand">
                <span>Una solución de</span>
                <img src="images/medidor.png" alt="Medidor Inteligente" class="brand-logo">
            </a>
        </div>
    </section>


    <footer>
        © <?= date('Y') ?> AcuarIA · Plataforma dependiente de <a href="https://gestionapr.cl" target="_blank">GestionAPR.cl</a> - Una solucion de <a href="https://medidorinteligente.cl" target="_blank">medidorinteligente.cl</a>
    </footer>

</body>

</html>