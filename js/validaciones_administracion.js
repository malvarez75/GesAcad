Number.prototype.formatMoney = function(c, d, t){
var n = this, 
    c = isNaN(c = Math.abs(c)) ? 2 : c, 
    d = d == undefined ? "." : d, 
    t = t == undefined ? "," : t, 
    s = n < 0 ? "-" : "", 
    i = String(parseInt(n = Math.abs(Number(n) || 0).toFixed(c))), 
    j = (j = i.length) > 3 ? j % 3 : 0;
   return s + (j ? i.substr(0, j) + t : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + t) + (c ? d + Math.abs(n - i).toFixed(c).slice(2) : "");
 };

function guardar_mantenimiento(form,boton)
{
	if(document.getElementById('txtdep').value==""){
		alert("Debe seleccionar una dependencia");
		document.getElementById('txtdep').focus();
		return;
	}
	if(document.getElementById('txtpro_sol').value==""){
		alert("Debe seleccionar un tipo de solicitud");
		document.getElementById('txtpro_sol').focus();
		return;
	}
	if(document.getElementById('txtdes').value==""){
		alert("Debe digitar la solicitud");
		document.getElementById('txtdes').focus();
		return;
	}
	document.getElementById(boton).innerHTML ="<i class='fa-solid fa-hourglass-end'></i> Guardando ...";
	document.getElementById(boton).disabled=true;
	form.submit();
}

function guardar_aprobacion(form,boton)
{
	if(document.getElementById('chkapr').checked==false){
		if(confirm('¿NO se aprueba la solicitud?')){
			if(document.getElementById('txtano_des').value==""){
				alert("Debe digitar la razón por la cual no se aprobó");
				document.getElementById('txtano_des').focus();
			}else{
				document.getElementById(boton).innerHTML ="<i class='fa-solid fa-hourglass-end'></i> Guardando ...";
				document.getElementById(boton).disabled=true;
				form.submit();
			}
		}
	}else{
		if(document.getElementById('txtced_res_asi')){
			if(document.getElementById('txtced_res_asi').value==''){
				alert("Seleccione a un designado para realizar la solicitud");
				document.getElementById('txtced_res_asi').focus();
				return;
			}
		}
		document.getElementById(boton).innerHTML ="<i class='fa-solid fa-hourglass-end'></i> Guardando ...";
		document.getElementById(boton).disabled=true;
		form.submit();
	}
}

function guardar_revision(form,boton)
{
	if(document.getElementById('chkrev').checked==false){
		if(confirm('¿NO se pre-aprueba la solicitud?')){
			if(document.getElementById('txtano_rev').value==""){
				alert("Debe digitar la razón por la cual no se pre-aprobó");
				document.getElementById('txtano_rev').focus();
			}else{
				document.getElementById(boton).innerHTML ="<i class='fa-solid fa-hourglass-end'></i> Guardando ...";
				document.getElementById(boton).disabled=true;
				form.submit();
			}
		}
	}else{
		document.getElementById(boton).innerHTML ="<i class='fa-solid fa-hourglass-end'></i> Guardando ...";
		document.getElementById(boton).disabled=true;
		form.submit();
	}
}



function ver_calificacion_proveedor(id){
	if(document.getElementById(id).checked==true){
		document.getElementById('cal_pro_ext').style.display="block";
	}else{
		document.getElementById('cal_pro_ext').style.display="none";
		document.getElementById('txtcum_esp').value="";
		document.getElementById('txttie_res').value="";
		document.getElementById('txtpre').value="";
		document.getElementById('txtgar').value="";		
	}
}

function guardar_ejecucion(form,boton)
{
	
	if(document.getElementById('chkrea').checked==false){
		if(confirm('¿NO se realizó esta solicitud?')){
			if(document.getElementById('txtdes_rea').value==""){
				alert("Debe digitar la razón por la cual no se ejecutó");
				document.getElementById('txtdes_rea').focus();
			}else{
				document.getElementById(boton).disabled=true;
				form.submit();
			}
		}
	}else{
		if(document.getElementById('txtnom_res').value==""){
			alert("Debe digitar el nombre del responsable");
			document.getElementById('txtnom_res').focus();
			return;
		}
		if(document.getElementById('txtdes_rea').value==""){
			alert("Debe digitar la descripción");
			document.getElementById('txtdes_rea').focus();
			return;
		}
		if(document.getElementById('chkrel_res').checked==true){
			if(document.getElementById('txtcos').value==""){
				alert("Debe digitar el costo");
				document.getElementById('txtcos').focus();
				return;
			}
			if(document.getElementById('txtcum_esp').value==""){
				alert("Califique el cumplimiento de las especificaciones");
				document.getElementById('txtcum_esp').focus();
				return;
			}
			if(document.getElementById('txttie_res').value==""){
				alert("Califique el tiempo de respuesta");
				document.getElementById('txttie_res').focus();
				return;
			}
			if(document.getElementById('txtpre').value==""){
				alert("Califique el precio");
				document.getElementById('txtpre').focus();
				return;
			}
			if(document.getElementById('txtgar').value==""){
				alert("Califique la garantía");
				document.getElementById('txtgar').focus();
				return;
			}
		}
		document.getElementById(boton).disabled=true;
		form.submit();
		
	}
}

