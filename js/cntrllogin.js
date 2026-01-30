$(document).ready(function() { 
    clear();
        $.post("../include/select.php", {
            action: 'crgrDepto' 
        },
        function(data) {
            $("#cod_dpto").html(data.listDepto);
            },
            'json'
            ).fail(function(xhr, status, error) {
                console.error(error);
        });
        
            // CARGAR DATOS
            $.post("../include/select.php", {
                action: 'crgrTiposDoc' 
            },
            function(data) {
                $("#id_tpdoc").html(data.lisTiposD);
                $("#id_tpdoc_rep").html(data.lisTiposD);
            },
            'json'
            ).fail(function(xhr, status, error) {
                console.error(error);
            });
            // CARGAR DATOS
            $.post("../include/select.php", {
                action: 'CrgrTipoGenero' 
            },
            function(data) {
                $("#id_genero").html(data.lisTiposG);
                $("#id_genero_rep").html(data.lisTiposG);
                },
                'json'
                ).fail(function(xhr, status, error) {
                    console.error(error);
            });
                // CARGAR DATOS
                $.post("../include/select.php", {
                    action: 'crgrPoblacion' 
                },
                function(data) {
                    $("#cod_poblacion").html(data.listPoblacion);
                    },
                    'json'
                    ).fail(function(xhr, status, error) {
                        console.error(error);
                });
                // ENTRAR CONFIRMACION LOGIN
				$(document).on("click", "#btnEntrar", function (e) {
                    e.preventDefault(); // <-- Esto evita que el formulario se recargue
                
                    if ($("#numeroiden").val() == "") {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Debe ingresar número de identificación...',
                        });
                        $("#numeroiden").focus();
                    } else if (!(/^\d{6,}$/.test($("#numeroiden").val()))) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'El número de identificación debe contener al menos 6 dígitos numéricos.',
                        });
                        $("#numeroiden").focus();
                    } else {
                        $.post("../include/contrllogin.php", {
                            action: 'confirmar',
                            numeroiden: $("#numeroiden").val(),
                            clave: $("#clave").val()
                        }, function (data) {
                            if (data.validacion == "no") {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Credenciales de acceso no existen',
                                });
                                clear();
                            } else {
                                if (data.estado == "I") {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Advertencia',
                                        text: 'El usuario existe pero está inactivo',
                                    });
                                    limpiar();
                                } else if (data.estado == "A") {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Bienvenido!',
                                        text: 'Acceso autorizado. Redirigiendo...',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                    setTimeout(function () {
                                        location.href = "menu.php";
                                    }, 1500);
                                }
                            }
                        }, 'json');
                    }
                });
                
                
				
				// Función para validar el formato de correo electrónico
				function validateEmail(email) {
					const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
					return re.test(email);
				}
			$(document).on("change", "#cod_dpto",
			function (){
					$.post("../include/select.php", {
					action:'crgrMuni',
					cod_dpto:$("#cod_dpto").val()
					}, function(data){ 
						$("#cod_municipio").html(data.listMuni);
					}, 'json');	
				});	
			$(document).on("change", "#cod_municipio",function (){
				$.post("../include/select.php", {
				action:'crgrPoblados',
				cod_municipio:$("#cod_municipio").val()
				}, function(data){ 
					$("#cod_poblado").html(data.listPoblado);
				}, 'json');	
			});	

			function clear() {
				$("#correo").val("");                    
                $("#id_tpdoc").val("0");
                $("#numeroiden_registro").val("");
                $("#nameusu").val("");
                $("#apellidoUsu").val("");
                $("#numeroiden_OC").val("");
                $("#numeroiden").val("");
                $("#id_genero").val(""); 
                $("#celular").val("");
                $("#correo_OC").val("");
                $("#cod_dpto").val("0");
                $("#cod_municipio").val("0");
                $("#cod_poblacion").val("0");
                $("#cod_poblado").val("0");
                $("#correo_registro").val("");
                $("#clave_registro").val("");
                $("#clave").val("");

			}
				
    $(document).on("click", "#btnCerrar",function (){
		clear();
	});





        //GUARDAR - USUARIO 

    $(document).on("click", "#btnGuardar", function () {
            // Función para validar el correo electrónico
            function validarCorreo(correo) {
                const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regexCorreo.test(correo);
            }

            function validarClave(clave) {
                // Expresión regular para validar que haya al menos 6 letras y un número
                const regexClave = /^(?=.*[A-Za-z]{6,})(?=.*\d)[A-Za-z\d]{6,20}$/;
                return regexClave.test(clave);
            }

        // Función para validar el número de documento
            function validarNumeroDocumento(numero) {
                return numero.length >= 6 && numero.length <= 15;
            }


            if ($("#edadUsu").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar la fecha de nacimiento',
                }).then(() => {
                    $("#fechaNacimientoUsu").focus();
                });
            } else if ($("#id_tpdoc").val() == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar un tipo de documento',
                }).then(() => {
                    $("#id_tpdoc").focus();
                });
            } else if ($("#numeroiden_registro").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el número de identificación',
                }).then(() => {
                    $("#numeroiden_registro").focus();
                });
            } else if (!validarNumeroDocumento($("#numeroiden_registro").val())) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El número de documento debe tener al menos 6 caracteres',
                }).then(() => {
                    $("#numeroiden_registro").focus();
                });
            } else if ($("#nameusu").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el nombre',
                }).then(() => {
                    $("#nameusu").focus();
                });
            } else if ($("#apellidoUsu").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el primer apellido',
                }).then(() => {
                    $("#apellidoUsu").focus();
                });
            } else if ($("#apellidoUsu_dos").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el segundo apellido',
                }).then(() => {
                    $("#apellidoUsu_dos").focus();
                });
            } else if ($("#cod_dpto").val() == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar un departamento',
                }).then(() => {
                    $("#cod_dpto").focus();
                });
            } else if ($("#correo_registro").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el correo electrónico',
                }).then(() => {
                    $("#correo_registro").focus();
                });
            } else if (!validarCorreo($("#correo_registro").val())) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El formato del correo electrónico es inválido',
                }).then(() => {
                    $("#correo_registro").focus();
                });
            } else if ($("#celular").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar el número de celular',
                }).then(() => {
                    $("#celular").focus();
                });
            } else if ($("#id_genero").val() == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar un género',
                }).then(() => {
                    $("#id_genero").focus();
                });
            } else if ($("#cod_municipio").val() == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar un municipio',
                }).then(() => {
                    $("#cod_municipio").focus();
                });
            } else if ($("#cod_poblado").val() == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe seleccionar un poblado',
                }).then(() => {
                    $("#cod_poblado").focus();
                });
            } else if ($("#clave_registro").val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Debe ingresar la clave',
                }).then(() => {
                    $("#clave_registro").focus();
                });
            } else if (!validarClave($("#clave_registro").val())) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'La clave debe tener al menos 6 letras y un número',
                }).then(() => {
                    $("#clave_registro").focus();
                });

            } else {
                $.post("../include/contrllogin.php", {
                    action: 'registroUsuNew',
                    id_tpdoc: $("#id_tpdoc").val(),
                    numeroiden_registro: $("#numeroiden_registro").val(),
                    nameusu: $("#nameusu").val(),
                    apellidoUsu: $("#apellidoUsu").val(),
                    apellidoUsu_dos: $("#apellidoUsu_dos").val(),
                    cod_dpto: $("#cod_dpto").val(),
                    correo_registro: $("#correo_registro").val(),
                    celular: $("#celular").val(),
                    id_genero: $("#id_genero").val(),
                    cod_municipio: $("#cod_municipio").val(),
                    cod_poblacion: $("#cod_poblacion").val(),
                    cod_poblado: $("#cod_poblado").val(),
                    clave_registro: $("#clave_registro").val()
                }, function (data) {
                    if (data.rstl == "1") {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: 'Registro guardado con éxito',
                            showConfirmButton: false,
                            timer: 1500 // Tiempo en milisegundos (1.5 segundos)
                        }).then(() => {
                            location.reload();
                        });
                        clear()
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.msj
                        });
                        
                    }
                }, 'json').fail(function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error en la solicitud'
                    });
                });


                
                
            }
    });
	(document).on("click", "#btnVolver",function (){
		// alert('clear entrando');
		clear();
    });
});
// Restablecer contraseña 
    $(document).on('click', '#btnRecordar2', function () {
        const numeroiden = $('#numeroiden_OC').val().trim();
        const correo = $('#correo_OC').val().trim();

        if (!numeroiden || !correo) {
            Swal.fire('Atención', 'Debe ingresar identificación y correo.', 'warning');
            return;
        }

        $.post('../include/contrllogin.php', {
            action: 'restablecerClave',
            numeroiden: numeroiden,
            correo: correo
        }, function (response) {
            try {
                const res = JSON.parse(response);
                if (res.rslt === '1') {
                    Swal.fire('Éxito', res.msj, 'success');
                } else {
                    Swal.fire('Error', res.msj, 'error');
                }
            } catch (e) {
                console.error('Error parseando respuesta:', response);
                Swal.fire('Error', 'Respuesta inesperada del servidor.', 'error');
            }
        });
    });