// JavaScript Document
function buscar_listado(pagina,oc,signo)
{
	txtbus = document.getElementById("txtbus").value;
	cam_bus= document.getElementById("cbobus").value;
	window.location.href = 'page.php?p=' + pagina + '&b=' + txtbus + '&cb=' + cam_bus + '&co=' + oc + '&s=' + signo;
}

function accion_registro_listado(pagina,id,mensaje,cp)
{
	if(confirm("¿Desea " + mensaje + "?"))
	{
		window.location.href = 'page.php?p=' + pagina + '&id=' + id;
	}
}

function abrir_enlace_listado(pagina){
	window.location.href = 'page.php?p=' + pagina;
}

function imprimir_busqueda(array_buscar)
{
	/*alert(escape(array_buscar));*/
	titulo=prompt("Título para el listado").trim();
	window.location.href = "pdf/inf_bus.php?cp=" + array_buscar + "&t=" + titulo;
}

function mostrar_opciones_listados(){
	/*can_ele = document.getElementById('txtcon_inc').value;
	if(can_ele>0){
		if(!document.getElementById('cboinc_cat_1')){
			document.getElementById('txtcon_inc').value=0;
		}
	}*/
	document.getElementById('contenedor_op_listas').style="visibility: visible;";
}
function ocultar_opciones_listados(){ 
	/*document.getElementById('txtgru').value="";
	document.getElementById('txtran').value="";
	document.getElementById('txttit').value="";
	document.getElementById('txtcol').value="";

	can_cam=parseInt(document.getElementById('txtcon_inc').value);
	document.getElementById('txtcon_inc').value="0";
	fi_contenedor = document.getElementById('campos_listado');
  	for(i=0;i<can_cam;i++){
  		fi=document.getElementById('lblinc_cam_' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('cboinc_cat_' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('cboinc_cam_' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('cboinc_cam_ope' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtinc_cam_texto' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtanc_cam' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('li_campos_listado' + i);
  		fi.parentNode.removeChild(fi);
  	}*/
  	document.getElementById('contenedor_op_listas').style="visibility: hidden;";
}

function imprimir_listados(opcion='imprimir')
{
	if(document.getElementById('opttip_lis0').checked){
		tip_lis=0;
	}else{
		tip_lis=1;
	}
	gru=document.getElementById('txtgru').value;
	rango=document.getElementById('txtran').value;
	titulo=document.getElementById('txttit').value;
	ncol=document.getElementById('txtcol').value;
	sep_gru=0;
	if(document.getElementById('chksep_gru').checked){
		sep_gru=1;
	}
	lis_mat="";
	if(document.getElementById('chkmat')){
		lis_mat=document.getElementById('chkmat').value;
	}else{
		lis_mat="1"
	}
	can_cam=parseInt(document.getElementById('txtcon_inc').value);
	tab_inc='';
	cam_inc='';
	nom_cam_inc='';
	anc_cam_inc='';
	ope_inc='';
	inc_cam_texto='';
	
	for(i=0;i<can_cam;i++){
		campo = 'cboinc_cam_' + i;
		var selectOrigen=document.getElementById(campo);
		if(selectOrigen.value!=""){
			tab_inc = tab_inc + document.getElementById('cboinc_cat_' + i).value + ";";
			cam_inc = cam_inc + selectOrigen.value + ';';
			nom_cam_inc = nom_cam_inc + selectOrigen.options[selectOrigen.selectedIndex].innerHTML + ';';
			anc_cam_inc = anc_cam_inc + document.getElementById('txtanc_cam' + i).value + ';';
			ope_inc = ope_inc + document.getElementById('cboinc_cam_ope' + i).value + ";";
			inc_cam_texto = inc_cam_texto + document.getElementById('txtinc_cam_texto' + i).value + ";";
		}

	}

	tab_inc = tab_inc.substring(0, (tab_inc.length-1));
	cam_inc = cam_inc.substring(0, (cam_inc.length-1));
	nom_cam_inc = nom_cam_inc.substring(0, (nom_cam_inc.length-1));
	anc_cam_inc = anc_cam_inc.substring(0, (anc_cam_inc.length-1));
	ope_inc = ope_inc.substring(0, (ope_inc.length-1));
	inc_cam_texto = inc_cam_texto.substring(0, (inc_cam_texto.length-1));	
	if(ncol==""){
		ncol=0;
	}
	if(opcion=='imprimir'){
		window.location.href = 'pdf/inf_lis.php?tl=' + tip_lis + '&g=' + gru + '&r=' + rango + '&t=' + titulo + '&ncol=' + ncol + '&sg=' + sep_gru + '&tbinc=' + tab_inc + '&inc=' + cam_inc + '&nci=' + nom_cam_inc + '&aci=' + anc_cam_inc + '&oi=' + ope_inc + '&ict=' + inc_cam_texto + '&lm=' + lis_mat;
	}else{
		window.location.href = 'xls/secretaria/exp_lis.php?tl=' + tip_lis + '&g=' + gru + '&r=' + rango + '&t=' + titulo + '&ncol=' + ncol + '&sg=' + sep_gru + '&tbinc=' + tab_inc + '&inc=' + cam_inc + '&nci=' + nom_cam_inc + '&aci=' + anc_cam_inc + '&oi=' + ope_inc + '&ict=' + inc_cam_texto + '&lm=' + lis_mat;
	}
	//ocultar_opciones_listados();
}