function buscar_2(pagina,oc,signo)
{
	cp="";
	txtbus = document.getElementById("txtbus").value;
	cam_bus= document.getElementById("cbobus").value;
	
	window.location.href = 'page.php?p=' + pagina + '&b=' + txtbus + '&cb=' + cam_bus + '&co=' + oc + '&s=' + signo + '&cp=' + cp;
}

function abrir_enlace_mantenimiento(pagina){
	if(document.getElementById('txthasta').value<document.getElementById('txtdesde').value){
		alert("La segunda fecha debe ser posterior a la primera");
		return;
	}
	cp=document.getElementById('txtdesde').value + ";" + document.getElementById('txthasta').value + ";";
	if(document.getElementById('txtdep')){
		cp= cp + document.getElementById('txtdep').value + ";";
		cp= cp + document.getElementById('txtcar').value + ";";
		cp= cp + document.getElementById('txttip').value + ";";
		cp= cp + document.getElementById('txtrel_res').value + ";";
	}else{
		cp= cp + ";";
		cp= cp + ";";
		cp= cp + ";";
		cp= cp + ";";
	}

	window.location.href = 'page.php?p=' + pagina + '&cp='+ cp;
}

function abrir_enlace_insumos(pagina){
	if(document.getElementById('txthasta').value<document.getElementById('txtdesde').value){
		alert("La segunda fecha debe ser posterior a la primera");
		return;
	}
	cp=document.getElementById('txtdesde').value + ";" + document.getElementById('txthasta').value + ";";
	if(document.getElementById('txtdep')){
		cp= cp + document.getElementById('txtdep').value + ";";
		cp= cp + document.getElementById('txtcar').value + ";";
		cp= cp + document.getElementById('txtart').value + ";";
		cp= cp + document.getElementById('txttip').value + ";";
	}else{
		cp= cp + ";";
		cp= cp + ";";
		cp= cp + ";";
		cp= cp + ";";
	}

	window.location.href = 'page.php?p=' + pagina + '&cp='+ cp;
}

function abrir_enlace_reservas(pagina){
	if(document.getElementById('txthasta').value<document.getElementById('txtdesde').value){
		alert("La segunda fecha debe ser posterior a la primera");
		return;
	}
	cp=document.getElementById('txtdesde').value + ";" + document.getElementById('txthasta').value + ";";
	if(document.getElementById('txtdep')){
		cp= cp + document.getElementById('txtdep').value + ";";
	}else{
		cp= cp + ";";
	}

	window.location.href = 'page.php?p=' + pagina + '&cp='+ cp;
}

function ver_calificacion_solicitante(id){
	if(document.getElementById(id).value < 3){
		document.getElementById('idcal_sol').style.display="block";
	}else{
		document.getElementById('idcal_sol').style.display="none";
	}
}

function guardar_calificacion(form,boton)
{
	if(document.getElementById('txtcal_sol').value < 3){
		if(document.getElementById('chkcre_sol').checked==true){
			if(confirm('¿Desea crear una nueva solicitud?')){
				if(document.getElementById('txtano_sol').value==""){
					alert("Debe digitar la razón por la cual su calificación no es satisfactoria");
					document.getElementById('txtano_sol').focus();
					return;
				}
			}else{
				return;
			}
		}else{
			if(document.getElementById('txtano_sol').value==""){
				alert("Debe digitar la razón por la cual su calificación no es satisfactoria");
				document.getElementById('txtano_sol').focus();
				return;
			}
		}
	}

	document.getElementById(boton).disabled=true;
	form.submit();
}

