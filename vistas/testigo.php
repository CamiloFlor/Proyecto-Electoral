<!DOCTYPE html>
<html lang="es">
<head>
	<?php
        require_once '../include/cabecera.php';
	?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>TESTIGO</title>
	<script src="../js/testigo.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/testigo.css">
</head>
<body>

    <div class="contenedor-testigo">

        <!-- Selector Cámara / Senado -->
        <div class="selector-tipo">
            <select name="tipo_votacion" id="tipo_votacion">
                <option value="">Seleccione...</option>
                <option value="camara">Cámara</option>
                <option value="senado">Senado</option>
            </select>
        </div>

        <!-- Mesas -->
        <div class="contenedor-mesas">
            <button class="mesa-btn" data-mesa="1" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 1</button>
            <button class="mesa-btn" data-mesa="2" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 2</button>
            <button class="mesa-btn" data-mesa="3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 3</button>
            <button class="mesa-btn" data-mesa="4" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 4</button>
            <button class="mesa-btn" data-mesa="5" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 5</button>
            <button class="mesa-btn" data-mesa="6" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 6</button>
            <button class="mesa-btn" data-mesa="7" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 7</button>
            <button class="mesa-btn" data-mesa="8" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 8</button>
            <button class="mesa-btn" data-mesa="9" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 9</button>
            <button class="mesa-btn" data-mesa="10" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Mesa 10</button>
        </div>

    </div>

</body>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">CARGUE TESTIGOS</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            
            <p>CARGUE de E14</p>
            <hr>

            <form id="formE14" enctype="multipart/form-data">

                <!-- Archivo PDF -->
                <div class="grupo-form">
                    <label>Archivo E14 (PDF)</label>
                    <input type="file" name="archivo_e14" accept="application/pdf" required>
                </div>

                <hr>

                <!-- Contenedor dinámico -->
                <div id="contenedor-dependencias">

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

                </div>

                <button type="button" id="agregarCampo">+ Agregar otra dependencia</button>

            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
            <button type="button" class="btn btn-primary">ENVIAR</button>
        </div>
        </div>
    </div>
</div>
</html>
<script>
document.getElementById('agregarCampo').addEventListener('click', function() {

    const contenedor = document.getElementById('contenedor-dependencias');

    const nuevaFila = document.createElement('div');
    nuevaFila.classList.add('fila-dependencia');

    nuevaFila.innerHTML = `
        <div class="campo">
            <label>Dependencia</label>
            <input type="text" name="dependencia[]" required>
        </div>

        <div class="campo">
            <label>Votos</label>
            <input type="number" name="votos[]" min="0" required>
        </div>
    `;

    contenedor.appendChild(nuevaFila);
});
</script>