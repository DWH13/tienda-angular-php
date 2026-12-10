<?php
require "../conexion/conexion.php";
$id = (int) $_GET["id"];
echo json_encode(R::getRow("select * from productos where id = ?", [$id]));