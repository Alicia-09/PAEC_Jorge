<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas generales</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1>Estadísticas generales</h1>
            <p>Resultados del cuestionario de bienestar emocional.</p>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <div class="card shadow-sm p-4 text-center">
                    <h5>Total de participantes</h5>
                    <h2 id="totalParticipantes">0</h2>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm p-4 text-center">
                    <h5>Promedio general</h5>
                    <h2 id="promedioGeneral">0</h2>
                    <p class="text-secondary mb-0">De 30 puntos</p>
                </div>
            </div>

        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card shadow-sm p-3">
                    <h5 class="text-center">Participantes por nivel</h5>
                    <canvas id="graficaNiveles"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm p-3">
                    <h5 class="text-center">Porcentaje por nivel</h5>
                    <canvas id="graficaPorcentajes"></canvas>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="index.html" class="btn text-white" style="background-color:#315C75;">
                Volver al inicio
            </a>
        </div>

    </div>

    <script src="js/estadisticas.js"></script>

</body>
</html>