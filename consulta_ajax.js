// JavaScript Document
function verificar_actualizacion(fec_act, pagina){
	var fecha_actualizacion="2021-02-11";
	if(fecha_actualizacion!=fec_act){
		resultado=0;	
	}else{
		resultado=-1;
	}
	return resultado;
}

function mostrarFechaActividad(id_not)
{
	$.ajax({
		type:"POST",
		url:"consulta_fec_act.php",
		data:"opcion="+id_not,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.fec_act!=""){
				document.getElementById('txtfec_act_'+id_not).value=respuesta.fec_act;
			}
		}
	});
}

function CargarDatosPadre(valor, cod_est, requerido)
{
	console.log("Cargar datos Padre");
	console.log("valor : " + valor);
	console.log("cod_est : " + cod_est);
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_dat_pad.php?valor="+valor+"&cod_est="+cod_est, true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			if(ajax.responseText!=""){
				console.log("responseText : " + ajax.responseText);
				datos=ajax.responseText.split(";");

				if(datos[0]==0){
					console.log("Identificó : " + datos[0]);
					document.getElementById('txtdir').value=datos[1];
					document.getElementById('txttel').value=datos[2];
					document.getElementById('txtnom1').value=datos[3];
					document.getElementById('txtced').value=datos[4];
					document.getElementById('txtcel').value=datos[5];
					document.getElementById('txtcor').value=datos[6];
					document.getElementById('txtpai_dir').value=datos[7];
					//seleccionar_pais_residencia('txtpai_dir',requerido);
					document.getElementById('txtdep_dir').value=datos[8];
					$("#txtciu_dir").empty();
					$('#txtciu_dir')
	                  .append($('<option>', { value : '' })
	                  .text('...'));
	                $('#txtciu_dir')
	                  .append($('<option>', { value : datos[9] })
	                  .text(datos[10]));
					document.getElementById('txtciu_dir').value=datos[9];
					document.getElementById('txttip_doc').value=datos[11];
				}else{
					console.log("Identificó : " + datos[0] + "*");
					document.getElementById('txtdir').value=datos[1];
					document.getElementById('txttel').value=datos[2];
					document.getElementById('txtnom1').value=datos[3];
					document.getElementById('txtced').value=datos[4];
					document.getElementById('txtcel').value=datos[5];
					document.getElementById('txtcor').value=datos[6];
					document.getElementById('txtnom2').value=datos[7];
					document.getElementById('txtape1').value=datos[8];
					document.getElementById('txtape2').value=datos[9];
					document.getElementById('txtpai_dir').value=datos[10];
					//seleccionar_pais_residencia('txtpai_dir',requerido);
					document.getElementById('txtdep_dir').value=datos[11];
					$("#txtciu_dir").empty();
					$('#txtciu_dir')
	                  .append($('<option>', { value : '' })
	                  .text('...'));
	                $('#txtciu_dir')
	                  .append($('<option>', { value : datos[12] })
	                  .text(datos[13]));
					document.getElementById('txtciu_dir').value=datos[12];
					document.getElementById('txttip_doc').value=datos[14];
				}
			}		
		}
	}
	ajax.send(null);
}

function CargarDatosfirma(id_check, cod_est)
{

	if(document.getElementById(id_check).checked){
		if(id_check=='txtfir_pad'){
			valor="P";
		}else{
			valor="M";
		}
		var ajax=nuevoAjax();
		ajax.open("GET", "consulta_dat_pad.php?valor="+valor+"&cod_est="+cod_est, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){

				if(ajax.responseText!=""){

					datos=ajax.responseText.split(";");
					if(id_check=='txtfir_pad'){
						document.getElementById('txtnom_pad').value=datos[2];
						document.getElementById('txtced_pad').value=datos[3];
					}else{
						document.getElementById('txtnom_mad').value=datos[2];
						document.getElementById('txtced_mad').value=datos[3];
					}
				}		
			}
		}
		ajax.send(null);
	}else{
		if(id_check=='txtfir_pad'){
			document.getElementById('txtnom_pad').value="";
			document.getElementById('txtced_pad').value="";
		}else{
			document.getElementById('txtnom_mad').value="";
			document.getElementById('txtced_mad').value="";
		}
	}
}

