<?php

session_start();

require_once "conexion.php";

// Comprobar que llegaron las 10 respuestas
$respuestas = [];

for ($i = 1; $i <= 10; $i++) {

    if (!isset($_POST["pregunta" . $i]) ||
        !in_array($_POST["pregunta" . $i], ["0", "1", "2", "3"], true)) {

        die("Debes responder correctamente todas las preguntas.");
    }

    $respuestas[] = (int) $_POST["pregunta" . $i];
}

// Calcular el puntaje total
$puntaje = array_sum($respuestas);

// Determinar el nivel de bienestar
if ($puntaje <= 7) {
    $nivel = "Bienestar estable";
} elseif ($puntaje <= 14) {
    $nivel = "Malestar leve";
} elseif ($puntaje <= 21) {
    $nivel = "Malestar moderado";
} else {
    $nivel = "Malestar alto";
}

// Crear un código privado para consultar el resultado
$token = bin2hex(random_bytes(32));

// Guardar las respuestas en la base de datos
$sql = "INSERT INTO participantes (
    token_resultado, pregunta1, pregunta2, pregunta3,
    pregunta4, pregunta5, pregunta6, pregunta7,
    pregunta8, pregunta9, pregunta10,
    puntaje_total, nivel_bienestar
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$consulta = mysqli_prepare($conexion, $sql);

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

if (mysqli_stmt_execute($consulta)) {

    $_SESSION["token_resultado"] = $token;

    header("Location: ../resultado.php");
    exit;

} else {
    echo "Ocurrió un error al guardar tus respuestas.";
}

mysqli_stmt_close($consulta);
mysqli_close($conexion);

?>