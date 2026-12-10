<?php
require "../conexion/conexion.php";

$nuevoProducto = R::dispense("productos");

$nuevoProducto->titulo    = $_POST["titulo"];
$nuevoProducto->autor     = $_POST["autor"];
$nuevoProducto->editorial = $_POST["editorial"];
$nuevoProducto->volumen   = $_POST["volumen"];
$nuevoProducto->genero    = $_POST["genero"];
$nuevoProducto->idioma    = $_POST["idioma"];
$nuevoProducto->precio    = $_POST["precio"];
$nuevoProducto->stock     = $_POST["stock"];

$id_generada = R::store($nuevoProducto);

//vamos a guardar la imagen en la siguiente ruta
move_uploaded_file($_FILES["portada"]["tmp_name"] , "../imagenes/{$id_generada}_1.jpg");
move_uploaded_file($_FILES["imagen2"]["tmp_name"] , "../imagenes/{$id_generada}_2.jpg");
move_uploaded_file($_FILES["imagen3"]["tmp_name"] , "../imagenes/{$id_generada}_3.jpg");
require "registro_ok.php";