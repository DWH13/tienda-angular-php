<?php $actual = basename($_SERVER['PHP_SELF']); ?>

<header class="fachada">
    <div class="franja azul"></div>
    <div class="letrero">
        <span class="kana">管理</span>
        <span class="nombre">Panel de Administración</span>
    </div>
    <div class="franja rosa"></div>
    <div class="franja azul fina"></div>
</header>

<nav class="menu">
    <a href="nuevo_producto.php" class="boton <?= $actual == 'nuevo_producto.php' ? 'activo' : '' ?>">
        <span class="luz"></span> NUEVO PRODUCTO
    </a>
    <a href="gestionar_productos.php" class="boton <?= $actual == 'gestionar_producto.php' ? 'activo' : '' ?>">
        <span class="luz"></span> GESTIONAR PRODUCTOS
    </a>
    <a href="gestionar_pedidos.php" class="boton <?= $actual == 'gestionar_pedidos.php' ? 'activo' : '' ?>">
        <span class="luz"></span> GESTIONAR PEDIDOS
    </a>
    <!-- localhost -->
    <a href="http://localhost:4200" class="boton volver">
        <span class="luz"></span> VOLVER
    </a>
    <!-- hosting -->
    <!-- <a href="../../index.html" class="boton volver">
        <span class="luz"></span> VOLVER
    </a> -->
</nav>