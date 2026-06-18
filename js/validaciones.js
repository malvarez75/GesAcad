// JavaScript Document
var idleTime = 0;
$(document).ready(function () {
    //Increment the idle time counter every minute.
    var idleInterval = setInterval(timerIncrement, 60000); // 1 minute

    //Zero the idle timer on mouse movement.
    $(this).mousemove(function (e) {
    	if(document.getElementById('contenedor_inactividad').style.visibility=="visible"){
    		document.getElementById('contenedor_inactividad').style.visibility='hidden';
	    	$.ajax({
				url: "../consulta_inactividad.php",
				type: "POST",
				data:'data=0',
				success: function(respuesta){
					
				}        
		  	});
		}
    	document.getElementById('contenedor_cierre_sesion').style='visibility: hidden;';
        idleTime = 0;
    });
    $(this).keypress(function (e) {
    	if(document.getElementById('contenedor_inactividad').style.visibility=="visible"){
    		document.getElementById('contenedor_inactividad').style.visibility='hidden';
	    	$.ajax({
				url: "../consulta_inactividad.php",
				type: "POST",
				data:'data=0',
				success: function(respuesta){
					
				}        
		  	});
		}
    	document.getElementById('contenedor_cierre_sesion').style.visibility='hidden';
    	idleTime = 0;
    });
})

function timerIncrement(){
	if($("#reproductor_video").length) {
		idleTime = 0;
    }else{
	    idleTime = idleTime + 1;
	    if (idleTime == 10) {
	    	if(document.getElementById('contenedor_inactividad').style.visibility=="hidden"){
		   		document.getElementById('contenedor_cierre_sesion').style.visibility='visible';
		   	}
	   	}
	    if (idleTime > 14) {
	    	if(document.getElementById('contenedor_inactividad').style.visibility=="hidden"){
		    	$.ajax({
					url: "../consulta_inactividad.php",
					type: "POST",
					data:'data=1',
					success: function(respuesta){
						window.location.reload();
					}        
			  	});
			}	    	
	    }
	}
}

//permite hacer que la tecla tab se comporte como un enter
$('body').on('keydown', 'input, select', function(e) {
	var self = $(this)
	  , form = self.parents('form:eq(0)')
	  , focusable
	  , next
	  , prev
	  ;

	if (e.shiftKey) {
	 if (e.keyCode == 13) {
	     focusable =   form.find('input,a,select,button,textarea').filter(':visible');
	     prev = focusable.eq(focusable.index(this)-1); 

	     if (prev.length) {
	        prev.focus();
	     } else {
	        form.submit();
	    }
	  }
	}
	  else
	if (e.keyCode == 13) {
	    focusable = form.find('input,a,select,button,textarea').filter(':visible');
	    next = focusable.eq(focusable.index(this)+1);
	    if (next.length) {
	        next.focus();
	    } else {
	        form.submit();
	    }
	    return false;
	}
});

function roundNumber(number, decimal_digit, tru_not) {
	//alert('tru_not : ' + tru_not);
	let powerOften = Math.pow( 10, decimal_digit );
	let result;
	if(tru_not=="1"){
		result = Math.floor( number * powerOften ) / powerOften;
	}else{
		result = Math.round( number * powerOften ) / powerOften;
	}
	return result;
}

function validar_usuario(usuario)
{
	var estructura=/^[a-zA-Z0-9._-]$/;
	return estructura.test(usuario);
}

function parpadeo() {
var imagen = document.images["parpadeante"];
imagen.style.visibility = (imagen.style.visibility == "visible") ? "hidden" : "visible";
}

//setInterval("parpadeo()", 500);

function showEdit(editableObj) {
	$(editableObj).css("background","#FFF");
} 
		
function saveToDatabase(pagina,objeto,tabla,campo,id,encriptar) {
	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'tabla='+tabla+'&campo='+campo+'&valor='+objeto.innerHTML+'&id='+id+'&encriptar='+encriptar,
		success: function(data){
			/*$(objeto).css("background","#FDFDFD");*/
		}        
   });
}

function buscar(pagina,oc,signo)
{
	txtano = document.getElementById("txtano").value;
	txtbus = document.getElementById("txtbus").value;
	cam_bus= document.getElementById("cbobus").value;
	window.location.href = 'page.php?p=' + pagina + '&b=' + txtbus + '&cb=' + cam_bus + '&co=' + oc + '&s=' + signo + '&cp=' + txtano;
}

function ejecutar(pagina)
{
	window.location.href = pagina;	
}

function openPDF(pagina){
    window.open(pagina,"_blank");
}

function accion_registro(pagina,id,mensaje,cp)
{
	if(confirm("¿Desea " + mensaje + "?"))
	{
		window.location.href = 'page.php?p=' + pagina + '&id=' + id + '&cp=' + cp;
	}
}

function accion_enlace(pagina,variables)
{
	window.location.href = 'page.php?p=' + pagina + '&' + variables;
}

