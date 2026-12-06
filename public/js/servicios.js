// CUSTOM CUTS - SERVICIOS

const buscarServicio =
    document.getElementById("buscarServicio");

const filasServicios =
    document.querySelectorAll("#tablaServicios tbody tr");

const totalServicios =
    document.getElementById("totalServicios");

// Buscar servicios en tiempo real

buscarServicio.addEventListener("input", function () {

    const texto = buscarServicio.value.toLowerCase();

    let contador = 0;

    filasServicios.forEach(function (fila) {

        const contenido = fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";

            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalServicios.textContent =
        "Servicios encontrados: " + contador;
});

// Confirmar bajas y reactivaciones

const formularios =
    document.querySelectorAll(".formulario-estado");

formularios.forEach(function (formulario) {

    formulario.addEventListener("submit", function (evento) {

        const accion =
            formulario.querySelector('[name="accion"]').value;

        let mensaje;

        if (accion === "desactivar_servicio") {

            mensaje = "¿Deseas desactivar este servicio?";

        } else {

            mensaje = "¿Deseas reactivar este servicio?";
        }

        if (!confirm(mensaje)) {

            evento.preventDefault();
        }
    });
});