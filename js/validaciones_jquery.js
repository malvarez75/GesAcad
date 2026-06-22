$(document).ready(function () {
	//$('.linkCarpetaEstudiante').click(function(event){
	$(document).on('click', '.linkCarpeta', function() {
		event.preventDefault();
		var carpeta =  $(this).data("carpeta");
		var directorio =  $(this).data("directorio");

		var id_carpeta = carpeta + '/' + directorio;
		id_carpeta = id_carpeta.replace(/\//g, "_");

		texto_html='';
		if($('#' + id_carpeta).css('display')=='none'){
			$('#' + id_carpeta).css('display', 'block');
			texto_html="<i class='fas fa-folder-open' style='color: #E6A528;font-size: 15px;'></i>  " + directorio;
		}else{
			$('#' + id_carpeta).css('display', 'none');
			texto_html="<i class='fas fa-folder' style='color: #E6A528;font-size: 15px;'></i>  " + directorio;			
		}
		$(this).html(texto_html);
	});

	//$('.CarpetaEstudianteAgregar').click(function(event){
	$(document).on('click', '.CarpetaAgregar', function() {
		event.preventDefault();

		var permisos_usuario =  $(this).data("permisos_usuario");
		var carpeta =  $(this).data("carpeta");
		var directorio =  $(this).data("directorio");

		nueva_carpeta=prompt('Nombre de la nueva carpeta');
		if(nueva_carpeta){
			if(confirm('¿Desea crear la carpeta ' + nueva_carpeta + '?')){
				$.ajax({
		              type:"POST",
		              url: "consulta_crear_carpeta.php",
		              data:"carpeta=" + carpeta + "&directorio=" + directorio + "&nueva_carpeta=" + nueva_carpeta + "&permisos_usuario=" + permisos_usuario,
		              dataType:"json",
		              success: function(data){
		                if (data.creado=='si') {
		                	var id_carpeta = carpeta + '/' + directorio;
							id_carpeta = id_carpeta.replace(/\//g, "_");
		                  	alert('Creación de Carpeta \n\n se ha creado la carpeta ');
		                  	$('#' + id_carpeta).html(data.html);
		                  	$('#' + id_carpeta + "_eliminar").css("visibility", "hidden");
		                }else{
		                  alert('Advertencia ! \n\n No se ha creado la carpeta');
		                }
		              }
		        });
			}
		}
	});

	$(document).on('click', '.CarpetaPermisos', function() {
		event.preventDefault();

		var carpeta =  $(this).data("carpeta");
		var directorio =  $(this).data("directorio");

		$('#txtcar').val(carpeta);
		nombre_carpeta=carpeta.split("/");
        nombre = nombre_carpeta[nombre_carpeta.length - 1];
		$('#txtnom_car').val(nombre);
		$('#txtnom_arc').val(directorio);
		$('#lides_arc').css('display','none');
		$.ajax({
	          type:"POST",
	          url: "consulta_bus_car.php",
	          data: "carpeta=" + carpeta + "&archivo=" + directorio,
	          dataType:"json",
	          success: function(respuesta){
	            if (respuesta) {
	            	$('#list_pedagogico').html('');
	            	$('#list_administrativo').html('');

					cuerpo_div3 = "";
					cuerpo_div4 = "";

					num_des_1 = 0;
					num_des_2 = 0;
	            	$.each(respuesta, function(key, value) {
	            		if(value.cla==0){
	            			if(value.checked==""){num_des_1++;}
	            			cuerpo_div3 += "<li><input type='checkbox' id='chkper_arc_" + value.cla + "_" + value.tip + "' data-car = '" + value.car + "' name='chkper_arc_" + value.cla + "_" + value.tip + "' value='1' " + value.checked + " class='chkpedagogico'/><label for='chkper_arc_" + value.cla + "_" + value.tip + "' id='lblchkper_arc_" + value.cla + "_" + value.tip + "' title='Activar para dar permiso de uso'><span></span></label> " + value.des + "</li>";
	            		}else{
	            			if(value.checked==""){num_des_2++;}
	            			cuerpo_div4 += "<li><input type='checkbox' id='chkper_arc_" + value.cla + "_" + value.tip + "' data-car = '" + value.car + "' name='chkper_arc_" + value.cla + "_" + value.tip + "' value='1' " + value.checked + " class='chkadmin'/><label for='chkper_arc_" + value.cla + "_" + value.tip + "' id='lblchkper_arc_" + value.cla + "_" + value.tip + "' title='Activar para dar permiso de uso'><span></span></label> " + value.des + "</li>";
	            		}
	            	});
	            	checked="checked";
	            	if(num_des_1!=0){checked="";}
	            	cuerpo_div = "<li>";
					cuerpo_div +="	<div style='display:inline-block; font-weight: bold;' >Seleccionar Todos</div>";
					cuerpo_div +="	<div style='float: right; display:inline-block;' >";
					cuerpo_div +="		<input type='checkbox' id='chktod_ped' name='chktod_ped' onclick='toggleAll(this, &quot;chkpedagogico&quot;)' value='1' " + checked + "/><label for='chktod_ped' id='lblchktod_ped' title='Todos los pedagógicos'><span></span></label> <input type='checkbox'>";
					cuerpo_div +="	</div>";
					cuerpo_div +="</li>";
					cuerpo_div += cuerpo_div3;
					checked="checked";
	            	if(num_des_2!=0){checked="";}

					cuerpo_div2 = "<li>";
					cuerpo_div2 +="	<div style='display:inline-block; font-weight: bold;' >Seleccionar Todos</div>";
					cuerpo_div2 +="	<div style='float: right; display:inline-block;' >";
					cuerpo_div2 +="		<input type='checkbox' id='chktod_adm' name='chktod_adm' onclick='toggleAll(this, &quot;chkadmin&quot;)' value='1' " + checked + "/><label for='chktod_adm' id='lblchktod_adm' title='Todos los administrativos'><span></span></label> <input type='checkbox'>";
					cuerpo_div2 +="	</div>";
					cuerpo_div2 +="</li>";
					cuerpo_div2 += cuerpo_div4;

	            	$('#list_pedagogico').html(cuerpo_div);
	            	$('#list_administrativo').html(cuerpo_div2);

	            	$('#contenedor_car_permisos').css("visibility", "visible");
	            }else{
	            	alert('Advertencia ! \n\n No se encontró la lista de cargos');
	            }
	          }
	    });
	});

	//$('.CarpetaEstudianteEliminar').click(function(event){
	$(document).on('click', '.CarpetaEliminar', function() {
		event.preventDefault();

		var permisos_usuario =  $(this).data("permisos_usuario");
		var carpeta =  $(this).data("carpeta");
		var directorio =  $(this).data("directorio");

		if(confirm('¿Desea ELIMINAR la carpeta ' + directorio + '?')){
			/*alert('nueva_carpeta: ' + url + '/' + nueva_carpeta);*/
			$.ajax({
	              type:"POST",
	              url: "consulta_eliminar_carpeta.php",
	              data:"carpeta=" + carpeta + "&directorio=" + directorio + "&permisos_usuario=" + permisos_usuario,
	              dataType:"json",
	              success: function(data){
	                if (data.creado=='si') {
	                	var id_carpeta = carpeta;
						id_carpeta = id_carpeta.replace(/\//g, "_");
	                	$('#' + id_carpeta).html(data.html);
	                	if(data.tot_arc==0){
							$('#' + id_carpeta + "_eliminar").css("visibility", "visible");
						}
						alert('Eliminación de Carpeta \n\n Se ha eliminado la carpeta');
	                	
	                }else{
	                  	alert('Advertencia ! \n\n No se ha eliminado la carpeta');
	                }
	              }
	        });
		}
		
	});

	$(document).on('click', '.ArchivoAgregar', function() {
		event.preventDefault();
		
		var permisos_usuario =  $(this).data("permisos_usuario");
		var carpeta =  $(this).data("carpeta");
		var directorio =  $(this).data("directorio");

		$('#txtdata_est').val("carpeta=" + carpeta + "&directorio=" + directorio + "&permisos_usuario=" + permisos_usuario);
		$('#txtnom_doc_car').val('');
		$('#txtnom_arc_car').val('');
		$('#contenedor_car_archivo').css("visibility", "visible");
		
	});

	$(document).on('click', '.ArchivoPermisos', function() {
		event.preventDefault();

		var nombre_carpeta =  $(this).data("nombre_carpeta");
		var carpeta =  $(this).data("carpeta");
		var archivo =  $(this).data("archivo");

		$('#txtcar').val(carpeta);
		$('#txtnom_car').val(nombre_carpeta);
		$('#txtnom_arc').val(archivo);
		$('#lides_arc').css('display','block');
		$.ajax({
	          type:"POST",
	          url: "consulta_bus_car.php",
	          data: "carpeta=" + carpeta + "&archivo=" + archivo,
	          dataType:"json",
	          success: function(respuesta){
	            if (respuesta) {
	            	$('#list_pedagogico').html('');
	            	$('#list_administrativo').html('');

					cuerpo_div3 = "";
					cuerpo_div4 = "";

					num_des_1 = 0;
					num_des_2 = 0;
	            	$.each(respuesta, function(key, value) {
	            		if(value.descarga=='1'){
		            		$('#chkdes_arc').prop('checked', true);
		            	}else{
		            		$('#chkdes_arc').prop('checked', false);
		            	}
	            		
	            		if(value.cla==0){
	            			if(value.checked==""){num_des_1++;}
	            			cuerpo_div3 += "<li><input type='checkbox' id='chkper_arc_" + value.cla + "_" + value.tip + "' data-car = '" + value.car + "' name='chkper_arc_" + value.cla + "_" + value.tip + "' value='1' " + value.checked + " class='chkpedagogico'/><label for='chkper_arc_" + value.cla + "_" + value.tip + "' id='lblchkper_arc_" + value.cla + "_" + value.tip + "' title='Activar para dar permiso de uso'><span></span></label> " + value.des + "</li>";
	            		}else{
	            			if(value.checked==""){num_des_2++;}
	            			cuerpo_div4 += "<li><input type='checkbox' id='chkper_arc_" + value.cla + "_" + value.tip + "' data-car = '" + value.car + "' name='chkper_arc_" + value.cla + "_" + value.tip + "' value='1' " + value.checked + " class='chkadmin'/><label for='chkper_arc_" + value.cla + "_" + value.tip + "' id='lblchkper_arc_" + value.cla + "_" + value.tip + "' title='Activar para dar permiso de uso'><span></span></label> " + value.des + "</li>";
	            		}
	            	});
	            	checked="checked";
	            	if(num_des_1!=0){checked="";}
	            	cuerpo_div = "<li>";
					cuerpo_div +="	<div style='display:inline-block; font-weight: bold;' >Seleccionar Todos</div>";
					cuerpo_div +="	<div style='float: right; display:inline-block;' >";
					cuerpo_div +="		<input type='checkbox' id='chktod_ped' name='chktod_ped' onclick='toggleAll(this, &quot;chkpedagogico&quot;)' value='1' " + checked + "/><label for='chktod_ped' id='lblchktod_ped' title='Todos los pedagógicos'><span></span></label> <input type='checkbox'>";
					cuerpo_div +="	</div>";
					cuerpo_div +="</li>";
					cuerpo_div += cuerpo_div3;
					checked="checked";
	            	if(num_des_2!=0){checked="";}

					cuerpo_div2 = "<li>";
					cuerpo_div2 +="	<div style='display:inline-block; font-weight: bold;' >Seleccionar Todos</div>";
					cuerpo_div2 +="	<div style='float: right; display:inline-block;' >";
					cuerpo_div2 +="		<input type='checkbox' id='chktod_adm' name='chktod_adm' onclick='toggleAll(this, &quot;chkadmin&quot;)' value='1' " + checked + "/><label for='chktod_adm' id='lblchktod_adm' title='Todos los administrativos'><span></span></label> <input type='checkbox'>";
					cuerpo_div2 +="	</div>";
					cuerpo_div2 +="</li>";
					cuerpo_div2 += cuerpo_div4;

	            	$('#list_pedagogico').html(cuerpo_div);
	            	$('#list_administrativo').html(cuerpo_div2);

	            	$('#contenedor_car_permisos').css("visibility", "visible");
	            }else{
	            	alert('Advertencia ! \n\n No se encontró la lista de cargos');
	            }
	          }
	    });
	});

	$(document).on('click', '.ArchivoEliminar', function() {
		event.preventDefault();

		var carpeta =  $(this).data("carpeta");
		var archivo =  $(this).data("archivo");

		if(confirm('¿Desea ELIMINAR el archivo? \n\n' + archivo)){
			$.ajax({
	              type:"POST",
	              url: "consulta_eli_arc.php",
	              data:"carpeta=" + carpeta + "&archivo=" + archivo,
	              dataType:"json",
	              success: function(data){
	                if (data.msg_error==1) {
	                	var id_carpeta = carpeta;
										id_carpeta = id_carpeta.replace(/\//g, "_");
										alert('Eliminación de Archivo \n\n Se ha eliminado el archivo');
										$('#' + id_carpeta).html(data.html);
										if(data.tot_arc==0){
											$('#' + id_carpeta + "_eliminar").css("visibility", "visible");
										}
										$('#vistaArchivoCarpetas').html('');
	                }else{
	                	alert('Advertencia ! \n\n' + data.msg_error);
	                }
	              }
	        });
		}
		
	});

	$(document).on('click', '.divAmpliarPdf', function() {
		event.preventDefault();
		$('.contenedor_carpetas').css('width', '16%');
		$('.contenedor_carpetas_archivo').css('width', '80%');
		texto_html ="	<i class='fas fa-compress-arrows-alt'></i>";
		$(this).html(texto_html);
		$(this).removeClass('divAmpliarPdf');
		$(this).addClass('divContraerPdf');

	});

	$(document).on('click', '.divContraerPdf', function() {
		event.preventDefault();
		$('.contenedor_carpetas').css('width', '38%');
		$('.contenedor_carpetas_archivo').css('width', '58%');
		texto_html ="	<i class='fas fa-expand-arrows-alt'></i>";
		$(this).html(texto_html);
		$(this).removeClass('divContraerPdf');
		$(this).addClass('divAmpliarPdf');

	});

	$(document).on('click', '.linkMostrarArchivo', function() {
		event.preventDefault();
		var carpeta =  $(this).data("carpeta");
		var archivo =  $(this).data("archivo");
		var formato =  $(this).data("formato");
		var descargar =  $(this).data("descargar");
		var fmt =  $(this).data("fmt");

		texto_html='';
		url = carpeta + "/" + archivo;
		
		if(formato=='img'){
			texto_html +="<div id='portapdf' style='width: 95%; display: inline-block; resize: vertical; overflow-y: scroll;border: 1px solid; min-height: calc(100vh - 290px);'>";
			texto_html += "		<img alt='" + archivo + "' src='" + url + "?" + fmt + "' width='100%'>";
			texto_html +="</div>";
			texto_html +="<div id='divAmpliarPdf' class='divAmpliarPdf' style='width: 5%; display: inline-block;vertical-align: top; text-align: center;'>";
			texto_html +="	<i class='fas fa-expand-arrows-alt'></i>";
			texto_html +="</div>";
			$('#vistaArchivoCarpetas').html(texto_html);
		}else{
			if(formato=='pdf'){
				if(descargar=="1"){
					texto_html +="<div id='portapdf' style='width: 95%; display: inline-block; resize: vertical; overflow-y: scroll;border: 1px solid; min-height: calc(100vh - 290px);'>";
					texto_html +="		<object data='" + url + "?" + fmt + "' type='application/pdf' width='100%' height='100%' oncontextmenu='return false;'></object>";
					texto_html +="</div>";
					texto_html +="<div id='divAmpliarPdf' class='divAmpliarPdf' style='width: 5%; display: inline-block;vertical-align: top; text-align: center;'>";
					texto_html +="	<i class='fas fa-expand-arrows-alt'></i>";
					texto_html +="</div>";
					$('#vistaArchivoCarpetas').html(texto_html);
				}else{
					let pdfUrl = 'serve_pdf.php?file=' + archivo + '&directory=' + carpeta;
					cargarVisualizadorPDF(url);
				}
			}else{
								
      	texto_html +="<div id='portapdf' style='width: 95%; display: inline-block; resize: vertical; overflow-y: scroll;border: 1px solid; min-height: calc(100vh - 290px);'>";
				texto_html +="	Vista No disponible";
				texto_html +="</div>";
				texto_html +="<div id='divAmpliarPdf' class='divAmpliarPdf' style='width: 5%; display: inline-block;vertical-align: top; text-align: center;'>";
				texto_html +="	<i class='fas fa-expand-arrows-alt'></i>";
				texto_html +="</div>";
				$('#vistaArchivoCarpetas').html(texto_html);
				
			}
		}
		/*alert(texto_html);*/
	});

	$(document).on('click', '.cod_est_lleg_tar', function() {
		event.preventDefault();

		var codigo = $('#txtcod_est_lleg_tar').val();
		if(codigo==''){
			$("#txtcod_est_lleg_tar").prop("readonly",false);
			$("#txtnom_est_lleg_tar").prop("readonly",false);
			$("#txtgru_lleg_tar").prop("readonly",true);
			$('#txtnom_est_lleg_tar').prop('placeholder','AAAAAA');
			cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
	        $('#foto').html(cuerpo_div);
		}
	});

	$(document).on('keyup', '.cod_est_lleg_tar', function() {
		event.preventDefault();

		var codigo = $('#txtcod_est_lleg_tar').val().trim();
		if(codigo!=''){

			$.ajax({
              type:"POST",
              url: "php/academico/consulta_bus_est_lleg_tar.php",
              data:"codigo=" + codigo,
              dataType:"json",
              success: function(data){
                if (data.ape_est!='') {
                	$('#txtnom_est_lleg_tar').val(data.ape_est + ' ' + data.nom_est);
                	$('#txtgru_lleg_tar').val(data.gru);
                	cuerpo_div = "<img src='" + data.carpeta + data.archivo + "?" + data.fmt + "' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />";
                	$('#foto').html(cuerpo_div);
                	$('#txtnom_est_lleg_tar').focus();
                	$('#txtnom_est_lleg_tar').attr('inputmode', 'none');
                	
                }else{
                	$('#txtnom_est_lleg_tar').prop('placeholder','Código No encontrado');
                	$('#txtnom_est_lleg_tar').val('');
					$('#txtgru_lleg_tar').val('');
                	cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
                  	$('#foto').html(cuerpo_div);                  	
                }
              }
	        });
		}else{
			$('#txtnom_est_lleg_tar').val('');
			$('#txtgru_lleg_tar').val('');
			$('#txtnom_est_lleg_tar').prop('placeholder','AAAAAA');
			cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
	        $('#foto').html(cuerpo_div);
		}
	});

	$(document).on('click', '.nom_est_lleg_tar', function() {
		event.preventDefault();
		$(this).attr('inputmode', 'text');
		var codigo = $('#txtcod_est_lleg_tar').val();
		if(codigo==''){
			$('#txtnom_est_lleg_tar').val('');
			$("#txtnom_est_lleg_tar").prop("readonly",false);
			$("#txtcod_est_lleg_tar").prop("readonly",false);
			$("#txtgru_lleg_tar").prop("readonly",true);			
		}
	});

	$(document).on('keyup', '.nom_est_lleg_tar', function() {
	    const query = $(this).val().trim();
	    if (query.length < 2) {
	      	$('#sugerencias_nombre').hide().empty();
	      	$('#txtcod_est_lleg_tar').val('');
			$('#txtgru_lleg_tar').val('');
			cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
	        $('#foto').html(cuerpo_div);
	      	return;
	    }

	    $.ajax({
          type:"POST",
          url: "php/academico/consulta_bus_est_lleg_tar.php",
          data:"apellidos=" + query,
          dataType:"json",
          success: function(data){
          	$('#sugerencias_nombre').html();
          	cuerpo_div = "<ul>";
          	$.each(data, function(key, value) {
        		cuerpo_div += "<li data-codigo='" + value.cod_est + "' data-gru='" + value.gru + "'>" + value.ape_est + " " + value.nom_est +"</li>";
        	});
        	cuerpo_div += "</ul>";
            $('#sugerencias_nombre').html(cuerpo_div).show();
            $('#sugerencias_nombre').css({
			    width: $('#txtnom_est_lleg_tar').outerWidth()
			});
			$('#txtcod_est_lleg_tar').val('');
			$('#txtgru_lleg_tar').val('');
			cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
			$('#foto').html(cuerpo_div);
          },
	      error: function() {
	        $('#sugerencias_nombre').hide();
	      }
        });
  	});

  $(document).on('click', '#sugerencias_nombre li', function() {
	    const nombre = $(this).text();
	    $('#txtnom_est_lleg_tar').val(nombre);
	    $('#sugerencias_nombre').hide();

	    // Si quieres llenar otros campos como grupo, código, etc., puedes usar data-* attributes
	    const codigo = $(this).data('codigo');
	    $('#txtcod_est_lleg_tar').val(codigo);
	    const gru = $(this).data('gru');
	    $('#txtgru_lleg_tar').val(gru);

	    $.ajax({
          type:"POST",
          url: "php/academico/consulta_bus_est_lleg_tar.php",
          data:"codigo=" + codigo,
          dataType:"json",
          success: function(data){
            if (data.ape_est!='') {
            	$('#txtnom_est_lleg_tar').val(data.ape_est + ' ' + data.nom_est);
            	$('#txtgru_lleg_tar').val(data.gru);
            	cuerpo_div = "<img src='" + data.carpeta + data.archivo + "?" + data.fmt + "' alt='Foto' onerror='this.src=&quot;img/sin_foto.jpg&quot;;' width='100%' />";
            	$('#foto').html(cuerpo_div);
            }else{
            	$('#txtnom_est_lleg_tar').val('');
				$('#txtgru_lleg_tar').val('');
            	cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
              	$('#foto').html(cuerpo_div);
              	alert('Advertencia ! \n\n Este código no fue encontrado');
            }
          }
        });

	});

	$(document).click(function(e) {
	    if (!$(e.target).closest('#txtnom_est_lleg_tar, #sugerencias_nombre').length) {
	      $('#sugerencias_nombre').hide();
	    }
	});

	$(document).on('click', '.btnregistrar_lleg_tar', function() {
		event.preventDefault();
		$(this).prop('disabled', true);

		var fec = $('#txtfec').val().trim();
		var codigo = $('#txtcod_est_lleg_tar').val().trim();
		if(codigo==''){
			alert("Digite un código");
			$('#txtcod_est_lleg_tar').focus();
		}else{
			if(confirm('¿Desea registrar la llegada tarde?')){
				$.ajax({
	          type:"POST",
	          url: "php/academico/anotador_llegadas_tarde_enviar_correo.php",
	          data:"codigo=" + codigo + "&fec=" + fec,
	          dataType:"json",
	          success: function(data){
	            if(data.msg_error==''){	
	            	alert('Se ha registrado la llegada tarde');
	            }else{
	            	alert(data.msg_error);
	            }
	            $('#txtnom_est_lleg_tar').prop('placeholder','AAAAAA');
	            $('#txtcod_est_lleg_tar').val('');
	          	$('#txtnom_est_lleg_tar').val('');
							$('#txtgru_lleg_tar').val('');
	          	cuerpo_div = "<img src='img/sin_foto.jpg?1231212' width='100%' />";
	            	$('#foto').html(cuerpo_div);
	          }
	      });
			}
		}
		$(this).prop('disabled', false);
	});

	$(document).on('click', '.btnver_lleg_tar', function() {
		event.preventDefault();
		
		var div_formulario = $('.formulario_llegadas_tarde');
		var div_listado = $('.lista_llegadas_tarde');
		var btnvolver = $('.btnvolver_lleg_tar');
		var fec = $('#txtfec').val().trim();

		div_formulario.css('display','none');
		div_listado.css('display','block');
		btnvolver.css('display','inline-block');

		$.ajax({
	      type:"POST",
	      url: "php/academico/anotador_llegadas_tarde_lista.php",
	      data:"fec=" + fec,
	      dataType:"json",
	      success: function(data){
	      	html_div = "<ul>";
					html_div += "		<li>";
					html_div += "			<div id='col0' style='width:15%'><h4>Grupo</h4></div>";
					html_div += "			<div id='col1' style='width:50%'><h4>Estudiante</h4></div>";
					html_div += "			<div id='col2' style='width:30%'><h4>Adjuntos</h4></div>";
					html_div += "		</li>";
	        if(data.html!=''){	
	        	html_div += data.html;
	        }
	        html_div += "	</ul>";
	        div_listado.html(html_div);

	      }
	  });
	});

	$(document).on('click', '.btnvolver_lleg_tar', function() {
		event.preventDefault();
		
		var div_formulario = $('.formulario_llegadas_tarde');
		var div_listado = $('.lista_llegadas_tarde');
		var btnvolver = $('.btnvolver_lleg_tar');
		var fec = $('#txtfec').val().trim();

		div_formulario.css('display','block');
		div_listado.css('display','none');
		btnvolver.css('display','none');

		div_listado.html('');
	});

	function cargarVisualizadorPDF(urlArchivo) {
        // Limpiar el contenedor y mostrar mensaje de carga
        $('#vistaArchivoCarpetas').html('<div style="text-align: center; padding: 20px;">Cargando PDF...</div>');
        
        // Crear estructura del visualizador
        const visualizadorHTML = `
            <style>
        				/* Barra de herramientas */
				        #pdf-toolbar {
				            background: #2c3e50;
				            color: white;
				            padding: 10px;
				            display: flex;
				            justify-content: space-between;
				            align-items: center;
				            position: sticky;
				            top: 0;
				            z-index: 100;
				            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
				        }
				        
				        .pdf-toolbar-group {
				            display: flex;
				            align-items: center;
				            gap: 10px;
				        }
				        
				        button {
				            background: #3498db;
				            color: white;
				            border: none;
				            padding: 8px 12px;
				            border-radius: 4px;
				            cursor: pointer;
				            transition: background 0.3s;
				        }
				        
				        button:hover {
				            background: #2980b9;
				        }
				        
				        select, input {
				            padding: 8px;
				            border-radius: 4px;
				            border: 1px solid #ddd;
				        }
				        
				        #page-info {
				            font-weight: bold;
				            min-width: 100px;
				            text-align: center;
				        }
			          /* Estilos para el visualizador PDF */
			          #pdf-viewer-container {
			              width: 100%;
			              height: 100%;
			          }
			          
			          #pdf-container {
			              width: 100%;
			              height: calc(100% - 50px);
			              overflow-y: auto;
			          }
			          .pdf-page-container {
			              background: white;
			              margin: 10px auto;
			              box-shadow: 0 2px 5px rgba(0,0,0,0.1);
			              display: flex;
			              justify-content: center;
			          }
			      </style>
            <div id="pdf-viewer-container">
                <div id="pdf-toolbar">
                    <div class="pdf-toolbar-group">
                        <button id="pdf-zoom-out">-</button>
                        <select id="pdf-zoom-select">
                            <option value="0.5">50%</option>
                            <option value="0.75">75%</option>
                            <option value="1" selected>100%</option>
                            <option value="1.25">125%</option>
                            <option value="1.5">150%</option>
                            <option value="2">200%</option>
                        </select>
                        <button id="pdf-zoom-in">+</button>
                    </div>
                    <div class="pdf-toolbar-group">
                        <button id="pdf-prev-page">Anterior</button>
                        <div id="pdf-page-info">Página 1 de ?</div>
                        <button id="pdf-next-page">Siguiente</button>
                    </div>
                    <div class="pdf-toolbar-group">
                        <input type="number" id="pdf-page-jump" min="1" value="1" style="width: 60px;">
                        <button id="pdf-go-page">Ir</button>
                    </div>
        						<div class="pdf-toolbar-group">
        								<button class='divAmpliarPdf'><i class='fas fa-expand-arrows-alt'></i></button>
        						</div>
                </div>
                <div id="pdf-container"></div>
            </div>
        `;
        
        // Insertar el visualizador
        $('#vistaArchivoCarpetas').html(visualizadorHTML);
        
        // Inicializar el visualizador
        initPDFViewer(urlArchivo);
  }

  function initPDFViewer(pdfUrl) {
      // Configuración de PDF.js
      pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.worker.min.js';

      // Variables
      const container = $('#pdf-container');
      let pdfDoc = null;
      let currentScale = 1.0;
      let currentPage = 1;
      let totalPages = 0;
      let pageContainers = [];

      // Cargar el documento PDF
      pdfjsLib.getDocument(pdfUrl).promise
      .then(function(pdf) {
          pdfDoc = pdf;
          totalPages = pdf.numPages;
          $('#pdf-page-info').text(`Página 1 de ${totalPages}`);
          $('#pdf-page-jump').attr('max', totalPages);
          
          // Cargar todas las páginas
          loadAllPages();
          
          // Configurar observador de intersección
          setupIntersectionObserver();
      })
      .catch(function(error) {
          console.error("Error al cargar el PDF:", error);
          container.html(`<div class="error">Error al cargar el PDF: ${error.message}</div>`);
      });

      function loadAllPages() {
          container.empty();
          pageContainers = [];
          
          for (let i = 1; i <= totalPages; i++) {
              const pageContainer = $(`<div class="pdf-page-container" data-page-number="${i}"></div>`);
              const canvas = $(`<canvas class="pdf-page-canvas" id="pdf-page-${i}"></canvas>`);
              pageContainer.append(canvas);
              container.append(pageContainer);
              pageContainers.push(pageContainer[0]);
              
              renderPage(i);
          }
      }

      function renderPage(pageNumber) {
          pdfDoc.getPage(pageNumber).then(function(page) {
              const viewport = page.getViewport({ scale: currentScale });
              const canvas = document.getElementById(`pdf-page-${pageNumber}`);
              const context = canvas.getContext('2d');
              
              canvas.height = viewport.height;
              canvas.width = viewport.width;
              
              const container = $(`#pdf-container div[data-page-number="${pageNumber}"]`);
              container.css({
                  width: `${viewport.width}px`,
                  minHeight: `${viewport.height}px`
              });
              
              page.render({
                  canvasContext: context,
                  viewport: viewport
              });
          });
      }

      function setupIntersectionObserver() {
          const observer = new IntersectionObserver(function(entries) {
              entries.forEach(entry => {
                  if (entry.isIntersecting) {
                      const pageNumber = parseInt(entry.target.dataset.pageNumber);
                      if (pageNumber !== currentPage) {
                          currentPage = pageNumber;
                          updatePageInfo(false);
                      }
                  }
              });
          }, { threshold: 0.5 });
          
          pageContainers.forEach(container => {
              observer.observe(container);
          });
      }

      function updatePageInfo(doScroll = true) {
          $('#pdf-page-info').text(`Página ${currentPage} de ${totalPages}`);
          $('#pdf-page-jump').val(currentPage);
          $('#pdf-prev-page').prop('disabled', currentPage <= 1);
          $('#pdf-next-page').prop('disabled', currentPage >= totalPages);
          
          if (doScroll) {
              const pageElement = $(`#pdf-container div[data-page-number="${currentPage}"]`);
              if (pageElement.length) {
                  pageElement[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
              }
          }
      }

      // Event listeners
      $('#pdf-zoom-in').click(() => {
          const newScale = Math.min(parseFloat($('#pdf-zoom-select').val()) + 0.25, 3.0);
          changeScale(newScale);
      });

      $('#pdf-zoom-out').click(() => {
          const newScale = Math.max(parseFloat($('#pdf-zoom-select').val()) - 0.25, 0.5);
          changeScale(newScale);
      });

      $('#pdf-zoom-select').change(() => {
          changeScale(parseFloat($('#pdf-zoom-select').val()));
      });

      $('#pdf-prev-page').click(() => {
          if (currentPage > 1) {
              currentPage--;
              updatePageInfo(true);
          }
      });

      $('#pdf-next-page').click(() => {
          if (currentPage < totalPages) {
              currentPage++;
              updatePageInfo(true);
          }
      });

      $('#pdf-go-page').click(() => {
          const pageNum = parseInt($('#pdf-page-jump').val());
          if (pageNum >= 1 && pageNum <= totalPages) {
              currentPage = pageNum;
              updatePageInfo(true);
          }
      });

      $('#pdf-page-jump').keypress((e) => {
          if (e.which === 13) {
              $('#pdf-go-page').click();
          }
      });

      document.addEventListener('contextmenu', function(e) {
			    if (e.target.closest('#pdf-container')) {
			        e.preventDefault();
			    }
			});

      function changeScale(newScale) {
          currentScale = newScale;
          $('#pdf-zoom-select').val(newScale);
          
          for (let i = 1; i <= totalPages; i++) {
              renderPage(i);
          }
          
          setTimeout(() => updatePageInfo(true), 100);
      }
  }
	
});

function SubirArchivoCarpeta(){
	var fd = new FormData();
	fd.append('nombre_documento',$('#txtnom_doc_car').val());
	fd.append('codigo_documento',$('#txtcod_car').val());
	fd.append('titulo_documento',$('#txttit_car').val());
	fd.append('version_documento',$('#txtver_car').val());
	fd.append('fecha_aprobacion_documento',$('#txtfec_apr_car').val());
	fd.append('fecha_revision_documento',$('#txtfec_rev_car').val());

	var files = $('#txtnom_arc_car')[0].files;
	if (files.length === 0) {
		alert("No ha seleccionado un archivo");
		return;
	}
	for(var i=0;i<files.length;i++){
		fd.append('file[]', files[i]);
	}

	var data_car = $('#txtdata_est').val();
	variables = data_car.split("&");

	for (var i = 0; i < variables.length; i++) {
		campos=variables[i].split("=");
		fd.append(campos[0],campos[1]);
	}

	url_php="consulta_car_arc.php";

	$.ajax({
		url:url_php,
		type:'post',
    data:fd,
    dataType: 'json',
    contentType: false,
    processData: false,
    xhr:function(){
				var xhr = new window.XMLHttpRequest();
				xhr.upload.addEventListener("progress",function(evt){
					if(evt.lengthComputable){
						var porcentaje = Math.round(
							(evt.loaded / evt.total) * 100
						);
						$('#barra_progreso').css(
							'width',
							porcentaje+'%'
						);
						$('#texto_progreso').html(
							porcentaje+"%"
						);
					}
				},false);
				return xhr;
			}
    }).done(function(respuesta){
    	if(respuesta.msg_error==1){
    		var id_carpeta = respuesta.id_carpeta;
			id_carpeta = id_carpeta.replace(/\//g, "_");
			
    		$('#' + id_carpeta).html(respuesta.html);
    		$('#' + id_carpeta + "_eliminar").css("visibility", "hidden");
    		if($('#' + id_carpeta).css('display')=='none'){
				$('#' + id_carpeta).css('display', 'block');
				texto_html="<i class='fas fa-folder-open' style='color: #E6A528;font-size: 15px;'></i>  " + respuesta.directorio;
				$('#' + id_carpeta).closest('li').find('a.linkCarpeta').html(texto_html);
			}
			alert('Archivo Cargado !');			
		}else{
			alert(respuesta.msg_error);
			$('#loader-icon').hide();
			$('#contenedor_progreso').hide();			
		}
	}).fail(function (jqXHR, exception) {
        var msg = '';
        if (jqXHR.status === 0) {
            msg = 'No hay conexion.\n Verifique su Internet.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (jqXHR.status == 404) {
            msg = 'No se encontro la página.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (jqXHR.status == 500) {
            msg = 'Error Interno en el servidor.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'parsererror') {
            msg = 'Requested JSON parse failed.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'timeout') {
            msg = 'Ha superado el limite de tiempo.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'abort') {
            msg = 'Abortado.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else {
            msg = 'Error desconocido.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        }
        alert(msg);
    });

	$('#contenedor_car_archivo').css("visibility", "hidden");
}

function GuardarPermisosArchivo(){
	const desmarcados = [];

	// Recolectar checkboxes desmarcados de clase .chkpedagogico
	$('.chkpedagogico').each(function () {
		if (this.checked) {
		  const texto = $(this).data("car");
		  desmarcados.push({ tipo: 'pedagogico', cargo: texto });
		}
	});

	// Recolectar checkboxes desmarcados de clase .chkadmin
	$('.chkadmin').each(function () {
		if (this.checked) {
		  const texto = $(this).data("car");
		  desmarcados.push({ tipo: 'admin', cargo: texto });
		}
	});

	$descargar="";
	if($('#chkdes_arc').is(':checked')){
		$descargar=1;
	}

	// Datos a enviar
	const datos = {
		carpeta: $('#txtcar').val(),
		nombre_carpeta: $('#txtnom_car').val(),
		archivo: $('#txtnom_arc').val(),
		descargar: $descargar,
		permisos_denegados: desmarcados
	};

	url_php="consulta_gua_per.php";

	$.ajax({
		url:url_php,
		method:'post',
        data:JSON.stringify(datos),
        contentType: 'application/json',
        dataType: 'json',
    }).done(function(respuesta){
    	alert('Datos guardados !');
	}).fail(function (jqXHR, exception) {
        var msg = '';
        if (jqXHR.status === 0) {
            msg = 'No hay conexion.\n Verifique su Internet.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (jqXHR.status == 404) {
            msg = 'No se encontro la página.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (jqXHR.status == 500) {
            msg = 'Error Interno en el servidor.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'parsererror') {
            msg = 'Requested JSON parse failed.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'timeout') {
            msg = 'Ha superado el limite de tiempo.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else if (exception === 'abort') {
            msg = 'Abortado.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        } else {
            msg = 'Error desconocido.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
        }
        alert(msg);
    });

	$('#contenedor_car_permisos').css("visibility", "hidden");
}

function cargarArchivosDesdeDrop(e){

	e.preventDefault();

	var archivos = e.dataTransfer.files;

	if(archivos.length==0){
		return false;
	}

	var permitidos = [
		'application/pdf',
		'image/jpeg',
		'image/png',
		'image/gif',
		'image/webp'
	];

	var archivosValidos = [];
	var rechazados = [];

	for(var i=0;i<archivos.length;i++){
		var archivo = archivos[i];
		if(permitidos.includes(archivo.type)){
			archivosValidos.push(archivo);
		}else{
			rechazados.push(archivo.name);
		}
	}

	if(rechazados.length>0){
		alert(
			"Estos archivos no son permitidos:\n\n" +
			rechazados.join("\n") +
			"\n\nSolo se permiten PDF e imágenes."
		);
	}

	if(archivosValidos.length==0){
		return false;
	}

	// aquí ya trabajas solo con válidos

	// tomar carpeta destino
	var carpeta = e.currentTarget.dataset.carpeta;
	var directorio = e.currentTarget.dataset.directorio;


	// guardar datos como lo hace tu botón
	$('#txtdata_est').val(
		"carpeta=" + carpeta +
		"&directorio=" + directorio +
		"&permisos_usuario=0"
	);

	var dt = new DataTransfer();

	for(var i=0;i<archivosValidos.length;i++){
		dt.items.add(archivosValidos[i]);
	}

	document.getElementById(
		'txtnom_arc_car'
	).files = dt.files;

	SubirArchivoCarpeta();

	return false;
}