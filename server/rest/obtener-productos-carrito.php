<?php
session_start();

// No esta mal para hacer pruebas pero hay que devolver mas informacion y de manera visual
// echo json_encode($_SESSION["carrito"]);

if(!isset($_SESSION["carrito"]) || count($_SESSION["carrito"]) == 0){
    echo json_encode(array());
    exit;
}


require "../conexion/conexion.php";

// Guardamos las cantidades usando el id como clave: [45 => 7, 7 => 1]
$cantidades = array();
foreach ($_SESSION["carrito"] as $elemento) {
    $id = (int) $elemento[0];
    $cantidades[$id] = $elemento[1];
}

$ids_sql = implode(",", array_keys($cantidades));
$productos = R::getAll("select * from productos where id in ($ids_sql)");

// Emparejamos cada producto con SU cantidad, buscándola por su id
$respuesta = array();
foreach ($productos as $producto) {
    array_push($respuesta, array(
        "producto" => $producto,
        "cantidad" => $cantidades[$producto["id"]]
    ));
}

echo json_encode($respuesta);