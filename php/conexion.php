<?php
$conexion = mysqli_connect("localhost", "root", "", "cuestionario_emociones")
    or die("Problemas con la conexión");

mysqli_set_charset($conexion, "utf8mb4");
?>