function validar_fecha(fecha){
	fecha=fecha.replace("/","-")
	mat_fec=fecha.split("-");
	valido=true;
	if(mat_fec[1]>12){
		valido= false;
	}else{
		switch(mat_fec[1]){
			case 1,3,5,7,8,10,12:
				if(mat_fec[2]>31){
					valido= false;
				}
				break;
			case 4,6,9,11:
				if(mat_fec[2]>30){
					valido= false;
				}
				break;
			case 2:
				if(mat_fec[2]>29){
					valido= false;
				}
				break;
		}
	}
	return valido;
}

function validar_numero(num)
{
	var estructura = /^[\d\,\.]$/;
	return estructura.test(num);
}

function solo_numeros(e) {
	tecla = (document.all) ? e.keyCode : e.which;
	if (tecla==8) return true; //Tecla de retroceso (para poder borrar)
	if (tecla==9) return true; //Tecla tab
	if (tecla==37) return true; //Flecha izquierda
	if (tecla==39) return true; //Flecha derecha
	if (tecla==46) return true; // Suprimir
	if (tecla==48) return true; //teclado normal
	if (tecla==49) return true;
	if (tecla==50) return true;
	if (tecla==51) return true;
	if (tecla==52) return true;
	if (tecla==53) return true;
	if (tecla==54) return true;
	if (tecla==55) return true;
	if (tecla==56) return true;
	if (tecla==57) return true;
	if (tecla==96) return true; //teclado numerico
	if (tecla==97) return true;
	if (tecla==98) return true;
	if (tecla==99) return true;
	if (tecla==100) return true;
	if (tecla==101) return true;
	if (tecla==102) return true;
	if (tecla==103) return true;
	if (tecla==104) return true;
	if (tecla==105) return true;
	if (tecla==110) return true;//punto teclado numerico
	if (tecla==116) return true;//F5
	if (tecla==188) return true;//Coma ( En este caso para diferenciar los decimales )
	if (tecla==190) return true;//Punto ( En este caso para diferenciar los decimales )
	if (e.ctrlKey){
		return true;	
	}
	patron = /1/; //ver nota
	te = String.fromCharCode(tecla);
	return patron.test(te); 
}

function solo_digitos(e) {
	tecla = (document.all) ? e.keyCode : e.which;
	if (tecla==8) return true; //Tecla de retroceso (para poder borrar)
	if (tecla==9) return true; //Tecla tab
	if (tecla==37) return true; //Flecha izquierda
	if (tecla==39) return true; //Flecha derecha
	if (tecla==46) return true; // Suprimir
	if (tecla==48) return true; //teclado normal
	if (tecla==49) return true;
	if (tecla==50) return true;
	if (tecla==51) return true;
	if (tecla==52) return true;
	if (tecla==53) return true;
	if (tecla==54) return true;
	if (tecla==55) return true;
	if (tecla==56) return true;
	if (tecla==57) return true;
	if (tecla==96) return true; //teclado numerico
	if (tecla==97) return true;
	if (tecla==98) return true;
	if (tecla==99) return true;
	if (tecla==100) return true;
	if (tecla==101) return true;
	if (tecla==102) return true;
	if (tecla==103) return true;
	if (tecla==104) return true;
	if (tecla==105) return true;
	if (tecla==116) return true;//F5
	if (e.ctrlKey){
		return true;	
	}
	patron = /1/; //ver nota
	te = String.fromCharCode(tecla);
	return patron.test(te); 
}

function validar_email(email)
{
	var estructura=/^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z]{2,4}$/;
	return estructura.test(email);
}

function validar_email_ppff(email_id, requerido)
{
	email= document.getElementById(email_id).value;
	if((requerido!="")&&(email=="")){
		return;
	}else{
		if(!validar_email(email)){
			alert("Verifique el email");
			document.getElementById(email_id).focus();
		}
	}
}

function cerrar_sesion()
{
	pagina='cerrar_sesion';
	window.location.href = 'page.php?p=' + pagina;
}
function validar_recordar_contra()
{
	nom_usu	= document.getElementById("txtnom_usu").value;	
	ema = document.getElementById("txtema").value;
	if (nom_usu=='')
	{
		if (ema=='')
		{
			alert ('Por favor ingrese al menos un dato');
			document.getElementById("txtnom_usu").focus();
			return;
		}
		else
		{
			if(!validar_email(ema))
			{
				alert("Ingrese un Email válido");
				document.getElementById("txtema").focus();
				return;
			}
			document.frmrecordar.submit();
		}	
	}
	else
	{
		document.frmrecordar.submit();
	}
}
function cambiar_contra()
{
	con			= document.frmcambiar.txtcon.value;
	nue_con		= document.frmcambiar.txtnue_con.value;
	rep_con		= document.frmcambiar.txtcon_con.value;
						
	if (con=='')
	{
		alert ('Por favor ingrese la contraseña actual');
		document.frmcambiar.txtcon.focus();
	}
	else
	{
		if ((nue_con=='')&&(rep_con!=''))
		{
			alert ('Por favor ingrese la nueva contraseña');
			document.frmcambiar.txtnue_con.focus();
		}
		else
		{
			if ((nue_con!='')&&(rep_con==''))
			{
				alert ('Por favor confirme la contraseña');
				document.frmcambiar.txtcon_con.focus();
			}
			else
			{
				if (nue_con!=rep_con)
				{
					alert ('Las contraseñas no coinciden');
					document.frmcambiar.txtnue_con.focus();
				}
				else
				{
					document.frmcambiar.submit();
				}
			}
		}
	}
}

