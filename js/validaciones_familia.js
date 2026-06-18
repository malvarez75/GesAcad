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

 function enviar_webservice(form, boton){
	if(document.getElementById(boton)){
		document.getElementById(boton).disabled=true;
		form.submit();
	}
}

function verificar_cuentas_familia(id, pen){
	res_tip = id.split("_");
	i=res_tip[3];
	j=res_tip[4];
	can=document.getElementById("txt" + pen + "can_" + i).value;
	if(document.getElementById("chk" + pen + "pag_" + i + "_" + j).checked==true){
		for(j1=0;j1<=j;j1++){
			if(document.getElementById("chk" + pen + "pag_" + i + "_" + j1).checked==false){
				document.getElementById("chk" + pen + "pag_" + i + "_" + j1).checked=true;
			}
		}
	}else{
		for(j1=j;j1<can;j1++){
			if(document.getElementById("chk" + pen + "pag_" + i + "_" + j1).checked==true){
				document.getElementById("chk" + pen + "pag_" + i + "_" + j1).checked=false;
			}
		}		
	}
	tot_pag=0;
	can_hij=document.getElementById("txtcan_hij").value;
	for(i1=0;i1<can_hij;i1++){
		if(document.getElementById("txt_pen_can_" + i1)){
			can=document.getElementById("txt_pen_can_" + i1).value;
			for(j1=0;j1<can;j1++){
				if(document.getElementById("chk_pen_pag_" + i1 + "_" + j1).checked==true){
					tot_pag += parseFloat(document.getElementById("txt_pen_val_" + i1 + "_" + j1).value);
				}
			}
		}
		if(document.getElementById("txt_otros_can_" + i1)){
			can=document.getElementById("txt_otros_can_" + i1).value;
			for(j1=0;j1<can;j1++){
				if(document.getElementById("chk_otros_pag_" + i1 + "_" + j1).checked==true){
					tot_pag += parseFloat(document.getElementById("txt_otros_val_" + i1 + "_" + j1).value);
					
				}
			}
		}
	}
	document.getElementById('txttot_pag').value = tot_pag;
	document.getElementById('txttot_pag2').value=tot_pag.formatMoney(0, '.', ',');
}

function pago_pse(form,boton){
	if(document.getElementById('txttot_pag').value==0){
		alert("Debe seleccionar algún pago!");
		return;
	}else{
		for(var i=0;i<$('#txtcan_hij').val();i++){
			if($('#txt_otros_can_' + i).val()>0){
				can_otr = 0;
				for (var j = 0; j < $('#txt_otros_can_' + i).val(); j++) {
					if ($('#chk_otros_pag_' + i + '_' + j).is(':checked')) {
						can_otr++;
					}		
				}
				if(can_otr==0){
              		if(confirm('En Cartera usted tiene Otros Conceptos pendientes por Pagar\n\n¿Desea adicionarlos?\n\n(Para AGREGARLOS pulse ACEPTAR)\n\n(Si CANCELA continuará a la pasarela de pagos)')){
              			$("#otros_val_asignatura_" + (i+1)).css('background-color','#FFA6A6');
              			var windowsize = $(window).width();
        				if (windowsize <= 600) {
	              			$('html, body').animate({
					            scrollTop: $("#otros_pendientes_" + i).offset().top
					        }, 2000);
	              		}
              			return;
              		}                
				}
			}
		}
		document.getElementById(boton).disabled=true;
		form.submit();
	}
}

