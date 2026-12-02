// obtener las respuestas del usuario
const respuestas = respuestasUsuario;

// iniciar el puntaje en cero
let puntaje = 0;

// sumar todas las respuestas para obtener el puntaje total
for (let i = 0; i < respuestas.length; i++) {
    puntaje += respuestas[i];
}

// crear las variables para guardar el nivel y su interpretacion
let nivel = "";
let interpretacion = "";

// determinar el nivel de bienestar segun el puntaje obtenido
if (puntaje <= 7) {
    nivel = "Bienestar estable";
    interpretacion = "Tu resultado indica un bienestar emocional estable. Continúa cuidando tus hábitos y manteniendo actividades que te hagan sentir bien.";

} else if (puntaje <= 14) {
    nivel = "Malestar leve";
    interpretacion = "Tu resultado refleja un malestar leve. Puede ser útil prestar atención al descanso, organizar tus actividades y dedicar tiempo al autocuidado.";

} else if (puntaje <= 21) {
    nivel = "Malestar moderado";
    interpretacion = "Tu resultado refleja un malestar moderado. Considera hablar con alguien de confianza y buscar orientación psicológica si lo necesitas.";

} else {
    nivel = "Malestar alto";
    interpretacion = "Tu resultado refleja un malestar alto. Es recomendable buscar apoyo de un profesional de salud mental y hablar con una persona adulta de confianza.";
}

// mostrar el puntaje, el nivel y la interpretacion en la pagina
document.getElementById("puntaje").textContent = puntaje;
document.getElementById("nivelRango").textContent = nivel;
document.getElementById("nivelTitulo").textContent = nivel;
document.getElementById("interpretacion").textContent = interpretacion;
