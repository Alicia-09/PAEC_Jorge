
<?php

// iniciar la sesion para guardar el token del resultado
session_start();

// incluir el archivo que realiza la conexion con la base de datos
require_once "conexion.php";

// comprobar que llegaron las 10 respuestas
$respuestasUsuario = [];

for ($numeroPregunta = 1; $numeroPregunta <= 10; $numeroPregunta++) {

    // verificar que cada respuesta exista y tenga un valor permitido
    if (!isset($_POST["pregunta" . $numeroPregunta]) ||
        !in_array($_POST["pregunta" . $numeroPregunta], ["0", "1", "2", "3"], true)) {

        die("Debes responder correctamente todas las preguntas.");
    }

    // guardar cada respuesta como un numero entero
    $respuestasUsuario[] = (int) $_POST["pregunta" . $numeroPregunta];
}

// calcular el puntaje total sumando las respuestas
$puntajeTotal = array_sum($respuestasUsuario);

// determinar el nivel de bienestar segun el puntaje obtenido
if ($puntajeTotal <= 7) {
    $nivelBienestar = "Bienestar estable";
} elseif ($puntajeTotal <= 14) {
    $nivelBienestar = "Malestar leve";
} elseif ($puntajeTotal <= 21) {
    $nivelBienestar = "Malestar moderado";
} else {
    $nivelBienestar = "Malestar alto";
}

// crear un codigo privado para consultar el resultado
$tokenResultado = bin2hex(random_bytes(32));

// preparar la consulta para guardar las respuestas y el resultado en la base de datos
$consultaSQL = "INSERT INTO participantes (
    token_resultado, pregunta1, pregunta2, pregunta3,
    pregunta4, pregunta5, pregunta6, pregunta7,
    pregunta8, pregunta9, pregunta10,
    puntaje_total, nivel_bienestar
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// preparar la consulta antes de enviar los datos
$resultadoConsulta = mysqli_prepare($conexion, $consultaSQL);

// relacionar los datos con los espacios de la consulta
mysqli_stmt_bind_param(
    $resultadoConsulta,
    "siiiiiiiiiiis",
    $tokenResultado,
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

// ejecutar la consulta para guardar los datos
if (mysqli_stmt_execute($resultadoConsulta)) {

    // guardar el token en la sesion para consultar el resultado individual
    $_SESSION["token_resultado"] = $tokenResultado;

    // enviar al usuario a la pagina de resultado
    header("Location: ../resultado.php");
    exit;

} else {
    // mostrar un mensaje si ocurre un error al guardar las respuestas
    echo "Ocurrió un error al guardar tus respuestas.";
}

// cerrar la consulta y la conexion con la base de datos
mysqli_stmt_close($resultadoConsulta);
mysqli_close($conexion);

?>
