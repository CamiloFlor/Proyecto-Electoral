<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title></title>

    <link rel="stylesheet" href="../css/candidato.css">
</head>
<body>

<div class="contenedor-candidato">

    <!-- Filtros -->
    <div class="filtros">
        <select id="municipio">
            <option value="">Municipio</option>
            <option value="mun1">Municipio 1</option>
            <option value="mun2">Municipio 2</option>
        </select>

        <select id="corporacion">
            <option value="">Corporación</option>
            <option value="camara">Cámara</option>
            <option value="senado">Senado</option>
        </select>

        <select id="candidato">
            <option value="">Candidato</option>
            <option value="cand1">Candidato 1</option>
            <option value="cand2">Candidato 2</option>
        </select>
    </div>

    <!-- Selector tipo cuadritos -->
    <div class="tipo-conteo">
        <div class="tipo-box activo" data-tipo="preconteo">Preconteo</div>
        <div class="tipo-box" data-tipo="conteo">Conteo</div>
        <div class="tipo-box" data-tipo="diferencia">Diferencia</div>
    </div>

    <!-- Gráfico de barras -->
    <div class="grafico">
        <div class="barra" data-valor="40"></div>
        <div class="barra" data-valor="60"></div>
        <div class="barra" data-valor="30"></div>
        <div class="barra" data-valor="80"></div>
    </div>

</div>

<script src="../js/candidato.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title></title>

    <link rel="stylesheet" href="css/candidato.css">
</head>
<body>

<div class="contenedor-candidato">

    <!-- Filtros -->
    <div class="filtros">
        <select id="municipio">
            <option value="">Municipio</option>
            <option value="mun1">Municipio 1</option>
            <option value="mun2">Municipio 2</option>
        </select>

        <select id="corporacion">
            <option value="">Corporación</option>
            <option value="camara">Cámara</option>
            <option value="senado">Senado</option>
        </select>

        <select id="candidato">
            <option value="">Candidato</option>
            <option value="cand1">Candidato 1</option>
            <option value="cand2">Candidato 2</option>
        </select>
    </div>

    <!-- Selector tipo cuadritos -->
    <div class="tipo-conteo">
        <div class="tipo-box activo" data-tipo="preconteo">Preconteo</div>
        <div class="tipo-box" data-tipo="conteo">Conteo</div>
        <div class="tipo-box" data-tipo="diferencia">Diferencia</div>
    </div>

    <!-- Gráfico de barras -->
    <div class="grafico">
        <div class="barra" data-valor="40"></div>
        <div class="barra" data-valor="60"></div>
        <div class="barra" data-valor="30"></div>
        <div class="barra" data-valor="80"></div>
    </div>

</div>

<script src="js/candidato.js"></script>
</body>
</html>