function enviar_email_todos(pagina, men)
{
	gru=document.getElementById('txtbus').value;
	if(gru==""){
		alert("Digite el grupo requerido");
		document.getElementById('txtbus').focus();
	}else{
		if(confirm(men)){
			window.location.href = 'page.php?p=' + pagina + '&g=' + gru;
		}
	}
}

function imprimir_requerimientos()
{
	gru=document.getElementById('txtbus').value;
	if(gru==""){
		alert("Digite el grupo requerido");
		document.getElementById('txtbus').focus();
	}else{
		window.location.href = 'pdf/inf_req.php?g=' + gru;
	}
}

function mostrar_direccion_dian(id_dir,dir_normal){
	can_ele = document.getElementById('txtcon_nom').value;
	if(can_ele>0){
		if(!document.getElementById('txtinc_nom1')){
			document.getElementById('txtcon_nom').value=0;
		}
	}

	dir_dian=document.getElementById('txtdir').value;
	if(dir_dian==""){
		document.getElementById('txtdir_dian').innerHTML="No digite Aquí";
		incluir_nomenclatura_crear();
	}else{

		document.getElementById('txtdir_dian').innerHTML=dir_dian;
		dir_nor=document.getElementById('txtdir_nor').value;
		bit_dir_nor=document.getElementById('txtbit_dir_nor').value;
		if(bit_dir_nor!=""){
			document.getElementById('txtdir_nor_dian').value=dir_nor;
			document.getElementById('txtbit_dir_nor_dian').value=bit_dir_nor;
			cargarPartesNomenclatura(dir_dian, dir_nor, bit_dir_nor);
		}else{
			document.getElementById('txtdir_dian').innerHTML="No digite Aquí";
			incluir_nomenclatura_crear();
		}
	}	
	document.getElementById('contenedor_op_dian').style="visibility: visible;";
	document.getElementById('txtinc_nom1').focus();
}

function mostrar_direccion_dian2(event,id_dir,dir_normal){
	var x = event.keyCode;
	if((x==9)||(x==13)){
		dir_dian=document.getElementById('txtdir').value;
		if(dir_dian==""){
			mostrar_direccion_dian(id_dir,dir_normal);
		}else{
			bit_dir_nor=document.getElementById('txtbit_dir_nor').value;
			if(bit_dir_nor==""){
				mostrar_direccion_dian(id_dir,dir_normal);
			}
		}
	}else{
		event.returnValue=false;
		mostrar_direccion_dian(id_dir,dir_normal);
	}
}

function mostrar_direccion_dian3(id_dir,dir_normal){
	dir_dian=document.getElementById('txtdir').value;
	if(dir_dian==""){
		mostrar_direccion_dian(id_dir,dir_normal);
	}else{
		bit_dir_nor=document.getElementById('txtbit_dir_nor').value;
		if(bit_dir_nor==""){
			mostrar_direccion_dian(id_dir,dir_normal);
		}
	}
}

