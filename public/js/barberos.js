// CUSTOM CUTS - BARBEROS

const buscarBarbero =
    document.getElementById("buscarBarbero");

const filasBarberos =
    document.querySelectorAll("#tablaBarberos tbody tr");

const totalBarberos =
    document.getElementById("totalBarberos");

// Buscar barberos en tiempo real

buscarBarbero.addEventListener("input", function () {

    const texto = buscarBarbero.value.toLowerCase();

    let contador = 0;

    filasBarberos.forEach(function (fila) {

        const contenido = fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";

            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalBarberos.textContent =
        "Barberos encontrados: " + contador;
});

// Confirmar bajas y reactivaciones

const formularios =
    document.querySelectorAll(".formulario-estado");

formularios.forEach(function (formulario) {

    formulario.addEventListener("submit", function (evento) {

        const accion =
            formulario.querySelector('[name="accion"]').value;

        let mensaje;

        if (accion === "desactivar_barbero") {

            mensaje = "¿Deseas desactivar este barbero?";

        } else {

            mensaje = "¿Deseas reactivar este barbero?";
        }

        if (!confirm(mensaje)) {

            evento.preventDefault();
        }
    });
});