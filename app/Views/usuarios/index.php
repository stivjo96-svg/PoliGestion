
<?php

$tituloPagina = 'Gestión de usuarios';

// MENÚ ADMINISTRATIVO
$opcionesMenu = [
    ['dashboard', 'house-door-fill', 'Panel principal'],
    ['usuarios', 'people-fill', 'Usuarios'],
    ['clientes', 'person-vcard-fill', 'Clientes'],
    ['instalaciones', 'building', 'Instalaciones'],
    ['reservas', 'calendar-check-fill', 'Reservaciones'],
    ['pagos', 'cash-stack', 'Pagos']
];

$rutaCerrarSesion = 'index.php?pagina=logout';

$usuarios = $usuarios ?? [];

// PROTEGER LOS DATOS MOSTRADOS
$escapar = static function ($valor) {
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
};

// INDICADORES DE USUARIOS
$totalUsuarios = count($usuarios);
$totalActivos = 0;
$totalInactivos = 0;
$totalBloqueados = 0;

$rolesDisponibles = [];

foreach ($usuarios as $usuario) {

    switch ($usuario['estado']) {

        case 'Activo':
            $totalActivos++;
            break;

        case 'Inactivo':
            $totalInactivos++;
            break;

        case 'Bloqueado':
            $totalBloqueados++;
            break;
    }

    $rolesDisponibles[] = $usuario['nombre_rol'];
}

$rolesDisponibles = array_unique($rolesDisponibles);
sort($rolesDisponibles);

// COMPONENTES VISUALES
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';

?>

