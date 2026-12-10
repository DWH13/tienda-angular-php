<?php
session_start();

if (!isset($_SESSION["carrito"]) || count($_SESSION["carrito"]) == 0) {
    echo json_encode("El carrito está vacío");
    exit;
}

require "../conexion/conexion.php";
$jsonInfo = json_decode(file_get_contents("php://input"));

// 1. Guardar el pedido con los datos de envío y pago
$pedido = R::dispense("pedidos");
$pedido->nombre_completo = $jsonInfo->nombre_completo;
$pedido->direccion       = $jsonInfo->direccion;
$pedido->telefono        = $jsonInfo->telefono;
$pedido->codigo_postal   = $jsonInfo->codigo_postal;
$pedido->tipo_tarjeta    = $jsonInfo->tipo_tarjeta;
$pedido->numero_tarjeta  = $jsonInfo->numero_tarjeta;
$pedido->titular_tarjeta = $jsonInfo->titular_tarjeta;
$pedido->fecha_caducidad = $jsonInfo->fecha_caducidad;
$id_pedido = R::store($pedido);

// 2. Guardar cada producto del carrito enlazado al pedido
foreach ($_SESSION["carrito"] as $pc) {
    $producto_pedido = R::dispense("productopedido");
    $producto_pedido->id_pedido   = $id_pedido;
    $producto_pedido->id_producto = $pc[0];
    $producto_pedido->cantidad    = $pc[1];
    R::store($producto_pedido);
}

// 3. Vaciar el carrito
$_SESSION["carrito"] = array();

echo json_encode("Pedido registrado correctamente");