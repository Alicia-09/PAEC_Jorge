<?php

session_start();

require_once "php/conexion.php";

// Comprobar que exista un resultado
if (!isset($_SESSION["token_resultado"])) {
    die("No hay ningún resultado disponible.");
}

// Buscar el resultado del participante
$token = $_SESSION["token_resultado"];

$sql = "SELECT puntaje_total, nivel_bienestar
        FROM participantes
        WHERE token_resultado = ?";

$consulta = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($consulta, "s", $token);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

$datos = mysqli_fetch_assoc($resultado);

if (!$datos) {
    die("No se encontró el resultado.");
}

// Obtener puntaje y nivel
$puntaje = $datos["puntaje_total"];
$nivel = $datos["nivel_bienestar"];

// Interpretación del resultado
if ($puntaje <= 7) {
    $interpretacion = "Tu resultado indica un bienestar emocional estable. Continúa cuidando tus hábitos y manteniendo actividades que te hagan sentir bien.";

} elseif ($puntaje <= 14) {
    $interpretacion = "Tu resultado refleja un malestar leve. Puede ser útil prestar atención al descanso, organizar tus actividades y dedicar tiempo al autocuidado.";

} elseif ($puntaje <= 21) {
    $interpretacion = "Tu resultado refleja un malestar moderado. Considera hablar con alguien de confianza y buscar orientación psicológica si lo necesitas.";

} else {
    $interpretacion = "Tu resultado refleja un malestar alto. Es recomendable buscar apoyo de un profesional de salud mental y hablar con una persona adulta de confianza.";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi resultado</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <div class="container py-5">

        <div class="text-center mb-4">
            <h1>Tu bienestar emocional</h1>
            <p>Este es el resultado de tus respuestas.</p>
        </div>

        <div class="card shadow-sm mx-auto p-4 text-center" style="max-width: 600px; border-radius: 20px;">

            <h2 class="mb-3">Tu puntaje</h2>

            <h1 id="puntaje"><?php echo $puntaje; ?></h1>
            <p>de 30 puntos</p>

            <div class="my-4">

                <h5 class="mb-3">Escala de bienestar emocional</h5>

                <div class="d-flex gap-1 mb-2">
                    <div class="flex-fill rounded" style="height: 12px; background-color: #80B8A5;"></div>
                    <div class="flex-fill rounded" style="height: 12px; background-color: #E6C878;"></div>
                    <div class="flex-fill rounded" style="height: 12px; background-color: #D99475;"></div>
                    <div class="flex-fill rounded" style="height: 12px; background-color: #B97983;"></div>
                </div>

                <div class="d-flex justify-content-between small text-secondary">
                    <span>0</span>
                    <span>7</span>
                    <span>14</span>
                    <span>21</span>
                    <span>30</span>
                </div>

                <div class="mt-4 p-3 rounded-3" style="background-color: #E8F4F5;">

                    <strong>Tu rango de bienestar:</strong>

                    <h5 class="mt-2 mb-0">
                        <?php echo htmlspecialchars($nivel); ?>
                    </h5>

                </div>

            </div>

            <h3 class="mt-3"><?php echo htmlspecialchars($nivel); ?></h3>

            <p class="mt-3">
                <?php echo htmlspecialchars($interpretacion); ?>
            </p>

            <p class="small text-secondary mt-3">
                Este cuestionario ofrece una orientación general y no sustituye una evaluación profesional.
            </p>

            <a href="index.html" class="btn text-white mt-3" style="background-color:#315C75;">
                Volver al inicio
            </a>

        </div>

    </div>

</body>
</html>