function CargarDatosfirma(id_check, cod_est)
{

	if(document.getElementById(id_check).checked){
		if(id_check=='txtfir_pad'){
			valor="P";
		}else{
			valor="M";
		}
		var ajax=nuevoAjax();
		ajax.open("GET", "consulta_dat_fir.php?valor="+valor+"&cod_est="+cod_est, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){

				if(ajax.responseText!=""){

					datos=ajax.responseText.split(";");
					if(id_check=='txtfir_pad'){
						document.getElementById('txtnom_pad').value=datos[3];
						document.getElementById('txtced_pad').value=datos[4];
					}else{
						document.getElementById('txtnom_mad').value=datos[3];
						document.getElementById('txtced_mad').value=datos[4];
					}
				}		
			}
		}
		ajax.send(null);
	}else{
		if(id_check=='txtfir_pad'){
			document.getElementById('txtnom_pad').value="";
			document.getElementById('txtced_pad').value="";
		}else{
			document.getElementById('txtnom_mad').value="";
			document.getElementById('txtced_mad').value="";
		}
	}
}


function CargarNombreHermano(codigo, obj_orden)
{
	orden=obj_orden.substr(10);
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_her.php?cod_her="+codigo, true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			if(ajax.responseText!=""){
				datos=ajax.responseText.split(";");
				document.getElementById('txtnom_her' + orden).value=datos[0];
				document.getElementById('txtgru_her' + orden).value=datos[1];
			}		
		}
	}
	ajax.send(null);
}

function CargarDatosSeminario(per,j)
{
	id_sem=document.getElementById('cboseminarios' + j).value;
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_sem.php?id_sem="+id_sem+"&per="+per, true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			if(ajax.responseText!=""){

				datos=ajax.responseText.split(";");
				document.getElementById('txtmae' + j).value=datos[0];
				document.getElementById('txtlug' + j).value=datos[1];
				document.getElementById('txtdes' + j).value=datos[2];
			}		
		}
	}
	ajax.send(null);
}

function cambiar_ano(ano){
	var ajax=nuevoAjax();
	ajax.open("GET", "cambiar_ano.php?ano="+ano, true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			if(ajax.responseText!=""){
				//datos=ajax.responseText.split(";");
				document.location.reload();
			}
		}
	}
	ajax.send(null);
}

function Verificar_notas_codigo(cod_est,gru_ant,id_cbo_gru)
{
	nue_gru=document.getElementById(id_cbo_gru).value;
	if(gru_ant!=nue_gru){
		var ajax=nuevoAjax();
		ajax.open("GET", "consulta_not_cod.php?cod_est="+cod_est+"&gru_ant="+gru_ant, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){
				if(ajax.responseText!=""){
					datos=ajax.responseText.split(";");
					mensaje="NO PUEDE CAMBIAR DE GRUPO.\n\n El estudiante aún posee notas en el " + datos[0] + "° período del grado " + gru_ant + " en: \n \n";
					num_asi=0;
					for(i=1;i<=(datos.length-1);i++){
						mensaje = mensaje + datos[i] + "\n";
						num_asi++;
					}
					if(num_asi!=0){
						alert(mensaje);
						document.getElementById(id_cbo_gru).value=gru_ant;
					}
				}		
			}
		}
		ajax.send(null);
	}
}

function verificar_nombre_usuario()
{
	usu=document.getElementById('txtnom_usu').value;
	if(usu!=""){
		if(document.getElementById('txtnom_usu_ori')){
			usu_ori=document.getElementById('txtnom_usu_ori').value;
			if(usu!=usu_ori){
				if(!confirm("¿Desea cambiar su nombre de usuario?")){
					return;
				}
			}
		}
		$.ajax({
			type:"POST",
			url:"consulta_usu.php",
			data:"usu="+usu,
			dataType:"json",
			success: function(respuesta){
				
				if(respuesta.nom_usu!=""){
					alert("Este nombre de usuario ya existe!!");
					document.getElementById('txtnom_usu').value="";
					document.getElementById('txtnom_usu').focus();
				}
			}
		});
	}else{
		if(document.getElementById('txtnom_usu_ori')){
			document.getElementById('txtnom_usu').value=document.getElementById('txtnom_usu_ori').value;
		}
	}
}

