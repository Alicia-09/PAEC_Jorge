fetch("php/obtener_estadisticas.php")
    .then(respuesta => respuesta.json())
    .then(datos => {

        // Mostrar total y promedio
        document.getElementById("totalParticipantes").textContent = datos.total;

        document.getElementById("promedioGeneral").textContent = datos.promedio;

        // Crear la gráfica de participantes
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
                        datos.estable,
                        datos.leve,
                        datos.moderado,
                        datos.alto
                    ],

                    backgroundColor: [
                        "#95d7b5",
                        "#fdd578",
                        "#fa9961",
                        "#f998b3"
                    ]
                }]
            }
        });

        // Crear la gráfica de porcentajes por bloque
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
                        datos.bloque1,
                        datos.bloque2,
                        datos.bloque3
                    ],

                    backgroundColor: [
                        "#75adfa",
                        "#95d7b5",
                        "#fdd578"
                    ],

                    borderRadius: 8
                }]
            },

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
    .catch(() => {
        alert("No se pudieron cargar las estadísticas.");
    });