function articulo_crear(mat_uni) 
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	if(document.getElementById('txtart' + (num - 1))){
		if(document.getElementById('txtart' + (num - 1)).value==""){
			alert("Seleccione un artículo");
			document.getElementById('txtart' + (num - 1)).focus();
			return;
		}
		if(document.getElementById('txtuni' + (num - 1)).value==""){
			alert("Seleccione una unidad");
			document.getElementById('txtuni' + (num - 1)).focus();
			return;
		}
		if(document.getElementById('txtcan_sol' + (num - 1)).value==""){
			alert("Digite la cantidad");
			document.getElementById('txtcan_sol' + (num - 1)).focus();
			return;
		}
	}
	fi = document.getElementById('ul_articulos'); 

	contenedor = document.createElement('li');
	contenedor.style='display: inline-block; background: #d5cec8; width: 75%; font-size:1.3em;';
	fi.appendChild(contenedor);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.title  = 'txtart' + num; 
	ele.name  = 'txtart' + num; 
	ele.id    = 'txtart' + num;
	ele.style = 'width:100%;'; 
	ele.setAttribute("required", "");
	ele.required=true; 
	ele.addEventListener("change", function(){Agregar_opcion_select(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='';
	opt1.title='Seleccione una opción';
	opt1.text='Seleccione una opción';
	ele.appendChild(opt1);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.title='Agregar ...';
	opt1.text="Agregar ...";
	ele.appendChild(opt1);

	for (var option of document.getElementById("txtart0").options) {
	    opt1 = document.createElement('option');
		opt1.value=option.value;
		opt1.title=option.title;
		opt1.text=option.text;
		ele.appendChild(opt1);
	}

	/*var res_tip = mat_tip;
	for(i=0;i<(res_tip.length-1);i++){
		opt1 = document.createElement('option');
		opt1.value=res_tip[i];
		opt1.title=res_tip[i];
		opt1.text=res_tip[i];
		ele.appendChild(opt1);
	}*/

	contenedor = document.createElement('li');
	contenedor.style='display: inline-block; background: #d5cec8; width: 13%; font-size:1.3em;';
	fi.appendChild(contenedor);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.title  = 'txtuni' + num; 
	ele.name  = 'txtuni' + num; 
	ele.id    = 'txtuni' + num;
	ele.style = 'width:100%;'; 
	ele.setAttribute("required", "");
	ele.required=true; 
	ele.addEventListener("change", function(){Agregar_opcion_select(this.id)},false);
	contenedor.appendChild(ele);

	opt2 = document.createElement('option');
	opt2.value='';
	opt2.title='Seleccione una opción';
	opt2.text='Seleccione una opción';
	ele.appendChild(opt2);

	opt2 = document.createElement('option');
	opt2.value='-';
	opt2.title='Agregar ...';
	opt2.text="Agregar ...";
	ele.appendChild(opt2);

	/*res_uni = mat_uni.split(";");
	for(i=0;i<(res_uni.length-1);i++){
		opt2 = document.createElement('option');
		opt2.value=res_uni[i];
		opt2.title=res_uni[i];
		opt2.text=res_uni[i];
		ele.appendChild(opt2);
	}*/

	for (var option2 of document.getElementById("txtuni0").options) {
	    opt2 = document.createElement('option');
		opt2.value=option2.value;
		opt2.title=option2.title;
		opt2.text=option2.text;
		ele.appendChild(opt2);
	}

	contenedor = document.createElement('li');
	contenedor.style='display: inline-block; background: #d5cec8; width: 10%; font-size:1.3em;';
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'number'; 
	ele.name = 'txtcan_sol'+num; 
	ele.id = 'txtcan_sol'+num; 
	ele.placeholder = '0'; 
	ele.min='0';
	ele.title='Cantidad'
	ele.style ='width:100%; text-align: center;';
	ele.setAttribute("required", "");
	ele.addEventListener("keydown", function(event){
										if(!solo_numeros(event)){
											event.preventDefault();
    										keys[event.keyCode] = false;
										}
									},false); 
	ele.required=true; 	
	contenedor.appendChild(ele);

	num++;
	contador_articulos(num);
	
}

function contador_articulos(numero) {
	document.getElementById('txtcon').value=numero;
}

function guardar_insumos(form,boton)
{
	if(document.getElementById('txtdep').value==""){
		alert("Debe seleccionar una dependencia");
		document.getElementById('txtdep').focus();
		return;
	}

	if(document.getElementById('txtdes').value==""){
		alert("Debe digitar una justificación");
		document.getElementById('txtdes').focus();
		return;
	}

	var contador=document.getElementById('txtcon');
	num= contador.value;
	if(document.getElementById('txtart0').value==""){
		alert("Seleccione un artículo");
		document.getElementById('txtart0').focus();
		return;
	}
	if((document.getElementById('txtuni0').value=="")||(document.getElementById('txtuni0').value=="0")){
		alert("Seleccione una unidad");
		document.getElementById('txtuni0').focus();
		return;
	}
	
	if((document.getElementById('txtcan_sol0').value=="")||(document.getElementById('txtcan_sol0').value=="0")){
		alert("Digite la cantidad");
		document.getElementById('txtcan_sol0').focus();
		return;
	}
	for(i=1;i<num;i++){
		if(document.getElementById('txtart' + i).value==""){
			if((document.getElementById('txtcan_sol' + i).value!="")&&(document.getElementById('txtcan_sol' + i).value!="0")){
				alert("Seleccione un artículo");
				document.getElementById('txtart' + i).focus();
				return;
			}
		}else{
			if((document.getElementById('txtuni' + i).value=="")||(document.getElementById('txtuni' + i).value=="0")){
				if(!confirm("La Unidad de " + document.getElementById('txtart' + i).value + " está vacía, debe seleccionar una unidad")){
					document.getElementById('txtuni' + i).focus();
					return;
				}
			}
			if((document.getElementById('txtcan_sol' + i).value=="")||(document.getElementById('txtcan_sol' + i).value=="0")){
				if(!confirm("La cantidad de " + document.getElementById('txtart' + i).value + " está vacía, ¿desea eliminar este artículo de la solicitud?")){
					document.getElementById('txtcan_sol' + i).focus();
					return;
				}
			}
		}
	}
	document.getElementById(boton).disabled=true;
	form.submit();
}

function guardar_aprobacion_insumos(form,boton)
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	tot_apr=0;
	for(i=0;i<num;i++){
		if(document.getElementById('txtcan_apr' + i).value==""){document.getElementById('txtcan_apr' + i).value=0;}
		tot_apr += parseFloat(document.getElementById('txtcan_apr' + i).value);
	}
	if(tot_apr==0){
		if(!confirm("¿No se Aprueba esta solicitud?")){
			return;
		}
	}
	document.getElementById(boton).disabled=true;
	form.submit();
}

function guardar_modificacion_insumos(form,boton)
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	tot_apr=0;
	for(i=0;i<num;i++){
		if(document.getElementById('txtval_uni' + i).value==""){document.getElementById('txtval_uni' + i).value=0;}
		tot_apr += parseFloat(document.getElementById('txtval_uni' + i).value);
	}
	if(tot_apr==0){
		alert("No ha colocado ningún Valor Unitario!")
		return;
	}
	document.getElementById(boton).disabled=true;
	form.submit();
}