function anticipo_crear(boton, i, gru, cod_est, nom_est, pag3, cod_enc, est_nue, pen) 
{
	if(confirm("¿Desea agregar un mes a la lista para realizar un pago por anticipado?")){
		document.getElementById(boton).disabled=true;
		var ajax=nuevoAjax();
		ult_mes_pen = document.getElementById("txt" + pen + "ult_mes_" + i).value;
		ajax.open("GET", "../consulta_ano_mat.php?cod_est="+cod_est+"&um="+ult_mes_pen+"&tip="+pen, true);
		ajax.onreadystatechange=function(){
			if (ajax.readyState==4){
				console.log("Texto : " + ajax.responseText);
				if(ajax.responseText!=""){
					datos=ajax.responseText.split(";");
					ano_mat=datos[0];
					val_pen=datos[1];
					mes_ant=parseInt(datos[2]);
					dia_lim=datos[3];
					cre_cue=datos[4];
					cue_cob=datos[5];
					val_otr=datos[6];
					mat_otr=datos[7];
					mensaje=datos[8];
					mat_det=datos[9];
					cod_otr=datos[10];

					if(ano_mat!=""){
						if((mes_ant>=2)&&(mes_ant<=11)){
							if(datos[2]==""){
								alert("Debe solicitar en el departamento de Cartera que le hagan la creación del mes a anticipar");
							}else{
								console.log('datos[2] : ' + datos[2]);
								var contador=document.getElementById('txt' + pen + 'can_' + i);
								num= contador.value;
								num2=document.getElementById('txt' + pen + 'can_' + i).value;
												
								fi = document.getElementById('dat' + pen + 'val_asignatura_' + i); 

								contenedor = document.createElement('li');
								fi.appendChild(contenedor);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'id_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'id_' + i + '_' + num2; 
								ele.value=cue_cob; 	
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'tip_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'tip_' + i + '_' + num2;
								if(pen=="_pen_"){ 
									ele.value='P';
								}else{
									ele.value='O';									
								} 	
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'ano_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'ano_' + i + '_' + num2;
								ele.value=ano_mat;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'mes_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'mes_' + i + '_' + num2; 
								ele.value=mes_ant;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'val_' + i + '_' + num2;
								ele.title = 'txt' + pen + 'val_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'val_' + i + '_' + num2; 
								ele.value=val_pen;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'val_pen_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'val_pen_' + i + '_' + num2; 
								ele.value=val_pen-val_otr;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'val_otr_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'val_otr_' + i + '_' + num2; 
								ele.value=val_otr;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'cod_otr_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'cod_otr_' + i + '_' + num2;
								if(pen=="_pen_"){  
									ele.value="";
								}else{
									ele.value=cod_otr;
								}
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'ant_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'ant_' + i + '_' + num2; 
								ele.value="1";
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'cre_cue_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'cre_cue_' + i + '_' + num2; 
								ele.value=cre_cue;
								contenedor.appendChild(ele);

								ele = document.createElement('input'); 
								ele.type = 'hidden'; 
								ele.name = 'txt' + pen + 'des_' + i + '_' + num2; 
								ele.id = 'txt' + pen + 'des_' + i + '_' + num2;
								if(pen == '_pen_'){ 
									ele.value = "Pension mes de " + mes_texto(mes_ant) + " de " + ano_mat.trim();
								}else{
									ele.value = mat_det + " mes de " + mes_texto(mes_ant) + " de " + ano_mat.trim();
								}
								contenedor.appendChild(ele);

								if(pen == '_pen_'){ 
									iotr=0;
									/*alert(datos[7]);
									  debe ir los otros conceptos   */
									reg_mat_otr=mat_otr.split("~");

									for(iotr=0;iotr<(reg_mat_otr.length-1);iotr++){
										cam_mat_otr=reg_mat_otr[iotr].split("-");
										
										ele = document.createElement('input'); 
										ele.type = 'hidden'; 
										ele.name = 'txtcod_otr_det_' + i + '_' + num2 + '_' + iotr;
										ele.id = 'txtcod_otr_det_' + i + '_' + num2 + '_' + iotr;
										ele.title = 'txtcod_otr_det_' + i + '_' + num2 + '_' + iotr;; 
										ele.value=cam_mat_otr[0];
										contenedor.appendChild(ele);
											

										ele = document.createElement('input'); 
										ele.type = 'hidden'; 
										ele.name = 'txtdes_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.id = 'txtdes_otr_det_' + i + '_' + num2 + '_' + iotr;
										ele.title = 'txtdes_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.value=cam_mat_otr[1];
										contenedor.appendChild(ele);

										ele = document.createElement('input'); 
										ele.type = 'hidden'; 
										ele.name = 'txtsal_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.id = 'txtsal_otr_det_' + i + '_' + num2 + '_' + iotr;
										ele.title = 'txtsal_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.value=cam_mat_otr[2];
										contenedor.appendChild(ele);

										ele = document.createElement('input'); 
										ele.type = 'hidden'; 
										ele.name = 'txtval_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.id = 'txtval_otr_det_' + i + '_' + num2 + '_' + iotr;
										ele.title = 'txtval_otr_det_' + i + '_' + num2 + '_' + iotr; 
										ele.value=cam_mat_otr[3];
										contenedor.appendChild(ele);
									}
									ele = document.createElement('input'); 
									ele.type = 'hidden'; 
									ele.name = 'txtcan_det_' + i + '_' + num2; 
									ele.id = 'txtcan_det_' + i + '_' + num2; 
									ele.value=iotr;
									contenedor.appendChild(ele);
								}
								ele = document.createElement('div');
								ele.className = 'col_val_asignatura';
								ele.style='width: 15%;';
								ele.innerHTML = ano_mat + "-" + mes_ant + "-" + dia_lim;
								contenedor.appendChild(ele);

								ele = document.createElement('div');
								ele.className = 'col_val_asignatura';
								ele.style='width: 50%;';
								if(pen == '_pen_'){ 
									ele.innerHTML = "Pensión mes de " + mes_texto(mes_ant) + " de " + ano_mat;
								}else{
									ele.innerHTML = mat_det + " mes de " + mes_texto(mes_ant) + " de " + ano_mat;
								}
								contenedor.appendChild(ele);

								ele = document.createElement('div');
								ele.className = 'col_val_asignatura';
								ele.style='width: 15%; text-align: right;';
								ele.id = 'div' + pen + 'val_' + i + '_' + num2;
								ele.innerHTML = val_pen;
								contenedor.appendChild(ele);

								ele1 = document.createElement('div');
								ele1.className = 'col_val_asignatura';
								ele1.style='width: 10%; text-align: center;';
								contenedor.appendChild(ele1);

								ele = document.createElement('input'); 
								ele.type = 'checkbox'; 
								ele.name = 'chk' + pen + 'pag_' + i + '_' + num2;
								ele.id = 'chk' + pen + 'pag_' + i + '_' + num2; 
								ele.value = '1'; 
								ele.checked=false;
								ele.addEventListener("change", function(){verificar_cuentas_familia(this.id, pen)},false);
								ele1.appendChild(ele);

								lbl = document.createElement('Label'); 
								lbl.setAttribute('for','chk' + pen + 'pag_' + i + '_' + num2);
								lbl.id='lblchk' + pen + 'pag_' + i + '_' + num2; 
								ele1.appendChild(lbl);

								ele = document.createElement('span'); 
								lbl.appendChild(ele);

								ele1 = document.createElement('div');
								ele1.className = 'col_val_asignatura';
								ele1.style='width: 10%; text-align: center;';
								contenedor.appendChild(ele1); 

								if(datos[4]!='1'){
									ele = document.createElement('button'); 
									ele.type = 'button';
									ele.className = 'bot_for';
									ele.name = pen + 'imprimir_' + i + '_' + num2;
									ele.title='Imprimir Cupón de Pago';
									ele.id = pen + 'imprimir_' + i + '_' + num2;
									ele.style = "font-size: 0.9em; width: 100%; ";
									ele.innerHTML="<i class='fas fa-print'></i>";
									cp = ano_mat + ";" + cod_enc + ";" + mes_ant + ";" + cue_cob;
									console.log("cp : " + cp);
									ele.addEventListener("click", (function(cp_capturado) {
									    return function() {
									        abrir_ventana(pag3, cp_capturado);
									    };
									})(cp), false);
									ele1.appendChild(ele);
								}

								num++;
								contador_cuentas(num,i,mes_ant,pen);
								document.getElementById("chk" + pen + "pag_" + i + "_" + num2).checked=true;
								verificar_cuentas_familia("chk" + pen + "pag_" + i + "_" + num2,pen);
								/*alert(mes);*/
							}
						}else{
							alert("Debe solicitar en el departamento de Cartera que le hagan la creación del mes a anticipar");
						}
					}
					document.getElementById(boton).disabled=false;
				}		
			}
		}
		ajax.send(null);
	}
}

