<?php

// iniciar la sesion para recuperar el token del resultado
session_start();

// conectar con la base de datos
require_once "php/conexion.php";

// comprobar que exista un resultado
if (!isset($_SESSION["token_resultado"])) {
    die("No hay ningún resultado disponible.");
}

// obtener el token guardado en la sesion
$tokenResultado = $_SESSION["token_resultado"];

// buscar las respuestas del participante en la base de datos
$consultaSQL = "SELECT pregunta1, pregunta2, pregunta3, pregunta4, pregunta5,
                       pregunta6, pregunta7, pregunta8, pregunta9, pregunta10
                FROM participantes
                WHERE token_resultado = ?";

// preparar la consulta para buscar las respuestas
$resultadoConsulta = mysqli_prepare($conexion, $consultaSQL);

// enviar el token como dato de busqueda
mysqli_stmt_bind_param($resultadoConsulta, "s", $tokenResultado);

// ejecutar la consulta
mysqli_stmt_execute($resultadoConsulta);

// obtener el resultado de la consulta
$datosConsulta = mysqli_stmt_get_result($resultadoConsulta);

// guardar las respuestas encontradas
$respuestasEncontradas = mysqli_fetch_assoc($datosConsulta);

// comprobar que se hayan encontrado las respuestas
if (!$respuestasEncontradas) {
    die("No se encontraron las respuestas.");
}

// convertir las respuestas en numeros y preparar el arreglo para javascript
$respuestasJS = array_map("intval", array_values($respuestasEncontradas));

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <!-- configuracion de la pagina -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi resultado</title>

    <!-- archivos de bootstrap, fuentes, estilos e iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- contenido principal del resultado -->
    <main class="container py-5">

        <!-- encabezado de la pagina -->
        <div class="text-center mb-5">

            <span class="etiqueta etiqueta-azul d-inline-block mb-3">
                RESULTADO PERSONAL
            </span>

            <h1 class="fw-bold">¡Este es tu resultado!</h1>

            <p class="text-secondary">
                Conoce lo que reflejan tus respuestas sobre tu bienestar emocional.
            </p>

        </div>

        <!-- tarjeta principal con el resultado del participante -->
        <div class="card resultado-principal shadow-sm mx-auto p-4 p-md-5">

            <div class="row align-items-center g-4">

                <!-- seccion donde se muestra el puntaje -->
                <div class="col-md-5 text-center">

                    <div class="resultado-icono mx-auto mb-3">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <p class="text-secondary fw-semibold mb-1">
                        TU PUNTAJE
                    </p>

                    <!-- espacio donde javascript muestra el puntaje obtenido -->
                    <h1 class="resultado-puntaje fw-bold mb-0" id="puntaje">
                        0
                    </h1>

                    <p class="text-secondary mb-0">
                        de 30 puntos
                    </p>

                </div>

                <!-- seccion donde se muestra la interpretacion del resultado -->
                <div class="col-md-7">

                    <div class="resultado-informacion p-4 rounded-4">

                        <span class="small fw-semibold text-secondary">
                            TU NIVEL DE BIENESTAR
                        </span>

                        <!-- espacios que javascript utiliza para mostrar el nivel y su descripcion -->
                        <h3 class="fw-bold mt-2 mb-3" id="nivelRango"></h3>

                        <div class="d-flex align-items-center gap-2 mb-3">

                            <div class="resultado-detalle-icono">
                                <i class="fa-solid fa-star"></i>
                            </div>

                            <h4 class="fw-bold mb-0" id="nivelTitulo"></h4>

                        </div>

                        <p class="mb-0" id="interpretacion"></p>

                    </div>

                </div>

            </div>

        </div>

        <!-- mensaje final para el participante -->
        <div class="card resultado-mensaje shadow-sm mx-auto mt-4 p-4 text-center">

            <div class="resultado-mensaje-icono mx-auto mb-3">
                <i class="fa-solid fa-seedling"></i>
            </div>

            <h5 class="fw-bold">Recuerda cuidar de ti</h5>

            <p class="text-secondary mb-0">
                Reconocer cómo te sientes es un primer paso para prestar atención a tu bienestar emocional.
            </p>

        </div>

        <!-- aviso sobre el uso del cuestionario -->
        <p class="text-secondary small text-center mt-4">
            Este cuestionario ofrece una orientación general y no sustituye una evaluación profesional.
        </p>

        <!-- boton para regresar a la pagina principal -->
        <div class="text-center mt-4">

            <a href="index.html" class="btn btn-resultado px-4 py-2">
                <i class="fa-solid fa-house me-2"></i>
                Volver al inicio
            </a>

        </div>

    </main>

    <!-- enviar las respuestas de php a javascript -->
    <script>
        const respuestasUsuario = <?php echo json_encode($respuestasJS); ?>;
    </script>

    <!-- archivo que calcula y muestra el resultado individual -->
    <script src="js/resultado.js"></script>

</body>
</html>
