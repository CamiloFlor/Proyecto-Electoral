document.addEventListener("DOMContentLoaded", function () {

    const btnEnviar = document.querySelector(".btn-primary");
    const form = document.getElementById("formE14");

    btnEnviar.addEventListener("click", function () {

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        let formData = new FormData(form);

        // Acción para el controlador (por tu estilo switch case)
        formData.append("accion", "GuardarE14");

        fetch("../include/cntrltestigo.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {

            if (data.estado === "ok") {

                Swal.fire({
                    icon: 'success',
                    title: 'Guardado correctamente',
                    text: data.mensaje
                });

                form.reset();
                document.getElementById("contenedor-dependencias").innerHTML = `
                    <div class="fila-dependencia">
                        <div class="campo">
                            <label>Dependencia</label>
                            <input type="text" name="dependencia[]" required>
                        </div>
                        <div class="campo">
                            <label>Votos</label>
                            <input type="number" name="votos[]" min="0" required>
                        </div>
                    </div>
                `;

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.mensaje
                });

            }

        })
        .catch(error => {

            Swal.fire({
                icon: 'error',
                title: 'Error inesperado',
                text: 'Ocurrió un problema al enviar los datos'
            });

            console.error(error);
        });

    });

});

