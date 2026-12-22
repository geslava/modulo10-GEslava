// Tiempo inicial
const MINUTOS_INICIALES = 1;
const SEGUNDOS_INICIALES = 0;

//const TIEMPO_INACTIVIDAD = 10;

const elemento = document.getElementById("temporizador");

// Calcular tiempo final
const fin = Date.now() +
    (MINUTOS_INICIALES * 60 + SEGUNDOS_INICIALES) * 1000;

//let restante = TIEMPO_INACTIVIDAD;

function formatear(segundos) {
    const min = String(Math.floor(segundos / 60)).padStart(2, "0");
    const seg = String(segundos % 60).padStart(2, "0");

    return `${min}:${seg}`;
}

function actualizarTemporizador() {

   const restante = Math.max(
        0,
        Math.ceil((fin - Date.now()) / 1000)
    );

    elemento.textContent = formatear(restante);

    // Cuando llegue a 00:00
    if (restante === 0) {

        // Detener temporizador
        clearInterval(intervalo);

        // Regresar automáticamente al dashboard

        window.location.replace("./cerrarSesion.php");
        return;

    }
}

const intervalo = setInterval(actualizarTemporizador, 1000);
actualizarTemporizador();