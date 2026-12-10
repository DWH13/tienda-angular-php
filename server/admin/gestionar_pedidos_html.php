<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar pedidos - Administración</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require "menu.php" ?>

<main class="contenido">
    <h2 class="seccion">Pedidos realizados</h2>

    <?php if (count($pedidos) == 0): ?>
        <p class="bienvenida">Todavía no hay pedidos.</p>
    <?php endif; ?>

    <div class="lista-pedidos">
        <?php foreach ($pedidos as $pedido): ?>
            <?php require "gestionar_pedidos_elemento_html.php" ?>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>