<!DOCTYPE html>
<html lang="es">
<head>
	<?php
        require_once '../include/cabecera.php';
	?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Login</title>
	<script src="../js/cntrllogin.js"></script>
	<link rel="stylesheet" href="../css/login.css"> 
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<main>
	<div class="container">
		<div class="screen">
			<div class="screen__content">
				<!-- Título integrado -->
				<h1 class="welcome-title">Bienvenido</h1>

				<form class="login">
					<div class="login__field">
						<i class="login__icon fas fa-user"></i>
						<input type="text" class="login__input" placeholder="Identificacion" id="numeroiden" name="numeroiden">
					</div>
					<div class="login__field">
						<i class="login__icon fas fa-lock"></i>
						<input type="password" class="login__input" id="clave" name="clave" title='Password'
						placeholder="********" style='cursor:pointer;'>
					</div>
					<button class="button login__submit" id="btnEntrar" name="btnEntrar">
						<span class="button__text">Ingresar</span>
						<i class="button__icon fas fa-sign-in-alt"></i>
					</button>	
					<a class="button login__submit" data-bs-toggle="modal" data-bs-target="#registroM">
					<span class="button__text">Registrar</span>
                    </a>	
					<a class="button login__submit" data-bs-toggle="modal" data-bs-target="#RestablecerContraseña">
					<span class="button__text">Olvide Mi Contraseña</span>
                    </a>		
				</form>

				<div class="social-login">
					<h3>Redes Sociales</h3>
					<div class="social-icons">
						<a href="#" class="social-login__icon fab fa-instagram"></a>
						<a href="#" class="social-login__icon fab fa-facebook"></a>
						<a href="#" class="social-login__icon fab fa-twitter"></a>
					</div>
				</div>
			</div>

			<div class="screen__background">
				<span class="screen__background__shape screen__background__shape4"></span>
				<span class="screen__background__shape screen__background__shape3"></span>		
				<span class="screen__background__shape screen__background__shape2"></span>
				<span class="screen__background__shape screen__background__shape1"></span>
			</div>		
		</div>
	</div>
	
</main>

<footer class="footer text-center text-white py-3">
    <p class="mb-0">&copy; 2025 Coordinación SENA</p>
</footer>
<!-- REGISTRO  -->
<div class="modal fade" id="registroM" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Regístrate</h5>
				</div>
				<div class="modal-body">
										<!-- FORMULARIO USUARIOS -->
										<style>
											.form-container {
												display: flex;
												flex-wrap: wrap;
												justify-content: space-between;

											}

											.form-group {
												flex: 1 1 46%;
												display: flex;
												flex-direction: column;
												padding: 7px;
											}

											.form-group-full {
												flex: 1 1 100%;
											}

											.modal-footer {
												display: flex;
												justify-content: center;
												gap: 10px;
												margin-top: 20px;
												width: 100%;
											}

											.modal-body {

												/* Increased padding for more space inside the card */
												max-width: 800px;
												/* Set a maximum width for the card */
												max-height: 90vh;
												/* Set a maximum height for the card */
												width: 100%;
												/* Make sure it takes the full available width */

											}

											.form-label {
												margin-bottom: 2px;
											}

											.form-input {
												padding: 6px;
												margin-bottom: -15px;
												border: 1px solid #ccc;
												border-radius: 4px;
											}

											.form-button {
												padding: 10px 20px;
												border: none;
												border-radius: 4px;
												cursor: pointer;
											}

											.btn-success {
												background-color: #28a745;
												color: white;
											}

											.form-button-reset {
												background-color: #dc3545;
												color: white;
											}
										</style>
										<div id="formRegisUsu" class="form-container">
											<div class="form-group">
												<label class="form-label">Nombres Completos:</label>
												<input type="text" class="form-input" id="nameusu" 
													title=" Nombres" style="cursor:pointer;">
											</div>
											<div class="form-group">
												<label for="apellidoUsu" class="form-label">Apellidos Completos:</label>
												<input type="text" class="form-input" id="apellidoUsu" name="apellidoUsu"
													title=" Apellidos">
											</div>
											<div class="form-group">
												<label for="id_tpdoc" class="form-label">Tipo de Documento:</label>
												<select class="form-input" id="id_tpdoc" name="id_tpdoc"
													title="Tipo de Documento"></select>
											</div>
											<div class="form-group">
												<label for="numeroiden_registro" class="form-label">Número Documento:</label>
												<input type="text" class="form-input" id="numeroiden_registro"
													name="numeroiden_registro" title="" style="cursor:pointer;"
													onkeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;">
											</div>
											<div class="form-group">
												<label for="id_genero" class="form-label">Genero:</label>
												<select class="form-input" id="id_genero" name="id_genero"></select>
											</div>
											<div class="form-group">
												<label for="celular" class="form-label">Celular:</label>
												<input type="text" class="form-input" id="celular" name="celular"
													placeholder="Celular" title="Teléfono móvil">
											</div>
											<div class="form-group">
												<label for="correo_registro" class="form-label">Correo Electrónico:</label>
												<input type="text" class="form-input" id="correo_registro" name="correo_registro"
													placeholder="Correo Electrónico" title="@example.com">
											</div>
											<div class="form-group">
												<label for="cod_dpto" class="form-label">Departamento:</label>
												<select class="form-input" id="cod_dpto" name="cod_dpto" title="Departamento"
													style="cursor:pointer;"></select>
											</div>
											<div class="form-group">
												<label for="cod_municipio" class="form-label">Municipio:</label>
												<select class="form-input" id="cod_municipio" name="cod_municipio"
													title="Municipio" style="cursor:pointer;"></select>
											</div>
											<div class="form-group">
												<label for="cod_poblado" class="form-label">Poblacion:</label>
												<select class="form-input" id="cod_poblacion" name="cod_poblacion" title="Tipo Poblacion"
													style="cursor:pointer;"></select>
											</div>
											<div class="form-group">
												<label for="clave_registro" class="form-label">Contraseña:</label>
												<input type="password" class="form-input" id="clave_registro" name="clave"
													title="Clave">
											</div>
											<div class="modal-footer">
												<button type="submit" class="form-button btn-success" id="btnGuardar"
													name="btnGuardar">Registrar</button>
												<button type="button" class="form-button form-button-reset"
													data-bs-dismiss="modal" id="btnCerrar">Cancelar</button>
											</div>
										</div>
										
									</div>
				</div>
			</div>
		</div>
	</div>
</div>
	<!-- Restablecer contraseña Modal -->
	<div class="modal fade" id="RestablecerContraseña">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Restablecer contraseña</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" id="btnCerrar"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label> Identificación: </label>
                                <div class="input-with-icon">
                                    <i class="fas fa-id-card identificacion-icon"></i>
                                    <input type="text" class="form-control" id="numeroiden_OC" 
                                        title='Ingrese solo números' placeholder="" style='cursor:pointer;'
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                            </div>
                            <div class="form-group">
                                <label> Correo: </label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope correo-icon"></i>
                                    <input type="email" class="form-control" id="correo_OC" title=''
                                        placeholder="usuario@example.edu.co" style='cursor:pointer;'>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success"  id='btnRecordar2'
                                name='btnRecordar2'>Recordar</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" id='btnCerrar'
                                name='btnCancelar'>Cancelar</button>
                        </div>
                    </div>
                </div>
    </div>
</body>
</html>
