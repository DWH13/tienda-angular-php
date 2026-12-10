<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto - Administración</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require "menu.php" ?>
<main class="contenido">
    <h1 class="bienvenida">Editar manga</h1>

    <form class="form-registro-producto" action="guardar_cambios_producto.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $manga["id"] ?>">

        <div class="campo ancho">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="150" value="<?= $manga["titulo"] ?>">
        </div>

        <div class="campo ancho">
            <label for="portada">Portada</label>
            <img class="imagen-actual" src="../imagenes/<?= $manga["id"] ?>_1.jpg" alt="Portada actual">
            <input type="file" id="portada" name="portada">
        </div>

        <div class="campo ancho">
            <label for="imagen2">Imagen 2</label>
            <img class="imagen-actual" src="../imagenes/<?= $manga["id"] ?>_2.jpg" alt="Imagen 2 actual">
            <input type="file" id="imagen2" name="imagen2">
        </div>

        <div class="campo ancho">
            <label for="imagen3">Imagen 3</label>
            <img class="imagen-actual" src="../imagenes/<?= $manga["id"] ?>_3.jpg" alt="Imagen 3 actual">
            <input type="file" id="imagen3" name="imagen3">
        </div>

        <div class="campo">
            <label for="autor">Autor</label>
            <input type="text" id="autor" name="autor" maxlength="150" value="<?= $manga["autor"] ?>">
        </div>

        <div class="campo">
            <label for="editorial">Editorial</label>
            <input type="text" id="editorial" name="editorial" maxlength="100" value="<?= $manga["editorial"] ?>">
        </div>

        <div class="campo">
        <label for="genero">Género</label>
            <select id="genero" name="genero">
                <option value="">-- Elige un género --</option>
                <option <?= $manga["genero"] == "Shonen" ? "selected" : "" ?>>Shonen</option>
                <option <?= $manga["genero"] == "Seinen" ? "selected" : "" ?>>Seinen</option>
                <option <?= $manga["genero"] == "Acción" ? "selected" : "" ?>>Acción</option>
                <option <?= $manga["genero"] == "Aventura" ? "selected" : "" ?>>Aventura</option>
                <option <?= $manga["genero"] == "Comedia" ? "selected" : "" ?>>Comedia</option>
                <option <?= $manga["genero"] == "Deportes" ? "selected" : "" ?>>Deportes</option>
                <option <?= $manga["genero"] == "Drama" ? "selected" : "" ?>>Drama</option>
                <option <?= $manga["genero"] == "Fantasía" ? "selected" : "" ?>>Fantasía</option>
                <option <?= $manga["genero"] == "Histórico" ? "selected" : "" ?>>Histórico</option>
                <option <?= $manga["genero"] == "Romance" ? "selected" : "" ?>>Romance</option>
                <option <?= $manga["genero"] == "Terror" ? "selected" : "" ?>>Terror</option>
                <option <?= $manga["genero"] == "Thriller" ? "selected" : "" ?>>Thriller</option>
                <option <?= $manga["genero"] == "Ciencia ficción" ? "selected" : "" ?>>Ciencia ficción</option>
            </select>
        </div>

        <div class="campo">
            <label for="idioma">Idioma</label>
            <select id="idioma" name="idioma">
                <option <?= $manga["idioma"] == "Español" ? "selected" : "" ?>>Español</option>
                <option <?= $manga["idioma"] == "Japonés" ? "selected" : "" ?>>Japonés</option>
            </select>
        </div>

        <div class="campo">
            <label for="volumen">Volumen</label>
            <input type="number" id="volumen" name="volumen" min="1" value="<?= $manga["volumen"] ?>">
        </div>

        <div class="campo">
            <label for="precio">Precio (€)</label>
            <input type="number" id="precio" name="precio" min="0" step="0.01" value="<?= $manga["precio"] ?>">
        </div>

        <div class="campo">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="<?= $manga["stock"] ?>">
        </div>

        <div class="acciones">
            <a href="gestionar_productos.php" class="boton">
                <span class="luz"></span> CANCELAR
            </a>
            <button type="submit" class="boton guardar">
                <span class="luz"></span> GUARDAR CAMBIOS
            </button>
        </div>
    </form>
</main>

</body>
</html>