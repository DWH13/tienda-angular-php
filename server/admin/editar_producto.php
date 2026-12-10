<?php
require "../conexion/conexion.php";

$manga = R::load("productos", $_GET["idProducto"]);

require "editar_producto_html.php";