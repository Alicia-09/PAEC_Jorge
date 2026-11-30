const respuestas = respuestasUsuario;

let puntaje = 0;

for (let i = 0; i < respuestas.length; i++) {
    puntaje += respuestas[i];
}

let nivel = "";
let interpretacion = "";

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

document.getElementById("puntaje").textContent = puntaje;
document.getElementById("nivelRango").textContent = nivel;
document.getElementById("nivelTitulo").textContent = nivel;
document.getElementById("interpretacion").textContent = interpretacion;