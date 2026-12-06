// CUSTOM CUTS - MODULO DE USUARIOS


// BUSCAR USUARIOS

const buscarUsuario =
    document.getElementById("buscarUsuario");

const filasUsuarios =
    document.querySelectorAll("#tablaUsuarios tbody tr");

const totalUsuarios =
    document.getElementById("totalUsuarios");


buscarUsuario.addEventListener("input", function () {

    const texto =
        buscarUsuario.value.toLowerCase().trim();

    let contador = 0;

    filasUsuarios.forEach(function (fila) {

        const contenido =
            fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";

            contador++;

        } else {

            fila.style.display = "none";
        }
    });

    totalUsuarios.textContent =
        "Usuarios encontrados: " + contador;
});


// MOSTRAR CONTRASENAS DE REGISTRO

const mostrarContrasena =
    document.getElementById("mostrarContrasena");

const contrasena =
    document.getElementById("contrasena");

const confirmacion =
    document.getElementById("confirmacion");


if (mostrarContrasena) {

    mostrarContrasena.addEventListener(
        "change",
        function () {

            if (mostrarContrasena.checked) {

                contrasena.type = "text";

                confirmacion.type = "text";

            } else {

                contrasena.type = "password";

                confirmacion.type = "password";
            }
        }
    );
}


// VALIDAR CONTRASENAS DE REGISTRO

const formularioUsuario =
    document.getElementById("formularioUsuario");


formularioUsuario.addEventListener(
    "submit",
    function (evento) {

        if (contrasena && confirmacion) {

            if (contrasena.value !==
                confirmacion.value) {

                evento.preventDefault();

                alert("Las contrasenas no coinciden");

                confirmacion.focus();

                return;
            }
        }
    }
);


// MOSTRAR NUEVA CONTRASENA

const mostrarNueva =
    document.getElementById(
        "mostrarNuevaContrasena"
    );

const nuevaContrasena =
    document.getElementById("nuevaContrasena");

const confirmarNueva =
    document.getElementById("confirmarNueva");


if (mostrarNueva) {

    mostrarNueva.addEventListener(
        "change",
        function () {

            if (mostrarNueva.checked) {

                nuevaContrasena.type = "text";

                confirmarNueva.type = "text";

            } else {

                nuevaContrasena.type = "password";

                confirmarNueva.type = "password";
            }
        }
    );
}


// VALIDAR CAMBIO DE CONTRASENA

const formularioContrasena =
    document.getElementById(
        "formularioContrasena"
    );


if (formularioContrasena) {

    formularioContrasena.addEventListener(
        "submit",
        function (evento) {

            if (nuevaContrasena.value !==
                confirmarNueva.value) {

                evento.preventDefault();

                alert("Las contrasenas no coinciden");

                confirmarNueva.focus();

                return;
            }

            if (!confirm(
                "¿Deseas actualizar la contrasena de este usuario?"
            )) {

                evento.preventDefault();
            }
        }
    );
}


// CONFIRMAR DESACTIVACION O REACTIVACION

const formulariosUsuarios =
    document.querySelectorAll(
        ".formulario-estado-usuario"
    );


formulariosUsuarios.forEach(function (formulario) {

    formulario.addEventListener(
        "submit",
        function (evento) {

            const accion =
                formulario.querySelector(
                    '[name="accion"]'
                ).value;

            let mensaje;

            if (accion === "desactivar_usuario") {

                mensaje =
                    "¿Deseas desactivar esta cuenta? "
                    + "El usuario perdera el acceso al sistema.";

            } else {

                mensaje =
                    "¿Deseas reactivar esta cuenta?";
            }

            if (!confirm(mensaje)) {

                evento.preventDefault();
            }
        }
    );
});