<?php
// vamos a guardar los poductos en sesion
// para usar la sesion en php antes de mandar nada al usuario tiene que estar esto:
session_start();
//vamos a recibir lo enviado desde servicio tienda
$jsonInfo = json_decode(file_get_contents("php://input"));

// vamos a meter en sesion el carrito
if( ! isset($_SESSION["carrito"])){
    $_SESSION["carrito"] = array();
}

//ver si el producto a agregar ya esta en la sesion
$productoCarritoEnSesion = false;

//iterar por los productos del carrito para ver si el producto ya esta en sesion
for($i=0 ; $i < count($_SESSION["carrito"]) ; $i++){

    if($_SESSION["carrito"][$i][0] == $jsonInfo->id){
        $productoCarritoEnSesion = true;
        $_SESSION["carrito"][$i][1] += $jsonInfo->cantidad;
    }

}


if(! $productoCarritoEnSesion ){
    //lo que metemos son elementos que tiene la id del producto y su cantidad
    array_push($_SESSION["carrito"], array($jsonInfo->id , $jsonInfo->cantidad));
}


//ver si recibimos la id del producto a agregar al carrito
if(isset($jsonInfo->id)){
    echo json_encode( "Hemos metido en el carrito el producto: " . $jsonInfo->id);
}