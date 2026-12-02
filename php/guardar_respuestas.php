<?php

// iniciar la sesion para guardar el token del resultado
session_start();

// incluir el archivo que realiza la conexion con la base de datos
require_once "conexion.php";

// comprobar que llegaron las 10 respuestas
$respuestas = [];

for ($i = 1; $i <= 10; $i++) {

    // verificar que cada respuesta exista y tenga un valor permitido
    if (!isset($_POST["pregunta" . $i]) ||
        !in_array($_POST["pregunta" . $i], ["0", "1", "2", "3"], true)) {

        die("Debes responder correctamente todas las preguntas.");
    }

    // guardar cada respuesta como un numero entero
    $respuestas[] = (int) $_POST["pregunta" . $i];
}

// calcular el puntaje total sumando las respuestas
$puntaje = array_sum($respuestas);

// determinar el nivel de bienestar segun el puntaje obtenido
if ($puntaje <= 7) {
    $nivel = "Bienestar estable";
} elseif ($puntaje <= 14) {
    $nivel = "Malestar leve";
} elseif ($puntaje <= 21) {
    $nivel = "Malestar moderado";
} else {
    $nivel = "Malestar alto";
}

// crear un codigo privado para consultar el resultado
$token = bin2hex(random_bytes(32));

// preparar la consulta para guardar las respuestas y el resultado en la base de datos
$sql = "INSERT INTO participantes (
    token_resultado, pregunta1, pregunta2, pregunta3,
    pregunta4, pregunta5, pregunta6, pregunta7,
    pregunta8, pregunta9, pregunta10,
    puntaje_total, nivel_bienestar
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// preparar la consulta antes de enviar los datos
$consulta = mysqli_prepare($conexion, $sql);

// relacionar los datos con los espacios de la consulta
mysqli_stmt_bind_param(
    $consulta,
    "siiiiiiiiiiis",
    $token,
    $respuestas[0],
    $respuestas[1],
    $respuestas[2],
    $respuestas[3],
    $respuestas[4],
    $respuestas[5],
    $respuestas[6],
    $respuestas[7],
    $respuestas[8],
    $respuestas[9],
    $puntaje,
    $nivel
);

// ejecutar la consulta para guardar los datos
if (mysqli_stmt_execute($consulta)) {

    // guardar el token en la sesion para consultar el resultado individual
    $_SESSION["token_resultado"] = $token;

    // enviar al usuario a la pagina de resultado
    header("Location: ../resultado.php");
    exit;

} else {
    // mostrar un mensaje si ocurre un error al guardar las respuestas
    echo "Ocurrió un error al guardar tus respuestas.";
}

// cerrar la consulta y la conexion con la base de datos
mysqli_stmt_close($consulta);
mysqli_close($conexion);

?>
