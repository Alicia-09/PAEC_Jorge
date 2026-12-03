// recuperar las respuestas guardadas en el navegador
let respuestasUsuario = JSON.parse(sessionStorage.getItem("respuestasUsuario"));

// comprobar que existan las respuestas
if (respuestasUsuario === null || respuestasUsuario.length !== 10) {

    alert("No se encontraron tus respuestas. Por favor, realiza el cuestionario.");

    window.location.href = "cuestionario.html";

} else {

    // calcular el puntaje total sumando las respuestas
    let puntajeTotal =
        respuestasUsuario[0] +
        respuestasUsuario[1] +
        respuestasUsuario[2] +
        respuestasUsuario[3] +
        respuestasUsuario[4] +
        respuestasUsuario[5] +
        respuestasUsuario[6] +
        respuestasUsuario[7] +
        respuestasUsuario[8] +
        respuestasUsuario[9];

    // crear las variables para guardar el nivel y su interpretacion
    let nivelBienestar = "";
    let interpretacionResultado = "";

    // determinar el nivel de bienestar segun el puntaje obtenido
    if (puntajeTotal <= 7) {
        nivelBienestar = "Bienestar estable";
        interpretacionResultado = "Tu resultado indica un bienestar emocional estable. Continúa cuidando tus hábitos y manteniendo actividades que te hagan sentir bien.";

    } else if (puntajeTotal <= 14) {
        nivelBienestar = "Malestar leve";
        interpretacionResultado = "Tu resultado refleja un malestar leve. Puede ser útil prestar atención al descanso, organizar tus actividades y dedicar tiempo al autocuidado.";

    } else if (puntajeTotal <= 21) {
        nivelBienestar = "Malestar moderado";
        interpretacionResultado = "Tu resultado refleja un malestar moderado. Considera hablar con alguien de confianza y buscar orientación psicológica si lo necesitas.";

    } else {
        nivelBienestar = "Malestar alto";
        interpretacionResultado = "Tu resultado refleja un malestar alto. Es recomendable buscar apoyo de un profesional de salud mental y hablar con una persona adulta de confianza.";
    }

    // mostrar el puntaje, el nivel y la interpretacion en la pagina
    document.getElementById("puntaje").textContent = puntajeTotal;
    document.getElementById("nivelRango").textContent = nivelBienestar;
    document.getElementById("nivelTitulo").textContent = nivelBienestar;
    document.getElementById("interpretacion").textContent = interpretacionResultado;

}