<?php
require "../conexion/conexion.php";

$filas = R::getAll("
    SELECT p.*, pp.cantidad, pr.titulo, pr.autor, pr.editorial, pr.volumen, pr.precio
    FROM pedidos p
    JOIN productopedido pp ON pp.id_pedido = p.id
    JOIN productos pr ON pr.id = pp.id_producto
    ORDER BY p.id DESC
");

// Agrupamos: cada pedido con su lista de productos y su total
$pedidos = array();
foreach ($filas as $fila) {
    $id = $fila["id"];
    if (!isset($pedidos[$id])) {
        $pedidos[$id] = array(
            "id"              => $id,
            "nombre_completo" => $fila["nombre_completo"],
            "direccion"       => $fila["direccion"],
            "telefono"        => $fila["telefono"],
            "codigo_postal"   => $fila["codigo_postal"],
            "tipo_tarjeta"    => $fila["tipo_tarjeta"],
            "numero_tarjeta"  => $fila["numero_tarjeta"],
            "titular_tarjeta" => $fila["titular_tarjeta"],
            "fecha_caducidad" => $fila["fecha_caducidad"],
            "productos"       => array(),
            "total"           => 0
        );
    }
    $pedidos[$id]["productos"][] = $fila;
    $pedidos[$id]["total"] += $fila["precio"] * $fila["cantidad"];
}

require "gestionar_pedidos_html.php";