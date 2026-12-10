<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>    
<?php require "menu.php" ?>
<main class="contenido">
    <h2 class="seccion">Gestion de los productos de la tienda</h2>
    <div class="listado">
        <?php foreach ($mangas as $manga): ?>
            <?php require "gestionar_productos_elemento_html.php" ?>
        <?php endforeach; ?>
    </div>
</main>
<script>
    function siguiente(boton) {
        let foto = boton.parentElement.querySelector("img");
        let actual = parseInt(foto.src.split("_").pop());
        let n = actual + 1;
        if (n > 3) {
            n = 1;
        }
        foto.src = foto.src.replace("_" + actual + ".jpg", "_" + n + ".jpg");
    }

    function anterior(boton) {
        let foto = boton.parentElement.querySelector("img");
        let actual = parseInt(foto.src.split("_").pop());
        let n = actual - 1;
        if (n < 1) {
            n = 3;
        }
        foto.src = foto.src.replace("_" + actual + ".jpg", "_" + n + ".jpg");
    }
</script>
</body>
</html>