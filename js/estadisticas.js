// solicitar las estadisticas generales al archivo PHP
fetch("php/obtener_estadisticas.php")
    .then(respuestaServidor => respuestaServidor.json())
    .then(estadisticasGenerales => {

        // mostrar el total de participantes y el promedio general
        document.getElementById("totalParticipantes").textContent = estadisticasGenerales.total;

        document.getElementById("promedioGeneral").textContent = estadisticasGenerales.promedio;

        // crear la grafica con la cantidad de participantes por nivel
        new Chart(document.getElementById("graficaNiveles"), {
            type: "doughnut",

            data: {
                labels: [
                    "Bienestar estable",
                    "Malestar leve",
                    "Malestar moderado",
                    "Malestar alto"
                ],

                datasets: [{
                    data: [
                        estadisticasGenerales.estable,
                        estadisticasGenerales.leve,
                        estadisticasGenerales.moderado,
                        estadisticasGenerales.alto
                    ],

                    // asignar un color diferente a cada nivel
                    backgroundColor: [
                        "#95d7b5",
                        "#fdd578",
                        "#fa9961",
                        "#f998b3"
                    ]
                }]
            }
        });

        // crear la grafica con los porcentajes promedio de cada bloque
        new Chart(document.getElementById("graficaPorcentajes"), {
            type: "bar",

            data: {
                labels: [
                    "Estado de ánimo y energía",
                    "Estrés y ansiedad",
                    "Regulación emocional y entorno"
                ],

                datasets: [{
                    label: "Porcentaje",
                    data: [
                        estadisticasGenerales.bloque1,
                        estadisticasGenerales.bloque2,
                        estadisticasGenerales.bloque3
                    ],

                    // asignar un color a cada bloque y redondear las esquinas de las barras
                    backgroundColor: [
                        "#75adfa",
                        "#95d7b5",
                        "#fdd578"
                    ],

                    borderRadius: 8
                }]
            },

            // configurar la escala vertical de la grafica
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

    })

    // mostrar un aviso si ocurre un error al cargar las estadisticas
    .catch(() => {
        alert("No se pudieron cargar las estadísticas.");
    });