function verificar_calendario_actividades(id_fec, gru)
{
	fec=document.getElementById('txtfec' + id_fec).value;
	id_cal=document.getElementById('txtid_cal' + id_fec).value;
	if(document.getElementById('chkinc_cal' + id_fec).checked){
		var ajax=nuevoAjax();
		ajax.open("GET", "consulta_cal_dias.php?fec="+fec+"&gru="+gru+"&id_cal="+id_cal, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){
				if(ajax.responseText!=""){
					datos=ajax.responseText.split(";");
					can=datos[0].trim();
					if(can!=""){
						mensaje="Advertencia!!.\n\n Ya hay " + can + " actividades para el día " + fec;
						alert(mensaje);
						document.getElementById('chkinc_cal' + id_fec).checked=false;
					}
				}		
			}
		}
		ajax.send(null);
	}
}

function seleccionar_portal(){

	cat=document.getElementById('txtcat').value;
	niv=document.getElementById('txtniv').value;

	if(cat==""){
		alert("Seleccione una categoría");
		return;
	}else{
		if(niv==""){
			alert("Seleccione una nivel");
			return;
		}else{
			var ajax=nuevoAjax();
			ajax.open("GET", "consulta_sel_por.php?cat="+cat+"&niv="+niv, true);
			ajax.onreadystatechange=function(){
				if (ajax.readyState==4){
					if(ajax.responseText!=""){
						datos=ajax.responseText.split(";");
						document.getElementById('contenedor_op_listas').style="visibility: hidden;";
						document.location.reload();
					}		
				}
			}
			ajax.send(null);
		}
	}
}

function probar_envio_correo(){
	ema=prompt("Dirección de correo electrónico","usuario@dominio.com");
	if (!!ema){
		if((ema!="")&&(ema!="usuario@dominio.com")){
			if(!validar_email(ema)){
				alert("Verifique el correo : " + ema);
				return;
			}else{
				var ajax=nuevoAjax();
				ajax.open("GET", "consulta_pru_cor.php?ema="+ema, true);
				ajax.onreadystatechange=function(){
					if (ajax.readyState==4){
						if(ajax.responseText=="Enviado"){
							texto = 'TEST. \n \n Se ha enviado un email a ' + ema + ', revise también en correo no deseado o SPAM.';
							alert(texto);
						}else{
							texto='ERROR EN EL TEST. \n \n No se ha podido enviar el email a ' + ema;
							alert(texto);
						}		
					}
				}
				ajax.send(null);
			}
		}else{
			alert("Digite una dirección de correo");
			return;
		}
	}
}

function verificar_numero_identificacion(id, ano){
	if(document.getElementById(id).value!=""){
		var ajax=nuevoAjax();
		ajax.open("GET", "consulta_ver_num_doc.php?nd="+document.getElementById(id).value+"&a="+ano, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){
				if(ajax.responseText!=""){
					datos=ajax.responseText.split(";");
					if(datos[0]!=1){
						alert("Este número de documento ya existe en el año " + datos[1]);
						document.getElementById(id).value = "";
						document.getElementById(id).focus();
					}
				}		
			}
		}
		ajax.send(null);
	}
}

function limpiar_listados()
{
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_limp_lis.php", true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			document.getElementById('txtgru').value='';
			document.getElementById('txtran').value='';
			document.getElementById('li_ran').style.display = 'block';
			document.getElementById('txttit').value='';
			document.getElementById('txtcol').value='';
			document.getElementById('chksep_gru').checked=true;
			document.getElementById('chkmat').value='1';

			fi_contenedor = document.getElementById('campos_listado');
			for (var i = 0; i < document.getElementById('txtcon_inc').value; i++) {
				fi = document.getElementById('li_campos_listado' + i);
		  		fi_contenedor.removeChild(fi);
			}
			document.getElementById('txtcon_inc').value='0';
			//window.location.reload();
		}
	}
	ajax.send(null);
}

