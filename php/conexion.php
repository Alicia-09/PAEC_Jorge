<?php

// conectar con la base de datos usando el servidor, usuario, contraseña, nombre y puerto
$conexion = mysqli_connect("localhost", "root", "", "cuestionario_emociones", 3307)
    or die("Problemas con la conexión");

// establecer la codificacion para guardar y mostrar correctamente los caracteres especiales
mysqli_set_charset($conexion, "utf8mb4");

?>
