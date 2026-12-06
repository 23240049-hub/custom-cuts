<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Panel principal</title>

    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/panel.css">

</head>

<body class="pagina-panel">

    <!-- MENU LATERAL -->

    <?php require __DIR__ . '/Menu.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="contenido-panel">

        <header class="barra-superior">

            <button id="botonMenu"
                    class="boton-menu"
                    type="button"
                    aria-label="Mostrar menú"
                    aria-controls="menuLateral"
                    aria-expanded="false">
                ☰
            </button>

            <h2>Panel principal</h2>

            <div class="perfil">

                <?= htmlspecialchars(
                    $_SESSION['nombre'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        </header>

        <section class="bienvenida">

            <h1>Bienvenido a Custom Cuts</h1>

            <p>Administra tu barbería desde un solo lugar.</p>

        </section>

        <!-- TARJETAS DE ESTADISTICAS -->

        <section class="estadisticas">

            <div class="tarjeta">

                <span class="icono-tarjeta">▦</span>

                <h2><?= (int) $estadisticas['citasHoy'] ?></h2>

                <p>Citas de hoy</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">♙</span>

                <h2><?= (int) $estadisticas['clientes'] ?></h2>

                <p>Clientes activos</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">✂</span>

                <h2><?= (int) $estadisticas['barberos'] ?></h2>

                <p>Barberos activos</p>

            </div>

            <div class="tarjeta">

                <span class="icono-tarjeta">★</span>

                <h2><?= (int) $estadisticas['servicios'] ?></h2>

                <p>Servicios activos</p>

            </div>

        </section>

        <!-- PROXIMAS CITAS -->

        <section class="seccion-citas">

            <div class="encabezado-seccion">

                <h2>Próximas citas</h2>

                <button type="button"
                        class="boton-nuevo"
                        onclick="window.location.href='index.php?modulo=citas'">
                    + Nueva cita
                </button>

            </div>

            <?php if (empty($proximasCitas)): ?>

                <div class="sin-registros">

                    <span>▦</span>

                    <h3>No hay citas programadas</h3>

                    <p>
                        Las próximas citas aparecerán aquí.
                    </p>

                </div>

            <?php else: ?>

                <div class="tabla-responsive">

                    <table>

                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Cliente</th>
                                <th>Barbero</th>
                                <th>Servicio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($proximasCitas as $cita): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($cita['fecha']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($cita['hora']) ?>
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
                                        <span class="estado-pendiente">
                                            <?= htmlspecialchars($cita['estado']) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

        <footer class="pie-panel">
            Custom Cuts | Sistema de gestión de citas
        </footer>

    </main>

    <script src="js/panel.js"></script>

</body>
</html>