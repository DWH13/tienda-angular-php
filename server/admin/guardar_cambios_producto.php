<?php
require "../conexion/conexion.php";

// Comprobamos que el id sea un número válido, igual que haces al borrar
$id = filter_var($_POST["id"], FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);

if ($id !== false) {
    // Actualizamos los datos del producto
    R::exec(
        "UPDATE productos
         SET titulo = ?, autor = ?, editorial = ?, volumen = ?, genero = ?, idioma = ?, precio = ?, stock = ?
         WHERE id = ?",
        [
            $_POST["titulo"],
            $_POST["autor"],
            $_POST["editorial"],
            $_POST["volumen"],
            $_POST["genero"],
            $_POST["idioma"],
            $_POST["precio"],
            $_POST["stock"],
            $id
        ]
    );

    // Solo se sustituyen las imágenes si se ha elegido un archivo nuevo
    $imagenes = ["portada" => 1, "imagen2" => 2, "imagen3" => 3];

    foreach ($imagenes as $campo => $numero) {
        if ($_FILES[$campo]["error"] == 0) {
            move_uploaded_file($_FILES[$campo]["tmp_name"], "../imagenes/{$id}_{$numero}.jpg");
        }
    }
}

// Volvemos al listado
header("Location: gestionar_productos.php");
exit;