// obtener el formulario del cuestionario
const formularioCuestionario = document.getElementById("formularioCuestionario");

// comprobar las respuestas cuando el usuario intenta enviar el formulario, cuando sucede ejecuta lo demas
formularioCuestionario.addEventListener("submit", function(evento) {

    // crea la variable indicando que todas las preguntas estan respondidas
    let todasLasPreguntasRespondidas = true;

    // guardar las respuestas seleccionadas
    let respuestasUsuario = [];

    // comprobar las 10 preguntas
    for (let numeroPregunta = 1; numeroPregunta <= 10; numeroPregunta++) {

        // buscar la respuesta seleccionada de cada pregunta
        let respuestaSeleccionada = document.querySelector(
            'input[name="pregunta' + numeroPregunta + '"]:checked'
        );

        // comprobar si falta alguna respuesta
        if (respuestaSeleccionada === null) {
            todasLasPreguntasRespondidas = false;
            break;
        }

        // guardar la respuesta como numero
        respuestasUsuario.push(Number(respuestaSeleccionada.value));
    }

    // evitar el envio si falta alguna respuesta
    if (!todasLasPreguntasRespondidas) {
        evento.preventDefault();

        alert("Por favor, responde todas las preguntas antes de continuar.");

    } else {

        // guardar las respuestas temporalmente en el navegador
        sessionStorage.setItem("respuestasUsuario", JSON.stringify(respuestasUsuario));

    }

});