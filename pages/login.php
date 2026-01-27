<?php
include("../config/config.php");

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>AcuarIA · Iniciar sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>
    <div class="wrap">
        <div class="head">
            <div class="brand">
                <!-- <img class="logo" src="images/LOGO.png" alt="AquaIA" /> -->

            </div>
            <span class="pill">Acceso · AcuarIA</span>
        </div>

        <div class="grid">

            <!-- Columna Login -->
            <div class="card panel">
                <form id="loginForm" class="login-box" autocomplete="on">
                    <h1>Iniciar sesión</h1>
                    <div>
                        <label for="usuario">Usuario</label>
                        <input id="usuario" name="usuario" type="text" placeholder="tu_usuario" required minlength="3" />
                    </div>
                    <div class="input-wrap">
                        <label for="password">Contraseña</label>
                        <input id="password" name="password" type="password" placeholder="••••••••" required minlength="4" />
                        <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña" title="Mostrar / ocultar" onclick="togglePass()">👁️</button>
                    </div>
                    <div class="inline" style="justify-content: space-between;">
                        <label class="inline" style="gap:6px; cursor:pointer"><input id="remember" type="checkbox" /> Recuérdame</label>
                    </div>

                    <button id="btnLogin" class="btn" type="submit">Entrar</button>
                    <div id="loading" class="inline" style="gap:6px; min-height:16px"></div>
                    <div id="msg" class="error" role="alert" aria-live="polite"></div>
                </form>
            </div>

            <!-- Columna Lateral (info opcional) -->
            <div class="card panel">
                <div class="meta" style="margin-bottom:10px">Información del sistema</div>
                <table>
                    <tbody>
                        <tr>
                            <td>Versión</td>
                            <td><strong><?php echo $version; ?></strong></td>
                        </tr>
                        <tr>
                            <td>Entorno</td>
                            <td><strong>Producción</strong></td>
                        </tr>
                        <tr>
                            <td>Soporte</td>
                            <td><a class="meta" href="mailto:soporte@gestionapr.cl">soporte@gestionapr.cl</a></td>
                        </tr>
                        <tr>
                            <td>Funcionamiento</td>
                            <td>Acuaria consume datos historicos desde el sistem gestionapar.cl y utiliza el modelo Prophet para generar una serie de calculos y realizar predicciones sólidas y precisas</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/login.js?v=<?php echo $version; ?>"></script>
</body>

</html>
```