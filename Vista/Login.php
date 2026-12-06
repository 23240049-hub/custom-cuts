<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Custom Cuts | Inicio de sesion</title>

    <link rel="stylesheet" href="css/estilos.css">

</head>

<body class="pagina-login">

    <div class="contenedor-login">

        <div class="marca">
            <span class="simbolo">✂</span>
            <h1>CUSTOM CUTS</h1>
            <p>BARBER SHOP</p>
        </div>

        <h2>Iniciar sesión</h2>

        <p class="subtitulo">
            Sistema de gestión de citas
        </p>

        <?php if (!empty($error)): ?>

            <div class="mensaje-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <form action="index.php" method="POST">

            <input type="hidden"
                   name="accion"
                   value="login">

            <input type="hidden"
                   name="csrf"
                   value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

            <label for="correo">
                Correo electrónico
            </label>

            <input type="email"
                   id="correo"
                   name="correo"
                   placeholder="Ingresa tu correo"
                   required>

            <label for="contrasena">
                Contraseña
            </label>

            <input type="password"
                   id="contrasena"
                   name="contrasena"
                   placeholder="Ingresa tu contraseña"
                   required>

            <button type="submit">
                Iniciar sesión
            </button>

        </form>

        <p class="pie">
            Custom Cuts | Administración
        </p>

    </div>

</body>
</html>