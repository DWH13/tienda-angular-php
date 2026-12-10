<?php
session_start();

foreach ($_SESSION["carrito"] as $i => $elemento) {
    if ($elemento[0] == $_GET["id"]) {
        unset($_SESSION["carrito"][$i]);
    }
}
$_SESSION["carrito"] = array_values($_SESSION["carrito"]);

echo json_encode("ok");