function abrir_pagina(pagina, mensaje="", boton="", variable=""){
	if(mensaje!=""){
		if(confirm(mensaje))
		{
			if(variable!=""){
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = pagina + '?cp='+ variable;
			}else{
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = pagina;
			}
		}
	}else{
		if(variable!=""){
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = pagina + '?cp='+ variable;
		}else{
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = pagina;
		}
	}
}

function abrir_enlace(pagina, mensaje="", boton="", variable=""){
	if(mensaje!=""){
		if(confirm(mensaje))
		{
			if(variable!=""){
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
			}else{
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = 'page.php?p=' + pagina;
			}
		}
	}else{
		if(variable!=""){
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
		}else{
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = 'page.php?p=' + pagina;
		}
	}
}

function abrir_enlace2(pagina, mensaje="", boton="", variable="", agregar_objeto=""){
	if(mensaje!=""){
		if(confirm(mensaje))
		{
			if(variable!=""){
				if($agregar_objeto!=""){
					var objeto = document.getElementById(agregar_objeto);
					variable = variable + ";" + objeto.value;
				}
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
			}else{
				if(boton!=""){
					document.getElementById(boton).disabled=true;
				}
				window.location.href = 'page.php?p=' + pagina;
			}
		}
	}else{
		if(variable!=""){
			if(agregar_objeto!=""){
				var objeto = document.getElementById(agregar_objeto);
				variable = variable + ";" + objeto.value;
			}
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
		}else{
			if(boton!=""){
				document.getElementById(boton).disabled=true;
			}
			window.location.href = 'page.php?p=' + pagina;
		}
	}
}

function abrir_ventana(pagina, variable){
	if(navigator.appName.indexOf('Microsoft Internet Explorer') !=-1)
	{
		window.location=pagina + '?cp=' + variable;
	}
	else
	{
		if(!window.open(pagina + '?cp=' + variable,'','width='+screen.width+', height='+screen.width+',toolbar=no'))
		{
			alert('Las ventanas emergentes o POPUPS en este navegador están bloqueadas, por favor active las ventanas emergentes y reintente de nuevo.')
		};
	}

}

function confirmar_accion(mensaje, pagina, cedula)
{
	if(mensaje!=""){
		if(confirm('¿Desea ' + mensaje + ' este Registro?'))
		{
			window.location.href = 'page.php?p=' + pagina + '&c=' + cedula;
		}
	}else{
		window.location.href = 'page.php?p=' + pagina + '&c=' + cedula;
	}
}

function submit_boton(form,boton){
	if(document.getElementById(boton)){
		document.getElementById(boton).disabled=true;
		form.submit();
	}
}

function registrar_maestro(id)
{

	nom_usu		= document.getElementById('txtnom_usu').value; 
	nue_con		= document.getElementById('txtpas').value; 
	rep_con		= document.getElementById('txtcon_pas').value; 
						
	if (nom_usu=='')
	{
		alert ('Por favor ingrese un nombre de usuario');
		document.getElementById('txtnom_usu').focus();
		return;
	}
	if (nue_con=='')
	{
		alert ('Por favor ingrese la contraseña');
		document.getElementById('txtpas').focus();
		return;
	}
	if (rep_con=='')
	{
		alert ('Por favor confirme la contraseña');
		document.getElementById('txtcon_pas').focus();
		return;
	}
	if (nue_con!=rep_con)
	{
		alert ('Las contraseñas no coinciden');
		document.getElementById('txtcon_pas').focus();
		return;
	}
	document.getElementById(id).disabled=true;
	document.frmregistro_maestro.submit();
}

function validar_archivo(form){
	extensiones_permitidas = new Array(".xlsx", ".xls");
	archivo=document.getElementById('txtarc').value;
	if(archivo==""){
		alert("Seleccione un archivo");
		return;
	}
	extension = (archivo.substring(archivo.lastIndexOf("."))).toLowerCase();
	permitida = false;
	for(i=0;i<=1;i++){
		if(extensiones_permitidas[i] == extension) { 
			permitida = true;
		} 
	}
	if(!permitida){
		alert("Compruebe la extensión del archivo a subir. \n\nDebe ser un archivo de Excel : " + extensiones_permitidas);
		return;
	}
	if(confirm("Desea importar este archivo?")){
		document.getElementById("txtper").value=document.getElementById("cboperiodo").value;
		//setInterval('cargar_barra()',250)
		form.submit();
	}
}

