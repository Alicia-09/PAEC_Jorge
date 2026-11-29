<?php

require_once "conexion.php";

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

$consulta = mysqli_query($conexion, $sql);

$datos = mysqli_fetch_assoc($consulta);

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

header("Content-Type: application/json");

echo json_encode($estadisticas);

?>