<main class="main-content usuarios-page">

    <!-- ENCABEZADO DEL MÓDULO -->

    <section class="modulo-encabezado d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>

            <h1 class="page-title">

                <i class="bi bi-people-fill me-2"></i>
                Gestión de usuarios

            </h1>

            <p class="page-subtitle mb-0">
                Administración de cuentas de PoliGestión
            </p>

        </div>

        <a href="index.php?pagina=crear_usuario"
            class="btn btn-success btn-nuevo">

            <i class="bi bi-person-plus-fill me-2"></i>
            Nuevo usuario

        </a>

    </section>


    <!-- MENSAJES DEL SISTEMA -->

    <?php if (isset($_SESSION['mensaje_usuarios'])): ?>

        <?php

        $tipoMensaje = $_SESSION['tipo_mensaje'] ?? 'info';

        if (!in_array($tipoMensaje, [
            'success', 'danger', 'warning', 'info'
        ], true)) {
            $tipoMensaje = 'info';
        }

        ?>

        <div class="alert alert-<?= $escapar($tipoMensaje) ?>
                    alert-dismissible fade show"
            role="alert">

            <i class="bi bi-info-circle-fill me-2"></i>

            <?= $escapar($_SESSION['mensaje_usuarios']) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar">
            </button>

        </div>

        <?php

        unset($_SESSION['mensaje_usuarios']);
        unset($_SESSION['tipo_mensaje']);

        ?>

    <?php endif; ?>


    <!-- INDICADORES DE USUARIOS -->

    <section class="row g-3 mb-4">

        <!-- TOTAL DE USUARIOS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="usuario-indicador indicador-total">

                <div class="indicador-icono">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>

                    <span>Total de usuarios</span>

                    <h3><?= $totalUsuarios ?></h3>

                </div>

            </div>

        </div>


        <!-- USUARIOS ACTIVOS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="usuario-indicador indicador-activo">

                <div class="indicador-icono">
                    <i class="bi bi-person-check-fill"></i>
                </div>

                <div>

                    <span>Usuarios activos</span>

                    <h3><?= $totalActivos ?></h3>

                </div>

            </div>

        </div>


        <!-- USUARIOS INACTIVOS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="usuario-indicador indicador-inactivo">

                <div class="indicador-icono">
                    <i class="bi bi-person-dash-fill"></i>
                </div>

                <div>

                    <span>Usuarios inactivos</span>

                    <h3><?= $totalInactivos ?></h3>

                </div>

            </div>

        </div>


        <!-- USUARIOS BLOQUEADOS -->

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="usuario-indicador indicador-bloqueado">

                <div class="indicador-icono">
                    <i class="bi bi-person-lock"></i>
                </div>

                <div>

                    <span>Usuarios bloqueados</span>

                    <h3><?= $totalBloqueados ?></h3>

                </div>

            </div>

        </div>

    </section>


    <!-- FILTROS DE BÚSQUEDA -->

    <section class="card modulo-filtros mb-4">

        <div class="card-body">

            <div class="row g-3 align-items-end">

                <!-- BUSCADOR -->

                <div class="col-lg-5">

                    <label for="buscarUsuario"
                            class="form-label">

                        Buscar usuario

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="search"
                                id="buscarUsuario"
                                class="form-control"
                                placeholder="Nombre, correo o usuario...">

                    </div>

                </div>


                <!-- FILTRO POR ROL -->

                <div class="col-lg-3">

                    <label for="filtroRol"
                            class="form-label">

                        Rol

                    </label>

                    <select id="filtroRol"
                            class="form-select">

                        <option value="">
                            Todos los roles
                        </option>

                        <?php foreach ($rolesDisponibles as $rol): ?>

                            <option value="<?= $escapar($rol) ?>">

                                <?= $escapar($rol) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- FILTRO POR ESTADO -->

                <div class="col-lg-3">

                    <label for="filtroEstado"
                            class="form-label">

                        Estado

                    </label>

                    <select id="filtroEstado"
                            class="form-select">

                        <option value="">
                            Todos los estados
                        </option>

                        <option value="Activo">
                            Activo
                        </option>

                        <option value="Inactivo">
                            Inactivo
                        </option>

                        <option value="Bloqueado">
                            Bloqueado
                        </option>

                    </select>

                </div>


                <!-- LIMPIAR FILTROS -->

                <div class="col-lg-1">

                    <button type="button"
                            id="limpiarFiltros"
                            class="btn btn-outline-secondary w-100"
                            title="Limpiar filtros"
                            aria-label="Limpiar filtros">

                        <i class="bi bi-arrow-clockwise"></i>

                    </button>

                </div>

            </div>

        </div>

    </section>


    <!-- TABLA DE USUARIOS -->

    <section class="card modulo-tabla">

        <div class="card-header modulo-tabla-encabezado">

            <h5 class="mb-0">

                <i class="bi bi-list-ul me-2"></i>
                Usuarios registrados

            </h5>

            <span class="contador-registros"
                    id="contadorUsuarios"
                    aria-live="polite">

                <?= $totalUsuarios ?> de <?= $totalUsuarios ?> usuarios

            </span>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle tabla-usuarios"
                        id="tablaUsuarios">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($usuarios as $usuario): ?>

                            <?php

                            $clasesEstado = [
                                'Activo' => 'estado-activo',
                                'Inactivo' => 'estado-inactivo',
                                'Bloqueado' => 'estado-bloqueado'
                            ];

                            $claseEstado =
                                $clasesEstado[$usuario['estado']]
                                ?? 'estado-desconocido';

                            $esUsuarioActual =
                                (int) $usuario['id_usuario'] ===
                                (int) ($_SESSION['id_usuario'] ?? 0);

                            ?>

                            <tr class="fila-usuario"
                                data-rol="<?= $escapar($usuario['nombre_rol']) ?>"
                                data-estado="<?= $escapar($usuario['estado']) ?>"
                                data-busqueda="<?= $escapar(
                                    $usuario['nombre_completo'] . ' ' .
                                    $usuario['correo'] . ' ' .
                                    $usuario['nombre_usuario']
                                ) ?>">

                                <!-- ID -->

                                <td>

                                    <span class="text-muted">

                                        #<?= (int) $usuario['id_usuario'] ?>

                                    </span>

                                </td>


                                <!-- NOMBRE COMPLETO -->

                                <td>

                                    <div class="usuario-nombre">

                                        <div class="usuario-tabla-avatar">

                                            <i class="bi bi-person-fill"></i>

                                        </div>

                                        <div>

                                            <strong>

                                                <?= $escapar(
                                                    $usuario['nombre_completo']
                                                ) ?>

                                            </strong>

                                            <?php if ($esUsuarioActual): ?>

                                                <small class="d-block text-success">
                                                    Mi cuenta
                                                </small>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </td>


                                <!-- CORREO -->

                                <td>

                                    <?= $escapar($usuario['correo']) ?>

                                </td>


                                <!-- NOMBRE DE USUARIO -->

                                <td>

                                    <?= $escapar($usuario['nombre_usuario']) ?>

                                </td>


                                <!-- ROL -->

                                <td>

                                    <span class="rol-etiqueta">

                                        <?= $escapar($usuario['nombre_rol']) ?>

                                    </span>

                                </td>


                                <!-- ESTADO -->

                                <td>

                                    <span class="estado <?= $claseEstado ?>">

                                        <?= $escapar($usuario['estado']) ?>

                                    </span>

                                </td>


                                <!-- ACCIONES -->

                                <td>

                                    <div class="acciones-usuario">

                                        <!-- EDITAR -->

                                        <a href="index.php?pagina=editar_usuario&id=<?= (int) $usuario['id_usuario'] ?>"
                                            class="btn btn-editar btn-sm"
                                            title="Editar usuario"
                                            aria-label="Editar usuario">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        <!-- CAMBIAR ESTADO -->

                                        <?php if (!$esUsuarioActual): ?>

                                            <form method="POST"
                                                    action="index.php?pagina=cambiar_estado_usuario"
                                                    class="form-estado-usuario"
                                                    onsubmit="return confirm('¿Estás seguro de que deseas cambiar el estado de esta cuenta?')">

                                                <input type="hidden"
                                                        name="id_usuario"
                                                        value="<?= (int) $usuario['id_usuario'] ?>">

                                                <select name="estado"
                                                        class="form-select form-select-sm"
                                                        aria-label="Nuevo estado"
                                                        required>

                                                    <?php if ($usuario['estado'] === 'Activo'): ?>

                                                        <option value="Inactivo">
                                                            Inactivar
                                                        </option>

                                                        <option value="Bloqueado">
                                                            Bloquear
                                                        </option>

                                                    <?php else: ?>

                                                        <option value="Activo">
                                                            Activar
                                                        </option>

                                                    <?php endif; ?>

                                                </select>

                                                <button type="submit"
                                                        class="btn btn-estado btn-sm"
                                                        title="Cambiar estado"
                                                        aria-label="Cambiar estado">

                                                    <i class="bi bi-arrow-repeat"></i>

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <small class="text-muted">
                                                Cuenta actual
                                            </small>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>


                        <!-- TABLA SIN RESULTADOS -->

                        <tr id="sinResultados"
                            <?= !empty($usuarios) ? 'hidden' : '' ?>>

                            <td colspan="7"
                                class="tabla-sin-resultados">

                                <i class="bi bi-person-x"></i>

                                <p class="mb-0">

                                    No se encontraron usuarios.

                                </p>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>