function cargar_barra()
{
	var barra = document.getElementById('barra')
	if(document.getElementById('contenedor_barra').style.visibility=='hidden')
	{
		document.getElementById('contenedor_barra').style.visibility='visible'
	}	
	barra.value +=5
	if(barra.value==100)
	{
		barra.value =0
		/*document.getElementById('contenedor_barra').style.visibility='hidden'	*/
	}
}

function ocultar_barra()
{
	var barra = document.getElementById('barra')
	if(document.getElementById('contenedor_barra').style.visibility=='visible')
	{
		document.getElementById('contenedor_barra').style.visibility='hidden'
	}	
	barra.value =0
}

function Agregar_opcion_select(idSelectOrigen, permite_vacios=true){
	var selectOrigen=document.getElementById(idSelectOrigen);
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	if(opcionSeleccionada=="-"){
		var nueva_opcion = prompt("Digite la Nueva Opción", "")
		if (nueva_opcion == null || nueva_opcion == ""){
			document.getElementById(idSelectOrigen).value="";
			document.getElementById(idSelectOrigen).focus();
		}else{
			if(nueva_opcion.trim() != ""){
				opt1 = document.createElement('option');
				opt1.value=nueva_opcion;
				opt1.text=nueva_opcion;
				selectOrigen.appendChild(opt1);
				document.getElementById(idSelectOrigen).value=nueva_opcion;
			}else{
				if(permite_vacios==true){
					opt1 = document.createElement('option');
					opt1.value=nueva_opcion;
					opt1.text=nueva_opcion;
					selectOrigen.appendChild(opt1);
					document.getElementById(idSelectOrigen).value=nueva_opcion;
				}else{
					alert("Debe digitar una opción válida");
					document.getElementById(idSelectOrigen).value="";
					document.getElementById(idSelectOrigen).focus();
				}
			}
		}
	}
}

function mostrar_menu(){
	/*var objeto = document.getElementById('aside_menu');
	if(objeto.style.display=='inline-block'){
		document.getElementById('aside_menu').style="display: none; height: auto;";
	}else{
		document.getElementById('aside_menu').style="display: inline-block; height: auto;";
	}*/
	const menu = document.getElementById('aside_menu');
    menu.classList.add('menu-visible');
    
    // Añadir botón de cerrar
    const closeBtn = document.createElement('button');
    closeBtn.className = 'menu-close-btn';
    closeBtn.innerHTML = '<i class="fas fa-times"></i>';
    closeBtn.onclick = ocultar_menu;
    
    // Verificar si ya existe el botón para no duplicarlo
    if (!document.querySelector('.menu-close-btn')) {
        menu.insertBefore(closeBtn, menu.firstChild);
    }
}

function ocultar_menu() {
    document.getElementById('aside_menu').classList.remove('menu-visible');
}

// Cerrar menú al hacer clic fuera de él
document.addEventListener('click', function(e) {
    const menu = document.getElementById('aside_menu');
    const menuBtn = document.getElementById('img_menu');
    
    if (!menu.contains(e.target) && e.target !== menuBtn && !menuBtn.contains(e.target)) {
        ocultar_menu();
    }
});

function validar_fechas(pagina, directo=''){
	fec_des=document.getElementById("txtdes").value;	
	fec_has=document.getElementById("txthas").value;
	if(fec_has<fec_des){
		alert("La fecha Hasta debe ser POSTERIOR a la fecha Desde");
		document.getElementById("txthas").focus();
		return;
	}
	cp="";		
	cp+=document.getElementById("txtdes").value +';';
	cp+=document.getElementById("txthas").value +';';
	if(document.getElementById("txtsec")){
		cp+=document.getElementById("txtsec").value +';';
	}
	if(directo==''){
		window.location.href = 'page.php?p=' + pagina +"&cp=" + cp;
	}else{
		window.location.href = pagina +"?cp=" + cp;
	}
}

function mostrar_imagenes_listado(fila,tot){
	//alert('enfocado');
	for(j=0;j<tot;j++){
		if(document.getElementById('icono_listado' + fila + '_' + j)){
			document.getElementById('icono_listado' + fila + '_' + j).style='visibility:visible';
		}
	}
}

function ocultar_imagenes_listado(fila,tot){
	//alert('desenfocado');
	for(j=0;j<tot;j++){
		if(document.getElementById('icono_listado' + fila + '_' + j)){
			document.getElementById('icono_listado' + fila + '_' + j).style='visibility:hidden';
		}
	}
}

function verificar_autorizado(chkace_pol){
	if(chkace_pol.checked==true){
		document.getElementById('txtleido').style = 'font-size: 1em;color: #000000;';
	}
}

