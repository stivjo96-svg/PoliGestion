
<?php

$error = $error ?? '';

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | PoliGestión</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
            rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet">

    <!-- ESTILOS GENERALES -->
    <link rel="stylesheet" href="assets/css/estilos.css">

    <!-- ESTILOS DEL LOGIN -->
    <link rel="stylesheet" href="assets/css/login.css">

</head>

<body class="login-body">

    <main class="login-contenedor">

        <!-- IDENTIDAD INSTITUCIONAL -->

        <section class="login-identidad">

            <div class="marca-institucional">

                <img src="assets/img/logo-poligestion.png"
                    alt="PoliGestión - Polideportivo Los Ceibos"
                    class="login-logo">

                <h2 class="login-eslogan">
                    Deporte · Organización · Comunidad
                </h2>

                <div class="linea-deportiva"></div>

            </div>

        </section>


        <!-- FORMULARIO DE INICIO DE SESIÓN -->

        <section class="login-acceso">

            <div class="login-card">

                <div class="login-encabezado">

                    <h1>Iniciar sesión</h1>

                    <p>
                        Accede al sistema de administración
                    </p>

                </div>


                <!-- MENSAJE DE ERROR -->

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger"
                        role="alert">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                <?php endif; ?>


                <!-- FORMULARIO -->

                <form method="POST"
                        action="index.php?pagina=login">

                    <!-- USUARIO -->

                    <div class="mb-3">

                        <label for="nombre_usuario"
                                class="form-label">

                            Nombre de usuario

                        </label>

                        <div class="login-campo">

                            <i class="bi bi-person-fill campo-icono"></i>

                            <input type="text"
                                    id="nombre_usuario"
                                    name="nombre_usuario"
                                    class="form-control"
                                    placeholder="Ingrese su usuario"
                                    autocomplete="username"
                                    required>

                        </div>

                    </div>


                    <!-- CONTRASEÑA -->

                    <div class="mb-4">

                        <label for="clave"
                                class="form-label">

                            Contraseña

                        </label>

                        <div class="login-campo">

                            <i class="bi bi-lock-fill campo-icono"></i>

                            <input type="password"
                                    id="clave"
                                    name="clave"
                                    class="form-control campo-clave"
                                    placeholder="Ingrese su contraseña"
                                    autocomplete="current-password"
                                    required>

                            <button type="button"
                                    id="togglePassword"
                                    class="mostrar-clave"
                                    aria-label="Mostrar contraseña"
                                    aria-pressed="false">

                                <i class="bi bi-eye-slash"
                                    id="iconoPassword"></i>

                            </button>

                        </div>

                    </div>


                    <!-- BOTÓN INGRESAR -->

                    <button type="submit"
                            class="btn btn-login w-100">

                        <i class="bi bi-box-arrow-in-right me-2"></i>

                        Ingresar

                    </button>

                </form>

                <div class="text-center mt-3">

                    <p class="text-muted small mb-2">
                        ¿Aún no tienes una cuenta?
                    </p>

                    <a href="index.php?pagina=registro_cliente"
                    class="btn btn-outline-success w-100">

                        <i class="bi bi-person-plus me-2"></i>
                        Registrarme como cliente

                    </a>

                </div>

                <!-- IDENTIDAD INFERIOR -->

                <div class="login-separador">

                    <span></span>

                    <strong>PoliGestión</strong>

                    <span></span>

                </div>

                <p class="login-mensaje">

                    Gestionando el deporte de nuestra comunidad

                </p>

                <p class="login-copyright">

                    &copy; <?= date('Y') ?> PoliGestión

                </p>

            </div>

        </section>

    </main>


    <!-- DECORACIÓN INSTITUCIONAL -->

    <div class="login-decoracion"
        aria-hidden="true">

        <svg viewBox="0 0 1440 120"
            preserveAspectRatio="none">

            <path fill="#16A34A"
                    d="M0,0 C420,150 950,100 1440,20 L1440,120 L0,120 Z">
            </path>

            <path fill="#073B78"
                    d="M0,28 C450,170 1050,105 1440,48 L1440,120 L0,120 Z">
            </path>

        </svg>

    </div>


    <!-- JAVASCRIPT GENERAL -->
    
    <script src="assets/js/main.js?v=3"></script>

    <script>
        const botonOjo = document.getElementById('togglePassword');
        const campoClave = document.getElementById('clave');
        const iconoOjo = document.getElementById('iconoPassword');

        botonOjo.onclick = function () {

            if (campoClave.type === 'password') {

                campoClave.type = 'text';

                iconoOjo.classList.remove('bi-eye-slash');
                iconoOjo.classList.add('bi-eye');

                botonOjo.setAttribute('aria-label', 'Ocultar contraseña');
                botonOjo.setAttribute('aria-pressed', 'true');

            } else {

                campoClave.type = 'password';

                iconoOjo.classList.remove('bi-eye');
                iconoOjo.classList.add('bi-eye-slash');

                botonOjo.setAttribute('aria-label', 'Mostrar contraseña');
                botonOjo.setAttribute('aria-pressed', 'false');

            }

        };
    </script>

</body>
</html>