function grabar_estudiante_grupo_focal(pagina,objeto,cod_est,gru,cod_gru_foc,cod_asi,per) {
	$.ajax({
		url: "consulta_est_gru_foc.php",
		type: "POST",
		data:'cod_est='+cod_est+'&gru='+gru+'&cod_gru_foc='+cod_gru_foc+'&cod_asi='+cod_asi+'&per='+per,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.res!=""){
				alert("ADVERTENCIA \n\n Este estudiante ya pertenece al grupo focal : " + respuesta.res);
				document.getElementById(objeto.id).checked=false;
			}
		}
	});
}

function mostrar_historia_clinica(cod_est, nom_est){
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_his_cli.php?cod_est="+cod_est+"&nom_est="+nom_est, true); 		
	ajax.onreadystatechange=function() 
	{ 
		if (ajax.readyState==4)
		{
			document.getElementById('historia_clinica').innerHTML=ajax.responseText;
			document.getElementById('contenedor_historia_clinica').style.visibility="visible";
		} 
	}
	ajax.send(null);
}

function mostrar_contactos_estudiante(cod_est, nom_est, tip='0'){
	var ajax=nuevoAjax();
	ajax.open("GET", "consulta_dat_con.php?cod_est="+cod_est+"&nom_est="+nom_est+"&tip="+tip, true); 		
	ajax.onreadystatechange=function() 
	{ 
		if (ajax.readyState==4)
		{
			document.getElementById('historia_clinica').innerHTML=ajax.responseText;
			document.getElementById('contenedor_historia_clinica').style.visibility="visible";
		} 
	}
	ajax.send(null);
}

function buscar_hermanos(apellidos,codigo)
{
	
	$.ajax({
		type:"POST",
		url:"consulta_bus_her.php",
		data:"ape=" + apellidos.trim() +"&cod="+ codigo,
		dataType:"json",
		success: function(respuesta){
			if(respuesta){
              	$('#txtpos_her').empty();
              	$('#txtpos_her')
                  .append($('<option>', { value : '' })
                  .text('Ninguno'));
              	$.each(respuesta, function(key, value) {
                  $('#txtpos_her')
                  .append($('<option>', { value : value.cod_est })
                  .text(value.ape_est + ' ' + value.nom_est + ' ' + value.gru));
              	});
              	document.getElementById('lipos_her').style='display: block;';
            }else{
            	$('#txtpos_her').empty();
            	document.getElementById('lipos_her').style='display: none;';	
            }
		}
	});
}

function buscar_datos_hermano(id, requerido)
{
	codigo = document.getElementById(id).value;
	if(codigo!=''){
		$.ajax({
			type:"POST",
			url:"consulta_bus_dat_her.php",
			data:"cod="+ codigo,
			dataType:"json",
			success: function(respuesta){
				if(respuesta){
					$.each(respuesta, function(key, value) {
		              	document.getElementById('txtest').value = value.est;
		              	document.getElementById('txtdir').value = value.dir;
		              	document.getElementById('txtbar').value = value.bar;
		              	document.getElementById('txtcol_dir').value = value.col_dir;
		              	$('#txtdep_dir').empty();
		              	$('#txtciu_dir').empty();
		              	if(value.col_dir=='-1'){		              		
			              	$('#txtdep_dir')
			                  .append($('<option>', { value : '-1' })
			                  .text('(NO/APLICA)'));
			              	$('#txtciu_dir')
			                  .append($('<option>', { value : '-1' })
			                  .text('(NO/APLICA)'));
		              	}else{
		              		if(value.col_dir=='2'){
				              	$('#txtdep_dir')
				                  .append($('<option>', { value : value.otr_dir })
				                  .text(value.otr_dir));
				              	$('#txtciu_dir')
				                  .append($('<option>', { value : '-1' })
				                  .text('(NO/APLICA)'));
		              		}else{
		              			$.ajax({
									type:"POST",
									url:"consulta_bus_nom_dep.php",
									data:"cod="+ value.dep_dir,
									dataType:"json",
									success: function(respuesta2){
										if(respuesta2){
											$.each(respuesta2, function(key2, value2) {
												$('#txtdep_dir')
								                  .append($('<option>', { value : value2.des })
								                  .text(value2.des));
								            });
										}
									}
								});
								$.ajax({
									type:"POST",
									url:"consulta_bus_nom_ciu.php",
									data:"cod="+ value.ciu_dir,
									dataType:"json",
									success: function(respuesta2){
										if(respuesta2){
											$.each(respuesta2, function(key2, value2) {
												$('#txtciu_dir')
								                  .append($('<option>', { value : value2.des })
								                  .text(value2.des));
								            });
										}
									}
								});
		              		}
		              	}

		              	document.getElementById('txttip_viv').value = value.tip_viv;
		              	document.getElementById('txttip_viv2').value = value.tip_viv2;
		              	document.getElementById('txttel').value = value.tel;
		            });
	            }
			}
		});
	}
}

