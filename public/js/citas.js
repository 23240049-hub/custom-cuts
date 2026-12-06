// CUSTOM CUTS - MODULO DE CITAS

// ELEMENTOS DEL FORMULARIO

const formularioCita =
    document.getElementById("formularioCita");

const idCita =
    document.getElementById("id_cita");

const barbero =
    document.getElementById("id_barbero");

const servicio =
    document.getElementById("id_servicio");

const fecha =
    document.getElementById("fecha");

const hora =
    document.getElementById("hora");

const horaLimite =
    document.getElementById("horaLimite");

const horaFinalizacion =
    document.getElementById("horaFinalizacion");

const precioServicio =
    document.getElementById("precioServicio");

const duracionServicio =
    document.getElementById("duracionServicio");

const estadoDisponibilidad =
    document.getElementById("estadoDisponibilidad");

const botonRegistrarCita =
    document.getElementById("botonRegistrarCita");

let horarioDisponible = false;

let numeroConsulta = 0;


// API REST DE SERVICIOS

async function cargarServicios() {

    try {

        const respuesta = await fetch(
            "api/index.php?recurso=servicios"
        );

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.exito) {

            throw new Error(
                "No fue posible consultar los servicios"
            );
        }

        const servicioSeleccionado =
            servicio.value;

        servicio.innerHTML = "";

        const opcionInicial =
            document.createElement("option");

        opcionInicial.value = "";

        opcionInicial.textContent =
            "Seleccionar servicio";

        servicio.appendChild(opcionInicial);

        resultado.datos.forEach(function (dato) {

            const opcion =
                document.createElement("option");

            opcion.value = dato.id_servicio;

            opcion.textContent = dato.nombre;

            opcion.dataset.precio = dato.precio;

            opcion.dataset.duracion = dato.duracion;

            servicio.appendChild(opcion);
        });

        servicio.value = servicioSeleccionado;

        actualizarServicio();

        consultarDisponibilidad();

    } catch (error) {

        console.error(
            "Error al consultar API de servicios:",
            error
        );
    }
}


// MOSTRAR PRECIO Y DURACION

function actualizarServicio() {

    const opcion =
        servicio.options[servicio.selectedIndex];

    let precio = 0;

    let duracion = 0;

    if (servicio.value !== "" && opcion) {

        precio = Number(opcion.dataset.precio);

        duracion = Number(opcion.dataset.duracion);

        // Conservar precio y duracion originales

        if (servicio.value ===
            servicio.dataset.servicioOriginal) {

            precio = Number(
                servicio.dataset.precioOriginal
            );

            duracion = Number(
                servicio.dataset.duracionOriginal
            );
        }
    }

    precioServicio.textContent =
        "$" + precio.toFixed(2) + " MXN";

    duracionServicio.textContent =
        duracion + " minutos";
}


// CALCULAR CINCO MINUTOS DE TOLERANCIA

function calcularTolerancia() {

    if (hora.value === "") {

        horaLimite.value = "--:--";

        return;
    }

    const partes = hora.value.split(":");

    let horas = Number(partes[0]);

    let minutos = Number(partes[1]);

    minutos = minutos + 5;

    if (minutos >= 60) {

        minutos = minutos - 60;

        horas = horas + 1;
    }

    if (horas >= 24) {

        horas = 0;
    }

    horaLimite.value =
        String(horas).padStart(2, "0")
        + ":"
        + String(minutos).padStart(2, "0");
}


// MOSTRAR ESTADO DE DISPONIBILIDAD

function mostrarDisponibilidad(mensaje, estado) {

    estadoDisponibilidad.textContent = mensaje;

    estadoDisponibilidad.className =
        "disponibilidad disponibilidad-" + estado;
}


// API REST DE DISPONIBILIDAD

