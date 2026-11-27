const formulario = document.getElementById("formularioCuestionario");

formulario.addEventListener("submit", function(event) {

    let formularioCompleto = true;

    for (let i = 1; i <= 10; i++) {

        let respuesta = document.querySelector(
            'input[name="pregunta' + i + '"]:checked'
        );

        if (respuesta === null) {
            formularioCompleto = false;
            break;
        }
    }

    if (!formularioCompleto) {
        event.preventDefault();
        alert("Por favor, responde todas las preguntas antes de continuar.");
    }

});