function cargarEmpleadosTipo(id){
	tipo = document.getElementById(id).value;
	if(tipo!=''){
		$.ajax({
			type:"POST",
			url:"consulta_emp_tip.php",
			data:"tip="+ tipo,
			dataType:"json",
			success: function(respuesta){
				if(respuesta){
					$('#txtced_pro').empty();
					$('#txtced_pro')
	                  .append($('<option>', { value : '' })
	                  .text('Seleccione un empleado'));
	                $.each(respuesta, function(key2, value2) {
						$('#txtced_pro')
		                  .append($('<option>', { value : value2.ced_pro })
		                  .text(value2.nom_pro + ' ' + value2.ape_pro));
		            });
				}
			}
		});
	}

}

function calcular_edad_ins(){
	var fec_nac = document.getElementById('txtfec_nac').value;
	var gra = document.getElementById('txtgru').value;
	var ape_est = document.getElementById('txtape_est').value;
	var nom_est = document.getElementById('txtnom_est').value;

	if(gra==''){
		alert("Importante !\n\nDebe seleccionar un grado");
		document.getElementById('txtgru').focus();
	}else{
		if(fec_nac!=''){
			$.ajax({
				type:"POST",
				url:"consulta_edad_ins.php",
				data:"fec_nac="+ fec_nac + "&gra=" + gra + "&ape_est=" + ape_est + "&nom_est=" + nom_est,
				dataType:"json",
				success: function(respuesta){
					//alert('respuesta : ' + respuesta);
					if(respuesta){
						if(respuesta!=''){
							document.getElementById('txtfec_nac').value='';
							alert("Importante !\n\n" + respuesta);
							document.getElementById('txtfec_nac').focus();
						}
					}
				}
			});
		}
	}
}


function cambiar_grupos_niveles(id_elemento){
	var id_ele = id_elemento;

	$.ajax({
		type:"POST",
		url:"consulta_gru_niv.php",
		data:"id_ele="+ id_ele,
		dataType:"json",
		success: function(respuesta){
			//alert('respuesta : ' + respuesta);
			if(respuesta){
				if(id_ele=="opttip_lis0"){
					document.getElementById('lblgru').innerHTML="Grupo:";
				}else{
					document.getElementById('lblgru').innerHTML="Nivel:";
				}
				$('#txtgru').empty();
				$('#txtgru')
                  .append($('<option>', { value : '' })
                  .text('Todos'));
                $('#txtgru')
                  .append($('<option>', { value : 'P' })
                  .text('Primaria'));
                $('#txtgru')
                  .append($('<option>', { value : 'B' })
                  .text('Bachillerato'));
                $.each(respuesta, function(key, value) {
                	$('<option>').val(value.gru).text(value.gru).appendTo('#txtgru');
                });
			}
		}
	});
}

function grabar_estudiante_actividad_servicio_social(objeto,cod_est,gru,cod_act) {
	$.ajax({
		url: "consulta_est_act_ser.php",
		type: "POST",
		data:'cod_est='+cod_est+'&gru='+gru+'&cod_act='+cod_act,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.res!=""){
				alert("ADVERTENCIA \n\n Este estudiante ya pertenece a la actividad : " + respuesta.res);
				document.getElementById(objeto.id).checked=false;
			}
		}
	});
}