function guardar_revision_insumos(form,boton)
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	tot_apr=0;
	for(i=0;i<num;i++){
		if(document.getElementById('txtval_uni' + i).value==""){document.getElementById('txtval_uni' + i).value=0;}
		tot_apr += parseFloat(document.getElementById('txtval_uni' + i).value);
	}
	
	document.getElementById(boton).disabled=true;
	form.submit();
}

function guardar_entrega_insumos(form,boton,guardar=''){
	var contador=document.getElementById('txtcon');
	num= contador.value;
	tot_ent=0;
	for(i=0;i<num;i++){
		if(document.getElementById('txtcan_ent' + i).value==""){document.getElementById('txtcan_ent' + i).value=0;}
		if(document.getElementById('txtval_uni' + i).value==""){document.getElementById('txtval_uni' + i).value=0;}
		tot_ent += parseFloat(document.getElementById('txtcan_ent' + i).value);
	}
	if(tot_ent==0){
		if(!confirm("¿No se entregó ningún artículo?")){
			return;
		}
	}
	if(guardar==''){
		document.getElementById(boton).disabled=true;
		form.submit();
	}else{
		if(confirm("Sólo se guardarán los valores pero NO se registrará la entrega de los insumos\n\n¿Desea continuar?")){
			document.getElementById('txtenv').value = '0';
			document.getElementById(boton).disabled=true;
			form.submit();
		}
	}
}

function mostrar_horas_dia(dia){
	if(document.getElementById('lihor_' + dia).style.display=="none"){
		document.getElementById('lihor_' + dia).style.display="block";
	}else{
		document.getElementById('lihor_' + dia).style.display="none";
	}
}

function copiar_horas_dia(dia,nom_dia){
	if(confirm("¿Desea Copiar las horas del día Lunes al día " + nom_dia + "?")){
		can_hor = document.getElementById('txtnum_hor_lun').value;
		for(i=1;i<=can_hor;i++){
			document.getElementById('txthor_ini_pri_' + dia + i).value = document.getElementById('txthor_ini_pri_lun' + i).value;
			document.getElementById('txthor_fin_pri_' + dia + i).value = document.getElementById('txthor_fin_pri_lun' + i).value;
			document.getElementById('txthor_ini_bac_' + dia + i).value = document.getElementById('txthor_ini_bac_lun' + i).value;
			document.getElementById('txthor_fin_bac_' + dia + i).value = document.getElementById('txthor_fin_bac_lun' + i).value;
		}
		document.getElementById('lihor_' + dia).style.display="block";
	}
}

function cambiar_item_reservas(idSelectOrigen,mes_act,pagina,pagina2="")
{
	item=document.getElementById(idSelectOrigen).value;
	if(item=='-'){

	}else{
		cp=item + ";";
		window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
	}
}

function incluir_dia_reservas(id,dia){
	if(document.getElementById(id).checked==false){
		document.getElementById('ul_' + dia).style.visibility ="hidden";
	}else{
		document.getElementById('ul_' + dia).style.visibility ="visible";
	}
}

