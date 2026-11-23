<?php
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | PoliGestión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.10);
        }

        .logo {
            color: #1d4ed8;
            font-weight: bold;
            font-size: 32px;
        }

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        .btn-login {
            background: #16a34a;
            color: white;
            font-weight: bold;
            padding: 11px;
        }

        .btn-login:hover {
            background: #15803d;
            color: white;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="logo">PoliGestión</div>
            <p class="text-muted mb-1">
                Sistema de Gestión Administrativa y Operativa
            </p>
            <p class="text-secondary">
                Polideportivo Los Ceibos
            </p>
        </div>

        <h4 class="text-center mb-4">Iniciar sesión</h4>

        <form method="POST" action="index.php?pagina=login">

            <div class="mb-3">
                <label class="form-label">Nombre de usuario</label>
                <input
                    type="text"
                    name="nombre_usuario"
                    class="form-control"
                    placeholder="Ingrese su usuario"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input
                    type="password"
                    name="clave"
                    class="form-control"
                    placeholder="Ingrese su contraseña"
                    required>
            </div>

            <button type="submit"
                    class="btn btn-login w-100">
                Ingresar
            </button>

        </form>

        <p class="text-center text-muted mt-4 mb-0">
            © 2026 PoliGestión
        </p>

    </div>

</body>
</html>
