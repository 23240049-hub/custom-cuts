<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Usuarios</title>

    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/panel.css">
    <link rel="stylesheet" href="css/modulos.css">
    <link rel="stylesheet" href="css/usuarios.css">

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

            <h2>Gestión de usuarios</h2>

            <div class="perfil">

                <?= htmlspecialchars($_SESSION['nombre']) ?>

            </div>

        </header>

        <section class="bienvenida">

            <h1>Usuarios</h1>

            <p>
                Administra las cuentas y permisos
                del sistema Custom Cuts.
            </p>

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

        <!-- FORMULARIO DE USUARIOS -->

        <section class="bloque-modulo">

            <h2>

                <?= $usuarioEditar ?
                    'Modificar usuario' : 'Registrar usuario' ?>

            </h2>

            <form method="POST"
                  id="formularioUsuario"
                  action="index.php?modulo=usuarios">

                <input type="hidden"
                       name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="accion"
                       value="<?= $usuarioEditar ?
                           'modificar_usuario' : 'registrar_usuario' ?>">

                <input type="hidden"
                       name="id_usuario"
                       value="<?= (int) ($usuarioEditar['id_usuario'] ?? 0) ?>">

                <div class="campos-formulario">

                    <!-- NOMBRE -->

                    <div>

                        <label for="nombre">
                            Nombre completo
                        </label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               maxlength="100"
                               value="<?= htmlspecialchars($usuarioEditar['nombre'] ?? '') ?>"
                               required>

                    </div>

                    <!-- CORREO -->

                    <div>

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <input type="email"
                               id="correo"
                               name="correo"
                               maxlength="100"
                               value="<?= htmlspecialchars($usuarioEditar['correo'] ?? '') ?>"
                               required>

                    </div>

                    <!-- ROL -->

                    <div>

                        <label for="id_rol">
                            Rol del usuario
                        </label>

                        <?php

                        $esCuentaPropia =
                            $usuarioEditar &&
                            $usuarioEditar['id_usuario']
                            == $_SESSION['id_usuario'];

                        ?>

                        <select id="id_rol"
                                name="id_rol"
                                <?= $esCuentaPropia ? 'disabled' : '' ?>
                                required>

                            <option value="">
                                Seleccionar rol
                            </option>

                            <?php foreach ($roles as $rol): ?>

                                <option
                                    value="<?= (int) $rol['id_rol'] ?>"

                                    <?= ($usuarioEditar['id_rol'] ?? 0)
                                        == $rol['id_rol']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($rol['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if ($esCuentaPropia): ?>

                            <input type="hidden"
                                   name="id_rol"
                                   value="<?= (int) $usuarioEditar['id_rol'] ?>">

                        <?php endif; ?>

                    </div>

                    <!-- CONTRASENA PARA NUEVOS USUARIOS -->

                    <?php if (!$usuarioEditar): ?>

                        <div>

                            <label for="contrasena">
                                Contraseña
                            </label>

                            <input type="password"
                                   id="contrasena"
                                   name="contrasena"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>

                        </div>

                        <div>

                            <label for="confirmacion">
                                Confirmar contraseña
                            </label>

                            <input type="password"
                                   id="confirmacion"
                                   name="confirmacion"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>

                        </div>

                    <?php endif; ?>

                </div>

                <?php if (!$usuarioEditar): ?>

                    <div class="mostrar-contrasena">

                        <input type="checkbox"
                               id="mostrarContrasena">

                        <label for="mostrarContrasena">
                            Mostrar contraseñas
                        </label>

                    </div>

                    <p class="aviso-seguridad">

                        La contraseña debe contener
                        al menos 8 caracteres.

                    </p>

                <?php endif; ?>

                <div class="acciones-formulario">

                    <button type="submit">

                        <?= $usuarioEditar ?
                            'Guardar cambios' : 'Registrar usuario' ?>

                    </button>

                    <?php if ($usuarioEditar): ?>

                        <a class="boton-secundario"
                           href="index.php?modulo=usuarios">

                            Cancelar edición

                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- CAMBIAR CONTRASENA -->

        <?php if ($usuarioEditar): ?>

            <section class="bloque-modulo">

                <h2>Cambiar contraseña</h2>

                <p class="aviso-seguridad">

                    Actualizar contraseña de:

                    <strong>

                        <?= htmlspecialchars($usuarioEditar['nombre']) ?>

                    </strong>

                </p>

                <form method="POST"
                      id="formularioContrasena"
                      action="index.php?modulo=usuarios">

                    <input type="hidden"
                           name="csrf"
                           value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                    <input type="hidden"
                           name="accion"
                           value="cambiar_contrasena">

                    <input type="hidden"
                           name="id_usuario"
                           value="<?= (int) $usuarioEditar['id_usuario'] ?>">

                    <div class="campos-formulario">

                        <div>

                            <label for="nuevaContrasena">
                                Nueva contraseña
                            </label>

                            <input type="password"
                                   id="nuevaContrasena"
                                   name="contrasena"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>

                        </div>

                        <div>

                            <label for="confirmarNueva">
                                Confirmar nueva contraseña
                            </label>

                            <input type="password"
                                   id="confirmarNueva"
                                   name="confirmacion"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>

                        </div>

                    </div>

                    <div class="mostrar-contrasena">

                        <input type="checkbox"
                               id="mostrarNuevaContrasena">

                        <label for="mostrarNuevaContrasena">
                            Mostrar contraseñas
                        </label>

                    </div>

                    <div class="acciones-formulario">

                        <button type="submit">

                            Actualizar contraseña

                        </button>

                    </div>

                </form>

            </section>

        <?php endif; ?>

        <!-- TABLA DE USUARIOS -->

        <section class="bloque-modulo">

            <div class="encabezado-seccion">

                <h2>Usuarios registrados</h2>

                <input type="search"
                       id="buscarUsuario"
                       class="buscador"
                       placeholder="Buscar usuario..."
                       aria-label="Buscar usuario">

            </div>

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaUsuarios">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($usuarios as $usuario): ?>

                            <tr>

                                <td>

                                    <?= (int) $usuario['id_usuario'] ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($usuario['nombre']) ?>

                                    <?php if ($usuario['id_usuario']
                                        == $_SESSION['id_usuario']): ?>

                                        <span class="cuenta-propia">

                                            (Tú)

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars($usuario['correo']) ?>

                                </td>

                                <td>

                                    <?php if ($usuario['id_rol'] == 1): ?>

                                        <span class="rol-administrador">

                                            <?= htmlspecialchars($usuario['rol']) ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="rol-recepcionista">

                                            <?= htmlspecialchars($usuario['rol']) ?>

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ($usuario['estado'] == 1): ?>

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
                                           href="index.php?modulo=usuarios&editar=<?= (int) $usuario['id_usuario'] ?>">

                                            Editar

                                        </a>

                                        <?php if ($usuario['id_usuario']
                                            != $_SESSION['id_usuario']): ?>

                                            <form method="POST"
                                                  action="index.php?modulo=usuarios"
                                                  class="formulario-estado-usuario">

                                                <input type="hidden"
                                                       name="csrf"
                                                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                                <input type="hidden"
                                                       name="id_usuario"
                                                       value="<?= (int) $usuario['id_usuario'] ?>">

                                                <?php if ($usuario['estado'] == 1): ?>

                                                    <input type="hidden"
                                                           name="accion"
                                                           value="desactivar_usuario">

                                                    <button type="submit"
                                                            class="boton-baja">

                                                        Desactivar

                                                    </button>

                                                <?php else: ?>

                                                    <input type="hidden"
                                                           name="accion"
                                                           value="reactivar_usuario">

                                                    <button type="submit"
                                                            class="boton-reactivar">

                                                        Reactivar

                                                    </button>

                                                <?php endif; ?>

                                            </form>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p class="total-registros"
               id="totalUsuarios">

                Total de usuarios: <?= count($usuarios) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/usuarios.js"></script>

</body>
</html>