function mostrar_video_dian(){
	document.getElementById('contenedor_op_dian').style="visibility: hidden;";
	document.getElementById('contenedor_video_dian').style="visibility: visible;";
}

function ocultar_video_dian(){
	document.getElementById('contenedor_op_dian').style="visibility: visible;";
	document.getElementById('contenedor_video_dian').style="visibility: hidden;";
}

function ocultar_direccion_dian(){ 
	document.getElementById('txtdir_dian').innerHTML="No digite Aquí";
	document.getElementById('txtdir_nor_dian').value ="";
	document.getElementById('txtbit_dir_nor_dian').value = "";

	can_cam=parseInt(document.getElementById('txtcon_nom').value);
	document.getElementById('txtcon_nom').value="0";
	fi_contenedor = document.getElementById('nomenclaturas_listado');
  	for(i=1;i<=can_cam;i++){
  		fi=document.getElementById('lblinc_nom' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtinc_nom' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtinc_nom_nom' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtinc_nom_tex' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('txtinc_nom_dian' + i);
  		fi.parentNode.removeChild(fi);
  		fi=document.getElementById('divinc_nom' + i);
  		fi.parentNode.removeChild(fi);
  	}
	document.getElementById('contenedor_op_dian').style="visibility: hidden;";
}

function guardar_direccion_dian(){
	if(document.getElementById('txtbit_dir_nor_dian').value==""){
		alert("Debe crear una Dirección!.\n\n Agregue nomenclaturas.");
	}else{
		if(document.getElementById('txtbit_dir_nor_dian').value.length==2){
			alert("Dirección muy corta!.\n\n Verifique la estructura de su dirección.");
		}else{
			document.getElementById('txtdir').value = document.getElementById('txtdir_dian').innerHTML;
			document.getElementById('txtdir_nor').value = document.getElementById('txtdir_nor_dian').value;
			document.getElementById('txtbit_dir_nor').value = document.getElementById('txtbit_dir_nor_dian').value;
			can_cam=parseInt(document.getElementById('txtcon_nom').value);
			document.getElementById('txtcon_nom').value="0";
			fi_contenedor = document.getElementById('nomenclaturas_listado');
			dir_normal = "";
		  	for(i=1;i<=can_cam;i++){
		  		fi=document.getElementById('lblinc_nom' + i);
		  		fi.parentNode.removeChild(fi);
		  		fi=document.getElementById('txtinc_nom' + i);
		  		fi.parentNode.removeChild(fi);
		  		fi=document.getElementById('txtinc_nom_nom' + i);
		  		fi.parentNode.removeChild(fi);
		  		fi=document.getElementById('txtinc_nom_tex' + i);
		  		fi.parentNode.removeChild(fi);
		  		fi=document.getElementById('txtinc_nom_dian' + i);
		  		fi.parentNode.removeChild(fi);
		  		fi=document.getElementById('divinc_nom' + i);
		  		fi.parentNode.removeChild(fi);
		  	}
			document.getElementById('contenedor_op_dian').style="visibility: hidden;";
			document.getElementById('generar_dian').style="visibility: hidden;";
		}
	}
}

function CargaNomenclatura(event,num_op)
{
	var x = event.keyCode;
	if(x==13){
		if(document.getElementById('ulinc_nom' + num_op)){
			opcion = document.getElementById('liinc_nom' + num_op).innerHTML;
			$.ajax({
				type:"POST",
				url:"consulta_nom_dir.php",
				data:"opcion="+opcion,
				dataType:"json",
				success: function(respuesta){
					if(respuesta.nom_dir!=""){
						seleccionar_nomenclatura(num_op,respuesta.nom_dir,respuesta.nom_dian,respuesta.nom_dir_nom)
					}
				}
			});
		}
	}else{
		txtinc_nom = document.getElementById('txtinc_nom' + num_op);
		opcion = txtinc_nom.value;
		//if(opcion.length>1){
			opcion = opcion.trim();
			document.getElementById('txtinc_nom' + num_op).value=opcion;
			if(x==8){document.getElementById('txtinc_nom_nom' + num_op).value ="";document.getElementById('txtinc_nom_dian' + num_op).value ="";}
			if(opcion!=""){
				$.ajax({
					type:"POST",
					url:"consulta_nom_dir.php",
					data:"opcion="+opcion,
					dataType:"json",
					success: function(respuesta){
						if(respuesta.nom_dir!=""){
							
							fi = document.getElementById('divinc_nom' + num_op);
							if(document.getElementById('ulinc_nom' + num_op)){
								contenedor = document.getElementById('ulinc_nom' + num_op);
								fi.removeChild(contenedor);
							}
							fi.style ='display: none;';

							contenedor = document.createElement('ul');
							contenedor.id='ulinc_nom' + num_op;
							fi.appendChild(contenedor);

							ele  = document.createElement('li');
							contenedor.appendChild(ele);

							res_inc_nom = respuesta.nom_dir.split(";");
							res_inc_nom2 = respuesta.nom_dian.split(";");
							res_inc_nom3 = respuesta.nom_dir_nom.split(";");

							if((res_inc_nom.length==2)&&(x!=8)){
								document.getElementById('txtinc_nom' + num_op).value = res_inc_nom[0];
								document.getElementById('txtinc_nom_dian' + num_op).value = res_inc_nom2[0];
								if(res_inc_nom3[0]!=""){
									document.getElementById('txtinc_nom' + num_op).style="width: 15%;";
									document.getElementById('txtinc_nom_nom' + num_op).style="width: 30%; display: inline-block;";
									if(document.getElementById('txtinc_nom_nom' + num_op).value==""){document.getElementById('txtinc_nom_nom' + num_op).value = prompt(res_inc_nom[0] + ": Digite el Nombre").trim();}
									if(document.getElementById('txtinc_nom_nom' + num_op).value==""){
										document.getElementById('txtinc_nom' + num_op).value="";
										document.getElementById('txtinc_nom_dian' + num_op).value="";
										document.getElementById('txtinc_nom' + num_op).style="width: 45%;";
										document.getElementById('txtinc_nom_nom' + num_op).style="display: none;";
										document.getElementById('txtinc_nom' + num_op).focus();
										generar_direccion_dian();
										return;
									}
								}
								document.getElementById('txtinc_nom_tex' + num_op).focus();
								generar_direccion_dian();
								document.getElementById('btnagregar').disabled = false;
							}else{
								for(i=0;i<res_inc_nom.length;i++){
									ele  = document.createElement('li');
									ele.id='liinc_nom' + num_op;
									ele.innerHTML = res_inc_nom[i];
									ele.onclick = ( 
										function(){
											var current_txtinc_nom = res_inc_nom[i];
											var current_txtinc_nom_dian = res_inc_nom2[i];
											var current_txtinc_nom_nom = res_inc_nom3[i]; 
			     							return function(){
												seleccionar_nomenclatura(num_op,current_txtinc_nom,current_txtinc_nom_dian,current_txtinc_nom_nom)
											}
										})(); 
									contenedor.appendChild(ele);
								}
								fi.style ='display: block; width: 30%;';
								txtinc_nom = document.getElementById('txtinc_nom' + num_op);
								fi.style.left = txtinc_nom.offsetLeft + "px";
								fi.style.top = txtinc_nom.offsetTop + txtinc_nom.offsetHeight + "px";
							}
						}
					}
				});
			}else{
				fi = document.getElementById('divinc_nom' + num_op);
				if(document.getElementById('ulinc_nom' + num_op)){
					contenedor = document.getElementById('ulinc_nom' + num_op);
					fi.removeChild(contenedor);
				}
				fi.style ='display: none;';
			}
		/*}else{
			alert("está vacío");
		}*/
	}
}

function seleccionar_nomenclatura(n_op,seleccion,seleccion2,seleccion3){
	fi = document.getElementById('divinc_nom' + n_op);
	if(document.getElementById('ulinc_nom' + n_op)){
		contenedor = document.getElementById('ulinc_nom' + n_op);
		fi.removeChild(contenedor);
	}
	fi.style ='display: none;';

	document.getElementById('txtinc_nom' + n_op).value = seleccion;
	if(seleccion3!=""){
		document.getElementById('txtinc_nom' + n_op).style="width: 15%;";
		document.getElementById('txtinc_nom_nom' + n_op).style="width: 30%; display: inline-block;";
		if(document.getElementById('txtinc_nom_nom' + n_op).value==""){document.getElementById('txtinc_nom_nom' + n_op).value = prompt(seleccion + ": Digite el Nombre").trim();}
		if(document.getElementById('txtinc_nom_nom' + n_op).value==""){
			document.getElementById('txtinc_nom' + n_op).value="";
			document.getElementById('txtinc_nom_dian' + n_op).value="";
			document.getElementById('txtinc_nom' + n_op).style="width: 45%;";
			document.getElementById('txtinc_nom_nom' + n_op).style="display: none;";
			document.getElementById('txtinc_nom' + n_op).focus();
			generar_direccion_dian();
			return;
		}
	}								
	document.getElementById('txtinc_nom_dian' + n_op).value = seleccion2;
	document.getElementById('btnagregar').disabled = false;
	generar_direccion_dian();
	document.getElementById('txtinc_nom_tex' + n_op).focus();
}

function generar_direccion_dian(){
	num=document.getElementById('txtcon_nom').value;
	dir_dian="";
	dir_nor="";
	bit_dir_nor="";
	for(ncam=1;ncam<=num;ncam++){
		if(document.getElementById('txtinc_nom_dian' + ncam).value!=""){
			txtinc_nom_dian=document.getElementById('txtinc_nom_dian' + ncam).value;
			dir_dian = dir_dian + txtinc_nom_dian + " " ;
			bit_dir_nor = bit_dir_nor + "1-";
			txtinc_nom=document.getElementById('txtinc_nom' + ncam).value;
			dir_nor = dir_nor + txtinc_nom + " " ;
		}
		if(document.getElementById('txtinc_nom_nom' + ncam).value!=""){
			txtinc_nom_nom=document.getElementById('txtinc_nom_nom' + ncam).value;
			dir_dian = dir_dian + txtinc_nom_nom.toUpperCase() + " ";
			dir_nor = dir_nor + txtinc_nom_nom.toUpperCase() + " ";

			mat_txtinc_nom_nom=txtinc_nom_nom.split(" ");
			for(i=0;i<mat_txtinc_nom_nom.length;i++){
				bit_dir_nor = bit_dir_nor + "2-";
			}
			
		}
		if(document.getElementById('txtinc_nom_tex' + ncam).value!=""){
			txtinc_nom_tex=document.getElementById('txtinc_nom_tex' + ncam).value.trim();
			dir_dian = dir_dian + txtinc_nom_tex.toUpperCase() + " ";
			dir_nor = dir_nor + txtinc_nom_tex.toUpperCase() + " ";
			mat_txtinc_nom_tex=txtinc_nom_tex.split(" ");
			for(i=0;i<mat_txtinc_nom_tex.length;i++){
				bit_dir_nor = bit_dir_nor + "0-";
			}
		}
	}
	document.getElementById('txtdir_dian').innerHTML = dir_dian.trim();
	document.getElementById('txtdir_nor_dian').value = dir_nor;
	document.getElementById('txtbit_dir_nor_dian').value = bit_dir_nor;
}

function BorrarNom_dian(n_op){
	document.getElementById('txtinc_nom_nom' + n_op).value = "";
	document.getElementById('txtinc_nom_dian' + n_op).value = "";
	generar_direccion_dian();
}

function VerificarNom_dian(n_op){
	if(document.getElementById('txtinc_nom_dian' + n_op).value == ""){
		alert("Seleccione una nomenclatura");
		document.getElementById('txtinc_nom' + n_op).focus();
		return;
	}
}

function VerificarNomenclatura(event,num_op)
{
	var x = event.keyCode;
	if(x==13){
		num = num_op + 1 ;
		if(!document.getElementById('txtinc_nom' + num)){
			incluir_nomenclatura_crear();
			num = num_op + 1 ;
		}
		document.getElementById('txtinc_nom' + num).focus();
	}else{
		if(x!=32){
			/*txtinc_nom_text = document.getElementById('txtinc_nom_tex' + num_op).value;
			matinc_nom_text = txtinc_nom_text.split(" ");
			for(j=0;j<matinc_nom_text.length;j++){		
				opcion = matinc_nom_text[j];
				opcion = opcion.trim();
				if(opcion!=""){
					$.ajax({
						type:"POST",
						url:"consulta_nom_dir2.php",
						data:"opcion="+opcion,
						dataType:"json",
						success: function(respuesta){
							if(respuesta.nom_dir!=""){
								document.getElementById('txtinc_nom_tex' + num_op).value="";
								for(m=0;m<(j - 1);m++){
									document.getElementById('txtinc_nom_tex' + num_op).value = document.getElementById('txtinc_nom_tex' + num_op).value.trim() + " " + matinc_nom_text[m].trim();
								}

								num = num_op + 1 ;
								if(!document.getElementById('txtinc_nom' + num)){
									incluir_nomenclatura_crear();
									num=document.getElementById('txtcon_nom').value;
								}
								document.getElementById('txtinc_nom' + num).value=respuesta.nom_dir;
								if(respuesta.nom_dir_nom!=""){
									document.getElementById('txtinc_nom' + num).style="width: 15%;";
									document.getElementById('txtinc_nom_nom' + num).style="width: 30%; display: inline-block;";
									if(document.getElementById('txtinc_nom_nom' + num).value==""){document.getElementById('txtinc_nom_nom' + num).value = prompt(respuesta.nom_dir + ": Digite el Nombre").trim();}
									if(document.getElementById('txtinc_nom_nom' + num).value==""){
										document.getElementById('txtinc_nom' + num).value="";
										document.getElementById('txtinc_nom_dian' + num).value="";
										document.getElementById('txtinc_nom' + num).style="width: 45%;";
										document.getElementById('txtinc_nom_nom' + num).style="display: none;";
										document.getElementById('txtinc_nom' + num).focus();
										generar_direccion_dian();
										return;
									}
								}
								document.getElementById('txtinc_nom_dian' + num).value=respuesta.nom_dian;
								
								document.getElementById('btnagregar').disabled = false;
								document.getElementById('txtinc_nom_tex' + num).focus();
								generar_direccion_dian();
							}
						}
					});
				}
			}*/
		}else{
			txtinc_nom_text = document.getElementById('txtinc_nom_tex' + num_op).value;
			matinc_nom_text = txtinc_nom_text.split(" ");
			for(j=0;j<matinc_nom_text.length;j++){		
				opcion = matinc_nom_text[j];
				opcion = opcion.trim();
				if(opcion!=""){
					$.ajax({
						type:"POST",
						url:"consulta_nom_dir.php",
						data:"opcion="+opcion,
						dataType:"json",
						success: function(respuesta){
							if(respuesta.nom_dir!=""){
								document.getElementById('txtinc_nom_tex' + num_op).value="";
								for(m=0;m<(j - 2);m++){
									if(matinc_nom_text[m]!=" "){
										document.getElementById('txtinc_nom_tex' + num_op).value = document.getElementById('txtinc_nom_tex' + num_op).value.trim() + " " + matinc_nom_text[m].trim();
									}	
								}

								num = num_op + 1 ;
								if(!document.getElementById('txtinc_nom' + num)){
									incluir_nomenclatura_crear();
									num=document.getElementById('txtcon_nom').value;
								}
								res_nom_dir=respuesta.nom_dir.split(";");
								document.getElementById('txtinc_nom' + num).value=res_nom_dir[0];
								if(respuesta.nom_dir_nom!=""){
									document.getElementById('txtinc_nom' + num).style="width: 15%;";
									document.getElementById('txtinc_nom_nom' + num).style="width: 30%; display: inline-block;";
									if(document.getElementById('txtinc_nom_nom' + num).value==""){document.getElementById('txtinc_nom_nom' + num).value = prompt(res_nom_dir[0] + ": Digite el Nombre").trim();}
									if(document.getElementById('txtinc_nom_nom' + num).value==""){
										document.getElementById('txtinc_nom' + num).value="";
										document.getElementById('txtinc_nom_dian' + num).value="";
										document.getElementById('txtinc_nom' + num).style="width: 45%;";
										document.getElementById('txtinc_nom_nom' + num).style="display: none;";
										document.getElementById('txtinc_nom' + num).focus();
										generar_direccion_dian();
										return;
									}
								}
								res_nom_dian=respuesta.nom_dian.split(";");
								document.getElementById('txtinc_nom_dian' + num).value=res_nom_dian[0];
								
								document.getElementById('btnagregar').disabled = false;
								document.getElementById('txtinc_nom_tex' + num).focus();
								generar_direccion_dian();
							}
						}
					});
				}
			}
		}
	}
}

function cargarPartesNomenclatura(dir_act, dir_nor, bit_dir_nor)
{
	matdir_act = dir_act.split(" ");
	matdir_nor = dir_nor.split(" ");
	matbit_dir_nor = bit_dir_nor.split("-");
	
	num_op = 0;
	j=0;
	while(j<matdir_act.length){
		opcion = matdir_act[j];
		opcion = opcion.trim();

		opcion2 = matdir_nor[j];
		opcion2 = opcion2.trim();

		opcion3 = matbit_dir_nor[j];
		opcion3 = opcion3.trim();

		if(opcion!=""){
			switch(opcion3){
				case "0":
					document.getElementById('txtinc_nom_tex' + num_op).value=document.getElementById('txtinc_nom_tex' + num_op).value.trim() + " " + opcion;
					break;
				case "1":
					num_op++;
					if(!document.getElementById('txtinc_nom' + num_op)){
						incluir_nomenclatura_crear();
					}
					document.getElementById('txtinc_nom' + num_op).value=opcion2;
					document.getElementById('txtinc_nom_dian' + num_op).value=opcion;
					break;
				case "2":
					document.getElementById('txtinc_nom' + num_op).style="width: 15%;";
					document.getElementById('txtinc_nom_nom' + num_op).style="width: 30%; display: inline-block;";
					document.getElementById('txtinc_nom_nom' + num_op).value = document.getElementById('txtinc_nom_nom' + num_op).value.trim() + " " + opcion;
					break;
			}
		}

		j++;
	}
	
}

function corregir_nom_nom(num_op){
	nom_nom = document.getElementById('txtinc_nom_nom' + num_op).value
	document.getElementById('txtinc_nom_nom' + num_op).value = prompt(document.getElementById('txtinc_nom' + num_op).value + ": Digite el Nombre", nom_nom).trim();
	generar_direccion_dian();
}

function mostrar_modal_listado(objeto, parametros){
	var arrayParametros=parametros.split(';');
	for(i=0;i<arrayParametros.length;i++){
		if(i==0){
			document.getElementById('txtid_modal_' + objeto).value = arrayParametros[i];
		}else{
			if(document.getElementById('txtparam_modal_' + objeto + '_' + i)){
				document.getElementById('txtparam_modal_' + objeto + '_' + i).value = arrayParametros[i];
			}
		}
	}
	
	document.getElementById(objeto).style="visibility: visible;";
}

function ocultar_ano_ingreso(){
	document.getElementById('txtid_modal').value = '';
	document.getElementById('contenedor_ano_ing').style="visibility: hidden;";
}

function sincronizar_estudiantes(ano){
	if(confirm('¿Desea SINCRONIZAR ESTUDIANTES A CARTERA?')){
		if(confirm('El proceso se realizará en segundo plano\n\n¿Desea continuar?')){
		    fetch('php/secretaria/sincronizar_estudiantes.php', {
		        method: 'GET',
		        headers: {
		            'Accept': 'application/json'
		        }
		    })
		    .then(response => {
		        if (!response.ok) {
		            throw new Error('Error en la solicitud');
		        }
		        return response.json(); // esperamos un JSON
		    })
		    .then(data => {
		        if (data.msg_error!="") {
		            console.error('Ocurrió un error:', data.msg_error);
		            alert('Error: ' + data.msg_error);
		        } else {
		            console.log('Sincronización completada correctamente');
		            alert('Sincronización exitosa');
		        }
		    })
		    .catch(error => {
		        console.error('Fallo la petición:', error);
		        alert('Fallo de red o servidor');
		    });

		}
	}
}