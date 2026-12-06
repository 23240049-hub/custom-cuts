// CUSTOM CUTS - CLIENTES

const buscarCliente =
    document.getElementById("buscarCliente");

const filasClientes =
    document.querySelectorAll("#tablaClientes tbody tr");

const totalClientes =
    document.getElementById("totalClientes");

// Buscar clientes en tiempo real

buscarCliente.addEventListener("input", function () {

    const texto = buscarCliente.value.toLowerCase();

    let contador = 0;

    filasClientes.forEach(function (fila) {

        const contenido = fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";
            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalClientes.textContent =
        "Clientes encontrados: " + contador;
});

// Confirmar bajas y reactivaciones

const formularios =
    document.querySelectorAll(".formulario-estado");

formularios.forEach(function (formulario) {

    formulario.addEventListener("submit", function (evento) {

        const accion =
            formulario.querySelector('[name="accion"]').value;

        let mensaje;

        if (accion === "desactivar_cliente") {

            mensaje = "¿Deseas desactivar este cliente?";

        } else {

            mensaje = "¿Deseas reactivar este cliente?";
        }

        if (!confirm(mensaje)) {

            evento.preventDefault();
        }
    });
});