function contador_cuentas(numero,i,um,pen) {
	document.getElementById('txt' + pen + 'can_' + i).value=numero;
	document.getElementById('txt' + pen + 'ult_mes_' + i).value=um;
	subtotal=0;
	for(j=0;j<numero;j++){
		pago = parseInt(document.getElementById('txt' + pen + 'val_' + i + '_' + j).value);
		subtotal =subtotal + pago;
		document.getElementById('div' + pen + 'val_' + i + '_' + j).innerHTML=pago.formatMoney(0, '.', ',');
	}

	document.getElementById('div' + pen + 'sub_' + i).innerHTML=subtotal.formatMoney(0, '.', ',');
}

function mes_texto(mes){
	switch(mes){
		case 1:
			m_tex="enero";
			break;
		case 2:
			m_tex="febrero";
			break;
		case 3:
			m_tex="marzo";
			break;
		case 4:
			m_tex="abril";
			break;
		case 5:
			m_tex="mayo";
			break;
		case 6:
			m_tex="junio";
			break;
		case 7:
			m_tex="julio";
			break;
		case 8:
			m_tex="agosto";
			break;
		case 9:
			m_tex="septiembre";
			break;
		case 10:
			m_tex="octubre";
			break;
		case 11:
			m_tex="noviembre";
			break;
		case 12:
			m_tex="diciembre";
			break;
	}
	return m_tex;	
}

