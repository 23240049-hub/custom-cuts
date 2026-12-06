<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Barberos</title>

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

            <h2>Gestión de barberos</h2>

            <div class="perfil">

                <?= htmlspecialchars($_SESSION['nombre']) ?>

            </div>

        </header>

        <section class="bienvenida">

            <h1>Barberos</h1>

            <p>Administra el personal de tu barbería.</p>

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

        <!-- FORMULARIO DE BARBEROS -->

        <section class="bloque-modulo">

            <h2>

                <?= $barberoEditar ?
                    'Modificar barbero' : 'Registrar barbero' ?>

            </h2>

            <form method="POST"
                  action="index.php?modulo=barberos">

                <input type="hidden"
                       name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="accion"
                       value="<?= $barberoEditar ?
                           'modificar_barbero' : 'registrar_barbero' ?>">

                <input type="hidden"
                       name="id_barbero"
                       value="<?= (int) ($barberoEditar['id_barbero'] ?? 0) ?>">

                <div class="campos-formulario">

                    <div>

                        <label for="nombre">
                            Nombre completo
                        </label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               maxlength="100"
                               value="<?= htmlspecialchars($barberoEditar['nombre'] ?? '') ?>"
                               required>

                    </div>

                    <div>

                        <label for="telefono">
                            Teléfono
                        </label>

                        <input type="tel"
                               id="telefono"
                               name="telefono"
                               pattern="[0-9]{10}"
                               maxlength="10"
                               value="<?= htmlspecialchars($barberoEditar['telefono'] ?? '') ?>"
                               required>

                    </div>

                </div>

                <div class="acciones-formulario">

                    <button type="submit">

                        <?= $barberoEditar ?
                            'Guardar cambios' : 'Registrar barbero' ?>

                    </button>

                    <?php if ($barberoEditar): ?>

                        <a class="boton-secundario"
                           href="index.php?modulo=barberos">

                            Cancelar

                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- TABLA DE BARBEROS -->

        <section class="bloque-modulo">

            <div class="encabezado-seccion">

                <h2>Barberos registrados</h2>

                <input type="search"
                       id="buscarBarbero"
                       class="buscador"
                       placeholder="Buscar barbero..."
                       aria-label="Buscar barbero">

            </div>

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaBarberos">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($barberos as $barbero): ?>

                            <tr>

                                <td>

                                    <?= (int) $barbero['id_barbero'] ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($barbero['nombre']) ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($barbero['telefono'] ?? '') ?>

                                </td>

                                <td>

                                    <?php if ($barbero['estado'] == 1): ?>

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
                                           href="index.php?modulo=barberos&editar=<?= (int) $barbero['id_barbero'] ?>">

                                            Editar

                                        </a>

                                        <form method="POST"
                                              action="index.php?modulo=barberos"
                                              class="formulario-estado">

                                            <input type="hidden"
                                                   name="csrf"
                                                   value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                            <input type="hidden"
                                                   name="id_barbero"
                                                   value="<?= (int) $barbero['id_barbero'] ?>">

                                            <?php if ($barbero['estado'] == 1): ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="desactivar_barbero">

                                                <button type="submit"
                                                        class="boton-baja">

                                                    Desactivar

                                                </button>

                                            <?php else: ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="reactivar_barbero">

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

            <p class="total-registros" id="totalBarberos">

                Total de barberos: <?= count($barberos) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/barberos.js"></script>

</body>
</html>