function hora_reserva_crear(dia) 
{
	var contador=document.getElementById('txtcon' + dia);
	num= contador.value;
	num2= contador.value;

	if(document.getElementById('txthor_ini_' + dia + '_' + (num - 1))){
		if(document.getElementById('txthor_ini_' + dia + '_' + (num - 1)).value==""){
			alert('Complete la Hora Inicial');
			document.getElementById('txthor_ini_' + dia + '_' + (num - 1)).focus();
			return;
		}
		if(document.getElementById('txthor_fin_' + dia + '_' + (num - 1)).value==""){
			alert("Complete la Hora Final");
			document.getElementById('txthor_fin_' + dia + '_' + (num - 1)).focus();
			return;
		}
	}

	fi = document.getElementById('li_' + dia); 

	contenedor_ul = document.createElement('ul');
	contenedor_ul.style='width=100%';
	contenedor_ul.id =  'li_' + dia + '_ul_' + num; 
	fi.appendChild(contenedor_ul);

	contenedor = document.createElement('li');
	contenedor.style='display: inline-block; background: #d5cec8; width: 47.5%;';
	contenedor_ul.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'time'; 
	ele.name = 'txthor_ini_' + dia + '_' + num; 
	ele.id =  'txthor_ini_' + dia + '_' + num; 
	ele.title='Hora Inicial'
	ele.style ='width: 100%; font-size: 10px;';
	ele.addEventListener("blur", function(event){
										verificar_hora_ini(dia,num2)
									},false);
	contenedor.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='display: inline-block; background: #d5cec8; width: 47.5%;';
	contenedor_ul.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'time'; 
	ele.name = 'txthor_fin_' + dia + '_' + num; 
	ele.id =  'txthor_fin_' + dia + '_' + num; 
	ele.title='Hora Final'
	ele.style ='width: 100%; font-size: 10px;';
	ele.addEventListener("blur", function(event){
										verificar_hora_fin(dia,num2)
									},false);
	contenedor.appendChild(ele);

	num++;
	contador_hora_reserva(num, dia);
	
}

function contador_hora_reserva(numero, dia) {
	document.getElementById('txtcon' + dia).value=numero;
}

function verificar_hora_ini(dia,i){
	if(document.getElementById('txthor_ini_' + dia + '_' + i).value!=""){
		if(i!=0){
			hor_ant = document.getElementById('txthor_fin_' + dia + '_' + (i-1)).value;
			if(hor_ant>document.getElementById('txthor_ini_' + dia + '_' + i).value){
				alert('La hora inicial debe ser posterior a ' + hor_ant);
				document.getElementById('txthor_ini_' + dia + '_' + i).value="";
				document.getElementById('txthor_ini_' + dia + '_' + i).focus();
				return;
			}
		}
		if(document.getElementById('txthor_fin_' + dia + '_' + i).value!=""){	
			hor_fin=document.getElementById('txthor_fin_' + dia + '_' + i).value;
			if(hor_fin<=document.getElementById('txthor_ini_' + dia + '_' + i).value){
				alert('La hora inicial debe ser anterior a ' + hor_fin);
				document.getElementById('txthor_ini_' + dia + '_' + i).value="";
				document.getElementById('txthor_ini_' + dia + '_' + i).focus();
				return;
			}
		}		
	}
}

function verificar_hora_fin(dia,i){
	if(document.getElementById('txthor_ini_' + dia + '_' + i).value==""){
		alert('Complete la hora inicial');
		document.getElementById('txthor_ini_' + dia + '_' + i).focus();
		return;
	}
	if(document.getElementById('txthor_fin_' + dia + '_' + i).value!=""){
		hor_ant = document.getElementById('txthor_ini_' + dia + '_' + i).value;
		if(hor_ant>document.getElementById('txthor_fin_' + dia + '_' + i).value){
			alert('La hora inicial debe ser posterior a ' + hor_ant);
			document.getElementById('txthor_fin_' + dia + '_' + i).value="";
			document.getElementById('txthor_fin_' + dia + '_' + i).focus();
			return;
		}
	}
}

function editar_item(pagina,mensaje="")
{
	if(mensaje!=""){
		if(!confirm(mensaje)){
			return;
		}
	}
	cp=document.getElementById('cboitem').value + ";";
	window.location.href = 'page.php?p=' + pagina + '&cp='+ cp;
}

function guardar_disponibilidad(form,boton)
{
	for(i=0;i<=6;i++){
		if(document.getElementById('chkinc_' + i).checked==true){
			var contador=document.getElementById('txtcon' + i);
			num= contador.value;
			for(j=0;j<num;j++){
				if(document.getElementById('txthor_ini_' + i + '_' + j).value!=""){
					if(document.getElementById('txthor_fin_' + i + '_' + j).value==""){
						alert("Digite la hora final");
						document.getElementById('txthor_fin_' + i + '_' + j).focus();
						return;
					}
				}else{
					if(document.getElementById('txthor_fin_' + i + '_' + j).value!=""){
						alert("Digite la hora Inicial");
						document.getElementById('txthor_ini_' + i + '_' + j).focus();
						return;						
					}
				}
			}
		}
	}

	document.getElementById(boton).disabled=true;
	form.submit();
}

