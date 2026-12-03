<?php

// conectar con la base de datos
require_once "conexion.php";

// consultar las estadisticas de los participantes
$consultaSQL = "SELECT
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

// ejecutar la consulta
$resultadoConsulta = mysqli_query($conexion, $consultaSQL);

// obtener las estadisticas
$estadisticas = mysqli_fetch_assoc($resultadoConsulta);

// redondear los promedios a dos decimales
$estadisticas["promedio"] = round($estadisticas["promedio"], 2);
$estadisticas["bloque1"] = round($estadisticas["bloque1"], 2);
$estadisticas["bloque2"] = round($estadisticas["bloque2"], 2);
$estadisticas["bloque3"] = round($estadisticas["bloque3"], 2);

// enviar los datos en formato JSON
header("Content-Type: application/json");

echo json_encode($estadisticas);

?>