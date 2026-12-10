<article class="pedido">
    <div class="franjas"></div>

    <div class="pedido-cabecera">
        <span class="pedido-numero">Pedido #<?= $pedido["id"] ?></span>
        <span class="precio"><?= number_format($pedido["total"], 2) ?> €</span>
    </div>

    <div class="pedido-datos">
        <div>
            <h4>Envío</h4>
            <p class="dato"><span>Nombre</span> <?= $pedido["nombre_completo"] ?></p>
            <p class="dato"><span>Dirección</span> <?= $pedido["direccion"] ?></p>
            <p class="dato"><span>C. postal</span> <?= $pedido["codigo_postal"] ?></p>
            <p class="dato"><span>Teléfono</span> <?= $pedido["telefono"] ?></p>
        </div>
        <div>
            <h4>Pago</h4>
            <p class="dato"><span>Tarjeta</span> <?= $pedido["tipo_tarjeta"] ?></p>
            <p class="dato"><span>Número</span> **** <?= substr($pedido["numero_tarjeta"], -4) ?></p>
            <p class="dato"><span>Titular</span> <?= $pedido["titular_tarjeta"] ?></p>
            <p class="dato"><span>Caduca</span> <?= $pedido["fecha_caducidad"] ?></p>
        </div>
    </div>

    <table class="pedido-productos">
        <tr>
            <th>Manga</th>
            <th>Autor</th>
            <th>Precio</th>
            <th>Cant.</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($pedido["productos"] as $p): ?>
            <tr>
                <td><?= $p["titulo"] ?> <small>Vol. <?= $p["volumen"] ?></small></td>
                <td><?= $p["autor"] ?></td>
                <td><?= $p["precio"] ?> €</td>
                <td><?= $p["cantidad"] ?></td>
                <td><?= number_format($p["precio"] * $p["cantidad"], 2) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </table>
</article>