function crear_reserva_calendario(id_item, des_item, min_dis, fec, fec_mos, mes_act, pagina, sol_jus){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 60%;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode('Reserva de : ' + des_item));
	contenedor.appendChild(ele1);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 35%; text-align:right;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode(fec_mos));
	contenedor.appendChild(ele1);

	contenedor = document.createElement('div');
	contenedor.id = 'img_cerrar';
	contenedor.style ='display: inline-block; width: 5%; vertical-align:middle; text-align:center';
	fi.appendChild(contenedor);

	ele = document.createElement("img");
	ele.setAttribute("src", "img/close.png");
	ele.setAttribute("height", "25");
	ele.setAttribute("width", "25");
	ele.setAttribute("alt", "Img");
	ele.addEventListener("click", function(){ocultar_actividades_calendario()},false);
	contenedor.appendChild(ele); 

	cp=id_item + ";" + fec + ";" + min_dis;
	$.ajax({
		type:"POST",
		url:"consulta_cre_res.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){
				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor2.style = "display : inline-block; width:40%;";
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtdes_res');
				ele.style = "display : inline-block; width:40%;";
				ele.innerHTML = "Desde:";
				contenedor2.appendChild(ele);

				ele = document.createElement('input'); 
				ele.type = 'time'; 
				ele.name = 'txtdes_res'; 
				ele.id = 'txtdes_res';
				ele.value = ""; 
				ele.style = "display : inline-block; width:40%;";
				ele.addEventListener("blur", function(event){
										verificar_hora_ini_res()
									},false);
				contenedor2.appendChild(ele);

				contenedor2 = document.createElement('li');
				contenedor2.style = "display : inline-block; width:40%;";
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txthas_res');
				ele.style = "display : inline-block; width:40%;";
				ele.innerHTML = "Hasta";
				contenedor2.appendChild(ele);

				ele = document.createElement('input'); 
				ele.type = 'time'; 
				ele.name = 'txthas_res'; 
				ele.id = 'txthas_res';
				ele.value = ""; 
				ele.style = "display : inline-block; width:40%;";
				contenedor2.appendChild(ele);

				contenedor2 = document.createElement('li');
				contenedor2.style = "display : inline-block; width:15%;";
				contenedor1.appendChild(contenedor2);

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btnguardar_act'; 
				ele.id = 'btnguardar_act';
				ele.value = 'Guardar';
				ele.style = "width: 100%;padding: 0px;text-align:center;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){guardar_reserva_calendario(id_item, fec, mes_act, pagina)},false); 
				contenedor2.appendChild(ele);

				if(sol_jus=="1"){
					contenedor1 = document.createElement('ul');
					contenedor1.id = 'reg_act';
					contenedor.appendChild(contenedor1);

					contenedor2 = document.createElement('li');
					contenedor2.style = "display : inline-block; width:95%;";
					contenedor1.appendChild(contenedor2);

					ele = document.createElement("Label");
					ele.setAttribute("for",'txtjus');
					ele.style = "display : inline-block; width:40%;";
					ele.innerHTML = "Justificación:";
					contenedor2.appendChild(ele);

					ele = document.createElement('textarea'); 
					ele.style.width='100%';
					ele.name = 'txtjus'; 
					ele.id = 'txtjus';
					ele.placeholder = "Digite la justiciación para la reserva"; 
					
					contenedor2.appendChild(ele); 
				}
				if(respuesta.mat_hor!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'actividades';
					contenedor.style = "visibility : visible;";
					fi.appendChild(contenedor);

					contenedor1 = document.createElement('div');
					contenedor1.id = 'encabezado';
					contenedor.appendChild(contenedor1);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block; margin:0 15px; width:95%;';
					contenedor1.appendChild(ele1);
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/copiar_reloj.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);
					ele1.appendChild(document.createTextNode(' Disponibilidad para Reservar '));

					contenedor1 = document.createElement('div');
					contenedor1.id = 'contenido_disponibilidad';
					contenedor1.style = "width: 60%;margin: auto;";
					contenedor.appendChild(contenedor1);

					ul_con = document.createElement('ul');
					ul_con.id = 'lis_dis';
					contenedor1.appendChild(ul_con);

					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:45%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode('Hora Inicial'));


					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:45%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode('Hora Final'));


					mat_hor=respuesta.mat_hor.split("~");
					for(i=0;i<(mat_hor.length-1);i++){
						reg_hor=mat_hor[i].split(";");

						ul_con = document.createElement('ul');
						ul_con.id = 'lis_dis';
						ul_con.style = "padding: 3px;";
						contenedor1.appendChild(ul_con);

						li_con = document.createElement('li');
						li_con.style = "display : inline-block; width:45%; color:#000000; text-align:center;";
						ul_con.appendChild(li_con);
						
						ele = document.createElement('input'); 
						ele.type = 'time'; 
						ele.name = 'txthor_ini' + i; 
						ele.id = 'txthor_ini' + i;
						ele.value = reg_hor[0]; 
						ele.readOnly=true;
						ele.style = "width:100%;";
						li_con.appendChild(ele);


						li_con = document.createElement('li');
						li_con.style = "display : inline-block; width:45%; color:#000000; text-align:center;";
						ul_con.appendChild(li_con);
						
						ele = document.createElement('input'); 
						ele.type = 'time'; 
						ele.name = 'txthor_fin' + i; 
						ele.id = 'txthor_fin' + i;
						ele.value = reg_hor[1]; 
						ele.readOnly=true;
						ele.style = "width:100%;";
						li_con.appendChild(ele);
					}
					ele = document.createElement('input'); 
					ele.type = 'hidden'; 
					ele.name = 'txtcan_dis'; 
					ele.id = 'txtcan_dis';
					ele.value = i; 
					li_con.appendChild(ele);
				}

				
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function guardar_reserva_calendario(id_item, fec, mes_act, pagina){
	des=document.getElementById('txtdes_res').value;
	if(des==""){
		alert("Digite la hora inicial");
		document.getElementById('txtdes_res').focus();
		return;
	}
	has=document.getElementById('txthas_res').value;
	if(has==""){
		alert("Digite la hora final");
		document.getElementById('txthas_res').focus();
		return;
	}
	if(des>=has){
		alert("La hora final debe ser posterior a " + des);
		document.getElementById('txthas_res').focus();
		return;
	}
	cp=id_item + ";" + fec + ";" + des + ";" + has + ";";
	if(document.getElementById('txtjus')){
		if(document.getElementById('txtjus').value==''){
			alert("Digite el motivo de la reserva");
			document.getElementById('txthas_res').focus();
			return;			
		}
		cp = cp + document.getElementById('txtjus').value + ";"
	}

	can_dis=document.getElementById('txtcan_dis').value;
	grabar = 0
	i=0;
	while((i<can_dis)&&(grabar==0)){	
		hor_ini=document.getElementById('txthor_ini' + i).value;
		hor_fin=document.getElementById('txthor_fin' + i).value;

		if((hor_ini<=des)&&(hor_fin>=has)){
			grabar=1;
		}
		i++;
	}
	if(grabar==0){
		alert("No hay Disponibilidad en ese horario");
		document.getElementById('txtdes_res').focus();
		return;
	}
	
	$.ajax({
		type:"POST",
		url:"consulta_cre_res_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){
				
				document.getElementById('contenedor_act_cal').style="visibility: hidden;";

				fi_contenedor = document.getElementById('contenedor_act_cal');
				fi = document.getElementById('act_cal');
			  	fi_contenedor.removeChild(fi);

				cp=id_item + ";";
				window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
			}
		}
	});			
}


