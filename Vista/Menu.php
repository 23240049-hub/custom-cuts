<?php

$moduloActual = $_GET['modulo'] ?? 'inicio';

?>

<aside class="menu-lateral" id="menuLateral">

    <div class="logo-panel">
        <span>✂</span>
        <h2>CUSTOM CUTS</h2>
        <p>BARBER SHOP</p>
    </div>

    <p class="titulo-menu">ADMINISTRACIÓN</p>

    <nav class="navegacion">

        <a href="index.php"
           class="<?= $moduloActual === 'inicio' ? 'activo' : '' ?>">
            Inicio
        </a>

        <a href="index.php?modulo=citas"
           class="<?= $moduloActual === 'citas' ? 'activo' : '' ?>">
            Citas
        </a>

        <a href="index.php?modulo=clientes"
           class="<?= $moduloActual === 'clientes' ? 'activo' : '' ?>">
            Clientes
        </a>

        <?php if ($_SESSION['id_rol'] == 1): ?>

            <a href="index.php?modulo=barberos"
               class="<?= $moduloActual === 'barberos' ? 'activo' : '' ?>">
                Barberos
            </a>

            <a href="index.php?modulo=servicios"
               class="<?= $moduloActual === 'servicios' ? 'activo' : '' ?>">
                Servicios
            </a>

        <?php endif; ?>

        <a href="index.php?modulo=historial"
           class="<?= $moduloActual === 'historial' ? 'activo' : '' ?>">
            Historial
        </a>

        <?php if ($_SESSION['id_rol'] == 1): ?>

            <a href="index.php?modulo=usuarios"
               class="<?= $moduloActual === 'usuarios' ? 'activo' : '' ?>">
                Usuarios
            </a>

        <?php endif; ?>

    </nav>

    <form action="index.php"
          method="POST"
          class="formulario-salir">

        <input type="hidden"
               name="accion"
               value="logout">

        <input type="hidden"
               name="csrf"
               value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

        <button type="submit">
            Cerrar sesión
        </button>

    </form>

</aside>