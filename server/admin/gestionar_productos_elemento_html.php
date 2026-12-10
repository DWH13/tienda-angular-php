<article class="tarjeta">
    <div class="franjas"></div>

    <div class="portada">
        <div class="carrusel">
            <img src="../imagenes/<?= $manga["id"] ?>_1.jpg" alt="<?= $manga["titulo"] ?>">

            <button class="flecha izquierda" onclick="anterior(this)">‹</button>
            <button class="flecha derecha" onclick="siguiente(this)">›</button>
        </div>
    </div>

    <div class="datos">
        <h3 class="titulo-manga"><?= $manga["titulo"] ?></h3>
        <p class="volumen">Vol. <?= $manga["volumen"] ?></p>

        <div class="etiquetas">
            <span class="etiqueta genero"><?= $manga["genero"] ?></span>
            <span class="etiqueta idioma"><?= $manga["idioma"] ?></span>
        </div>

        <p class="dato"><span>Autor</span> <?= $manga["autor"] ?></p>
        <p class="dato"><span>Editorial</span> <?= $manga["editorial"] ?></p>

        <div class="pie">
            <span class="precio"><?= $manga["precio"] ?> €</span>
            <?php if ($manga["stock"] > 0): ?>
                <span class="stock disponible">● <?= $manga["stock"] ?> en stock</span>
            <?php else: ?>
                <span class="stock agotado">● Agotado</span>
            <?php endif; ?>
        </div>

        <div class="acciones-tarjeta">
            <a class="boton editar" href="editar_producto.php?idProducto=<?= $manga["id"] ?>">
                <span class="luz"></span> EDITAR
            </a>
            <a class="boton borrar" onclick="return confirm('¿Estás seguro?')" href="?idBorrar=<?= $manga["id"] ?>">
                <span class="luz"></span> BORRAR
            </a>
        </div>
    </div>
</article>