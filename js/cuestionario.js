// obtener el formulario del cuestionario
const formularioCuestionario = document.getElementById("formularioCuestionario");

// comprobar las respuestas cuando el usuario intenta enviar el formulario
formularioCuestionario.addEventListener("submit", function(evento) {

    // iniciar la variable indicando que todas las preguntas estan respondidas
    let todasLasPreguntasRespondidas = true;

    // recorrer las 10 preguntas para comprobar que todas tengan una respuesta
    for (let numeroPregunta = 1; numeroPregunta <= 10; numeroPregunta++) {

        // buscar la respuesta seleccionada de cada pregunta
        let respuestaSeleccionada = document.querySelector(
            'input[name="pregunta' + numeroPregunta + '"]:checked'
        );

        // comprobar si la pregunta no tiene ninguna respuesta seleccionada
        if (respuestaSeleccionada === null) {
            todasLasPreguntasRespondidas = false;
            break;
        }
    }

    // evitar el envio del formulario si falta alguna respuesta
    if (!todasLasPreguntasRespondidas) {
        evento.preventDefault();

        // mostrar un aviso para que el usuario complete todas las preguntas
        alert("Por favor, responde todas las preguntas antes de continuar.");
    }

});