function mostrar_reserva_calendario(id_item, des_item, fec, fec_mos, ced, mes_act, pagina, responsable){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 60%;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode('Reservas de : ' + des_item));
	contenedor.appendChild(ele1);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 35%; text-align:right;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode(fec_mos));
	contenedor.appendChild(ele1);

	contenedor = document.createElement('div');
	contenedor.id = 'img_cerrar';
	contenedor.style ='display: inline-block; width: 5%; vertical-align:middle; text-align:center';
	fi.appendChild(contenedor);

	ele = document.createElement("img");
	ele.setAttribute("src", "img/close.png");
	ele.setAttribute("height", "25");
	ele.setAttribute("width", "25");
	ele.setAttribute("alt", "Img");
	ele.addEventListener("click", function(){ocultar_actividades_calendario()},false);
	contenedor.appendChild(ele); 

	cp=id_item + ";" + fec;
	$.ajax({
		type:"POST",
		url:"consulta_res_item.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){
				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				if(respuesta.mat_hor!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'actividades';
					contenedor.style = "visibility : visible;";
					fi.appendChild(contenedor);

					contenedor1 = document.createElement('div');
					contenedor1.id = 'encabezado';
					contenedor.appendChild(contenedor1);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block; margin:0 15px; width:95%;';
					contenedor1.appendChild(ele1);
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/copiar_reloj.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);
					ele1.appendChild(document.createTextNode(' Reservas Registradas '));

					contenedor1 = document.createElement('div');
					contenedor1.id = 'contenido_disponibilidad';
					contenedor1.style = "width: 90%;margin: auto;";
					contenedor.appendChild(contenedor1);

					ul_con = document.createElement('ul');
					ul_con.id = 'lis_dis';
					contenedor1.appendChild(ul_con);

					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:20%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode('Hora Inicial'));


					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:20%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode('Hora Final'));

					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:50%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode('Solicitante'));

					li_con = document.createElement('li');
					li_con.style = "display : inline-block; width:5%; background:#cacfb8; text-align:center;";
					ul_con.appendChild(li_con);
					li_con.appendChild(document.createTextNode(' '));

					mat_hor=respuesta.mat_hor.split("~");
					for(i=0;i<(mat_hor.length-1);i++){
						reg_hor=mat_hor[i].split(";");
						
						ul_con = document.createElement('ul');
						ul_con.id = 'lis_dis';
						ul_con.style = "padding: 3px;";
						contenedor1.appendChild(ul_con);

						li_con = document.createElement('li');
						li_con.style = "display : inline-block; width:20%; color:#000000; text-align:center;";
						ul_con.appendChild(li_con);
						
						ele = document.createElement('input'); 
						ele.type = 'time'; 
						ele.name = 'txthor_ini' + i; 
						ele.id = 'txthor_ini' + i;
						ele.value = reg_hor[0]; 
						ele.readOnly=true;
						ele.style = "width:100%;padding: 3px;";
						li_con.appendChild(ele);


						li_con = document.createElement('li');
						li_con.style = "display : inline-block; width:20%; color:#000000; text-align:center;";
						ul_con.appendChild(li_con);
						
						ele = document.createElement('input'); 
						ele.type = 'time'; 
						ele.name = 'txthor_fin' + i; 
						ele.id = 'txthor_fin' + i;
						ele.value = reg_hor[1]; 
						ele.readOnly=true;
						ele.style = "width:100%;padding: 3px;";
						li_con.appendChild(ele);

						li_con = document.createElement('li');
						li_con.style = "display : inline-block; width:50%; color:#000000; text-align:center;";
						ul_con.appendChild(li_con);
						
						ele = document.createElement('input'); 
						ele.type = 'text'; 
						ele.name = 'txtnom_sol' + i; 
						ele.id = 'txtnom_sol' + i;
						ele.value = reg_hor[3]; 
						ele.readOnly=true;
						ele.style = "width:100%;padding: 3px;";
						li_con.appendChild(ele);

						if((reg_hor[2]==ced)||(responsable==1)){
							li_con = document.createElement('li');
							li_con.style = "display : inline-block; width:5%; color:#000000; text-align:center;";
							ul_con.appendChild(li_con);
							
							ele = document.createElement("img");
							ele.setAttribute("src", "img/mal.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.id = reg_hor[4]; 
							ele.title ='Eliminar Actividad';
							ele.style ='display: inline-block';
							ele.addEventListener("click", function(){eliminar_reserva_horario(this.id, id_item, mes_act, pagina)},false);
							li_con.appendChild(ele);
						}
					}
					ele = document.createElement('input'); 
					ele.type = 'hidden'; 
					ele.name = 'txtcan_dis'; 
					ele.id = 'txtcan_dis';
					ele.value = i; 
					li_con.appendChild(ele);
				}

				
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function eliminar_reserva_horario(id_res, id_item, mes_act, pagina){
	if(confirm("¿Desea eliminar este registro?")){
		razon = prompt("Motivo para eliminar esta reserva");
		if(razon==""){
			return;
		}
		$.ajax({
			type:"POST",
			url:"consulta_eli_res_hor.php", 
			data:"id=" + id_res + "&raz=" + razon,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.eli_act!=""){
					/*alert(respuesta.eli_act);*/
					document.getElementById('contenedor_act_cal').style="visibility: hidden;";

					fi_contenedor = document.getElementById('contenedor_act_cal');
					fi = document.getElementById('act_cal');
				  	fi_contenedor.removeChild(fi);

					cp=id_item + ";";
					window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
				}
			}
		});		
	}
}

function calcular_aprobacion_insumos(i){
	if(document.getElementById('txtcan_apr' + i)){
		can = parseInt(document.getElementById('txtcan_apr' + i).value);	
	}else{
		can = parseInt(document.getElementById('txtcan_sol' + i).value);
	}
	val_uni = parseInt(document.getElementById('txtval_uni' + i).value);
	sub = can * val_uni;
	document.getElementById('txtsub' + i).value = sub;
	can_obj = parseInt(document.getElementById('txtcon').value);
	tot = 0;
	for (j = 0; j < can_obj; j++) {
		tot += parseInt(document.getElementById('txtsub' + j).value);
	}
	document.getElementById('litot').innerHTML = tot.formatMoney(0, '.', ',');
}