async function consultarDisponibilidad() {

    numeroConsulta++;

    const consultaActual = numeroConsulta;

    horarioDisponible = false;

    botonRegistrarCita.disabled = true;

    horaFinalizacion.value = "--:--";

    calcularTolerancia();

    // Verificar que todos los datos esten completos

    if (barbero.value === "" ||
        servicio.value === "" ||
        fecha.value === "" ||
        hora.value === "") {

        mostrarDisponibilidad(
            "Selecciona un barbero, servicio, fecha y hora.",
            "neutral"
        );

        return;
    }

    mostrarDisponibilidad(
        "Consultando disponibilidad...",
        "cargando"
    );

    // Construir parametros para la API

    const parametros = new URLSearchParams();

    parametros.append(
        "recurso",
        "disponibilidad"
    );

    parametros.append(
        "id_barbero",
        barbero.value
    );

    parametros.append(
        "id_servicio",
        servicio.value
    );

    parametros.append(
        "fecha",
        fecha.value
    );

    parametros.append(
        "hora",
        hora.value
    );

    parametros.append(
        "id_cita",
        idCita.value
    );

    try {

        const respuesta = await fetch(
            "api/index.php?" + parametros.toString()
        );

        const resultado = await respuesta.json();

        // Ignorar respuestas anteriores

        if (consultaActual !== numeroConsulta) {

            return;
        }

        if (!respuesta.ok || !resultado.exito) {

            mostrarDisponibilidad(
                resultado.mensaje ||
                "No fue posible consultar el horario",
                "ocupada"
            );

            return;
        }

        const datos = resultado.datos;

        // Mostrar informacion obtenida de la API

        precioServicio.textContent =
            "$" + Number(datos.precio).toFixed(2)
            + " MXN";

        duracionServicio.textContent =
            datos.duracion + " minutos";

        horaFinalizacion.value =
            datos.hora_fin;

        horaLimite.value =
            datos.hora_limite;

        // Verificar disponibilidad

        if (datos.disponible === true) {

            horarioDisponible = true;

            botonRegistrarCita.disabled = false;

            mostrarDisponibilidad(
                "El barbero esta disponible. Puedes registrar la cita.",
                "activa"
            );

        } else {

            horarioDisponible = false;

            botonRegistrarCita.disabled = true;

            mostrarDisponibilidad(
                "El barbero no esta disponible en ese horario.",
                "ocupada"
            );
        }

    } catch (error) {

        if (consultaActual !== numeroConsulta) {

            return;
        }

        horarioDisponible = false;

        botonRegistrarCita.disabled = true;

        mostrarDisponibilidad(
            "No fue posible consultar la disponibilidad. Intenta nuevamente.",
            "ocupada"
        );

        console.error(error);
    }
}


// EVENTOS DEL FORMULARIO

servicio.addEventListener("change", function () {

    actualizarServicio();

    consultarDisponibilidad();
});

barbero.addEventListener(
    "change",
    consultarDisponibilidad
);

fecha.addEventListener(
    "change",
    consultarDisponibilidad
);

hora.addEventListener(
    "input",
    consultarDisponibilidad
);


// VALIDAR ANTES DE REGISTRAR

formularioCita.addEventListener(
    "submit",
    function (evento) {

        if (!horarioDisponible) {

            evento.preventDefault();

            alert(
                "Debes seleccionar un horario disponible"
            );
        }
    }
);


// BUSCAR CITAS

const buscarCita =
    document.getElementById("buscarCita");

const filasCitas =
    document.querySelectorAll("#tablaCitas tbody tr");

const totalCitas =
    document.getElementById("totalCitas");

buscarCita.addEventListener("input", function () {

    const texto =
        buscarCita.value.toLowerCase().trim();

    let contador = 0;

    filasCitas.forEach(function (fila) {

        const contenido =
            fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";

            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalCitas.textContent =
        "Citas encontradas: " + contador;
});


// CONFIRMAR CANCELACION O FINALIZACION

const formulariosCitas =
    document.querySelectorAll(
        ".formulario-estado-cita"
    );

formulariosCitas.forEach(function (formulario) {

    formulario.addEventListener(
        "submit",
        function (evento) {

            const accion =
                formulario.querySelector(
                    '[name="accion"]'
                ).value;

            let mensaje;

            if (accion === "cancelar_cita") {

                mensaje =
                    "¿Deseas cancelar esta cita?";

            } else {

                mensaje =
                    "¿Deseas marcar esta cita como completada?";
            }

            if (!confirm(mensaje)) {

                evento.preventDefault();
            }
        }
    );
});


// COPIAR CONFIRMACION

const copiarConfirmacion =
    document.getElementById(
        "copiarConfirmacion"
    );

if (copiarConfirmacion) {

    copiarConfirmacion.addEventListener(
        "click",
        async function () {

            const mensaje =
                copiarConfirmacion.dataset.mensaje;

            try {

                await navigator.clipboard.writeText(
                    mensaje
                );

                alert(
                    "Confirmacion copiada correctamente"
                );

            } catch (error) {

                alert(
                    "No fue posible copiar la confirmacion"
                );
            }
        }
    );
}


// INICIALIZAR FORMULARIO

actualizarServicio();

calcularTolerancia();

consultarDisponibilidad();

cargarServicios();