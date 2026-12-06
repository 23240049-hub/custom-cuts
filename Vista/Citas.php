<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Citas</title>

    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/panel.css">
    <link rel="stylesheet" href="css/modulos.css">
    <link rel="stylesheet" href="css/citas.css">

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

            <h2>Gestión de citas</h2>

            <div class="perfil">
                <?= htmlspecialchars($_SESSION['nombre']) ?>
            </div>

        </header>

        <section class="bienvenida">

            <h1>Citas</h1>

            <p>Organiza las reservaciones de tu barbería.</p>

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

        <!-- CONFIRMACION DE LA CITA -->

        <?php if (!empty($confirmacion)): ?>

            <section class="confirmacion-cita">

                <div class="marca-confirmacion">

                    <span>✂</span>

                    <h2>CUSTOM CUTS</h2>

                    <p>BARBER SHOP</p>

                </div>

                <h2 class="titulo-confirmacion">
                    ¡Cita confirmada!
                </h2>

                <p>
                    Gracias por agendar tu cita con nosotros.
                </p>

                <div class="datos-confirmacion">

                    <p>
                        <strong>Cliente:</strong>
                        <?= htmlspecialchars($confirmacion['cliente']) ?>
                    </p>

                    <p>
                        <strong>Barbero:</strong>
                        <?= htmlspecialchars($confirmacion['barbero']) ?>
                    </p>

                    <p>
                        <strong>Servicio:</strong>
                        <?= htmlspecialchars($confirmacion['servicio']) ?>
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        <?= htmlspecialchars($confirmacion['fecha']) ?>
                    </p>

                    <p>
                        <strong>Hora:</strong>
                        <?= htmlspecialchars($confirmacion['hora']) ?>
                    </p>

                    <p>
                        <strong>Duración:</strong>
                        <?= (int) $confirmacion['duracion'] ?> minutos
                    </p>

                    <p>
                        <strong>Precio:</strong>
                        $<?= htmlspecialchars($confirmacion['precio']) ?> MXN
                    </p>

                </div>

                <div class="aviso-tolerancia">

                    <h3>Política de puntualidad</h3>

                    <p>
                        Tienes 5 minutos de tolerancia después
                        de la hora agendada. Si llegas después
                        de este tiempo, perderás tu cita.
                    </p>

                    <strong>

                        Hora límite de llegada:

                        <?= htmlspecialchars($confirmacion['horaLimite']) ?>

                    </strong>

                </div>

                <?php if (!empty($confirmacion['whatsapp'])): ?>

                    <a class="boton-whatsapp"
                       href="<?= htmlspecialchars($confirmacion['whatsapp']) ?>"
                       target="_blank"
                       rel="noopener noreferrer">

                        Enviar confirmación por WhatsApp

                    </a>

                <?php endif; ?>

                <button type="button"
                        id="copiarConfirmacion"
                        class="boton-copiar"
                        data-mensaje="<?= htmlspecialchars($confirmacion['mensaje'], ENT_QUOTES, 'UTF-8') ?>">

                    Copiar confirmación

                </button>

                <p class="despedida-confirmacion">

                    ¡Te esperamos en Custom Cuts!

                </p>

            </section>

        <?php endif; ?>

        <!-- FORMULARIO DE CITAS -->

        <section class="bloque-modulo">

            <h2>

                <?= $citaEditar ?
                    'Modificar cita' : 'Registrar nueva cita' ?>

            </h2>

            <form method="POST"
                  id="formularioCita"
                  action="index.php?modulo=citas">

                <input type="hidden"
                       name="csrf"
                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <input type="hidden"
                       name="accion"
                       value="<?= $citaEditar ?
                           'modificar_cita' : 'registrar_cita' ?>">

                <input type="hidden"
                        id="id_cita"
                        name="id_cita"
                        value="<?= (int) ($citaEditar['id_cita'] ?? 0) ?>">
                        <div class="campos-formulario">

                    <!-- CLIENTE -->

                    <div>

                        <label for="id_cliente">
                            Cliente
                        </label>

                        <select id="id_cliente"
                                name="id_cliente"
                                required>

                            <option value="">
                                Seleccionar cliente
                            </option>

                            <?php foreach ($clientes as $cliente): ?>

                                <option
                                    value="<?= (int) $cliente['id_cliente'] ?>"

                                    <?= ($citaEditar['id_cliente'] ?? 0)
                                        == $cliente['id_cliente']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($cliente['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- BARBERO -->

                    <div>

                        <label for="id_barbero">
                            Barbero
                        </label>

                        <select id="id_barbero"
                                name="id_barbero"
                                required>

                            <option value="">
                                Seleccionar barbero
                            </option>

                            <?php foreach ($barberos as $barbero): ?>

                                <option
                                    value="<?= (int) $barbero['id_barbero'] ?>"

                                    <?= ($citaEditar['id_barbero'] ?? 0)
                                        == $barbero['id_barbero']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($barbero['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- SERVICIO -->

                    <div>

                        <label for="id_servicio">
                            Servicio
                        </label>

                        <select id="id_servicio"
                                name="id_servicio"

                                data-servicio-original="<?= (int) ($citaEditar['id_servicio'] ?? 0) ?>"

                                data-precio-original="<?= htmlspecialchars($citaEditar['precio'] ?? '') ?>"

                                data-duracion-original="<?= (int) ($citaEditar['duracion'] ?? 0) ?>"

                                required>

                            <option value="">
                                Seleccionar servicio
                            </option>

                            <?php foreach ($servicios as $servicio): ?>

                                <option
                                    value="<?= (int) $servicio['id_servicio'] ?>"

                                    data-precio="<?= htmlspecialchars($servicio['precio']) ?>"

                                    data-duracion="<?= (int) $servicio['duracion'] ?>"

                                    <?= ($citaEditar['id_servicio'] ?? 0)
                                        == $servicio['id_servicio']
                                        ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($servicio['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- FECHA -->

                    <div>

                        <label for="fecha">
                            Fecha de la cita
                        </label>

                        <input type="date"
                               id="fecha"
                               name="fecha"
                               min="<?= date('Y-m-d') ?>"
                               value="<?= htmlspecialchars($citaEditar['fecha'] ?? date('Y-m-d')) ?>"
                               required>

                    </div>

                    <!-- HORA -->

                    <div>

                        <label for="hora">
                            Hora de la cita
                        </label>

                        <input type="time"
                               id="hora"
                               name="hora"
                               min="09:00"
                               max="20:00"
                               step="60"
                               value="<?= htmlspecialchars(substr($citaEditar['hora'] ?? '', 0, 5)) ?>"
                               required>

                    </div>

                    <!-- TOLERANCIA -->

                    <div>

                        <label for="horaLimite">
                            Hora límite de llegada
                        </label>

                        <input type="text"
                               id="horaLimite"
                               value="--:--"
                               readonly>

                    </div>

                </div>

                <!-- DISPONIBILIDAD DEL BARBERO -->

<div id="estadoDisponibilidad"
     class="disponibilidad disponibilidad-neutral"
     role="status"
     aria-live="polite">

    Selecciona un barbero, servicio, fecha y hora
    para consultar la disponibilidad.

</div>

<div class="campos-formulario">

    <div>

        <label for="horaFinalizacion">
            Hora de finalización
        </label>

        <input type="text"
               id="horaFinalizacion"
               value="--:--"
               readonly>

    </div>

</div>



                <!-- PRECIO Y DURACION -->


                <div class="resumen-servicio">

                    <div>

                        <p>Precio del servicio</p>

                        <h2 id="precioServicio">
                            $0.00
                        </h2>

                    </div>

                    <div>

                        <p>Duración estimada</p>

                        <h2 id="duracionServicio">
                            0 minutos
                        </h2>

                    </div>

                </div>

                <!-- OBSERVACIONES -->

                <label for="observaciones">
                    Observaciones
                </label>

                <textarea id="observaciones"
                          name="observaciones"
                          maxlength="255"
                          rows="3"
                          placeholder="Observaciones adicionales"><?= htmlspecialchars($citaEditar['observaciones'] ?? '') ?></textarea>

                <!-- POLITICA DE PUNTUALIDAD -->

                <div class="aviso-tolerancia">

                    <h3>Aviso importante</h3>

                    <p>
                        El cliente cuenta con 5 minutos de
                        tolerancia después de la hora agendada.
                        Si no llega dentro de ese tiempo,
                        perderá su cita.
                    </p>

                    <p>
                        Horario de atención: 09:00 a 20:00 horas.
                    </p>

                </div>

                <div class="acciones-formulario">

                    <button type="submit"
        id="botonRegistrarCita"
        disabled>

    <?= $citaEditar ?
        'Guardar cambios' : 'Registrar cita' ?>

</button>

                    <?php if ($citaEditar): ?>

                        <a class="boton-secundario"
                           href="index.php?modulo=citas">

                            Cancelar edición

                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

        <!-- TABLA DE CITAS -->

        <section class="bloque-modulo">

            <div class="encabezado-seccion">

                <h2>Citas registradas</h2>

                <input type="search"
                       id="buscarCita"
                       class="buscador"
                       placeholder="Buscar cita..."
                       aria-label="Buscar cita">

            </div>

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaCitas">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Barbero</th>
                            <th>Servicio</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Duración</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($citas as $cita): ?>

                            <tr>

                                <td>
                                    <?= (int) $cita['id_cita'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cita['cliente']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cita['barbero']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cita['servicio']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y', strtotime($cita['fecha'])) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(substr($cita['hora'], 0, 5)) ?>
                                </td>

                                <td>
                                    <?= (int) $cita['duracion'] ?> min
                                </td>

                                <td>
                                    $<?= number_format((float) $cita['precio'], 2) ?>
                                </td>

                                <td>

                                    <?php if ($cita['estado'] === 'Pendiente'): ?>

                                        <span class="estado-pendiente">
                                            Pendiente
                                        </span>

                                    <?php elseif ($cita['estado'] === 'Completada'): ?>

                                        <span class="estado-activo">
                                            Completada
                                        </span>

                                    <?php else: ?>

                                        <span class="estado-inactivo">
                                            Cancelada
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ($cita['estado'] === 'Pendiente'): ?>

                                        <div class="acciones-tabla">

                                            <a class="boton-editar"
                                               href="index.php?modulo=citas&editar=<?= (int) $cita['id_cita'] ?>">

                                                Editar

                                            </a>

                                            <!-- COMPLETAR CITA -->

                                            <form method="POST"
                                                  action="index.php?modulo=citas"
                                                  class="formulario-estado-cita">

                                                <input type="hidden"
                                                       name="csrf"
                                                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                                <input type="hidden"
                                                       name="id_cita"
                                                       value="<?= (int) $cita['id_cita'] ?>">

                                                <input type="hidden"
                                                       name="accion"
                                                       value="completar_cita">

                                                <button type="submit"
                                                        class="boton-reactivar">

                                                    Completar

                                                </button>

                                            </form>

                                            <!-- CANCELAR CITA -->

                                            <form method="POST"
                                                  action="index.php?modulo=citas"
                                                  class="formulario-estado-cita">

                                                <input type="hidden"
                                                       name="csrf"
                                                       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                                                <input type="hidden"
                                                       name="id_cita"
                                                       value="<?= (int) $cita['id_cita'] ?>">

                                                <input type="hidden"
                                                       name="accion"
                                                       value="cancelar_cita">

                                                <button type="submit"
                                                        class="boton-baja">

                                                    Cancelar

                                                </button>

                                            </form>

                                        </div>

                                    <?php else: ?>

                                        <span>Sin acciones</span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p class="total-registros" id="totalCitas">

                Total de citas: <?= count($citas) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/citas.js"></script>

</body>
</html>