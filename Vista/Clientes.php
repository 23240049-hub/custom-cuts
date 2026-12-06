<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Clientes</title>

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

            <h2>Gestión de clientes</h2>

            <div class="perfil">
                <?= htmlspecialchars($_SESSION['nombre']) ?>
            </div>

        </header>

        <section class="bienvenida">

            <h1>Clientes</h1>

            <p>Administra los clientes de tu barbería.</p>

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

        <!-- FORMULARIO DE CLIENTES -->

        <section class="bloque-modulo">

            <h2>
                <?= $clienteEditar ?
                    'Modificar cliente' : 'Registrar cliente' ?>
            </h2>

            <form method="POST"
                  action="index.php?modulo=clientes">

                <input type="hidden"
                       name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="accion"
                       value="<?= $clienteEditar ?
                           'modificar_cliente' : 'registrar_cliente' ?>">

                <input type="hidden"
                       name="id_cliente"
                       value="<?= (int) ($clienteEditar['id_cliente'] ?? 0) ?>">

                <div class="campos-formulario">

                    <div>

                        <label for="nombre">
                            Nombre completo
                        </label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               maxlength="100"
                               value="<?= htmlspecialchars($clienteEditar['nombre'] ?? '') ?>"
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
                               value="<?= htmlspecialchars($clienteEditar['telefono'] ?? '') ?>"
                               required>

                    </div>

                    <div>

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <input type="email"
                               id="correo"
                               name="correo"
                               maxlength="100"
                               value="<?= htmlspecialchars($clienteEditar['correo'] ?? '') ?>">

                    </div>

                </div>

                <div class="acciones-formulario">

                    <button type="submit">

                        <?= $clienteEditar ?
                            'Guardar cambios' : 'Registrar cliente' ?>

                    </button>

                    <?php if ($clienteEditar): ?>

                        <a class="boton-secundario"
                           href="index.php?modulo=clientes">

                            Cancelar

                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- TABLA DE CLIENTES -->

        <section class="bloque-modulo">

            <div class="encabezado-seccion">

                <h2>Clientes registrados</h2>

                <input type="search"
                       id="buscarCliente"
                       class="buscador"
                       placeholder="Buscar cliente..."
                       aria-label="Buscar cliente">

            </div>

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaClientes">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($clientes as $cliente): ?>

                            <tr>

                                <td>
                                    <?= (int) $cliente['id_cliente'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['nombre']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['telefono']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['correo'] ?? '') ?>
                                </td>

                                <td>

                                    <?php if ($cliente['estado'] == 1): ?>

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
                                           href="index.php?modulo=clientes&editar=<?= (int) $cliente['id_cliente'] ?>">

                                            Editar

                                        </a>

                                        <form method="POST"
                                              action="index.php?modulo=clientes"
                                              class="formulario-estado">

                                            <input type="hidden"
                                                   name="csrf"
                                                   value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                            <input type="hidden"
                                                   name="id_cliente"
                                                   value="<?= (int) $cliente['id_cliente'] ?>">

                                            <?php if ($cliente['estado'] == 1): ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="desactivar_cliente">

                                                <button type="submit"
                                                        class="boton-baja">

                                                    Desactivar

                                                </button>

                                            <?php else: ?>

                                                <input type="hidden"
                                                       name="accion"
                                                       value="reactivar_cliente">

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

            <p class="total-registros" id="totalClientes">

                Total de clientes: <?= count($clientes) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/clientes.js"></script>

</body>
</html>