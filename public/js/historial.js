// CUSTOM CUTS - HISTORIAL DE CITAS

const buscarHistorial =
    document.getElementById("buscarHistorial");

const filtroEstado =
    document.getElementById("filtroEstado");

const filtroFecha =
    document.getElementById("filtroFecha");

const limpiarFiltros =
    document.getElementById("limpiarFiltros");

const filasHistorial =
    document.querySelectorAll(
        "#tablaHistorial tbody tr"
    );

const totalHistorial =
    document.getElementById("totalHistorial");

const sinResultados =
    document.getElementById("sinResultados");


// FILTRAR HISTORIAL

function filtrarHistorial() {

    const texto =
        buscarHistorial.value.toLowerCase().trim();

    const estado =
        filtroEstado.value;

    const fecha =
        filtroFecha.value;

    let contador = 0;

    filasHistorial.forEach(function (fila) {

        const contenido =
            fila.textContent.toLowerCase();

        const estadoCita =
            fila.dataset.estado;

        const fechaCita =
            fila.dataset.fecha;

        const coincideTexto =
            contenido.includes(texto);

        const coincideEstado =
            estado === "" || estado === estadoCita;

        const coincideFecha =
            fecha === "" || fecha === fechaCita;

        if (coincideTexto &&
            coincideEstado &&
            coincideFecha) {

            fila.style.display = "";

            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalHistorial.textContent =
        "Registros encontrados: " + contador;

    sinResultados.hidden = contador !== 0;
}


// EVENTOS DE LOS FILTROS

buscarHistorial.addEventListener(
    "input",
    filtrarHistorial
);

filtroEstado.addEventListener(
    "change",
    filtrarHistorial
);

filtroFecha.addEventListener(
    "change",
    filtrarHistorial
);


// LIMPIAR FILTROS

limpiarFiltros.addEventListener(
    "click",
    function () {

        buscarHistorial.value = "";

        filtroEstado.value = "";

        filtroFecha.value = "";

        filtrarHistorial();
    }
);


// INICIALIZAR HISTORIAL

filtrarHistorial();