function aceptar_autorizado(chkace_pol){
	if(document.getElementById('chkace_pol').checked==true){
		document.frmlogin.submit();
	}else{
		document.getElementById('txtleido').style = 'font-size: 2em;color: #D90000;';
		alert('Active la casilla');
	}
}

function verificar_firmas(){
	if(document.getElementById('txtced_pad')){
		if(document.getElementById('txtced_pad').value!=''){
			if(document.getElementById('txtnom_pad').value==''){
				alert("Digite el nombre correspondiente a la primera firma");
				document.getElementById('txtnom_pad').focus();
				return;
			}
		}else{
			if(document.getElementById('txtced_pad').required){
				alert("Digite la cédula de la primera firma");
				document.getElementById('txtced_pad').focus();
				return;
			}
		}
	}
	if(document.getElementById('txtced_mad')){
		if(document.getElementById('txtced_mad').value!=''){
			if(document.getElementById('txtnom_mad').value==''){
				alert("Digite el nombre correspondiente a la segunda firma");
				document.getElementById('txtnom_mad').focus();
				return;
			}
		}else{
			if(document.getElementById('txtced_mad').required){
				alert("Digite la cédula de la segunda firma");
				document.getElementById('txtced_mad').focus();
				return;
			}
		}
	}
	if(document.getElementById('txtnom_pad')){
		if(document.getElementById('txtnom_pad').value!=''){
			if(document.getElementById('txtced_pad').value==''){
				alert("Digite la cédula correspondiente a la primera firma");
				document.getElementById('txtced_pad').focus();
				return;
			}
		}
	}
	if(document.getElementById('txtnom_mad')){
		if(document.getElementById('txtnom_mad').value!=''){
			if(document.getElementById('txtced_mad').value==''){
				alert("Digite la cédula correspondiente a la segunda firma");
				document.getElementById('txtced_mad').focus();
				return;
			}
		}
	}
	if(document.getElementById('txtced_pad')&&document.getElementById('txtced_mad')){
		if(document.getElementById('txtced_pad').value==''){
			if(document.getElementById('txtced_mad').value==''){
				alert("Digite los datos de alguna de las firmas");
				document.getElementById('txtced_pad').focus();
				return;
			}
		}
	}
	document.frm9.submit();
}

function verificar_envio_plataforma(id, nom_vir=""){
	if(document.getElementById(id).checked==true){
		document.getElementById("envio_plataforma").style = "display : block;";
		document.getElementById("txtnom_vir").value = nom_vir;
		document.getElementById("txtreq_adj").checked = false;
		document.getElementById("txtnom_vir").focus();
	}else{
		document.getElementById("txtnom_vir").value = "";
		document.getElementById("txtreq_adj").checked = false;
		document.getElementById("envio_plataforma").style = "display : none;";
	}	
}

function registrar_ppff(id){
	if(document.getElementById(id).value==""){
		document.getElementById("reg_ppff").style = "display : block;";
	}else{
		input = document.getElementById("reg_ppff").getElementsByTagName('input');
	    for(i = 0; i < input.length; i++){
	        input[i].required = false;
	    }
	    input = document.forms["frmppff"].getElementsByTagName("select");
	    for(i = 0; i < input.length; i++){
	        input[i].required = false;
	    }
		document.getElementById("reg_ppff").style = "display : none;";
	}
}

function tipo_documento_ppfff(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	document.getElementById("txtpai_exp").value="";
	document.getElementById("txtpai_exp2").value="";
	document.getElementById("txtdep_exp").value="";
	document.getElementById("txtciu_exp").value="";
	document.getElementById("txtotr_ciu_exp").value="";
	if(document.getElementById(id).value=="CC"){
		document.getElementById("lifec_ven_doc").style = "display : none;";
		document.getElementById("txtfec_ven_doc").removeAttribute("required");
		document.getElementById("lipai_exp").style = "display : none;";
		document.getElementById("txtpai_exp").removeAttribute("required");
		document.getElementById("lipai_exp2").style = "display : block;";
		document.getElementById("txtpai_exp2").setAttribute("required", "");
		document.getElementById("txtpai_exp2").required=requerido;
		document.getElementById("lidep_exp").style = "display : block;";
		document.getElementById("txtdep_exp").setAttribute("required", "");
		document.getElementById("txtdep_exp").required=requerido;
		document.getElementById("liciu_exp").style = "display : block;";
		document.getElementById("txtciu_exp").setAttribute("required", "");
		document.getElementById("txtciu_exp").required=requerido;
	}else{
		document.getElementById("lifec_ven_doc").style = "display : block;";
		document.getElementById("txtfec_ven_doc").setAttribute("required", "");
		document.getElementById("txtfec_ven_doc").required=requerido;
		document.getElementById("lipai_exp").style = "display : block;";
		document.getElementById("txtpai_exp").setAttribute("required", "");
		document.getElementById("txtpai_exp").required=requerido;
		document.getElementById("lipai_exp2").style = "display : none;";
		document.getElementById("txtpai_exp2").removeAttribute("required");
		document.getElementById("lidep_exp").style = "display : none;";
		document.getElementById("txtdep_exp").removeAttribute("required");
		document.getElementById("liciu_exp").style = "display : none;";
		document.getElementById("txtciu_exp").removeAttribute("required");

	}
}