function ver_pagos_familia(pagina, c="", n="", g=""){
	window.location.href = 'page.php?p=' + pagina + '&c='+ c + '&n='+ n + '&g='+ g;
}

function enviar_correo_acudientes_admision(pagina, cod_est){
	asunto=prompt('Asunto del Correo')
	if((asunto===null)||(asunto==="")){
		return;
	}else{
		fec_cit=prompt('Fecha de la Cita');
		if((fec_cit===null)||(fec_cit==="")){
			return;
		}else{
			hor_cit=prompt('Hora de la Cita');
			if((hor_cit===null)||(hor_cit==="")){
				return;
			}else{
				tex_adi_cit=prompt('Texto Adicional (Opcional)');
				mensaje="Asunto: " +asunto + "\n\n Fecha de la cita: " + fec_cit + "\n Hora de la cita: " + hor_cit + "\n Texto Adicional: " + tex_adi_cit;
				if(confirm('¿Enviar el siguiente correo? \n\n' + mensaje))
				{
					window.location.href = 'page.php?p=' + pagina + '&c=' + cod_est + '&a=' + asunto + '&f=' + fec_cit + '&h=' + hor_cit + '&t=' + tex_adi_cit;
				}
			}
		}
	}
}

function validar_saldo_menor(id,pen){
	var objeto = document.getElementById('div' + pen + 'val_' + id);
	var saldo = parseInt(objeto.dataset.saldo);
	var valor = parseInt($('#div' + pen + 'val_' + id).val());
	res_tip = id.split("_");
	i=res_tip[0];
	j=parseInt(res_tip[1]) + 1;
	if(valor!=saldo){
		if(valor>0){
			if(valor>saldo){
				alert('El abono no puede superar el saldo');
				$('#div' + pen + 'val_' + id).val(saldo);
				$('#txt' + pen + 'val_' + id).val(saldo);
				$('#txt' + pen + 'val_pen_' + id).val(saldo);
				document.getElementById('div' + pen + 'val_' + id).focus();
				can=document.getElementById("txt" + pen + "can_" + i).value;
				for(j1=j;j1<can;j1++){
					if(document.getElementById("txt" + pen + "tip_" + i + "_" + j1).value=='P'){
						document.getElementById("chk" + pen + "pag_" + i + "_" + j1).disabled=false;
					}
				}
				document.getElementById("btnant" + pen + i).style="display: inline-block;";
			}else{
				$('#txt' + pen + 'val_' + id).val(valor);
				$('#txt' + pen + 'val_pen_' + id).val(valor);
				alert("Si va a realizar abonos, no puede pagar pensiones del año actual");
				can=document.getElementById("txt" + pen + "can_" + i).value;
				for(j1=j;j1<can;j1++){
					if(document.getElementById("txt" + pen + "tip_" + i + "_" + j1).value=='P'){
						document.getElementById("chk" + pen + "pag_" + i + "_" + j1).checked=false;
						document.getElementById("chk" + pen + "pag_" + i + "_" + j1).disabled=true;
					}
				}
				document.getElementById("btnant" + pen + i).style="display: none;";
			}
		}else{
			alert('El abono debe ser mayor que cero');
			$('#div' + pen + 'val_' + id).val(saldo);
			$('#txt' + pen + 'val_' + id).val(saldo);
			$('#txt' + pen + 'val_pen_' + id).val(saldo);
			document.getElementById('div' + pen + 'val_' + id).focus();
			can=document.getElementById("txt" + pen + "can_" + i).value;
			for(j1=j;j1<can;j1++){
				if(document.getElementById("txt" + pen + "tip_" + i + "_" + j1).value=='P'){
					document.getElementById("chk" + pen + "pag_" + i + "_" + j1).disabled=false;
				}
			}
			document.getElementById("btnant" + pen + i).style="display: inline-block;";
		}
		sub_tot=0;
		can=document.getElementById("txt" + pen + "can_" + i).value;
		for(j=0;j<can;j++){
			sub_tot += parseFloat(document.getElementById("txt" + pen + "val_" + i + "_" + j).value);
		}
		document.getElementById("div" + pen + "sub_" + i).innerHTML=sub_tot.formatMoney(0, '.', ',');
		verificar_cuentas_familia('chk' + pen + 'pag_' + id,pen);
	}
}