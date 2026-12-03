<?php

// conectar con la base de datos
require_once "conexion.php";

// guardar las respuestas del formulario
$respuestasUsuario = [
    (int) $_POST["pregunta1"],
    (int) $_POST["pregunta2"],
    (int) $_POST["pregunta3"],
    (int) $_POST["pregunta4"],
    (int) $_POST["pregunta5"],
    (int) $_POST["pregunta6"],
    (int) $_POST["pregunta7"],
    (int) $_POST["pregunta8"],
    (int) $_POST["pregunta9"],
    (int) $_POST["pregunta10"]
];

// calcular el puntaje total
$puntajeTotal = array_sum($respuestasUsuario);

// determinar el nivel de bienestar
if ($puntajeTotal <= 7) {
    $nivelBienestar = "Bienestar estable";
} elseif ($puntajeTotal <= 14) {
    $nivelBienestar = "Malestar leve";
} elseif ($puntajeTotal <= 21) {
    $nivelBienestar = "Malestar moderado";
} else {
    $nivelBienestar = "Malestar alto";
}

// preparar la consulta para guardar los datos
$consultaSQL = "INSERT INTO participantes (
    pregunta1, pregunta2, pregunta3, pregunta4, pregunta5,
    pregunta6, pregunta7, pregunta8, pregunta9, pregunta10,
    puntaje_total, nivel_bienestar
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// preparar la consulta
$resultadoConsulta = mysqli_prepare($conexion, $consultaSQL);

// relacionar los datos con los espacios de la consulta
mysqli_stmt_bind_param(
    $resultadoConsulta,
    "iiiiiiiiiiis",
    $respuestasUsuario[0],
    $respuestasUsuario[1],
    $respuestasUsuario[2],
    $respuestasUsuario[3],
    $respuestasUsuario[4],
    $respuestasUsuario[5],
    $respuestasUsuario[6],
    $respuestasUsuario[7],
    $respuestasUsuario[8],
    $respuestasUsuario[9],
    $puntajeTotal,
    $nivelBienestar
);

// guardar los datos en la base de datos
if (mysqli_stmt_execute($resultadoConsulta)) {

    // enviar al usuario a la pagina de resultado
    header("Location: ../resultado.html");
    exit;

} else {
    echo "Ocurri un error al guardar tus respuestas.";
}

// cerrar la consulta y la conexion
mysqli_stmt_close($resultadoConsulta);
mysqli_close($conexion);

?>