function vive_estudiante(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	if(document.getElementById(id).checked==true){
		document.getElementById("lipai_dir").style = "display : none;";
		document.getElementById("txtpai_dir").removeAttribute("required");
		document.getElementById("lidep_dir").style = "display : none;";
		document.getElementById("txtdep_dir").removeAttribute("required");
		document.getElementById("liciu_dir").style = "display : none;";
		document.getElementById("txtciu_dir").removeAttribute("required");
		document.getElementById("lidir").style = "display : none;";
		document.getElementById("txtdir").removeAttribute("required");
	}else{
		document.getElementById("lipai_dir").style = "display : block;";
		document.getElementById("txtpai_dir").setAttribute("required", "");
		document.getElementById("txtpai_dir").required=requerido;
		
		document.getElementById("lipai_dir").focus();
	}	
}

function seleccionar_pais_expedicion(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}

	if(document.getElementById(id).value!="169"){
		document.getElementById("lidep_exp").style = "display : none;";
		document.getElementById("txtdep_exp").removeAttribute("required");
		document.getElementById("txtdep_exp").value="";
		document.getElementById("liciu_exp").style = "display : none;";
		document.getElementById("txtciu_exp").removeAttribute("required");
		document.getElementById("txtciu_exp").value="";
		document.getElementById("liotr_ciu_exp").style = "display : block;";
		document.getElementById("txtotr_ciu_exp").setAttribute("required", "");
		document.getElementById("txtotr_ciu_exp").required=requerido;
		document.getElementById("txtotr_ciu_exp").focus();
	}else{
		document.getElementById("lidep_exp").style = "display : block;";
		document.getElementById("txtdep_exp").setAttribute("required", "");
		document.getElementById("txtdep_exp").required=requerido;
		document.getElementById("liciu_exp").style = "display : block;";
		document.getElementById("txtciu_exp").setAttribute("required", "");
		document.getElementById("txtciu_exp").required=requerido;
		document.getElementById("liotr_ciu_exp").style = "display : none;";
		document.getElementById("txtotr_ciu_exp").removeAttribute("required");
		document.getElementById("txtotr_ciu_exp").value="";
		document.getElementById("txtdep_exp").focus();

	}
}

function seleccionar_pais_residencia(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	if(document.getElementById(id).value!="169"){
		document.getElementById("lidep_dir").style = "display : none;";
		document.getElementById("txtdep_dir").removeAttribute("required");
		document.getElementById("txtdep_dir").value="";
		document.getElementById("liciu_dir").style = "display : none;";
		document.getElementById("txtciu_dir").removeAttribute("required");
		document.getElementById("txtciu_dir").value="";
		document.getElementById("lidir").style = "display : none;";
		document.getElementById("txtdir").removeAttribute("required");
		document.getElementById("txtdir").value="";
	}else{
		document.getElementById("lidep_dir").style = "display : block;";
		document.getElementById("txtdep_dir").setAttribute("required", "");
		document.getElementById("txtdep_dir").required=requerido;
		document.getElementById("liciu_dir").style = "display : block;";
		document.getElementById("txtciu_dir").setAttribute("required", "");
		document.getElementById("txtciu_dir").required=requerido;
		if(document.getElementById("lidir")){document.getElementById("lidir").style = "display : block;";}
		document.getElementById("txtdir").setAttribute("required", "");
		document.getElementById("txtdir").required=requerido;
	}

}

function verificar_motivo_rechazo(id){
	if(document.getElementById("chknom_arc_" + id)){
		if(document.getElementById("chknom_arc_" + id).checked==true){
			document.getElementById("divmot_rec_" + id).style = "display : none;";
			document.getElementById("txtmot_rec_" + id).removeAttribute("required");
		}else{
			document.getElementById("divmot_rec_" + id).style = "display : inline-block; width: 65%; ";
			document.getElementById("txtmot_rec_" + id).setAttribute("required", "");
			document.getElementById("txtmot_rec_" + id).required=true;
		}
	}	
}

function verificar_solicitar_documento(id){
	if(document.getElementById("chknom_arc_" + id)){
		if(document.getElementById("chknom_arc_" + id).checked==true){
			document.getElementById("txtobs_" + id).style = "display : inline-block;";
		}else{
			document.getElementById("txtobs_" + id).style = "display : none;";
			document.getElementById("txtobs_" + id).value = "";
		}
	}	
}

