<?php

// incluir el archivo que realiza la conexion con la base de datos
require_once "conexion.php";

// consultar los datos generales de todos los participantes
$sql = "SELECT
    COUNT(*) AS total,
    SUM(puntaje_total BETWEEN 0 AND 7) AS estable,
    SUM(puntaje_total BETWEEN 8 AND 14) AS leve,
    SUM(puntaje_total BETWEEN 15 AND 21) AS moderado,
    SUM(puntaje_total BETWEEN 22 AND 30) AS alto,
    AVG(puntaje_total) AS promedio,

    AVG((pregunta1 + pregunta2 + pregunta3) / 9 * 100) AS bloque1,
    AVG((pregunta4 + pregunta5 + pregunta6) / 9 * 100) AS bloque2,
    AVG((pregunta7 + pregunta8 + pregunta9 + pregunta10) / 12 * 100) AS bloque3

    FROM participantes";

// ejecutar la consulta en la base de datos
$consulta = mysqli_query($conexion, $sql);

// obtener los datos encontrados en forma de arreglo
$datos = mysqli_fetch_assoc($consulta);

// organizar las estadisticas en un arreglo para enviarlas a javascript
$estadisticas = [
    "total" => $datos["total"],
    "estable" => $datos["estable"],
    "leve" => $datos["leve"],
    "moderado" => $datos["moderado"],
    "alto" => $datos["alto"],
    "promedio" => round($datos["promedio"], 2),

    "bloque1" => round($datos["bloque1"], 2),
    "bloque2" => round($datos["bloque2"], 2),
    "bloque3" => round($datos["bloque3"], 2)
];

// indicar que los datos se enviaran en formato json
header("Content-Type: application/json");

// convertir el arreglo a json y enviarlo como respuesta
echo json_encode($estadisticas);

?>
