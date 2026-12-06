// CUSTOM CUTS
// Manipulacion del DOM

const botonMenu = document.getElementById("botonMenu");

const menuLateral = document.getElementById("menuLateral");

// Mostrar y ocultar menu en celulares

botonMenu.addEventListener("click", function () {

    menuLateral.classList.toggle("visible");

    const abierto = menuLateral.classList.contains("visible");

    botonMenu.setAttribute("aria-expanded", abierto);
});

// Aviso provisional para modulos pendientes

const opciones = document.querySelectorAll("[data-pendiente]");

opciones.forEach(function (opcion) {

    opcion.addEventListener("click", function (evento) {

        evento.preventDefault();

        const modulo = opcion.dataset.pendiente;

        alert("El modulo " + modulo + " se encuentra en desarrollo.");
    });
});