function validar_enviar_documentos_matricula(boton){
	n_arc = document.getElementById('txtn_arc').value;
	if(n_arc>0){
		for(i=0;i<=n_arc;i++){
			if(document.getElementById("txtnom_arc_" + i)){
				x="*" + document.getElementById("txtnom_arc_" + i).value + "*";
				if(x=="**"){
					if(document.getElementById("txtnom_arc_" + i).hasAttribute("required")){
						alert("Seleccione un archivo");
						document.getElementById("txtnom_arc_" + i).focus();
						return;
					}
				}
			}
		}
	}
	document.getElementById(boton).disabled=true;
	document.getElementById('contenedor_carga').style="visibility:visible;";
	document.getElementById("frmdoc_mat").submit();
}

function eliminar_documento_matricula(codenc, ano_mat, cod_doc, archivo, pagina){
	if(confirm("Recuerde que si elimina el documento y el estudiante ya se encontraba matriculado, deberá eliminar la matrícula del estudiante y volverlo a matricular.\n\n¿Desea Eliminar el Documento : " + archivo + "?")){
		window.location.href = 'page.php?p=' + pagina + '&c=' + codenc + '&a=' + ano_mat + '&na=' + archivo + '&cd=' + cod_doc;
	}
	
}

function cambiar_documento_matricula(cod_est, nom_vir, cod_doc, archivo, inscripcion){
	if(confirm("Desea Cambiar el Documento : " + archivo)){
		document.getElementById('txtcod_est').value = cod_est;
		document.getElementById('txtnom_vir').value = nom_vir;
		document.getElementById('txtins').value = inscripcion;
		document.getElementById('txtcod_doc').value = cod_doc;
		document.getElementById('txtnom_doc').value = archivo;
		document.getElementById('contenedor_cam_archivo').style="visibility: visible;";
	}
}

function ocultar_cambiar_documento_matricula(){ 
  	document.getElementById('contenedor_cam_archivo').style="visibility: hidden;";
}

function ocultar_modal(id){ 
  	document.getElementById(id).style="visibility: hidden;";
}

function seleccionar_valor_signo(sel){

	document.getElementById('txtval_sig').value=sel.options[sel.selectedIndex].text;
}

function email_acudiente(id){
	if(document.getElementById(id).value==""){
		document.getElementById("txtced_con_adi").removeAttribute("required");
	}else{
		document.getElementById("txtced_con_adi").setAttribute("required", "");
		document.getElementById("txtced_con_adi").required=true;
	}	
}

function mostrar_password(id_bot, id){
	if(document.getElementById(id)){
		if(document.getElementById(id).type=="text"){
			document.getElementById(id).type="password";
			document.getElementById(id_bot).innerHTML="<i class='fas fa-eye'></i>";
		}else{
			document.getElementById(id).type="text";
			document.getElementById(id_bot).innerHTML="<i class='fas fa-eye-slash'></i>";
		}
	}
}

function imprimirElemento(idelemento) {
  var elemento = document.getElementById(idelemento);
  var ventana = window.open('', 'PRINT', 'height=400,width=600');
  ventana.document.write('<html><head><title>' + document.title + '</title>');
  ventana.document.write('<link rel="stylesheet" href="css/mosaico.css">'); //Cargamos otra hoja, no la normal
  ventana.document.write('</head><body >');
  ventana.document.write(elemento.innerHTML);
  ventana.document.write('</body></html>');
  ventana.document.close();
  ventana.focus();
  ventana.onload = function() {
    ventana.print();
    ventana.close();
  };
  return true;
}

function validar_parentesco_con_adi(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	if(document.getElementById(id).value!=""){
		document.getElementById("txtpar_con_adi").setAttribute("required", "");
		document.getElementById("txtpar_con_adi").required=requerido;
		document.getElementById("txttel_con_adi").setAttribute("required", "");
		document.getElementById("txttel_con_adi").required=requerido;
	}else{
		document.getElementById("txtpar_con_adi").removeAttribute("required");
		document.getElementById("txttel_con_adi").removeAttribute("required");
	}
}

function validar_otro_parentesco_con_adi(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	if(document.getElementById(id).value!="Otro"){
		document.getElementById("liotr_par_con_adi").style = "display : none;";
		document.getElementById("txtotr_par_con_adi").removeAttribute("required");
	}else{
		document.getElementById("liotr_par_con_adi").style = "display : block;";
		document.getElementById("txtotr_par_con_adi").setAttribute("required", "");
		document.getElementById("txtotr_par_con_adi").required=requerido;
		document.getElementById("txtotr_par_con_adi").focus();
	}
}

function validar_tipo_documento(id, cod, fec_exp){
	mat_cod=cod.split(";");
	mat_fec_exp=fec_exp.split(";");
	i=0;
	while(i<mat_cod.length){
		if(mat_cod[i]==document.getElementById(id).value){
			requerido=true;
			if(mat_fec_exp[i]!="1"){
				document.getElementById("lifec_exp_doc").style = "display : none;";
				document.getElementById("txtfec_exp_doc").removeAttribute("required");
				document.getElementById("txtfec_exp_doc").value="";
			}else{
				document.getElementById("lifec_exp_doc").style = "display : block;";
				document.getElementById("txtfec_exp_doc").setAttribute("required", "");
				document.getElementById("txtfec_exp_doc").required=requerido;
				document.getElementById("txtfec_exp_doc").focus();
			}
		}
		i++;
	}
}

