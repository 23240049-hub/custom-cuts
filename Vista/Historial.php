<?php

$completadas = 0;
$canceladas = 0;
$importe = 0;

foreach ($citas as $cita) {

    if ($cita['estado'] === 'Completada') {

        $completadas++;

        $importe += (float) $cita['precio'];

    } elseif ($cita['estado'] === 'Cancelada') {

        $canceladas++;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Historial</title>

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

            <h2>Historial de citas</h2>

            <div class="perfil">

                <?= htmlspecialchars($_SESSION['nombre']) ?>

            </div>

        </header>

        <section class="bienvenida">

            <h1>Historial</h1>

            <p>
                Consulta los servicios realizados
                y las citas canceladas.
            </p>

        </section>

        <!-- ESTADISTICAS DEL HISTORIAL -->

        <section class="estadisticas">

            <div class="tarjeta">

                <span class="icono-tarjeta">✓</span>

                <h2><?= $completadas ?></h2>

                <p>Citas completadas</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">✕</span>

                <h2><?= $canceladas ?></h2>

                <p>Citas canceladas</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">$</span>

                <h2>
                    $<?= number_format($importe, 2) ?>
                </h2>

                <p>Importe de citas completadas</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">▦</span>

                <h2><?= count($citas) ?></h2>

                <p>Total en historial</p>

            </div>

        </section>

        <!-- HISTORIAL DE CITAS -->

        <section class="bloque-modulo">

            <h2>Historial de reservaciones</h2>

            <!-- FILTROS -->

            <div class="campos-formulario">

                <div>

                    <label for="buscarHistorial">
                        Buscar cita
                    </label>

                    <input type="search"
                           id="buscarHistorial"
                           placeholder="Cliente, barbero, servicio...">

                </div>

                <div>

                    <label for="filtroEstado">
                        Estado
                    </label>

                    <select id="filtroEstado">

                        <option value="">
                            Todos los estados
                        </option>

                        <option value="Completada">
                            Completadas
                        </option>

                        <option value="Cancelada">
                            Canceladas
                        </option>

                    </select>

                </div>

                <div>

                    <label for="filtroFecha">
                        Fecha de la cita
                    </label>

                    <input type="date"
                           id="filtroFecha">

                </div>

            </div>

            <!-- LIMPIAR FILTROS -->

            <div class="acciones-formulario">

                <button type="button"
                        id="limpiarFiltros">

                    Limpiar filtros

                </button>

            </div>

            <!-- TABLA -->

            <div class="tabla-responsive">

                <table class="tabla-modulo"
                       id="tablaHistorial">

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
                            <th>Registró</th>
                            <th>Estado</th>
                            <th>Observaciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($citas as $cita): ?>

                            <tr
                                data-estado="<?= htmlspecialchars($cita['estado']) ?>"
                                data-fecha="<?= htmlspecialchars($cita['fecha']) ?>">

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

                                    <?= htmlspecialchars($cita['usuario']) ?>

                                </td>

                                <td>

                                    <?php if ($cita['estado'] === 'Completada'): ?>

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

                                    <?= htmlspecialchars($cita['observaciones'] ?? '') ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- MENSAJE SIN RESULTADOS -->

            <div class="sin-registros"
                 id="sinResultados"
                 <?= empty($citas) ? '' : 'hidden' ?>>

                <span>▦</span>

                <h3>No se encontraron citas</h3>

                <p>
                    Las citas completadas y canceladas
                    aparecerán aquí.
                </p>

            </div>

            <p class="total-registros"
               id="totalHistorial">

                Total de registros: <?= count($citas) ?>

            </p>

        </section>

        <footer class="pie-panel">

            Custom Cuts | Sistema de gestión de citas

        </footer>

    </main>

    <script src="js/panel.js"></script>
    <script src="js/historial.js"></script>

</body>
</html>