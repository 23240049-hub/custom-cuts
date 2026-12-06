<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Servicios</title>

    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/panel.css">
    <link rel="stylesheet" href="css/modulos.css">

</head>

<body class="pagina-panel">

    <?php require __DIR__ . '/Menu.php'; ?>

    <main class="contenido-panel">

        <header class="barra-superior">

            <button type="button"
                    id="botonMenu"
                    class="boton-menu"
                    aria-label="Mostrar menu"
                    aria-controls="menuLateral"
                    aria-expanded="false">
                ☰
            </button>

            <h2>Gestión de servicios</h2>

            <div class="perfil">
                <?= htmlspecialchars($_SESSION['nombre']) ?>
            </div>

        </header>

        <section class="bienvenida">

            <h1>Servicios</h1>

            <p>Administra los servicios de tu barbería.</p>

        </section>

        <!-- MENSAJES -->

        <?php if (!empty($mensaje)): ?>

            <div class="mensaje-exito">

                <?= htmlspecialchars($mensaje) ?>

            </div>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <div class="mensaje-error">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <!-- FORMULARIO DE SERVICIOS -->

        <section class="bloque-modulo">

            <h2>

                <?= $servicioEditar ?
                    'Modificar servicio' : 'Registrar servicio' ?>

            </h2>

            <form method="POST"
                  action="index.php?modulo=servicios">

                <input type="hidden"
                       name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="accion"
                       value="<?= $servicioEditar ?
                           'modificar_servicio' : 'registrar_servicio' ?>">

                <input type="hidden"
                       name="id_servicio"
                       value="<?= (int) ($servicioEditar['id_servicio'] ?? 0) ?>">

                <div class="campos-formulario">

                    <div>

                        <label for="nombre">
                            Nombre del servicio
                        </label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               maxlength="100"
                               value="<?= htmlspecialchars($servicioEditar['nombre'] ?? '') ?>"
                               required>

                    </div>

                    <div>

                        <label for="descripcion">
                            Descripción
                        </label>

                        <input type="text"
                               id="descripcion"
                               name="descripcion"
                               maxlength="255"
                               value="<?= htmlspecialchars($servicioEditar['descripcion'] ?? '') ?>">

                    </div>

                    <div>

                        <label for="precio">
                            Precio ($ MXN)
                        </label>

                        <input type="number"
                               id="precio"
                               name="precio"
                               min="0.01"
                               max="99999999.99"
                               step="0.01"
                               value="<?= htmlspecialchars($servicioEditar['precio'] ?? '') ?>"
                               required>

                    </div>

                    <div>

                        <label for="duracion">
                            Duración (minutos)
                        </label>

                        <input type="number"
                               id="duracion"
                               name="duracion"
                               min="1"
                               max="480"
                               step="1"
                               value="<?= htmlspecialchars($servicioEditar['duracion'] ?? '') ?>"
                               required>

                    </div>

                </div>

                <div class="acciones-formulario">

                    <button type="submit">

                        <?= $servicioEditar ?
                            'Guardar cambios' : 'Registrar servicio' ?>

                    </button>

                    <?php if ($servicioEditar): ?>

                        <a class="boton-secundario"
                           href="index.php?modulo=servicios">

                            Cancelar

                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- TABLA DE SERVICIOS -->

        <section class="bloque-modulo">

            <div class="encabezado-seccion">

                <h2>Servicios registrados</h2>

                <input type="search"
                       id="buscarServicio"
                       class="buscador"
                       placeholder="Buscar servicio..."
                       aria-label="Buscar servicio">

            </div>

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaServicios">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Duración</th>
                            <th>Estado</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($servicios as $servicio): ?>

                            <tr>

                                <td>

                                    <?= (int) $servicio['id_servicio'] ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($servicio['nombre']) ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($servicio['descripcion'] ?? '') ?>

                                </td>

                                <td>

                                    $<?= number_format((float) $servicio['precio'], 2) ?>

                                </td>

                                <td>

                                    <?= (int) $servicio['duracion'] ?> min

                                </td>

                                <td>

                                    <?php if ($servicio['estado'] == 1): ?>

                                        <span class="estado-activo">

                                            Activo

                                        </span>

                                    <?php else: ?>

                                        <span class="estado-inactivo">

                                            Inactivo

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <div class="acciones-tabla">

                                        <a class="boton-editar"
                                           href="index.php?modulo=servicios&editar=<?= (int) $servicio['id_servicio'] ?>">

                                            Editar

                                        </a>

                                        <form method="POST"
                                              action="index.php?modulo=servicios"
                                              class="formulario-estado">

                                            <input type="hidden"
                                                   name="csrf"
                                                   value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                            <input type="hidden"
                                                   name="id_servicio"
                                                   value="<?= (int) $servicio['id_servicio'] ?>">

                                            <?php if ($servicio['estado'] == 1): ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="desactivar_servicio">

                                                <button type="submit"
                                                        class="boton-baja">

                                                    Desactivar

                                                </button>

                                            <?php else: ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="reactivar_servicio">

                                                <button type="submit"
                                                        class="boton-reactivar">

                                                    Reactivar

                                                </button>

                                            <?php endif; ?>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p class="total-registros" id="totalServicios">

                Total de servicios: <?= count($servicios) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/servicios.js"></script>

</body>
</html>