function cambiar_periodo_gru_foc(id,gru_foc,pagina){
	var per=document.getElementById(id).value;
	var c=gru_foc;
	window.location.href = 'page.php?p=' + pagina + '&c=' + c + '&per=' + per;
}

function validar_grupo_citas(){
	if(document.getElementById('cbogrupos').value=="0"){
		alert("Seleccione un grupo");
		document.getElementById('cbogrupos').focus();
		return;
	}
	document.getElementById("frmbuscar").submit();
}

function descargar_archivo_admision(pagina){
	var filePath= 'doc_ins/admision.pdf'; 
    var save = document.createElement('a');  
    save.href = filePath; 
    save.download = "admision.pdf"; 
    save.target = '_blank'; 
    document.body.appendChild(save);
    save.click();
    document.body.removeChild(save);

    window.location.href = pagina;
}

function mostrar_sisben(id,es_requerido){
	if(es_requerido==""){
		requerido=false;
	}else{
		requerido=true;
	}
	if(document.getElementById(id).value!='S'){
		document.getElementById("divsis").style = "display : none;";
		document.getElementById("txtgru_sis").removeAttribute("required");
		document.getElementById("txtgru_sis").value='';
		document.getElementById("txtcat_sis").removeAttribute("required");
		document.getElementById("txtcat_sis").value='';
	}else{
		document.getElementById("divsis").style = "display : block;";
		document.getElementById("txtgru_sis").setAttribute("required", "");
		document.getElementById("txtgru_sis").required=requerido;
		document.getElementById("txtcat_sis").setAttribute("required", "");
		document.getElementById("txtcat_sis").required=requerido;
		document.getElementById("txtgru_sis").focus();
	}	
}

function cambiar_grupo_sisben(id, mat_cod_gru_sis, mat_cat_sis){
	var cod_sis = $('#txtgru_sis').val();
	if(cod_sis!=''){
		reg_gru_sis = mat_cod_gru_sis.split(";");
		reg_cat_sis = mat_cat_sis.split(";");
		$('#txtcat_sis').empty();
		$('#txtcat_sis')
			.append($('<option>', { value : '' })
		  	.text('...'));
		for(i=0;i<reg_gru_sis.length;i++){
			if(cod_sis==reg_gru_sis[i]){
				for(j=1;j<=reg_cat_sis[i];j++){
					$('#txtcat_sis')
					  .append($('<option>', { value : j })
					  .text(cod_sis + '-' + j));
				}
			}
		}
	}
}

function cambiar_aviso_grupo_matricula(objeto){
	if(objeto.checked!=true){
		document.getElementById('rec_gru').innerHTML="<p style='width:100%; height:25px; border:0.1em solid #000000; background-color: #FFBFBF; font-size: 1.5em;text-align: center;'> Seleccione el grupo en el cual estuvo el estudiante este año</p>";		
	}else{
		document.getElementById('rec_gru').innerHTML= "<p style='width:100%; height:25px; border:0.1em solid #000000; background-color: #AAD5FF; font-size: 1.5em;text-align: center;'> Seleccione el grupo para el cual va el estudiante el próximo año</p>";				
	}

}

function es_graduado(id){
	var valor_seleccionado = document.getElementById(id).value;
	if(valor_seleccionado=='S'){
		document.getElementById("divlblano_gra").style = "display : block;";
		document.getElementById("txtano_gra").setAttribute("required", "");
		document.getElementById("txtano_gra").required=true;
		if(document.getElementById("txtano_gra").value==0){document.getElementById("txtano_gra").value="";}
		document.getElementById("txtano_gra").focus();
	}else{
		document.getElementById("divlblano_gra").style = "display : none;";
		document.getElementById("txtano_gra").setAttribute("required", "");
		document.getElementById("txtano_gra").required=false;
	}	
}

function desvincular_matrículas(pagina){
	if(confirm('¿Desea desvincular de las matrículas?')){
		var ced = document.getElementById('txtced').value;
		window.location.href = 'page.php?p=' + pagina + '&ced=' + ced;
	}
}

function noadmitido(mensaje,boton){
	if(confirm(mensaje)){
		if(boton!=""){
			document.getElementById(boton).disabled=true;
		}
		document.getElementById('txttip_adm').value = '2';
		document.frmdoc_mat.submit();
	}
}

function canceloAdmision(mensaje,boton){
	if(confirm(mensaje)){
		if(boton!=""){
			document.getElementById(boton).disabled=true;
		}
		document.getElementById('txttip_adm').value = '3';
		document.frmdoc_mat.submit();
	}
}