<!-- BÚSQUEDA Y FILTROS DE USUARIOS -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const buscador =
        document.getElementById('buscarUsuario');

    const filtroRol =
        document.getElementById('filtroRol');

    const filtroEstado =
        document.getElementById('filtroEstado');

    const limpiarFiltros =
        document.getElementById('limpiarFiltros');

    const filas =
        document.querySelectorAll('.fila-usuario');

    const sinResultados =
        document.getElementById('sinResultados');

    const contador =
        document.getElementById('contadorUsuarios');


    function normalizar(texto) {

        return texto
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

    }


    function filtrarUsuarios() {

        const texto = normalizar(buscador.value);
        const rol = filtroRol.value;
        const estado = filtroEstado.value;

        let visibles = 0;

        filas.forEach(function (fila) {

            const datos = normalizar(
                fila.dataset.busqueda
            );

            const coincideTexto =
                datos.includes(texto);

            const coincideRol =
                rol === '' ||
                fila.dataset.rol === rol;

            const coincideEstado =
                estado === '' ||
                fila.dataset.estado === estado;

            const mostrar =
                coincideTexto &&
                coincideRol &&
                coincideEstado;

            fila.hidden = !mostrar;

            if (mostrar) {
                visibles++;
            }

        });

        sinResultados.hidden = visibles !== 0;

        contador.textContent =
            visibles + ' de ' + filas.length + ' usuarios';

    }


    // BUSCAR MIENTRAS SE ESCRIBE

    buscador.addEventListener(
        'input',
        filtrarUsuarios
    );


    // FILTRAR POR ROL

    filtroRol.addEventListener(
        'change',
        filtrarUsuarios
    );


    // FILTRAR POR ESTADO

    filtroEstado.addEventListener(
        'change',
        filtrarUsuarios
    );


    // LIMPIAR TODOS LOS FILTROS

    limpiarFiltros.addEventListener('click', function () {

        buscador.value = '';
        filtroRol.value = '';
        filtroEstado.value = '';

        filtrarUsuarios();

        buscador.focus();

    });

});

</script>

<?php

require __DIR__ . '/../layouts/footer.php';

?>
