// obtener el formulario del cuestionario
const formulario = document.getElementById("formularioCuestionario");

// comprobar las respuestas cuando el usuario intenta enviar el formulario
formulario.addEventListener("submit", function(event) {

    // iniciar la variable indicando que el formulario esta completo
    let formularioCompleto = true;

    // recorrer las 10 preguntas para comprobar que todas tengan una respuesta
    for (let i = 1; i <= 10; i++) {

        // buscar la respuesta seleccionada de cada pregunta
        let respuesta = document.querySelector(
            'input[name="pregunta' + i + '"]:checked'
        );

        // comprobar si la pregunta no tiene ninguna respuesta seleccionada
        if (respuesta === null) {
            formularioCompleto = false;
            break;
        }
    }

    // evitar el envio del formulario si falta alguna respuesta
    if (!formularioCompleto) {
        event.preventDefault();

        // mostrar un aviso para que el usuario complete todas las preguntas
        alert("Por favor, responde todas las preguntas antes de continuar.");
    }

});
