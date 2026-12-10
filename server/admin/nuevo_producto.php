<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo producto - Administración</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require "menu.php" ?>
<main class="contenido">
    <h1 class="bienvenida">Registrar nuevo manga</h1>

    <form method="post" class="form-registro-producto" action="guardar_producto.php" method="POST" enctype="multipart/form-data">
        <div class="campo ancho">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="150">
        </div>

        <div class="campo ancho">
            <label for="portada">Portada</label>
            <input type="file" id="portada" name="portada">
        </div>

        <div class="campo ancho">
            <label for="imagen2">Imagen 2</label>
            <input type="file" id="imagen2" name="imagen2">
        </div>

        <div class="campo ancho">
            <label for="imagen3">Imagen 3</label>
            <input type="file" id="imagen3" name="imagen3">
        </div>

        <div class="campo">
            <label for="autor">Autor</label>
            <input type="text" id="autor" name="autor" maxlength="150">
        </div>

        <div class="campo">
            <label for="editorial">Editorial</label>
            <input type="text" id="editorial" name="editorial" maxlength="100">
        </div>

        <div class="campo">
            <label for="genero">Género</label>
            <select id="genero" name="genero">
                <option value="">-- Elige un género --</option>
                <option>Shonen</option>
                <option>Seinen</option>
                <option>Acción</option>
                <option>Aventura</option>
                <option>Comedia</option>
                <option>Deportes</option>
                <option>Drama</option>
                <option>Fantasía</option>
                <option>Histórico</option>
                <option>Romance</option>
                <option>Terror</option>
                <option>Thriller</option>
                <option>Ciencia ficción</option>
            </select>
        </div>

        <div class="campo">
            <label for="idioma">Idioma</label>
            <select id="idioma" name="idioma">
                <option>Español</option>
                <option>Japonés</option>
            </select>
        </div>

        <div class="campo">
            <label for="volumen">Volumen</label>
            <input type="number" id="volumen" name="volumen" min="1">
        </div>

        <div class="campo">
            <label for="precio">Precio (€)</label>
            <input type="number" id="precio" name="precio" min="0" step="0.01">
        </div>

        <div class="campo">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0">
        </div>

        <div class="acciones">
            <button type="reset" class="boton">
                <span class="luz"></span> LIMPIAR
            </button>
            <button type="submit" class="boton guardar">
                <span class="luz"></span> REGISTRAR
            </button>
        </div>
    </form>
</main>

</body>
</html>