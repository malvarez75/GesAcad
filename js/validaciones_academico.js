

function planeador_crear(mat_cod,mat_des) 
{ 
	console.log("INICIO");
	
	num=document.frmdig_pla.txtcon.value;
	num2=document.frmdig_pla.txtcon.value;
	fib=document.frmdig_pla.txtfec_ini_bim.value;
	ffb=document.frmdig_pla.txtfec_fin_bim.value;
	gru=document.frmdig_pla.txtgru.value;
	asi=document.frmdig_pla.txtasi.value;
	if(num2==0){
		inc=1;
	}else{
		f=(num2-1);
		fib=document.getElementById("txtfec" + f).value;
		inc=0;
	}
	url="consulta_fec_pla.php?fib="+fib+"&ffb="+ffb+"&inc="+inc+"&gru="+gru+"&asi="+asi;
	console.log("URL : " + url);
	var ajax=nuevoAjax();
	ajax.open("GET", url, true);
	ajax.onreadystatechange=function(){
		if (ajax.readyState==4){
			if(ajax.responseText!=""){
				datos=ajax.responseText.split(";");
				if(datos[1]==""){
					document.frmdig_pla.txtfec_ini_bim.value=datos[0];
					
					fec_ant_cal=document.frmdig_pla.txtfec_ant_cal.value;
					
					fi = document.getElementById('detalle1'); 

					contenedor = document.createElement('ul');
					contenedor.style='border:0.1em solid #0CC;'; 
					fi.appendChild(contenedor);

					contenedor = document.createElement('li');
					contenedor.style='width:3%; '; 
					fi.appendChild(contenedor);

					ele = document.createElement('input'); 
					ele.type = 'checkbox'; 
					ele.name = 'chk'+num2;
					ele.id = 'chk'+num2; 
					ele.value = '1'; 
					ele.checked=true;
					ele.title='Al desactivar esta casilla no se incluirá la planeacion'
					contenedor.appendChild(ele);

					lbl = document.createElement('Label'); 
					lbl.setAttribute('for','chk'+num2);  
					lbl.title='Al desactivar esta casilla no se incluirá la planeacion'
					contenedor.appendChild(lbl);

					ele = document.createElement('span'); 
					lbl.appendChild(ele); 

					ele = document.createElement('input');
					ele.type = 'hidden';
					ele.name = 'txtid'+num2;
					ele.value = 0;
					contenedor.appendChild(ele); 

					contenedor = document.createElement('li');
					contenedor.style='width:12%; '; 
					fi.appendChild(contenedor);

					ele = document.createElement('input'); 
					ele.type = 'date'; 
					ele.name = 'txtfec'+num2;
					ele.id = 'txtfec'+num2;
					var hoy = document.frmdig_pla.txthoy.value; 
					ele.title = 'Fecha de Inicio de la actividad';
					ele.value = hoy;
					ele.style ='width:100%;';
					ele.addEventListener("change", function(){verificar_calendario_dias(num2,fec_ant_cal)},false);
					contenedor.appendChild(ele);

					contenedor_div = document.createElement('div');
					contenedor_div.id = "planeador_indicador" + num2;
					contenedor_div.className = document.getElementById('planeador_indicador').className;
					fi.appendChild(contenedor_div);

					contenedor = document.createElement('li');
					contenedor.style='width:46%; '; 
					contenedor_div.appendChild(contenedor);

					ele       = document.createElement('select'); 
					ele.type  = 'select'; 
					ele.name  = 'txttem' + num2; 
					ele.id    = 'txttem' + num2; 
					ele.title = 'Indicador de Desempeño';
					ele.style = 'width:100%;';
					contenedor.appendChild(ele);

					res_cod = mat_cod.split(";");
					res_des = mat_des.split(";");

					for(i=0;i<res_cod.length;i++){
						opt2 = document.createElement('option');
						opt2.value=res_cod[i];
						opt2.title=res_des[i];
						opt2.text=res_des[i];
						ele.appendChild(opt2);
					} 

					contenedor = document.createElement('li');
					contenedor.style='width:46%; '; 
					contenedor_div.appendChild(contenedor);

					ele = document.createElement('textarea'); 
					ele.style.width='100%';
					ele.name = 'txtact'+num2;
					ele.id = 'txtact'+num2; 
					ele.title = 'Digite aquí la actividad';
					ele.placeholder = 'Digite aquí la actividad';
					ele.setAttribute("required", "");
					ele.required=true;
					contenedor.appendChild(ele);

					contenedor = document.createElement('li');
					contenedor.style='width:3%; text-align: center;'; 
					contenedor_div.appendChild(contenedor);

					ele = document.createElement('input');
					ele.type = 'hidden';
					ele.name = 'txtid_cal'+num2;
					ele.id = 'txtid_cal'+num2;
					ele.value = 0;
					contenedor.appendChild(ele); 

					ele = document.createElement('input'); 
					ele.type = 'checkbox'; 
					ele.name = 'chkinc_cal'+num2;
					ele.id = 'chkinc_cal'+num2;  
					ele.value = '1'; 
					ele.checked=false;
					ele.title='Al activar esta casilla la actividad se incluirá en el calendario'
					ele.addEventListener("change", function(){verificar_calendario_actividades(num2,document.frmdig_pla.txtgru.value)},false);
					contenedor.appendChild(ele);

					lbl = document.createElement('Label');
					lbl.id = 'lblchkinc_cal'+num2; 
					lbl.setAttribute('for','chkinc_cal'+num2);  
					lbl.title='Al activar esta casilla la actividad se incluirá en el calendario'
					if(hoy>=fec_ant_cal){
						lbl.style = 'visibility: visible;';
					}else{
						lbl.style = 'visibility: hidden;';
					}
					contenedor.appendChild(lbl);

					ele = document.createElement('span'); 
					lbl.appendChild(ele);   

					contenedor = document.createElement('li');
					contenedor.style='width:3%; text-align: center;'; 
					contenedor_div.appendChild(contenedor);

					contenedor_div = document.createElement('div');
					contenedor_div.id = "planeador_adaptaciones" + num2;
					contenedor_div.className = document.getElementById('planeador_adaptaciones').className;
					fi.appendChild(contenedor_div);

					contenedor = document.createElement('li');
					contenedor.style='width:3%; text-align: center;'; 
					contenedor_div.appendChild(contenedor);

					contenedor = document.createElement('li');
					contenedor.style='width:32%; '; 
					contenedor_div.appendChild(contenedor);

					ele = document.createElement('textarea'); 
					ele.style.width='100%';
					ele.name = 'txtada_cur'+num2; 
					ele.title = 'Digite las adaptaciones curriculares';
					ele.placeholder = 'Digite las adaptaciones curriculares';
					contenedor.appendChild(ele);

					contenedor = document.createElement('li');
					contenedor.style='width:31%; '; 
					contenedor_div.appendChild(contenedor);

					ele = document.createElement('textarea'); 
					ele.style.width='100%';
					ele.name = 'txtrec'+num2; 
					ele.title = 'Digite los recursos';
					ele.placeholder = 'Digite los recursos';
					contenedor.appendChild(ele);

					contenedor = document.createElement('li');
					contenedor.style='width:32%; '; 
					contenedor_div.appendChild(contenedor);

					ele = document.createElement('textarea'); 
					ele.style.width='100%';
					ele.name = 'txtenc_sab'+num2; 
					ele.title = 'Digite el encuentro de saberes';
					ele.placeholder = 'Digite el encuentro de saberes';
					contenedor.appendChild(ele);

					num++;

					contador_academico(num);
				}else{
					alert(datos[1]);
				}
			}		
		}
	}
	ajax.send(null);
					
}


function contador_academico(numero) {
	document.frmdig_pla.txtcon.value=numero;
}

function planeador_crear_anotacion() 
{
	num=document.frmdig_pla.txtcon2.value
	hoy=document.frmdig_pla.txthoy.value
	
	num++;

	fi = document.getElementById('detalle2'); 

	contenedor = document.createElement('ul');
	contenedor.style='border:0.1em solid #0CC;'; 
	fi.appendChild(contenedor);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk2'+num; 
	ele.id = 'chk2'+num;
	ele.value = '1'; 
	ele.checked=true;
	ele.title='Al desactivar esta casilla no se aprueba el planeador'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk2'+num2);  
	lbl.title='Al desactivar esta casilla no se aprueba el planeador'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtid2'+num;
	ele.value = 0;
	contenedor.appendChild(ele); 

	contenedor = document.createElement('li');
	contenedor.style='width:10%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'date'; 
	ele.name = 'txtfec2'+num; 
	ele.title = 'Fecha de realizada la anotación';
	ele.value = hoy;
	ele.style ='width:100%;';
	contenedor.appendChild(ele); 

	contenedor = document.createElement('li');
	contenedor.style='width:80%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('textarea');
	ele.style.width='100%';
	ele.name = 'txtano2'+num; 
	ele.title = 'Digite la anotación al planeador';
	ele.placeholder = 'Anotación al planeador';
	contenedor.appendChild(ele);

	contador_academico2(num);
}

function contador_academico2(numero) {
	document.frmdig_pla.txtcon2.value=numero;
}

function guardar_planeacion() 
{
	can=document.frmdig_pla.txtcon.value;
	if(can==0)
	{
		alert('Debe Agregar alguna observación');
	}
	else
	{
		if (confirm('Desea guardar?')) 
		{

			document.frmdig_pla.submit()
		}
	}
}		

function guardar_indicadores() 
{
	if (confirm('Desea guardar?')) 
	{
		document.getElementById('btnguardar_indicadores').disabled=true;
		document.frmdig_pla.submit();
	}
	
}		

function validar_all_cbo(pagina)
{
	enlace='page.php?p=' + pagina;
	if(document.getElementById("cboareas")){
		if(document.getElementById("cboareas").value=="0"){
			alert('Seleccione un área');
			document.getElementById("cboareas").focus();
			return;
		}
	}
	if(document.getElementById("cbomaestros")){
		if(document.getElementById("cbomaestros").value=="0"){
			alert('Seleccione un maestro');
			document.getElementById("cbomaestros").focus();
			return;
		}
	}
	if(document.getElementById("cbogrupos")){
		if(document.getElementById("cbogrupos").value=="0"){
			alert('Seleccione un grupo');
			document.getElementById("cbogrupos").focus();
			return;
		}
		enlace=enlace + '&g=' + document.getElementById("cbogrupos").value;
	}
	if(document.getElementById("cboasignaturas")){
		if(document.getElementById("cboasignaturas").value=="0"){
			alert('Seleccione una asignatura');
			document.getElementById("cboasignaturas").focus();
			return;
		}
		enlace = enlace + '&a=' + document.getElementById("cboasignaturas").value;
	}
	if(document.getElementById("cboperiodo")){
		enlace = enlace + '&per=' + document.getElementById("cboperiodo").value;
	}
	window.location.href = enlace;
}

function validar_all_cbo_nivel(pagina)
{
	enlace='page.php?p=' + pagina;
	if(document.getElementById("cboareas")){
		if(document.getElementById("cboareas").value==""){
			alert('Seleccione un área');
			document.getElementById("cboareas").focus();
			return;
		}
	}
	if(document.getElementById("cbomaestros")){
		if(document.getElementById("cbomaestros").value==""){
			alert('Seleccione un maestro');
			document.getElementById("cbomaestros").focus();
			return;
		}
	}
	if(document.getElementById("cbogrupos")){
		if(document.getElementById("cbogrupos").value==""){
			alert('Seleccione un grupo');
			document.getElementById("cbogrupos").focus();
			return;
		}
		enlace=enlace + '&g=' + document.getElementById("cbogrupos").value;
	}
	if(document.getElementById("cboasignaturas")){
		if(document.getElementById("cboasignaturas").value==""){
			alert('Seleccione una asignatura');
			document.getElementById("cboasignaturas").focus();
			return;
		}
		enlace = enlace + '&a=' + document.getElementById("cboasignaturas").value;
	}
	if(document.getElementById("cboperiodo")){
		enlace = enlace + '&per=' + document.getElementById("cboperiodo").value;
	}
	window.location.href = enlace;
}

function validar_per_area(pagina)
{
	per=document.getElementById('cboperiodo').value;
	area=document.getElementById('cboareas').value;
	
	variable=per + ";" + area;
	
	if(area=='0')
	{
		alert('Seleccione un Área');
		document.getElementById('cboareas').focus();
	}
	else
	{
		window.location.href = 'page.php?p=' + pagina + '&a=' + area + '&cp='+ variable;
	}
}

function validar_per_gru(pagina)
{

	per=document.getElementById('cboperiodo').value;
	gru=document.getElementById('cbogrupos').value;

	variable=per + ";" + gru + ";";
	if(document.getElementById('cboano')){
		ano=document.getElementById('cboano').value;
		variable=variable + ano;
	}
	if(gru=='0')
	{
		alert('Seleccione un Grupo');
		document.getElementById('cbogrupos').focus();
	}
	else
	{

		window.location.href = 'page.php?p=' + pagina + '&cp=' + variable;
	}
}

function validar_per_sec(pagina)
{
	
	per=document.getElementById('cboperiodo').value;
	sec=document.getElementById('cbosec').value;

	variable=per + ";" + sec + ";";
	window.location.href = 'page.php?p=' + pagina + '&cp=' + variable;
}

function validar_cie_per_gru(pagina)
{
	per=document.getElementById('cboperiodo').value;
	gru=document.getElementById('cbogrupos').value;

	variable=per + ";" + gru;
	
	if(gru=='0')
	{
		alert('Seleccione un Grupo');
		document.getElementById('cbogrupos').focus();
	}
	else
	{
		if(document.getElementById('contenedor_barra')){
			setInterval('cargar_barra()',250);
		}
		window.location.href = 'page.php?p=' + pagina + '&cp=' + variable;
	}
}

function validar_per(pagina, interna, mensaje)
{
	per=document.getElementById('cboperiodo').value;
	variable=per + ";";
	if(document.getElementById('cboano')){
		ano=document.getElementById('cboano').value;
		variable=variable + ano;
	}
	if((interna==undefined)||(interna=="")){
		if(mensaje==undefined){
			window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
		}else{
			if(confirm(mensaje)){
				window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
			}
		}
	}else{
		if(mensaje==undefined){
			window.location.href = pagina + '?cp='+ variable;
		}else{
			if(confirm(mensaje)){
				window.location.href = pagina + '?cp='+ variable;
			}
		}
	}
}

function upload_crear() 
{
	document.getElementById('upload').style="visibility: visible;";
}

function validar_gru(pagina, interna)
{
	gru=document.getElementById('cbogrupos').value;
	variable=gru + ";";
	
	if(gru=='0'){
		alert('Seleccione un Grupo');
		document.getElementById('cbogrupos').focus();
	}else{
		if(interna==undefined){
			window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
		}else{
			window.location.href = pagina + '?cp='+ variable;
		}
	}
}

function mostrar_div(objeto) 
{
	document.getElementById(objeto).style="visibility: visible;";
	if(document.getElementById('btnmostrar')){
		document.getElementById('btnmostrar').style="visibility: hidden;";
	}
	if(document.getElementById('btnocultar')){
		document.getElementById('btnocultar').style="visibility: visible;";
	}
}

function ocultar_div(objeto) 
{
	document.getElementById(objeto).style="visibility: hidden;";
	if(document.getElementById('btnmostrar')){
		document.getElementById('btnmostrar').style="visibility: visible;";
	}
	if(document.getElementById('btnocultar')){
		document.getElementById('btnocultar').style="visibility: hidden;";
	}
}

function mostrar_display(objeto) 
{
	document.getElementById(objeto).style="display: block;";
	if(document.getElementById('btnmostrar')){
		document.getElementById('btnmostrar').style="visibility: hidden;";
	}
	if(document.getElementById('btnocultar')){
		document.getElementById('btnocultar').style="visibility: visible;";
	}
}

function ocultar_display(objeto) 
{
	document.getElementById(objeto).style="display: none;";
	if(document.getElementById('btnmostrar')){
		document.getElementById('btnmostrar').style="visibility: visible;";
	}
	if(document.getElementById('btnocultar')){
		document.getElementById('btnocultar').style="visibility: hidden;";
	}
}

function validar_atencion(id,dep){
	if(dep!=""){
		var objeto = document.getElementById(id);
		if(dep==objeto.value){
			document.getElementById('formulario_atencion').style = "display: block;";
			document.getElementById('txtaco').value = 1;
			document.getElementById("txtobs").setAttribute("required", "");
			document.getElementById("txtobs").required=true;
			for (var i = 0; i < document.getElementById("txtcon").value; i++) {
				document.getElementById("txtcla" + i).setAttribute("required", "");
				document.getElementById("txtcla" + i).required=true;
			}
		}else{
			document.getElementById('formulario_atencion').style = "display: none;";
			document.getElementById('txtaco').value = 0;
			document.getElementById("txtobs").setAttribute("required", "");
			document.getElementById("txtobs").required=false;

			for (var i = 0; i < document.getElementById("txtcon").value; i++) {
				document.getElementById("txtcla" + i).setAttribute("required", "");
				document.getElementById("txtcla" + i).required=false;
			}
		}
	}
}

function ver_boton(cboper,mat_per="") 
{
	per=document.getElementById('cboperiodo').value;
	var periodos=mat_per.split(";");
	i=0;
	encontrado=0;
	while((i<periodos.length)&&(encontrado==0)){
		if(per==periodos[i]){
			encontrado=1;
		}
		i++;
	}
	if(encontrado==1){
		if(document.getElementById('btnimportar')){document.getElementById('btnimportar').style="visibility: hidden;";}
		document.getElementById('informes_periodo').style.display='block';
		document.getElementById('informes_acumulados').style.display='block';
		if(document.getElementById('inf_par')){document.getElementById('inf_par').style.display='none';}
		if(document.getElementById('acu_par')){document.getElementById('acu_par').style.display='none';}
		if(document.getElementById('btnreg_not_fal')){document.getElementById('btnreg_not_fal').style="visibility: visible;";}
	}else{
		if(document.getElementById('btnimportar')){document.getElementById('btnimportar').style="visibility: visible;";}
		document.getElementById('informes_periodo').style.display='none';
		document.getElementById('informes_acumulados').style.display='none';
		document.getElementById('inf_par').style.display='inline-block';
		document.getElementById('acu_par').style.display='inline-block';
		if(document.getElementById('btnreg_not_fal')){document.getElementById('btnreg_not_fal').style="visibility: hidden;";}
	}
	if(per==5){
		document.getElementById('btndescargar_resumen_acta').style="visibility: hidden;";
		document.getElementById('registro_periodico').style.display='none';
		document.getElementById('informes_acumulados').style.display='none';
		if(document.getElementById('comisiones')){
			document.getElementById('comisiones').style.display='block';
		}
	}else{
		document.getElementById('btndescargar_resumen_acta').style="visibility: visible;";
		document.getElementById('registro_periodico').style.display='block';
		if(per==1){
			document.getElementById('informes_acumulados').style.display='none';
		}

		if(per==3){
			document.getElementById('inf_fal_asi').style="visibility: visible;";
			document.getElementById('inf_fal_are').style="visibility: visible;";
		}else{
			document.getElementById('inf_fal_asi').style="visibility: hidden;";
			document.getElementById('inf_fal_are').style="visibility: hidden;";
		}
		if(document.getElementById('comisiones')){
			document.getElementById('comisiones').style.display='none';
		}
	}
}

function volver_planeador(pagina)
{
	if (confirm('Desea salir sin guardar?')) 
	{
		window.location.href = 'page.php?p=' + pagina;
	}
}

function nota_crear(mat_cod_ind, mat_ind_des, mat_pro_cod, mat_pro_des, not_por) 
{
	num=document.frmdig_pla.txtcon.value
	num++;
	contador_academico(num);
	
	fi = document.getElementById('detalle1'); 

	contenedor = document.createElement('ul');
	contenedor.style='border:0.1em solid #0CC;'; 
	fi.appendChild(contenedor);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk'+num;
	ele.id = 'chk'+num; 
	ele.value = '1'; 
	ele.checked=true;
	ele.title='Al desactivar esta casilla no se incluirá la nota'
	ele.addEventListener("click", function(){activarCheckNota(this.id)},false);
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num);  
	lbl.title='Al desactivar esta casilla no se incluirá la nota'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);  

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtid'+num;
	ele.value = 0;
	contenedor.appendChild(ele); 

	if(not_por==""){
		contenedor = document.createElement('li');
		contenedor.style='width:5%; '; 
		fi.appendChild(contenedor);

		ele = document.createElement('input'); 
		ele.type = 'number'; 
		ele.id = 'txtpor'+num; 
		ele.name = 'txtpor'+num; 
		ele.title = 'Porcentaje de la actividad';
		ele.required=true;
		ele.style ='width:100%;';
		ele.addEventListener("blur", function(){sumarPorcentajes(this.id)},false);
		contenedor.appendChild(ele); 
	}

	contenedor = document.createElement('li');
	contenedor.style='width:40%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('textarea');
	ele.style.width='100%';
	ele.id = 'txtdes'+num;
	ele.name = 'txtdes'+num; 
	ele.title = 'Digite aquí la descripción de la nota';
	ele.required=true;
	ele.placeholder = 'Descripción';
	contenedor.appendChild(ele); 

	contenedor = document.createElement('li');
	contenedor.style='width:45%; '; 
	fi.appendChild(contenedor);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboind' + num; 
	ele.id    = 'cboind' + num; 
	ele.title = 'Indicador de Desempeño';
	ele.style = 'width:100%;';
	contenedor.appendChild(ele);

	res_cod_ind = mat_cod_ind.split(";");
	res_ind_des = mat_ind_des.split(";");

	for(i=0;i<res_ind_des.length;i++){
		opt1 = document.createElement('option');
		opt1.value=res_cod_ind[i];
		opt1.title=res_ind_des[i];
		opt1.text=res_ind_des[i];
		ele.appendChild(opt1);
	}

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cbopro' + num; 
	ele.id    = 'cbopro' + num; 
	ele.title = 'Proyecto Transversal';
	ele.style = 'width:100%;';
	contenedor.appendChild(ele);

	res_cod = mat_pro_cod.split(";");
	res_des = mat_pro_des.split(";");

	for(i=0;i<res_cod.length;i++){
		opt2 = document.createElement('option');
		opt2.value=res_cod[i];
		opt2.title=res_des[i];
		opt2.text=res_des[i];
		ele.appendChild(opt2);
	} 

	
}

function sumarPorcentajes(id){
	can_for=document.getElementById('txtcon').value;
	var tot=0;
	for(l=1;l<=can_for;l++){
		if(document.getElementById('txtpor'+l).value!=""){
			tot += parseFloat(document.getElementById('txtpor'+l).value);
		}
	}
	if(tot>parseFloat(document.getElementById('max').value)){
		alert("No puede superar el 100%");
		document.getElementById(id).value=document.getElementById(id).value-(tot- parseInt(document.getElementById('max').value));
		document.getElementById('txttot_por').value='100';
	}else{
		document.getElementById('txttot_por').value=tot;
	}
}

function existeFecha(fecha){
      var fechaf = fecha.split("/");
      var day = fechaf[0];
      var month = fechaf[1];
      var year = fechaf[2];
      var date = new Date(year,month,'0');
      if((day-0)>(date.getDate()-0)){
            return false;
      }
      return true;
}

function validar_digitar_asistencia(pagina, tipo)
{
	per=document.frmasi.cboperiodo.value;
	fec=document.frmasi.txtfec.value;
	gru=document.frmasi.cbogrupos.value;
	asi=document.frmasi.cboasignaturas.value;
	ree=document.frmasi.chkree.checked;
	if(fec=="")
	{
		alert('Por favor verifique la fecha!');
		document.frmasi.txtfec.focus();
	}
	else
	{	
		if(gru=='0')
		{
			alert('Seleccione un grupo');
			document.frmasi.cbogrupos.focus();
		}
		else
		{
			if((asi=='0')&&(tipo==0))
			{
				alert('Seleccione una asignatura');
				document.frmasi.cboasignaturas.focus();
			}
			else
			{
				window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per + '&f=' + fec + '&a=' + asi + '&r=' + ree;
			}
		}
	}
}

function volver_seleccionar_grupo_asistencia(pagina)
{
	per=document.frming_asi.txtper.value;
	window.location.href = 'page.php?p=' + pagina + '&per=' + per;
}

function volver_ingresar_asistencia(pagina)
{
	asi=document.frming_asi2.txtasi.value;
	gru=document.frming_asi2.txtgru.value;
	fec=document.frming_asi2.txtfec.value;
	per=document.frming_asi2.txtper.value;
	if (confirm('Desea salir?')) 
	{
		window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&f=' + fec + '&per=' + per + '&a=' + asi;
	}
}

function validar_guardar_asistencia(pagina, cod_est, objeto)
{
	hor=document.frming_asi2.txthor.value;
	gru=document.frming_asi2.txtgru.value;
	fec=document.frming_asi2.txtfec.value;
	per=document.frming_asi2.txtper.value;
	asi=document.frming_asi2.txtasi.value;
	hor_fin=document.frming_asi2.cbohor_fin.value;

	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'g=' + gru + '&f=' + fec + '&per=' + per + '&e=' + cod_est + '&h=' + hor + '&hf=' + hor_fin + '&a=' + asi,
		success: function(){
			cambiar_clase_fila(cod_est);
		},
	    error: function (jqXHR, exception) {
	        var msg = '';
	        if (jqXHR.status === 0) {
	            msg = 'No hay conexion.\n Verifique su Internet.';
	        } else if (jqXHR.status == 404) {
	            msg = 'No se encontro la página';
	        } else if (jqXHR.status == 500) {
	            msg = 'Error Interno en el servidor.';
	        } else if (exception === 'parsererror') {
	            msg = 'Requested JSON parse failed.';
	        } else if (exception === 'timeout') {
	            msg = 'Ha superado el limite de tiempo.';
	        } else if (exception === 'abort') {
	            msg = 'Abortado.';
	        } else {
	            msg = 'Error desconocido.\n' + jqXHR.responseText;
	        }
	        alert(msg);
	    }
	});
}

function cambiar_clase_fila(cod_est){
	//alert(document.getElementById('fila_' + cod_est).innerHTML);
	if(document.getElementById('col5_' + cod_est).innerHTML==""){
		document.getElementById('col2_' + cod_est).style = "width:10%; display:inline-block; text-decoration:line-through;";
		document.getElementById('col3_' + cod_est).style = "width:40%; display:inline-block; text-align:left; text-decoration:line-through;'";
		document.getElementById('col5_' + cod_est).innerHTML="Ausente";
		document.getElementById('col6_' + cod_est).style = "width:20%; display:inline-block; visibility:visible;";
		document.getElementById('col7_' + cod_est).style = "width:27%; display:none;";
	}else{
		document.getElementById('col2_' + cod_est).style = "width:10%; display:inline-block;";
		document.getElementById('col3_' + cod_est).style = "width:40%; display:inline-block; text-align:left;'";
		document.getElementById('col5_' + cod_est).innerHTML="";
		document.getElementById('col6_' + cod_est).style = "width:20%; display:inline-block; visibility:hidden;";
		document.getElementById('col7_' + cod_est).style = "width:27%; display:none;";
	}
}

function activar_temas()
{
	otr= document.getElementById('chkotr').checked;
	if(otr==true)
	{
		document.getElementById('txttem').disabled=false;	

		document.getElementById('txtact').disabled=false;

		document.getElementById('txttem').focus();
	}
	else
	{
		document.getElementById('txttem').disabled=true;	

		document.getElementById('txtact').disabled=true;	
	}
}

function validar_guardar_academico(pagina)
{
	ree=document.frming_asi2.txtree.value;

	per=document.frming_asi2.txtper.value;

	hor=document.frming_asi2.txthor.value;

	hor_fin=document.frming_asi2.cbohor_fin.value;

	fec=document.frming_asi2.txtfec.value;

	gru=document.frming_asi2.txtgru.value;

	asi=document.frming_asi2.txtasi.value;

	tem=document.frming_asi2.txttem.value;

	act=document.frming_asi2.txtact.value;

	if(document.getElementById('chkotr')){
		otr= document.getElementById('chkotr').checked;

		if(otr==true)

		{

			otro=1;	

		}

		else

		{

			otro=0;	

		}
	}else{
		otro=1;
	}

	if(tem=='')

	{

		alert('Debe digitar el tema');

		document.frming_asi2.txttem.focus();

	}

	else

	{

		if(act=='0')

		{

			alert('Debe digitar la actividad');

			document.frming_asi2.txtact.focus();

		}

		else

		{

			window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per + '&f=' + fec + '&h=' + hor + '&hf=' + hor_fin + '&a=' + asi + '&t=' + tem + '&ac=' + act + '&o=' + otro + '&r=' + ree;

		}

	}

}



function validar_eliminar_academico(pagina)

{

	asi=document.frming_asi2.txtasi.value;

	hor=document.frming_asi2.txthor.value;

	gru=document.frming_asi2.txtgru.value;

	fec=document.frming_asi2.txtfec.value;

	per=document.frming_asi2.txtper.value;

	if (confirm('Desea Eliminar Esta Hora de Clase?')) 

	{

		window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&f=' + fec + '&per=' + per + '&a=' + asi + '&h=' + hor;

	}

}

function validar_cambiar_grupo_focal(pagina)
{
	
	ree=document.frming_asi2.txtree.value;

	per=document.frming_asi2.txtper.value;

	hor=document.frming_asi2.txthor.value;

	hor_fin=document.frming_asi2.cbohor_fin.value;

	fec=document.frming_asi2.txtfec.value;

	gru=document.frming_asi2.txtgru.value;

	gru_foc=document.getElementById("cbogru_foc").value;

	asi=document.frming_asi2.txtasi.value;

	tem=document.frming_asi2.txttem.value;

	act=document.frming_asi2.txtact.value;



	if(document.getElementById('chkotr')){
		otr= document.getElementById('chkotr').checked;

		if(otr==true)

		{

			otro=1;	

		}

		else

		{

			otro=0;	

		}
	}else{
		otro=1;
	}

	if(tem=='')

	{

		alert('Debe digitar el tema');

		document.frming_asi2.txttem.focus();

	}

	else

	{

		if(act=='0')

		{

			alert('Debe digitar la actividad');

			document.frming_asi2.txtact.focus();

		}

		else

		{

			window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&gf=' + gru_foc + '&per=' + per + '&f=' + fec + '&h=' + hor + '&hf=' + hor_fin + '&a=' + asi + '&t=' + tem + '&ac=' + act + '&o=' + otro + '&r=' + ree;

		}

	}

}

function ver_anotador(pagina)
{
	fec=document.frmasi.txtfec.value;
	gru=document.frmasi.cbogrupos.value;
	if(gru=='0')
	{
		alert('Seleccione un grupo');
		document.frmasi.cbogrupos.focus();
	}
	else
	{
		window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&f=' + fec;
	}
}

function ver_anotador_todos(pagina)
{
	fec=document.frmasi.txtfec.value;
	window.location.href = 'page.php?p=' + pagina + '&g=%&f=' + fec;

}



function ver_planeador(pagina)

{

	per=document.frmasi.cboperiodo.value;

	grupo=document.frmasi.cbogrupos.value;

	asignatura=document.frmasi.cboasignaturas.value;

	if(grupo=='0')

	{

		alert('Seleccione un grupo');

		document.frmasi.cbogrupos.focus();

	}

	else

	{

		if(asignatura=='0')

		{

			alert('Seleccione una asignatura');

			document.frmasi.cboasignaturas.focus();

		}

		else

		{

			window.location.href = 'page.php?p=' + pagina + '&g=' + grupo + '&per=' + per + '&a=' + asignatura;

		}

	}

}



function ver_anotador_asignatura(pagina)

{

	per=document.frmasi.cboperiodo.value;

	fec=document.frmasi.txtfec.value;

	gru=document.frmasi.cbogrupos.value;

	asignatura=document.frmasi.cboasignaturas.value;

	if(gru=='0')

	{

		alert('Seleccione un grupo');

		document.frmasi.cbogrupos.focus();

	}

	else

	{

		if(asignatura=='0')

		{

			alert('Seleccione una asignatura');

			document.frmasi.cboasignaturas.focus();

		}

		else

		{

			window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per + '&a=' + asignatura;

		}

	}

}



function ver_planeador_anotador(pagina)

{

	per=document.frmasi.cboperiodo.value;

	fec=document.frmasi.txtfec.value;

	gru=document.frmasi.cbogrupos.value;

	asignatura=document.frmasi.cboasignaturas.value;

	if(gru=='0')

	{

		alert('Seleccione un grupo');

		document.frmasi.cbogrupos.focus();

	}

	else

	{

		if(asignatura=='0')

		{

			alert('Seleccione una asignatura');

			document.frmasi.cboasignaturas.focus();

		}

		else

		{

			window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per + '&a=' + asignatura;

		}

	}

}



function ver_cumplimiento(pagina)

{

	per=document.frmasi.cboperiodo.value;

	window.location.href = 'page.php?p=' + pagina + '&per=' + per;

}



function ver_ausencias(pagina)

{

	per=document.frmasi.cboperiodo.value;

	gru=document.frmasi.cbogrupos.value;

	if(gru=='0')

	{

		alert('Seleccione un grupo');

		document.frmasi.cbogrupos.focus();

	}

	else

	{

		window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per;

	}

}



function actividad_crear(obj, cupo=false, ciclos=1){
	num=document.frmact_per.txtcon.value
	num++;

	fi = document.getElementById('fiel'); 

	contenedor = document.createElement('div'); 
	contenedor.id = 'div'+num; 
	fi.appendChild(contenedor); 

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk'+num;
	ele.id = 'chk'+num; 
	ele.value = '1'; 
	ele.checked=true;
	ele.title='Al desactivar esta casilla no se incluirá el seminario'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num);  
	lbl.title='Al desactivar esta casilla no se incluirá el seminario'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);  

	ele = document.createElement('input'); 
	ele.type = 'hidden';
	ele.name = 'txtid'+num; 
	ele.value = 0; 
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'hidden';
	ele.name = 'txtced'+num; 
	ele.value = ''; 
	contenedor.appendChild(ele);

	ele = document.createElement('input');
	if(cupo){ 
		ele.type = 'number'; 
	}else{
		ele.type = 'hidden';
	}
	ele.name = 'txtcup'+num;
	ele.title = "Cupo";
	ele.style = 'width:5%'; 
	ele.value = '0';
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.name = 'txtnom'+num; 
	ele.title = 'Digite aquí el nombre corto de la actividad';
	if(ciclos==1){
		ele.style = 'width:50%'; 
	}else{
		ele.style = 'width:35%';
	}
	ele.placeholder = 'Nombre Corto';
	contenedor.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'text'; 
	ele.name = 'txtlug'+num; 
	ele.title = 'Digite aquí el lugar de la actividad';
	ele.style = 'width:20%';
	ele.placeholder = 'Lugar';
	contenedor.appendChild(ele);

	if(ciclos!=1){
		ele       = document.createElement('select'); 
		ele.type  = 'select'; 
		ele.name  = 'cbocic_sem' + num; 
		ele.id    = 'cbocic_sem' + num; 
		ele.title = 'Ciclo para realizar la actividad';
		ele.style = 'width:10%;';
		contenedor.appendChild(ele);

		opt2 = document.createElement('option');
		opt2.value=0;
		opt2.title="Todos los ciclos";
		opt2.text="Todos los ciclos";
		ele.appendChild(opt2);

		for(i=1;i<=ciclos;i++){
			opt2 = document.createElement('option');
			opt2.value=i;
			opt2.title="Ciclo " + i;
			opt2.text="Ciclo " + i;
			ele.appendChild(opt2);
		} 
	}

	ele = document.createElement('input'); 
	ele.type = 'textarea'; 
	ele.name = 'txtdes'+num; 
	ele.title = 'Digite aquí la descripción';
	ele.placeholder = 'Descripción detallada';
	ele.cols = 50;
	ele.rows = 4;
	ele.style = 'width:90%';
	contenedor.appendChild(ele); 

	contador_actividades(num);

}

function contador_actividades(numero) {
	document.frmact_per.txtcon.value=numero;
}

function validar_numero(num)

{

	var regex=/^[\d\,\.]*$/;

	return regex.test(num);	

}



function validar_guardar_actividad() 

{

	cod=document.getElementById('cbogrupos').value;

	actividad=document.getElementById('cboasignaturas').value;

	if(cod=="")

	{

		alert('Debe Digitar el Código');

	}

	else

	{

		res=validar_numero(cod);

		if(res==false)

		{

			alert('El codigo debe ser numérico');

		}

		else

		{

			if(actividad=="0")

			{

				alert('Seleccione una Actividad');

			}

			else

			{

				document.getElementById('guardar').disabled=true;

				document.frmact_per.submit();

			}

		}

	}

}	

function validar_eliminar_actividad(pagina) 

{

	cod=document.getElementById('cbogrupos').value;

	if(cod=="")

	{

		alert('Debe Digitar el Código');

	}

	else

	{

		res=validar_numero(cod);

		if(res==false)

		{

			alert('El codigo debe ser numérico');

		}

		else

		{

			if(confirm("Desea ELIMINAR la actividad?"))

			{

				document.getElementById('eliminar').disabled=true;

				window.location.href = 'page.php?p=' + pagina + '&e=' + cod;

			}

		}

	}

	

}		



function ver_estudiantes_actividad(pagina,id_act)

{

	per=document.getElementById("txtper").value;

	window.location.href = 'page.php?p=' + pagina + '&id=' + id_act + '&per=' + per;

}

function grabar_Nota(pagina,pagina_eliminar,objeto,tabla,campo,lim_sup,editar,not_por,pagina_cambios,tru_not) {
	/*msg = pagina+ "\n";
	msg= msg + pagina_eliminar+ "\n";
	msg= msg + objeto+ "\n";
	msg= msg + tabla+ "\n";
	msg= msg + campo+ "\n";
	msg= msg + lim_sup+ "\n";
	msg= msg + editar+ "\n";
	msg= msg +  not_por+ "\n";
	msg= msg + pagina_cambios;
	alert(msg);*/
	if(editar=='true'){
		mat_cam=campo.split(";");
		var valor=objeto.innerHTML;
		valor=valor.replaceAll("<br>","");
		valor=valor.replaceAll(",",".");
		objeto.innerHTML=valor;
		txtcad_not=document.getElementById('txtcad_not_'+mat_cam[3]).value;
		cad_not=txtcad_not.split(";");
		txtcad_por=document.getElementById('txtcad_por_'+mat_cam[3]).value;
		cad_por=txtcad_por.split(";");
		txtcad_id=document.getElementById('txtcad_id_'+mat_cam[3]).value;
		cad_id=txtcad_id.split(";");
		enc=false;
		i=0;
		while(i<cad_id.length){
			if(cad_id[i]==mat_cam[4]){
				enc=true;
				break;
			}
			i++;
		}
		if(enc==true){
			pos=i;
			cad_not[pos]=valor;
		}
		suma=0;
		nue_not="";
		can_not=0;
		for(i=0;i<(cad_id.length-1);i++){
			nue_not+=cad_not[i]+";";
			if(not_por==""){
				suma+=cad_not[i]*cad_por[i]/100;
			}else{
				if(cad_not[i]!=""){
					suma+=parseFloat(cad_not[i]);
					can_not++;
				}
			}
		}
		if(not_por=="1"){
			if(can_not!=0){
				promedio=suma/can_not;
				suma=promedio;
			}
		}
		document.getElementById('txtcad_not_'+mat_cam[3]).value=nue_not;
		nota=roundNumber(suma,1,tru_not);
		document.getElementById('txtdef_'+mat_cam[3]).value=roundNumber(suma,1,tru_not);
		if(roundNumber(suma,1,tru_not)<3){
			document.getElementById('txtdef_'+mat_cam[3]).style = 'text-align: right; width: 30px; background:#FF4040;';
		}else{
			document.getElementById('txtdef_'+mat_cam[3]).style = 'text-align: right; width: 30px; background:#FFFFFF;';
		}		
		def=roundNumber(suma,1,tru_not);
		if(document.getElementById('txtpor_acu')){
			por_acu=document.getElementById('txtpor_acu').innerHTML;
		}else{
			por_acu=0;
		}		
		if(valor!=""){
			if(valor<1){
				alert("Digite un número mayor que 1");
				objeto.innerHTML=objeto.title;
				return;
			}
			var n_l = parseInt(lim_sup);
			if(valor>n_l){
				alert("Digite un número menor que " + lim_sup);
				objeto.innerHTML=objeto.title;
				return;
			}
			if(document.getElementById('txtfec_act_'+mat_cam[7]).value=="0000-00-00"){
				mostrarFechaActividad(mat_cam[7]);
				while(document.getElementById('txtfec_act_'+mat_cam[7]).value=="0000-00-00"){
					fecha=prompt("Fecha en que realizó la Valoración",mat_cam[5]);
					if(fecha){
						if(validar_fecha(fecha)){
							document.getElementById('txtfec_act_'+mat_cam[7]).value=fecha;
						}else{
							alert("Verifique la fecha");
						}
					}
				}
			}
			campo+=document.getElementById('txtfec_act_'+mat_cam[7]).value+";";
			$cambio_nota=false;
			if(mat_cam[6]!=""){
				if(valor!=objeto.title){
					$cambio_nota=true;
				}
			}
			$.ajax({
				url: "page.php?p="+pagina,
				type: "POST",
				data:'tabla='+tabla+'&campo='+campo+'&valor='+valor+'&def='+def+'&por_acu='+por_acu,
				async:false,
				success: function(){
					if(valor!=""){
						if(objeto.className == "table-td-empty"){
							objeto.classList.remove("table-td-empty");
						}
					}else{
						objeto.classList.add("table-td-empty");
					}
					objeto.title=valor;
				},
			    error: function (jqXHR, exception) {
			        var msg = '';
			        if (jqXHR.status === 0) {
			            msg = 'No hay conexion.\n Verifique su Internet.';
			        } else if (jqXHR.status == 404) {
			            msg = 'No se encontro la página';
			        } else if (jqXHR.status == 500) {
			            msg = 'Error Interno en el servidor.';
			        } else if (exception === 'parsererror') {
			            msg = 'Requested JSON parse failed.';
			        } else if (exception === 'timeout') {
			            msg = 'Ha superado el limite de tiempo.';
			        } else if (exception === 'abort') {
			            msg = 'Abortado.';
			        } else {
			            msg = 'Error desconocido.\n' + jqXHR.responseText;
			        }
			        alert(msg);
			    }
			});
			

		}else{
			campo+=document.getElementById('txtfec_act_'+mat_cam[7]).value+";";
			$cambio_nota=false;

			if(objeto.title!=""){
				$.ajax({
					url: "page.php?p="+pagina_eliminar,
					type: "POST",
					data:'tabla='+tabla+'&campo='+campo+'&valor='+valor+'&def='+def+'&por_acu='+por_acu,
					success: function(){
						objeto.classList.add("table-td-empty");
						objeto.title="";
					}
				});
			}
		}
		
		if($cambio_nota){
			mostrar_contenedor_cam_nota(tabla,campo,valor,pagina_cambios);
		}
	}
}

function mostrar_contenedor_cam_nota(tabla,campo,valor,pagina_cambios){
	document.getElementById('txttab').value=tabla;
	document.getElementById('txtcam').value=campo;
	document.getElementById('txtval').value=valor;
	document.getElementById('txtpagina').value=pagina_cambios;
	document.getElementById('contenedor_cam_nota').style="visibility: visible;";
}

function mostrar_contenedor_jus_aus(cod_est, nom_est){
	tip=document.getElementById('tip_' + cod_est).value;
	mot=document.getElementById('mot_' + cod_est).value;
	fec_has=document.getElementById('fec_has_' + cod_est).value;
	document.getElementById('txtcod_est').value=cod_est;
	document.getElementById('txtest').value=nom_est;
	fec=document.getElementById('txtfec').value;
	hor=document.getElementById('txthor').value;
	if(tip=="2"){
		document.getElementById('li_otro2').style="display: block;";
		document.getElementById('txtmot2').value = "Otro";
		document.getElementById('txtotro2').value = mot;
	}else{
		if(tip!="0"){
			document.getElementById('txtmot2').value = mot;
		}
	}
	if(hor==0){
		document.getElementById('li_hasta').style="display: block;";
		if(fec_has==''){
			document.getElementById('txthas').value = fec;
		}else{
			document.getElementById('txthas').value = fec_has;			
		}
	}
	document.getElementById('contenedor_jus_aus').style="visibility: visible;";
}

function mostrar_otro(opcion){
	if(opcion=="Otro"){
		document.getElementById('li_otro').style="visibility: visible;";
		document.getElementById('txtotro').focus();
	}else{
		document.getElementById('li_otro').style="visibility: hidden;";
	}
}

function mostrar_otro2(opcion){
	if(opcion=="Otro"){
		document.getElementById('li_otro2').style="display: block;";
		document.getElementById('txtotro2').focus();
	}else{
		document.getElementById('li_otro2').style="display: none;";
	}
}

function mostrar_rango(opcion){
	if((opcion=="")||(opcion=="P")||(opcion=="B")){
		document.getElementById('li_ran').style="display: block;";
		document.getElementById('txtran').focus();
	}else{
		document.getElementById('li_ran').style="display: none;";
	}
}

function guardar_cambio_nota()
{
	tabla=document.getElementById('txttab').value;
	campo=document.getElementById('txtcam').value;
	valor=document.getElementById('txtval').value;
	pagina=document.getElementById('txtpagina').value;
	causa=document.getElementById('txtmot').value;
	otro=document.getElementById('txtotro').value;
	if(causa==""){
		alert("Seleccione el motivo del cambio");
		document.getElementById('txtmot').focus();
		return;
	}else{
		if(causa!="Otro"){
			campo+=causa + ";";
		}else{
			if(otro!=""){
				campo+=otro + ";";
			}else{
				alert("Digite el motivo del cambio");
				document.getElementById('txtotro').focus();
				return;
			}
		}
	}
	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'tabla='+tabla+'&campo='+campo+'&valor='+valor,
		success: function(){
			objeto.title=valor;
		},
	    error: function (jqXHR, exception) {
	        var msg = '';
	        if (jqXHR.status === 0) {
	            msg = 'No hay conexion.\n Verifique su Internet.';
	        } else if (jqXHR.status == 404) {
	            msg = 'No se encontro la página';
	        } else if (jqXHR.status == 500) {
	            msg = 'Error Interno en el servidor.';
	        } else if (exception === 'parsererror') {
	            msg = 'Requested JSON parse failed.';
	        } else if (exception === 'timeout') {
	            msg = 'Ha superado el limite de tiempo.';
	        } else if (exception === 'abort') {
	            msg = 'Abortado.';
	        } else {
	            msg = 'Error desconocido.\n' + jqXHR.responseText;
	        }
	        alert(msg);
	    }
	});
	ocultar_contenedor_cam_nota();
}

function ocultar_contenedor_cam_nota(){
	document.getElementById('txttab').value="";
	document.getElementById('txtcam').value="";
	document.getElementById('txtval').value="";
	document.getElementById('txtmot').value="";
	document.getElementById('txtotro').value="";
	document.getElementById('li_otro').style="visibility: hidden;";
	document.getElementById('contenedor_cam_nota').style="visibility: hidden;";
}

function guardar_justificacion(pagina)
{
	gru=document.getElementById('txtgru').value;
	asi=document.getElementById('txtasi').value;
	per=document.getElementById('txtper').value;
	fec=document.getElementById('txtfec').value;
	hor=document.getElementById('txthor').value;
	hor_fin=document.getElementById('cbohor_fin').value;
	cod_est=document.getElementById('txtcod_est').value;
	causa=document.getElementById('txtmot2').value;
	otro=document.getElementById('txtotro2').value;
	campo= per + ';' + fec + ';' + cod_est + ';' + hor + ';' + hor_fin + ';';
	document.getElementById('tip_' + cod_est).value = "0";
	document.getElementById('mot_' + cod_est).value = "";
	document.getElementById('fec_has_' + cod_est).value = "";
	if(causa==""){
		alert("Seleccione el motivo");
		document.getElementById('txtmot2').focus();
		return;
	}else{
		if(causa!="Otro"){
			campo+=causa + ";1;";
			document.getElementById('tip_' + cod_est).value = "1";
			document.getElementById('mot_' + cod_est).value = causa;
		}else{
			if(otro!=""){
				campo+=otro + ";2;";
				document.getElementById('tip_' + cod_est).value = "2";
				document.getElementById('mot_' + cod_est).value = otro;
			}else{
				alert("Digite el motivo");
				document.getElementById('txtotro2').focus();
				return;
			}
		}
	}
	if(document.getElementById('li_hasta').style.display=='block'){
		if(document.getElementById('txthas').value<fec){
			alert("Seleccione una fecha posterior");
			document.getElementById('txthas').focus();
			return;
		}
		fec_has=document.getElementById('txthas').value;
		campo+=fec_has + ";";
		document.getElementById('fec_has_' + cod_est).value = fec_has;
	}else{
		campo+=";";
	}
	campo+= gru + ";" + asi + ";";
	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'campo='+campo,
		success: function(){
			document.getElementById('col7_' + cod_est).style.display='inline-block';
		},
	    error: function (jqXHR, exception) {
	        var msg = '';
	        if (jqXHR.status === 0) {
	            msg = 'No hay conexion.\n Verifique su Internet.';
	        } else if (jqXHR.status == 404) {
	            msg = 'No se encontro la página';
	        } else if (jqXHR.status == 500) {
	            msg = 'Error Interno en el servidor.';
	        } else if (exception === 'parsererror') {
	            msg = 'Requested JSON parse failed.';
	        } else if (exception === 'timeout') {
	            msg = 'Ha superado el limite de tiempo.';
	        } else if (exception === 'abort') {
	            msg = 'Abortado.';
	        } else {
	            msg = 'Error desconocido.\n' + jqXHR.responseText;
	        }
	        alert(msg);
	    }
	});
	
	ocultar_contenedor_jus_aus();
}

function eliminar_justificacion(pagina, mensaje)
{
	if(confirm(mensaje)){
		per=document.getElementById('txtper').value;
		fec=document.getElementById('txtfec').value;
		hor=document.getElementById('txthor').value;
		hor_fin=document.getElementById('cbohor_fin').value;
		cod_est=document.getElementById('txtcod_est').value;
		fec_has = document.getElementById('fec_has_' + cod_est).value;
		campo= per + ';' + fec + ';' + cod_est + ';' + hor + ';' + hor_fin + ';' + fec_has + ';';

		$.ajax({
			url: "page.php?p="+pagina,
			type: "POST",
			data:'campo='+campo,
			success: function(){
				document.getElementById('col7_' + cod_est).style.display='none';
				document.getElementById('tip_' + cod_est).value = "0";
				document.getElementById('mot_' + cod_est).value = "";
				document.getElementById('fec_has_' + cod_est).value = "";
			},
		    error: function (jqXHR, exception) {
		        var msg = '';
		        if (jqXHR.status === 0) {
		            msg = 'No hay conexion.\n Verifique su Internet.';
		        } else if (jqXHR.status == 404) {
		            msg = 'No se encontro la página';
		        } else if (jqXHR.status == 500) {
		            msg = 'Error Interno en el servidor.';
		        } else if (exception === 'parsererror') {
		            msg = 'Requested JSON parse failed.';
		        } else if (exception === 'timeout') {
		            msg = 'Ha superado el limite de tiempo.';
		        } else if (exception === 'abort') {
		            msg = 'Abortado.';
		        } else {
		            msg = 'Error desconocido.\n' + jqXHR.responseText;
		        }
		        alert(msg);
		    }
		});
		
		ocultar_contenedor_jus_aus();
	}
}

function ocultar_contenedor_jus_aus(){
	document.getElementById('contenedor_jus_aus').style="visibility: hidden;";
	document.getElementById('li_otro2').style="display: none;";
	document.getElementById('li_hasta').style="display: none;";
	document.getElementById('txtcod_est').value="";
	document.getElementById('txtest').value="";
	document.getElementById('txtmot2').value="";
	document.getElementById('txtotro2').value="";
}

function marcar_recuperacion(campo){
	mat_cam=campo.split(";");
	asi=mat_cam[2];
	cod_est =mat_cam[3];
	if(document.getElementById('chkrec' + asi + '_' + cod_est).checked){
		campo = campo + "1;";
	}else{
		campo = campo + "0;";
	}
	$.ajax({
		url: "consulta_mar_rec.php",
		type: "POST",
		data:'campo='+campo,
		success: function(){
			//document.getElementById('txtval_not_'+mat_cam[4]+"_"+mat_cam[3]).value=valor;
		}
	});
}

function grabar_Nota_Definitiva(pagina,pagina2,objeto,tabla,campo) {

	mat_cam=campo.split(";");
	var valor=objeto.innerHTML;
	valor=valor.replaceAll("<br>","");
	valor=valor.replaceAll(",",".");
	objeto.innerHTML=valor;
	if(valor!=""){
		if(!validar_numero(valor)){
			alert("Sólo puede digitar números!");
			objeto.innerHTML=mat_cam[4];
			return;
		}
		if((valor<1)||(valor>5)){
			alert("Digite un número entre 1 y 5");
			objeto.innerHTML=mat_cam[4];
			return;	
		}
		asi=mat_cam[2];
		cod_est =mat_cam[3];
		if(document.getElementById('chkrec' + asi + '_' + cod_est)){
			if(document.getElementById('chkrec' + asi + '_' + cod_est).checked){
				campo = campo + "1;";
			}else{
				campo = campo + "0;";
			}
		}
		$.ajax({
			url: "page.php?p="+pagina,
			type: "POST",
			data:'tabla='+tabla+'&campo='+campo+'&valor='+valor,
			success: function(){
				//document.getElementById('txtval_not_'+mat_cam[4]+"_"+mat_cam[3]).value=valor;
			}
		});
	}else{
		$.ajax({
			url: "consulta_val_fin_bor.php",
			type: "POST",
			data:'tabla='+tabla+'&campo='+campo+'&valor='+valor,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.nota!=""){
					objeto.innerHTML = respuesta.nota;
				}
			}
		});
		
	}
}

function grabar_frase(pagina,objeto,tabla,campo,indice) {

	mat_cam=campo.split(";");
	switch (indice){
		case "0":
			var valor=objeto.innerHTML;
			valor=valor.replaceAll("<br>","");
			objeto.innerHTML=valor;
			break;
		default:
			if(document.getElementById(objeto.id).checked){
				valor="1";
			}else{
				valor="";
			}
			break;
	}
	if(mat_cam[1]=='11'){
		if(indice=="2"){
			if(valor==""){
				if(!confirm("Advertencia!! \n\n Este estudiante ya había sido promovido y será eliminado de la base de datos de egresados.\n\n ¿Desea Continuar?")){
					valor="1";
					document.getElementById(objeto.id).checked=true;
					return;
				}
			}
		}
	}
	campo+=indice + ";";
	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'tabla='+tabla+'&campo='+campo+'&valor='+valor,
		success: function(){
			//document.getElementById('txtval_not_'+mat_cam[4]+"_"+mat_cam[3]).value=valor;
		}
	});
}

function grabar_documento(pagina,objeto,tabla,campo) {
	if(document.getElementById(objeto.id).checked){
		valor="1";
	}else{
		valor="";
	}
	$.ajax({
		url: "page.php?p="+pagina,
		type: "POST",
		data:'tabla='+tabla+'&campo='+campo+'&valor='+valor,
		success: function(){
			//document.getElementById('txtval_not_'+mat_cam[4]+"_"+mat_cam[3]).value=valor;
		}
	});
}

function grabar_documento_columna(objeto,tabla,campo){
	if(document.getElementById(objeto.id).checked){
		valor="1";
	}else{
		valor="";
	}
	$.ajax({
		url: "consulta_asi_doc_mat.php",
		type: "POST",
		data:"tabla="+tabla+"&campo="+campo+"&valor="+valor,
		dataType:"json",
		success: function(respuesta){
			//alert("Hola");
			if(respuesta.codigos!=""){

				datos=respuesta.codigos;
				mat_datos=datos.split(";");
				
				mat_cam=campo.split(";");
				for(i=0;i<mat_datos.length;i++){
					if(valor=='1'){
						document.getElementById("chk" + mat_cam[0] + "_" + mat_datos[i]).checked=true;
					}else{
						document.getElementById("chk" + mat_cam[0] + "_" + mat_datos[i]).checked=false;
					}
				}
						
			}
			
		}
	});
}

function hermano_crear() 
{
	

	num=document.getElementById('txtcon').value; 

	/*alert(num);*/
	fi = document.getElementById('detalle1'); 

	contenedor = document.createElement('ul');
	fi.appendChild(contenedor);

	contenedor = document.createElement('li');
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtcod_her'+ num;
	ele.name = 'txtcod_her'+ num; 
	ele.placeholder = '0000';
	ele.style ='width:10%;';
	ele.addEventListener("blur", function(){CargarNombreHermano(this.value, this.id)},false);
	contenedor.appendChild(ele); 

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.name = 'txtnom_her'+num; 
	ele.id = 'txtnom_her'+num; 
	ele.readOnly=true;
	ele.style ='width:50%;';
	contenedor.appendChild(ele); 

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.name = 'txtgru_her'+num; 
	ele.id = 'txtgru_her'+num; 
	ele.readOnly=true;
	ele.style ='width:10%;';
	contenedor.appendChild(ele); 
	
	num++;
	contador_hermanos(num);
}

function contador_hermanos(numero) {
	document.getElementById("txtcon").value=numero;
}

function cargarPeriodos(ano, ano_act, per_act){
	if(ano!=ano_act){
		ele=document.getElementById('cboperiodo');
		for(i = ele.options.length - 1 ; i >= 0 ; i--)
	    {
	        ele.remove(i);
	    }
		for(i=1;i<=4;i++){
			opt = document.createElement('option');
			opt.value=i;
			opt.text=i + "° período";
			ele.appendChild(opt);
		}
	}else{
		ele=document.getElementById('cboperiodo');
		for(i = ele.options.length - 1 ; i >= 0 ; i--)
	    {
	        ele.remove(i);
	    }
		for(i=1;i<=per_act;i++){
			opt = document.createElement('option');
			opt.value=i;
			opt.text=i + "° período";
			ele.appendChild(opt);
		}
	}
}

function OtroMotivo(motivo){
	if(motivo=='12'){
		document.getElementById('lblotro').style='visibility: visible;';
		document.getElementById('txtotro').style='visibility: visible;';
		document.getElementById('txtotro').focus();
	}else{
		document.getElementById('lblotro').style='visibility: hidden;';
		document.getElementById('txtotro').style='visibility: hidden;';
		document.getElementById('txtotro').value="";		
	}
}

function estudio_crear(mat_tip) 
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	fi = document.getElementById('detalle1'); 

	contenedor = document.createElement('li');
	fi.appendChild(contenedor);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'txttip' + num; 
	ele.id    = 'txttip' + num;  
	ele.style = 'width:15%;';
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

	res_tip = mat_tip.split(";");
	for(i=0;i<(res_tip.length-1);i++){
		opt1 = document.createElement('option');
		opt1.value=res_tip[i];
		opt1.title=res_tip[i];
		opt1.text=res_tip[i];
		ele.appendChild(opt1);
	}

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtest'+ num;
	ele.name = 'txtest'+ num; 
	ele.style ='width:45%;';
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'text';
	ele.id = 'txtins'+ num;
	ele.name = 'txtins'+ num;
	ele.style ='width:35%;';
	contenedor.appendChild(ele); 

	num++;
	contador_estudios(num);
}

function contador_estudios(numero) {
	document.getElementById('txtcon').value=numero;
}

function mostrar_texto(texto){
	alert(texto);
}

function abrir_opcion_formulario(pag,cp,op,id){
	window.location.href = 'page.php?p='+pag+'&cp='+cp+'&op='+op+'&id='+id;
}

function mostrar_ocultar_compromiso() 
{
	if(document.getElementById('chktie_com').checked){
		document.getElementById('compromiso').style="display: block;";
		document.getElementById('txtcom').setAttribute("required", "");
		document.getElementById('txtcom').required=true;
		document.getElementById('txtfec_cum_com').setAttribute("required", "");
		document.getElementById('txtfec_cum_com').required=true;
		document.getElementById('txtcom').focus();
	}else{
		document.getElementById('txtcom').setAttribute("required", "");
		document.getElementById('txtcom').required=false;
		document.getElementById('txtfec_cum_com').setAttribute("required", "");
		document.getElementById('txtfec_cum_com').required=false;
		document.getElementById('compromiso').style="display: none;";
	}
}

function mostrar_ocultar_datos_accidente() 
{
	if(document.getElementById('chkinc').checked){
		document.getElementById('div_inc').style="display: block;";
		document.getElementById('txthor_inc').setAttribute("required", "");
		document.getElementById('txthor_inc').required=true;
		document.getElementById('txtlug_inc').setAttribute("required", "");
		document.getElementById('txtlug_inc').required=true;
		document.getElementById('txtdoc_res').setAttribute("required", "");
		document.getElementById('txtdoc_res').required=true;
		document.getElementById('txtcom').focus();
	}else{
		document.getElementById('txthor_inc').setAttribute("required", "");
		document.getElementById('txthor_inc').required=false;
		document.getElementById('txtlug_inc').setAttribute("required", "");
		document.getElementById('txtlug_inc').required=false;
		document.getElementById('txtlug_inc').value="";
		document.getElementById('txtdoc_res').setAttribute("required", "");
		document.getElementById('txtdoc_res').required=false;
		document.getElementById('txtdoc_res').value="";
		document.getElementById('div_inc').style="display: none;";
	}
}

function impresion_crear(mat_tip) 
{
	var contador=document.getElementById('txtcon');
	num= contador.value;
	fi = document.getElementById('impresion'); 

	contenedor = document.createElement('li');
	fi.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.innerHTML ='Situación Acompañada '+ nue_num;
	contenedor.appendChild(ele); 

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'txtcla' + num; 
	ele.id    = 'txtcla' + num;  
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

	res_tip = mat_tip.split(";");
	for(i=0;i<(res_tip.length-1);i++){
		opt1 = document.createElement('option');
		opt1.value=res_tip[i];
		opt1.title=res_tip[i];
		opt1.text=res_tip[i];
		ele.appendChild(opt1);
	}

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk'+num; 
	ele.id = 'chk'+num;
	ele.value = '1'; 
	ele.checked=true;
	ele.title='Al desactivar esta casilla no se incluirá este registro'
	ele.style ='width:5%;';
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num);  
	lbl.title='Al desactivar esta casilla no se incluirá este registro'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele); 

	num++;
	contador_impresion(num);
}

function contador_impresion(numero) {
	document.getElementById('txtcon').value=numero;
}

function incluir_campo_crear() 
{
	var contador=document.getElementById('txtcon_inc');
	num= contador.value;

	fi = document.getElementById('campos_listado'); 

	contenedor = document.createElement('li');
	contenedor.id    = 'li_campos_listado' + num;
	contenedor.title    = 'li_campos_listado' + num;
	fi.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.id = 'lblinc_cam_' + num;
	ele.innerHTML ='Campo '+ nue_num + ':';
	contenedor.appendChild(ele); 

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboinc_cat_' + num; 
	ele.id    = 'cboinc_cat_' + num;
	ele.title    = 'cboinc_cat_' + num;
	ele.style = 'width:20%;';
	ele.addEventListener("change", function(){cargaTitulos_incluir(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.title='Seleccione una opción';
	opt1.text='...';
	ele.appendChild(opt1);

	var res_tip= new Array('Datos Estudiante','Datos del Padre','Datos de la Madre','Datos del Responsable de Pagos','Datos del Acudiente','Historia Clínica');
	var cam_enc= new Array('m10t','m12t','m13t','m11t','m11t_1','m15t');

	for(i=0;i<(res_tip.length);i++){
		opt1 = document.createElement('option');
		opt1.value=cam_enc[i];
		opt1.title=res_tip[i];
		opt1.text=res_tip[i];
		ele.appendChild(opt1);
	}

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboinc_cam_' + num; 
	ele.id    = 'cboinc_cam_' + num;
	ele.title    = 'cboinc_cam_' + num;
	ele.style = 'width:20%;';
	ele.addEventListener("change", function(){cargaAnchoCampo_incluir(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.text='...';
	ele.appendChild(opt1);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboinc_cam_ope' + num; 
	ele.id    = 'cboinc_cam_ope' + num;
	ele.style = 'width:7%;';
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.title='Seleccione una opción';
	opt1.text='...';
	ele.appendChild(opt1);

	var res_tip= new Array('contiene','=','<','<=','>','>=','!=');

	for(i=0;i<(res_tip.length);i++){
		opt1 = document.createElement('option');
		opt1.value=res_tip[i];
		opt1.text=res_tip[i];
		ele.appendChild(opt1);
	}

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtinc_cam_texto'+ num;
	ele.name = 'txtinc_cam_texto'+ num; 
	ele.style ='width:20%;';
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'hidden'; 
	ele.id = 'txtanc_cam'+ num;
	ele.name = 'txtanc_cam'+ num; 
	ele.style ='width:5%;';
	contenedor.appendChild(ele);

	num++;
	contador_incluir_campo(num);
}

function contador_incluir_campo(numero) {
	document.getElementById('txtcon_inc').value=numero;
}

function verificar_calendario_dias(id_fec, fec_ant_cal){
	/*fec='txtfec' + id_fec;
	alert("id_fec = " + id_fec  + " Fecha = " + fec_ant_cal  + " fec = " + fec);
	*/
	fec=document.getElementById('txtfec' + id_fec).value;
	
	if(fec>=fec_ant_cal){
		document.getElementById('lblchkinc_cal' + id_fec).style = 'visibility: visible;';
	}else{
		document.getElementById('chkinc_cal' + id_fec).checked = false;
		document.getElementById('lblchkinc_cal' + id_fec).style = 'visibility: hidden;';
	}
}

function cambiar_grupo_calendario(idSelectOrigen,mes_act,pagina)
{
	grupo=document.getElementById(idSelectOrigen).value;
	cp=grupo + ";";
	window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
}

function cambiar_horario(pagina){
	gru=document.getElementById('cbogrupos').value;
	var rates = document.getElementsByName('opttip');
	if(rates[0].checked){
        rate_value = rates[0].value;
    }
    if(rates[1].checked){
        rate_value = rates[1].value;
    }
    cp=gru + ";" + rate_value  + ";";
    if(document.getElementById('txtfec_hor')){
		cp = cp + document.getElementById('txtfec_hor').value  + ";";
    }
    if(document.getElementById('chkbus_ree')){
    	if(document.getElementById('chkbus_ree').checked){
			cp = cp + "1;";
		}else{
			cp = cp + "0;";
		}
    }
    window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
}


function cambiar_grupo_mapa(idSelectOrigen,pagina)
{
	grupo=document.getElementById(idSelectOrigen).value;
	cp=grupo + ";";
	window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
}

function mostrar_actividades_calendario(gru, fec, fec_mos, ced_mae, mes_act, pagina, fec_act){
	cp=gru + ";" + fec;
	$.ajax({
		type:"POST",
		url:"consulta_act_gru.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.mat_act!="")||(respuesta.mat_avi!="")){

				fi_contenedor = document.getElementById('contenedor_act_cal');

				fi = document.createElement('div');
				fi.id = 'act_cal';
				fi.classList.add('Modal_60');
				fi_contenedor.appendChild(fi);

				contenedor = document.createElement('div');
				contenedor.id = 'encabezado';
				contenedor.style ='display: inline-block; width: 95%; text-align:right;';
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

				if(respuesta.mat_act!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'encabezado';
					fi.appendChild(contenedor);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block;';
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/tarea1.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);

					ele1.appendChild(document.createTextNode(' Tareas o Evaluaciones '));
					
					contenedor.appendChild(ele1);

					contenedor = document.createElement('div');
					contenedor.id = 'actividades1';
					contenedor.style ='padding:10px;color: #000;font-size:0.8em;';
					fi.appendChild(contenedor);

					mat_act=respuesta.mat_act.split("~");
					ult_are="";
					for(i=0;i<(mat_act.length-1);i++){
						contenedor1 = document.createElement('ul');
						contenedor1.id = 'reg_act';
						contenedor1.style ='border:solid #ccc;border-width:0 1px 1px 0;';
						contenedor.appendChild(contenedor1);

						reg_act=mat_act[i].split(";");
						let nombre_archivo = reg_act[7];
						if(reg_act[6]=='1'){
							if(ult_are!=reg_act[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_act[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_act[5];
							}
						}else{
							if(ult_are!=reg_act[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_act[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_act[5];
							}
						}
						contenedor2 = document.createElement('li');
						contenedor2.style ='display: block; background:#E6EAB0; font-weight: bold;';
						contenedor2.appendChild(document.createTextNode(reg_act[0]));
						contenedor1.appendChild(contenedor2);

						if((ced_mae==reg_act[2])&&(fec>fec_act)){
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: inline-block; width: 90%';
							contenedor3.appendChild(document.createTextNode(reg_act[1] + " (creado el " + reg_act[3] + ")"));
							contenedor1.appendChild(contenedor3);

							ele = document.createElement("img");
							ele.setAttribute("src", "img/mal.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.title ='Eliminar Actividad';
							ele.style ='display: inline-block';
							ele.id=reg_act[4];
							ele.addEventListener("click", function(){eliminar_actividad_calendario(this.id, gru, mes_act, pagina)},false);
							contenedor1.appendChild(ele);
						}else{
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: block;';
							contenedor3.appendChild(document.createTextNode(reg_act[1] + " (creado el " + reg_act[3] + ")"));
							contenedor1.appendChild(contenedor3);
						}
						if(nombre_archivo!=''){
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: inline-block; width: 100%; background: #D7D7D7; color: #00486A; text-align: right;';
							contenedor3.id=reg_act[4];
							contenedor3.appendChild(document.createTextNode("Archivo Adjunto : " + nombre_archivo));
							contenedor3.addEventListener("click", function(){descargar_adjunto(this.id, nombre_archivo)},false);
							contenedor1.appendChild(contenedor3);

							ele = document.createElement("img");
							ele.setAttribute("src", "img/adjunto.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.title ='Mostrar Adjunto :' + nombre_archivo;
							ele.style ='display: inline-block';
							ele.id=reg_act[4];
							ele.addEventListener("click", function(){descargar_adjunto(this.id, nombre_archivo)},false);
							contenedor3.appendChild(ele);
						}
					}
				}
				if(respuesta.mat_avi!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'encabezado';
					fi.appendChild(contenedor);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block;';
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/aviso1.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);

					ele1.appendChild(document.createTextNode(' Avisos o Recordatorios '));
					
					contenedor.appendChild(ele1);

					contenedor = document.createElement('div');
					contenedor.id = 'actividades2';
					contenedor.style ='padding:10px;color: #000;font-size:0.8em;';
					fi.appendChild(contenedor);

					mat_avi=respuesta.mat_avi.split("~");
					ult_asi="";
					ult_are="";
					for(i=0;i<(mat_avi.length-1);i++){
						contenedor1 = document.createElement('ul');
						contenedor1.id = 'reg_act';
						contenedor1.style ='border:solid #ccc;border-width:0 1px 1px 0;';
						contenedor.appendChild(contenedor1);

						reg_avi=mat_avi[i].split(";");
						let nombre_archivo = reg_avi[7];
						if(reg_avi[6]=='1'){
							if(ult_are!=reg_avi[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_avi[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_avi[5];
							}
						}else{
							if(ult_are!=reg_avi[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_avi[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_avi[5];
							}
						}
						if(ult_asi!=reg_avi[0]){
							contenedor2 = document.createElement('li');
							contenedor2.style ='display: block; background:#E6EAB0; font-weight: bold;';
							contenedor2.appendChild(document.createTextNode(reg_avi[0]));
							contenedor1.appendChild(contenedor2);
							ult_asi=reg_avi[0];
						}
						if((ced_mae==reg_avi[2])&&(fec>fec_act)){
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: inline-block; width: 90%';
							contenedor3.appendChild(document.createTextNode(reg_avi[1] + " (creado el " + reg_avi[3] + ")"));
							contenedor1.appendChild(contenedor3);

							ele = document.createElement("img");
							ele.setAttribute("src", "img/mal.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.title ='Eliminar Aviso';
							ele.style ='display: inline-block';
							ele.id=reg_avi[4];
							ele.addEventListener("click", function(){eliminar_actividad_calendario(this.id, gru, mes_act, pagina)},false);
							contenedor1.appendChild(ele);
						}else{
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: block;';
							contenedor3.appendChild(document.createTextNode(reg_avi[1] + " (creado el " + reg_avi[3] + ")"));
							contenedor1.appendChild(contenedor3);
						}
						if(nombre_archivo!=''){
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: inline-block; width: 100%; background: #D7D7D7; color: #00486A; text-align: right;';
							contenedor3.id=reg_avi[4];
							contenedor3.appendChild(document.createTextNode("Archivo Adjunto : " + nombre_archivo));
							contenedor3.addEventListener("click", function(){descargar_adjunto(this.id, nombre_archivo)},false);
							contenedor1.appendChild(contenedor3);

							ele = document.createElement("img");
							ele.setAttribute("src", "img/adjunto.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.title ='Mostrar Adjunto :' + nombre_archivo;
							ele.style ='display: inline-block';
							ele.id=reg_avi[4];
							ele.addEventListener("click", function(){descargar_adjunto(this.id, nombre_archivo)},false);
							contenedor3.appendChild(ele);
						}
					}
				}
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function descargar_adjunto(idActividad, nom_arc) {
	/*alert('id_actividad : ' + idActividad);
	alert('nom_arc : ' + encodeURIComponent(nom_arc));*/
	
    // Redirige a un controlador que sirve el archivo
    window.location.href =
        'consulta_des_adj.php?id=' + idActividad + '&na=' + encodeURIComponent(nom_arc);
}

function ocultar_actividades_calendario(){
	document.getElementById('contenedor_act_cal').style="visibility: hidden;";

	fi_contenedor = document.getElementById('contenedor_act_cal');
	fi = document.getElementById('act_cal');
  	fi_contenedor.removeChild(fi);
}

function eliminar_actividad_calendario(id_act, grupo, mes_act, pagina){
	if(confirm("¿Desea eliminar este registro?")){
		$.ajax({
			type:"POST",
			url:"consulta_eli_act_gru.php", 
			data:"id=" + id_act,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.eli_act!=""){
					/*alert(respuesta.eli_act);*/
					document.getElementById('contenedor_act_cal').style="visibility: hidden;";

					fi_contenedor = document.getElementById('contenedor_act_cal');
					fi = document.getElementById('act_cal');
				  	fi_contenedor.removeChild(fi);

					cp=grupo + ";";
					window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
				}
			}
		});		
	}
}

function crear_actividades_calendario(gru, valor_nivel, fec, fec_mos, ced_mae, mes_act, pagina, fec_ant_cal, adj_doc_cal=''){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 95%; text-align:right;';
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

	cp=gru + ";" + fec;
	$.ajax({
		type:"POST",
		url:"consulta_cre_act.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.cre_act!="")||(respuesta.mat_asi!="")){

				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtgru_act');
				ele.innerHTML = "Grupo";
				contenedor.appendChild(ele);

				ele = document.createElement('input'); 
				ele.type = 'text'; 
				ele.name = 'txtgru_act'; 
				ele.id = 'txtgru_act';
				ele.value = gru; 
				ele.readOnly=true;
				contenedor.appendChild(ele);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtasi_act');
				ele.innerHTML = "Asignatura";
				contenedor.appendChild(ele);

				ele       = document.createElement('select'); 
				ele.type  = 'select'; 
				ele.name  = 'txtasi_act'; 
				ele.id    = 'txtasi_act'; 
				ele.addEventListener("change", function(){verificar_opciones_calendario(this.id, gru, fec)},false); 
				contenedor.appendChild(ele);

				opt1 = document.createElement('option');
				opt1.value='';
				opt1.title='Seleccione una opción';
				opt1.text='Seleccione una opción';
				ele.appendChild(opt1);

				mat_asi=respuesta.mat_asi.split("~");
				for(i=0;i<(mat_asi.length-1);i++){
					reg_asi=mat_asi[i].split(";");
					opt1 = document.createElement('option');
					opt1.value=reg_asi[0];
					opt1.title=reg_asi[1];
					opt1.text=reg_asi[1];
					ele.appendChild(opt1);
				}

				if(((respuesta.cre_act=="1")&&(fec>=fec_ant_cal))||(valor_nivel<=0)){
					contenedor = document.createElement('div');
					contenedor.id = 'actividades';
					contenedor.style = "visibility : visible;";
					fi.appendChild(contenedor);

					contenedor1 = document.createElement('div');
					contenedor1.id = 'encabezado';
					contenedor.appendChild(contenedor1);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block;margin:0 15px;';
					contenedor1.appendChild(ele1);
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/tarea1.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);
					ele1.appendChild(document.createTextNode(' Crear Tarea o Evaluación '));

					if(adj_doc_cal!=''){
						ele = document.createElement("Label");
						ele.setAttribute("for",'txtfile_act');
						ele.innerHTML = "Archivo Adjunto";
						contenedor.appendChild(ele);

						ele = document.createElement('input'); 
						ele.type = 'file'; 
						ele.name = 'txtfile_act'; 
						ele.id = 'txtfile_act';
						ele.title = "Seleccione un archivo para enviar en la tarea";
						contenedor1.appendChild(ele);
					}

					ele = document.createElement('textarea');
					ele.style="width:95%;margin:0 15px;";
					ele.name = 'txtdes_act';
					ele.id = 'txtdes_act';
					ele.title = 'Digite aquí la descripción de la actividad';
					ele.placeholder = 'Descripción de la actividad';
					contenedor.appendChild(ele); 
				}else{
					contenedor = document.createElement('div');
					contenedor.id = 'actividades';
					contenedor.style = "visibility : hidden;";
					fi.appendChild(contenedor);
				}

				

				contenedor = document.createElement('div');
				contenedor.id = 'avisos';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('div');
				contenedor1.id = 'encabezado';
				contenedor1.style="display:inline-block;";
				contenedor.appendChild(contenedor1);

				ele1 = document.createElement('h2');
				ele1.style ='display: inline-block;margin:0 15px;';
				contenedor1.appendChild(ele1);

				ele = document.createElement("img");
				ele.setAttribute("src", "img/aviso1.png");
				ele.setAttribute("height", "25");
				ele.setAttribute("width", "25");
				ele.setAttribute("alt", "Img");
				ele.style ='display: inline-block;';
				ele1.appendChild(ele);

				ele1.appendChild(document.createTextNode(' Crear Aviso o Recordatorio '));

				if(adj_doc_cal!=''){
					ele = document.createElement("Label");
					ele.setAttribute("for",'txtfile_avi');
					ele.innerHTML = "Archivo Adjunto";
					contenedor.appendChild(ele);

					ele = document.createElement('input'); 
					ele.type = 'file'; 
					ele.name = 'txtfile_avi'; 
					ele.id = 'txtfile_avi';
					ele.title = "Seleccione un archivo para enviar en el aviso";
					contenedor1.appendChild(ele);
				}
				
				ele = document.createElement('textarea');
				ele.style="width:95%;margin:0 15px;";
				ele.name = 'txtdes_avi';
				ele.id = 'txtdes_avi';  
				ele.title = 'Digite aquí la descripción del Aviso o Recordatorio';
				ele.placeholder = 'Descripción del Aviso o Recordatorio';
				fi.appendChild(ele);

				contenedor = document.createElement('div');
				contenedor.id= 'div_button';
				contenedor.style="width:100%;padding:15px;text-align:center;";
				fi.appendChild(contenedor);

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btnguardar_act'; 
				ele.id = 'btnguardar_act';
				ele.value = 'Guardar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){guardar_actividad_calendario(gru, fec, mes_act, pagina)},false); 
				contenedor.appendChild(ele); 
			}
		},
		error: function (jqXHR, exception) {
	        var msg = '';
	        if (jqXHR.status === 0) {
	            msg = 'No hay conexion.\n Verifique su Internet.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
	        } else if (jqXHR.status == 404) {
	            msg = 'No se encontro la página***.\n' + jqXHR.responseText + '\n\n Reintente por favor!';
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
	    }
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function verificar_opciones_calendario(id, gru, fec){
	var opcion=document.getElementById(id).value;
	if(opcion=="0"){
		if(document.getElementById('txtdes_act')){
			document.getElementById('txtdes_act').value="";
			document.getElementById('actividades').style="visibility:hidden;";
		}

		contenedor=document.getElementById('avisos');

		ele = document.createElement("Label");
		ele.setAttribute("for",'chkact_gen');
		ele.id = 'lblact_gen';
		ele.style="display:inline-block;margin:0 15px;color:#000;"; 
		ele.innerHTML = "General";
		contenedor.appendChild(ele);

		ele = document.createElement('input'); 
		ele.type = 'checkbox'; 
		ele.name = 'chkact_gen';
		ele.id = 'chkact_gen'; 
		ele.value = '1';
		ele.style="display:inline-block;"; 
		ele.checked=false;
		ele.title='Al Activar esta casilla el aviso será GENERAL'
		contenedor.appendChild(ele);

		lbl = document.createElement('Label'); 
		lbl.setAttribute('for','chkact_gen');  
		lbl.title='Al Activar esta casilla el aviso será GENERAL'
		contenedor.appendChild(lbl);

		ele = document.createElement('span'); 
		lbl.appendChild(ele); 
	 }else{
	 	if(document.getElementById('chkact_gen')){
			contenedor=document.getElementById('avisos');
			ele = document.getElementById('chkact_gen');
			contenedor.removeChild(ele);

			ele = document.getElementById('lblact_gen');
			contenedor.removeChild(ele);
		}
		if(document.getElementById('txtdes_act')){
			document.getElementById('actividades').style="visibility:visible;";
		}else{
			cp=opcion + ";" + gru + ";" + fec + ";";
			$.ajax({
			type:"POST",
			url:"consulta_ver_agr_niv.php", 
			data:"cp=" + cp,
			dataType:"json",
			success: function(respuesta){
					if(respuesta.cre_act!=""){
						
						if(respuesta.cre_act=="1"){
							
							document.getElementById('actividades').style="visibility:visible;";
							contenedor=document.getElementById('actividades');

							contenedor1 = document.createElement('div');
							contenedor1.id = 'encabezado';
							contenedor.appendChild(contenedor1);

							ele1 = document.createElement('h2');
							ele1.style ='display: inline-block;margin:0 15px;';
							contenedor1.appendChild(ele1);
							
							ele = document.createElement("img");
							ele.setAttribute("src", "img/tarea1.png");
							ele.setAttribute("height", "25");
							ele.setAttribute("width", "25");
							ele.setAttribute("alt", "Img");
							ele.style ='display: inline-block;';
							ele1.appendChild(ele);
							ele1.appendChild(document.createTextNode(' Crear Tarea o Evaluación '));

							ele = document.createElement('textarea');
							ele.style="width:95%;margin:0 15px;";
							ele.name = 'txtdes_act';
							ele.id = 'txtdes_act';
							ele.title = 'Digite aquí la descripción de la actividad';
							ele.placeholder = 'Descripción de la actividad';
							contenedor.appendChild(ele); 

						}
					}
				}
			});	
		}
	 }
}

function guardar_actividad_calendario(gru, fec, mes_act, pagina){
	asi=document.getElementById('txtasi_act').value;
	if(asi==""){
		alert("Seleccione una asignatura");
		document.getElementById('txtasi_act').focus();
		return;
	}
	des_act="";
	if(document.getElementById('txtdes_act')){
		des_act=document.getElementById('txtdes_act').value;
	}
	des_act = des_act.replaceAll(";", ",");
	des_act = des_act.replaceAll("'", '"');
	des_avi=document.getElementById('txtdes_avi').value;
	des_avi = des_avi.replaceAll(";", ",");
	des_avi = des_avi.replaceAll("'", '"');
	if((des_act=="")&&(des_avi=="")){
		alert("Digite una descripción");
		return;
	}
	act_gen="";
	if(document.getElementById('chkact_gen')){
		if(document.getElementById('chkact_gen').checked){
			act_gen="1";
		}
	}
	cp=gru + ";" + fec + ";" + asi + ";" + des_act + ";" + des_avi + ";" + act_gen + ";";
	if(cp.indexOf("&")!==-1){
		console.log("CP : " + cp.indexOf("&"));
		cp=window.escape(cp);
	}

	document.getElementById('btnguardar_act').disabled = true;
	document.getElementById('btnguardar_act').value = "Guardando ...";

	// 🔹 USAR FormData
    let formData = new FormData();

    formData.append('gru', gru);
    formData.append('fec', fec);
    formData.append('asi', asi);
    formData.append('des_act', des_act);
    formData.append('des_avi', des_avi);
    formData.append('act_gen', act_gen);

    // 🔹 ARCHIVO (si existe)
    let fileInput = document.getElementById('txtfile_act');
    if(fileInput && fileInput.files.length > 0){
    	if(des_act==""){
			alert("Seleccionaste un archivo para una tarea pero no digitaste una descripción en la tarea.");
			return;
		}
        formData.append('archivo_act', fileInput.files[0]);
    }
    let fileInput2 = document.getElementById('txtfile_avi');
    if(fileInput2 && fileInput2.files.length > 0){
    	if(des_avi==""){
			alert("Seleccionaste un archivo para el recordatorio, pero no digitaste una descripción en el recordatorio.");
			return;
		}
        formData.append('archivo_avi', fileInput2.files[0]);
    }

	$.ajax({
		type:"POST",
		url:"consulta_cre_act_gua.php", 
		data: formData,
        contentType: false,   // OBLIGATORIO
        processData: false,   // OBLIGATORIO
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){
				switch (respuesta.cre_act){
					case "1":
					case "3":
					case "4":
					case "5":
					case "6":
						alert("Advertencia ! \n \n " + respuesta.error);
						break;
					case "2":
						alert("Felicitaciones ! \n \n Se ha guardado con éxito!");
						break;
				}
				document.getElementById('contenedor_act_cal').style="visibility: hidden;";

				fi_contenedor = document.getElementById('contenedor_act_cal');
				fi = document.getElementById('act_cal');
			  	fi_contenedor.removeChild(fi);

				cp=gru + ";";
				window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
			}
			document.getElementById('btnguardar_act').disabled = false;
			document.getElementById('btnguardar_act').value = "Guardar";
		}
	});		
}

function mostrar_actividades_calendario_docente(fec, fec_mos, ced_mae, mes_act, pagina, fec_act){
	cp=ced_mae + ";" + fec;
	$.ajax({
		type:"POST",
		url:"consulta_act_doc.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.mat_act!="")||(respuesta.mat_avi!="")){

				fi_contenedor = document.getElementById('contenedor_act_cal');

				fi = document.createElement('div');
				fi.id = 'act_cal';
				fi.classList.add('Modal_60');
				fi_contenedor.appendChild(fi);

				contenedor = document.createElement('div');
				contenedor.id = 'encabezado';
				contenedor.style ='display: inline-block; width: 95%; text-align:right;';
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

				if(respuesta.mat_act!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'encabezado';
					fi.appendChild(contenedor);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block;';
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/tarea1.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);

					ele1.appendChild(document.createTextNode(' Planeador '));
					
					contenedor.appendChild(ele1);

					contenedor = document.createElement('div');
					contenedor.id = 'actividades1';
					contenedor.style ='padding:10px;color: #000;font-size:0.8em;';
					fi.appendChild(contenedor);

					mat_act=respuesta.mat_act.split("~");
					ult_are="";
					for(i=0;i<(mat_act.length-1);i++){
						contenedor1 = document.createElement('ul');
						contenedor1.id = 'reg_act';
						contenedor1.style ='border:solid #ccc;border-width:0 1px 1px 0;';
						contenedor.appendChild(contenedor1);

						reg_act=mat_act[i].split(";");
						contenedor2 = document.createElement('li');
						contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
						contenedor2.appendChild(document.createTextNode("(" + reg_act[1] + ") " + reg_act[0]));
						contenedor1.appendChild(contenedor2);
					
						contenedor2 = document.createElement('li');
						contenedor2.style ='display: block; background:#E6EAB0; font-weight: bold;';
						contenedor2.appendChild(document.createTextNode("Indicador de Desempeño"));
						contenedor1.appendChild(contenedor2);

						contenedor3 = document.createElement('li');
						contenedor3.style ='display: block;';
						contenedor3.appendChild(document.createTextNode(reg_act[2]));
						contenedor1.appendChild(contenedor3);

						contenedor2 = document.createElement('li');
						contenedor2.style ='display: block; background:#E6EAB0; font-weight: bold;';
						contenedor2.appendChild(document.createTextNode("Actividad"));
						contenedor1.appendChild(contenedor2);

						contenedor3 = document.createElement('li');
						contenedor3.style ='display: block;';
						contenedor3.appendChild(document.createTextNode(reg_act[3]));
						contenedor1.appendChild(contenedor3);
					}
				}
				if(respuesta.mat_avi!=""){
					contenedor = document.createElement('div');
					contenedor.id = 'encabezado';
					fi.appendChild(contenedor);

					ele1 = document.createElement('h2');
					ele1.style ='display: inline-block;';
					
					ele = document.createElement("img");
					ele.setAttribute("src", "img/aviso1.png");
					ele.setAttribute("height", "25");
					ele.setAttribute("width", "25");
					ele.setAttribute("alt", "Img");
					ele.style ='display: inline-block;';
					ele1.appendChild(ele);

					ele1.appendChild(document.createTextNode(' Avisos o Recordatorios '));
					
					contenedor.appendChild(ele1);

					contenedor = document.createElement('div');
					contenedor.id = 'actividades2';
					contenedor.style ='padding:10px;color: #000;font-size:0.8em;';
					fi.appendChild(contenedor);

					mat_avi=respuesta.mat_avi.split("~");
					ult_asi="";
					ult_are="";
					for(i=0;i<(mat_avi.length-1);i++){
						contenedor1 = document.createElement('ul');
						contenedor1.id = 'reg_act';
						contenedor1.style ='border:solid #ccc;border-width:0 1px 1px 0;';
						contenedor.appendChild(contenedor1);

						reg_avi=mat_avi[i].split(";");
						if(reg_avi[6]=='1'){
							if(ult_are!=reg_avi[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_avi[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_avi[5];
							}
						}else{
							if(ult_are!=reg_avi[5]){
								contenedor2 = document.createElement('li');
								contenedor2.style ='display: block; background:#532900; font-weight: bold; color:#FFFFFF; text-align: center;';
								contenedor2.appendChild(document.createTextNode(reg_avi[5]));
								contenedor1.appendChild(contenedor2);
								ult_are=reg_avi[5];
							}
						}
						if(ult_asi!=reg_avi[0]){
							contenedor2 = document.createElement('li');
							contenedor2.style ='display: block; background:#E6EAB0; font-weight: bold;';
							contenedor2.appendChild(document.createTextNode(reg_avi[0]));
							contenedor1.appendChild(contenedor2);
							ult_asi=reg_avi[0];
						}
						if((ced_mae==reg_avi[2])&&(fec>=fec_act)){
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: inline-block; width: 90%';
							contenedor3.appendChild(document.createTextNode(reg_avi[1] + " (creado el " + reg_avi[3] + ")"));
							contenedor1.appendChild(contenedor3);

							ele = document.createElement("img");
							ele.setAttribute("src", "img/mal.png");
							ele.setAttribute("height", "20");
							ele.setAttribute("width", "20");
							ele.setAttribute("alt", "Img");
							ele.title ='Eliminar Aviso';
							ele.style ='display: inline-block';
							ele.id=reg_avi[4];
							ele.addEventListener("click", function(){eliminar_actividad_calendario_docente(this.id, ced_mae, mes_act, pagina)},false);
							contenedor1.appendChild(ele);
						}else{
							contenedor3 = document.createElement('li');
							contenedor3.style ='display: block;';
							contenedor3.appendChild(document.createTextNode(reg_avi[1] + " (creado el " + reg_avi[3] + ")"));
							contenedor1.appendChild(contenedor3);
						}
					}
				}
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function eliminar_actividad_calendario_docente(id_act, ced_mae, mes_act, pagina){
	if(confirm("¿Desea eliminar este registro?")){
		$.ajax({
			type:"POST",
			url:"consulta_eli_act_doc.php", 
			data:"id=" + id_act,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.eli_act!=""){
					/*alert(respuesta.eli_act);*/
					document.getElementById('contenedor_act_cal').style="visibility: hidden;";

					fi_contenedor = document.getElementById('contenedor_act_cal');
					fi = document.getElementById('act_cal');
				  	fi_contenedor.removeChild(fi);

					cp=ced_mae + ";";
					window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
				}
			}
		});		
	}
}

function crear_actividades_calendario_docente(fec, fec_mos, ced_mae, mes_act, pagina, fec_ant_cal){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 95%; text-align:right;';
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

	cp=fec + ";";
	$.ajax({
		type:"POST",
		url:"consulta_cre_act_doc.php",
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.cre_act!="")||(respuesta.mat_asi!="")){

				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtasi_act');
				ele.innerHTML = "Desde";
				contenedor.appendChild(ele);

				ele       = document.createElement('select'); 
				ele.type  = 'select'; 
				ele.name  = 'txtasi_act'; 
				ele.id    = 'txtasi_act'; 
				ele.addEventListener("change", function(){verificar_opciones_calendario_docente(this.id, fec)},false); 
				contenedor.appendChild(ele);

				opt1 = document.createElement('option');
				opt1.value='';
				opt1.title='Seleccione una opción';
				opt1.text='Seleccione una opción';
				ele.appendChild(opt1);

				mat_asi=respuesta.mat_asi.split("~");
				for(i=0;i<(mat_asi.length-1);i++){
					reg_asi=mat_asi[i].split(";");
					opt1 = document.createElement('option');
					opt1.value=reg_asi[0];
					opt1.title=reg_asi[1];
					opt1.text=reg_asi[1];
					ele.appendChild(opt1);
				}

				contenedor = document.createElement('div');
				contenedor.id = 'avisos';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('div');
				contenedor1.id = 'encabezado';
				contenedor1.style="display:inline-block;";
				contenedor.appendChild(contenedor1);

				ele1 = document.createElement('h2');
				ele1.style ='display: inline-block;margin:0 15px;';
				contenedor1.appendChild(ele1);

				ele = document.createElement("img");
				ele.setAttribute("src", "img/aviso1.png");
				ele.setAttribute("height", "25");
				ele.setAttribute("width", "25");
				ele.setAttribute("alt", "Img");
				ele.style ='display: inline-block;';
				ele1.appendChild(ele);

				ele1.appendChild(document.createTextNode(' Crear Aviso o Recordatorio '));
				
				ele = document.createElement('textarea');
				ele.style="width:95%;margin:0 15px;";
				ele.name = 'txtdes_avi';
				ele.id = 'txtdes_avi';  
				ele.title = 'Digite aquí la descripción del Aviso o Recordatorio';
				ele.placeholder = 'Descripción del Aviso o Recordatorio';
				fi.appendChild(ele);

				contenedor = document.createElement('div');
				contenedor.id= 'div_button';
				contenedor.style="width:100%;padding:15px;text-align:center;";
				fi.appendChild(contenedor);

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btnguardar_act'; 
				ele.id = 'btnguardar_act';
				ele.value = 'Guardar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){guardar_actividad_calendario_docente(fec, mes_act, pagina)},false); 
				contenedor.appendChild(ele); 
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function verificar_opciones_calendario_docente(id, fec){
	var opcion=document.getElementById(id).value;
	if(opcion=="0"){
		contenedor=document.getElementById('avisos');

		ele = document.createElement("Label");
		ele.setAttribute("for",'chkact_gen');
		ele.id = 'lblact_gen';
		ele.style="display:inline-block;margin:0 15px;color:#000;"; 
		ele.innerHTML = "General";
		contenedor.appendChild(ele);

		ele = document.createElement('input'); 
		ele.type = 'checkbox'; 
		ele.name = 'chkact_gen';
		ele.id = 'chkact_gen'; 
		ele.value = '1';
		ele.style="display:inline-block;"; 
		ele.checked=false;
		ele.title='Al Activar esta casilla el aviso será GENERAL'
		contenedor.appendChild(ele);

		lbl = document.createElement('Label'); 
		lbl.setAttribute('for','chkact_gen');  
		lbl.title='Al Activar esta casilla el aviso será GENERAL'
		contenedor.appendChild(lbl);

		ele = document.createElement('span'); 
		lbl.appendChild(ele);
	 }else{
	 	if(document.getElementById('chkact_gen')){
			contenedor=document.getElementById('avisos');
			ele = document.getElementById('chkact_gen');
			contenedor.removeChild(ele);

			ele = document.getElementById('lblact_gen');
			contenedor.removeChild(ele);
		}

	 }
}

function guardar_actividad_calendario_docente(fec, mes_act, pagina){
	asi=document.getElementById('txtasi_act').value;
	if(asi==""){
		alert("Seleccione una opción");
		document.getElementById('txtasi_act').focus();
		return;
	}
	des_avi=document.getElementById('txtdes_avi').value;
	des_avi = des_avi.replaceAll(";", ",");
	des_avi = des_avi.replaceAll("'", '"');
	if(des_avi==""){
		alert("Digite una descripción");
		document.getElementById('txtdes_avi').focus();
		return;
	}
	act_gen="";
	if(document.getElementById('chkact_gen')){
		if(document.getElementById('chkact_gen').checked){
			act_gen="1";
		}
	}
	cp=fec + ";" + asi + ";" + des_avi + ";" + act_gen + ";";
	if(cp.indexOf("&")!==-1){
		console.log("CP : " + cp.indexOf("&"));
		cp=window.escape(cp);
	}
	$.ajax({
		type:"POST",
		url:"consulta_cre_act_doc_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){
				if(respuesta.cre_act=="1"){
					alert("Advertencia ! \n \n No fue posible guardar la actividad, se supera el límite permitido por día.");
				}
				document.getElementById('contenedor_act_cal').style="visibility: hidden;";

				fi_contenedor = document.getElementById('contenedor_act_cal');
				fi = document.getElementById('act_cal');
			  	fi_contenedor.removeChild(fi);

				cp=";";
				window.location.href = 'page.php?p=' + pagina + '&cp=' + cp + '&m=' + mes_act;
			}
		}
	});			
}

function abrir_enlace_edad(pagina){
	var edad = prompt("Dígite la edad requerida");
	if ((edad != null)&&(edad!="")) {
		if(!isNaN(edad)){
			variable=edad + ";";
			window.location.href = 'page.php?p=' + pagina + '&cp='+ variable;
		}
	}
}

function abrir_pagina_edad(pagina){
	var edad = prompt("Dígite la edad requerida (cero(0) si desea descargar TODAS las edades)");
	if ((edad != null)&&(edad!="")) {
		if(!isNaN(edad)){
			variable=edad + ";";
			window.location.href = pagina + '?cp='+ variable;
		}
	}
}

function verificar_documentos_matricula(boton){
	can=document.getElementById('txtcan_doc').value;
	res_doc=1;
	for(i=0;i<can;i++){
		var elemento=document.getElementById('txtdes' + i);
		if(!elemento.checked){
			res_doc=0;
		}
	}
	if(res_doc==0){
		alert("Debe recibir todos los documentos");
		return;
	}else{
		can_vir=document.getElementById('txtcan_doc_vir').value;
		res_doc=1;
		for(i=0;i<can_vir;i++){
			if(document.getElementById("chknom_arc_" + i)){
				var elemento=document.getElementById("chknom_arc_" + i);
				if(document.getElementById("txtmot_rec_" + i).value!="-1"){
					if(!elemento.checked){
						if(document.getElementById("txtmot_rec_" + i).value==""){
							alert("Seleccione una opción");
							document.getElementById("txtmot_rec_" + i).focus();
							return;
						}
					}
				}else{
					if(document.getElementById("txtnom_arc_" + i).value==""){
						alert("Seleccione un archivo");
						document.getElementById("txtnom_arc_" + i).focus();
						return;
					}
				}
			}
		}
		if(res_doc==1){
			document.getElementById(boton).disabled=true;
			document.getElementById('contenedor_carga').style="visibility:visible;";
			document.frmdoc_mat.submit();
		}
	}
}

function enviar_solicitar_documentos(boton){
	can_vir=document.getElementById('txtcan_doc_vir').value;
	can_sel=0;
	for(i=0;i<can_vir;i++){
		if(document.getElementById("chknom_arc_" + i)){
			var elemento=document.getElementById("chknom_arc_" + i);
			if(elemento.checked){
				can_sel++;
			}
		}
	}
	if(can_sel==0){
		alert("Seleccione por lo menos un documento");
	}else{
		if(document.getElementById('txtfec_ent').value==''){
			alert("Digite la fecha de entrega");
			document.getElementById('txtfec_ent').focus();	
		}else{
			if(document.getElementById('txtfec_ent').value<document.getElementById('txtfec_act').value){
				alert("La fecha de entrega debe ser posterior a la fecha actual");
				document.getElementById('txtfec_ent').focus();	
			}else{
				document.getElementById(boton).disabled=true;
				document.getElementById('contenedor_carga').style="visibility:visible;";
				document.frmdoc_mat.submit();
			}
		}
	}
}

function mostrar_ocultar_val_asignatura(i){
	
	document.querySelectorAll('.cont_val_asignatura').forEach(function(div) {
    div.style.height = '0px';
    var enc = div.previousElementSibling;

    if (enc && enc.classList.contains('enc_asignatura')) {
        enc.style.backgroundColor = '';
        // 🔥 Buscar la imagen dentro del encabezado
        var img = enc.querySelector('img');

        if (img) {
            img.src = 'img/flecha_der.png'; // cambia aquí
        }
    }
	});
	var growDiv = document.getElementById('cont_val_asignatura_' + i);
  if (growDiv.clientHeight) {
    growDiv.style.height = 0;
  } else {
    var wrapper = document.getElementById('val_asignatura_' + i);
    growDiv.style.height = wrapper.clientHeight + "px";
    var encabezado = document.getElementById('enc_asignatura_' + i);
    encabezado.style.backgroundColor = "#E2E2E2";
    var element = document.getElementById("flecha_asignatura_" + i);
		if(element.getAttribute('src')=="img/flecha_der.png"){
			element.setAttribute("src", "img/flecha_abajo.png");
		}else{
			element.setAttribute("src", "img/flecha_der.png");
		}
  }
}

function mostrar_adaptaciones_curriculares(){
	document.getElementById('planeador_indicador').classList.remove("planeador_indicador_mostrar");
	document.getElementById('planeador_indicador').classList.add("planeador_indicador_ocultar");
	document.getElementById('planeador_adaptaciones').classList.remove("planeador_indicador_ocultar");
	document.getElementById('planeador_adaptaciones').classList.add("planeador_indicador_mostrar");
	can=document.getElementById('txtcon').value;
	for(i=0;i<can;i++){
		document.getElementById('planeador_indicador' + i).classList.remove("planeador_indicador_mostrar");
		document.getElementById('planeador_indicador' + i).classList.add("planeador_indicador_ocultar");
		document.getElementById('planeador_adaptaciones' + i).classList.remove("planeador_indicador_ocultar");
		document.getElementById('planeador_adaptaciones' + i).classList.add("planeador_indicador_mostrar");
	}
}

function ocultar_adaptaciones_indicadores(){
	document.getElementById('planeador_indicador').classList.remove("planeador_indicador_ocultar");
	document.getElementById('planeador_indicador').classList.add("planeador_indicador_mostrar");
	document.getElementById('planeador_adaptaciones').classList.remove("planeador_indicador_mostrar");
	document.getElementById('planeador_adaptaciones').classList.add("planeador_indicador_ocultar");
	can=document.getElementById('txtcon').value;
	for(i=0;i<can;i++){
		document.getElementById('planeador_indicador' + i).classList.remove("planeador_indicador_ocultar");
		document.getElementById('planeador_indicador' + i).classList.add("planeador_indicador_mostrar");
		document.getElementById('planeador_adaptaciones' + i).classList.remove("planeador_indicador_mostrar");
		document.getElementById('planeador_adaptaciones' + i).classList.add("planeador_indicador_ocultar");
	}
}

function guardar_planeador(){
	document.getElementById('planeador_indicador').classList.remove("planeador_indicador_ocultar");
	document.getElementById('planeador_indicador').classList.add("planeador_indicador_mostrar");
	document.getElementById('planeador_adaptaciones').classList.remove("planeador_indicador_mostrar");
	document.getElementById('planeador_adaptaciones').classList.add("planeador_indicador_ocultar");
	can=document.getElementById('txtcon').value;
	for(i=0;i<can;i++){
		document.getElementById('planeador_indicador' + i).classList.remove("planeador_indicador_ocultar");
		document.getElementById('planeador_indicador' + i).classList.add("planeador_indicador_mostrar");
		document.getElementById('planeador_adaptaciones' + i).classList.remove("planeador_indicador_mostrar");
		document.getElementById('planeador_adaptaciones' + i).classList.add("planeador_indicador_ocultar");
	}
	for(i=0;i<can;i++){
		if(document.getElementById('txtact' + i)){
			if(document.getElementById('txtact' + i).value==''){
				alert('Digite una actividad');
				document.getElementById('txtact' + i).focus();
				return;
			}
		}
	}
	document.frmdig_pla.submit();
}

function mostrar_reemplazos_horario(gru, valor_nivel, men_mos, dia, hora, ced_mae, pagina){
	cp=gru + ";" + dia + ";" + hora;
	document.getElementById('contenedor_carga').style = "visibility:visible;";
	$.ajax({
		type:"POST",
		url:"consulta_ree_gru.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			/*alert("hola");*/
			document.getElementById('contenedor_carga').style = "visibility:hidden;";
			fi_contenedor = document.getElementById('contenedor_act_cal');

			fi = document.createElement('div');
			fi.id = 'act_cal';
			fi.classList.add('Modal_60');
			fi_contenedor.appendChild(fi);

			contenedor = document.createElement('div');
			contenedor.id = 'encabezado';
			contenedor.style ='display: inline-block; width: 95%; text-align:right;';
			fi.appendChild(contenedor);

			ele1 = document.createElement('h3');
			ele1.appendChild(document.createTextNode("Grupo " + gru + ", " + men_mos + " " + hora + "° Hora"));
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
			if(respuesta.mat_act!=""){
				contenedor = document.createElement('div');
				contenedor.id = 'encabezado';
				fi.appendChild(contenedor);

				ele1 = document.createElement('h2');
				ele1.style ='display: inline-block;';
				
				ele = document.createElement("img");
				ele.setAttribute("src", "img/tarea1.png");
				ele.setAttribute("height", "25");
				ele.setAttribute("width", "25");
				ele.setAttribute("alt", "Img");
				ele.style ='display: inline-block;';
				ele1.appendChild(ele);

				ele1.appendChild(document.createTextNode(' Posibles Reemplazos '));
				
				contenedor.appendChild(ele1);

				contenedor = document.createElement('div');
				contenedor.id = 'actividades1';
				contenedor.style ='padding:10px;color: #000;font-size:0.8em;';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor1.style ='border:solid #ccc;border-width:0 1px 1px 0;';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor2.style ='display: inline-block; background:#E6EAB0; font-weight: bold; text-align: center; width: 40%;';
				contenedor2.appendChild(document.createTextNode("Maestro"));
				contenedor1.appendChild(contenedor2);

				contenedor2 = document.createElement('li');
				contenedor2.style ='display: inline-block; background:#E6EAB0; font-weight: bold; text-align: center; width: 10%;';
				contenedor2.appendChild(document.createTextNode("Reemplazos"));
				contenedor1.appendChild(contenedor2);

				contenedor2 = document.createElement('li');
				contenedor2.style ='display: inline-block; background:#E6EAB0; font-weight: bold; text-align: center; width: 45%;';
				contenedor2.appendChild(document.createTextNode("Citas Pendientes"));
				contenedor1.appendChild(contenedor2);

				contenedor2 = document.createElement('li');
				contenedor2.style ='display: block; width: 0%;';
				contenedor1.appendChild(contenedor2);

				mat_act=respuesta.mat_act.split("~");
				for(i=0;i<(mat_act.length-1);i++){
					reg_act=mat_act[i].split(";");
					contenedor3 = document.createElement('li');
					contenedor3.style ='display: inline-block; border:solid #ccc;border-width:0 1px 1px 0; width: 40%;';
					contenedor3.appendChild(document.createTextNode(reg_act[0]));
					contenedor1.appendChild(contenedor3);

					contenedor3 = document.createElement('li');
					contenedor3.style ='display: inline-block; border:solid #ccc;border-width:0 1px 1px 0; width: 10%;';
					contenedor3.appendChild(document.createTextNode(reg_act[1]));
					contenedor1.appendChild(contenedor3);

					contenedor3 = document.createElement('li');
					contenedor3.style ='display: inline-block; border:solid #ccc;border-width:0 1px 1px 0; width: 45%;';
					contenedor3.appendChild(document.createTextNode(reg_act[2]));
					contenedor1.appendChild(contenedor3);

					contenedor3 = document.createElement('li');
					contenedor3.style ='display: block; width: 0%;';
					contenedor1.appendChild(contenedor3);
				}
			}
			document.getElementById('contenedor_act_cal').style="visibility: visible;";
		},
	    error: function (jqXHR, exception) {
	        var msg = '';
	        if (jqXHR.status === 0) {
	            msg = 'No hay conexion.\n Verifique su Internet.';
	        } else if (jqXHR.status == 404) {
	            msg = 'No se encontro la página';
	        } else if (jqXHR.status == 500) {
	            msg = 'Error Interno en el servidor.';
	        } else if (exception === 'parsererror') {
	            msg = 'Requested JSON parse failed.';
	        } else if (exception === 'timeout') {
	            msg = 'Ha superado el limite de tiempo.';
	        } else if (exception === 'abort') {
	            msg = 'Abortado.';
	        } else {
	            msg = 'Error desconocido.\n' + jqXHR.responseText;
	        }
	        alert(msg);
	    }
	});
	
}

function crear_actividades_horario(gru, valor_nivel, men_mos, dia, hora, ced_mae, pagina, tip_hor){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 95%; text-align:right;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode("Grupo " + gru + ", " + men_mos + " " + hora + "° Hora"));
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

	cp=gru + ";" + dia + ";" + hora;


	$.ajax({
		type:"POST",
		url:"consulta_cre_hor.php",  
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.cre_act!="")||(respuesta.mat_asi!="")){

				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtgru_act');
				ele.innerHTML = "Grupo";
				contenedor.appendChild(ele);

				ele = document.createElement('input'); 
				ele.type = 'text'; 
				ele.name = 'txtgru_act'; 
				ele.id = 'txtgru_act';
				ele.value = gru; 
				ele.readOnly=true;
				contenedor.appendChild(ele);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtasi_act');
				ele.innerHTML = "Asignatura";
				contenedor.appendChild(ele);

				ele       = document.createElement('select'); 
				ele.type  = 'select'; 
				ele.name  = 'txtasi_act'; 
				ele.id    = 'txtasi_act'; 
				contenedor.appendChild(ele);

				opt1 = document.createElement('option');
				opt1.value='';
				opt1.title='Seleccione una opción';
				opt1.text='Seleccione una opción';
				ele.appendChild(opt1);

				if(respuesta.mat_asi){
					mat_asi=respuesta.mat_asi.split("~");
					for(i=0;i<(mat_asi.length-1);i++){
						reg_asi=mat_asi[i].split(";");
						opt1 = document.createElement('option');
						opt1.value=reg_asi[0];
						opt1.title=reg_asi[1];
						opt1.text=reg_asi[1];
						ele.appendChild(opt1);
					}
				}

				contenedor = document.createElement('div');
				contenedor.id= 'div_button';
				contenedor.style="width:100%;padding:15px;text-align:center;";
				fi.appendChild(contenedor);

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btnguardar_act'; 
				ele.id = 'btnguardar_act';
				ele.value = 'Guardar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){guardar_asignatura_horario(gru, dia, hora, pagina, valor_nivel, tip_hor)},false); 
				contenedor.appendChild(ele); 

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btneliminar_act'; 
				ele.id = 'btneliminar_act';
				ele.value = 'Eliminar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){eliminar_asignatura_horario(gru, dia, hora, pagina, valor_nivel, tip_hor)},false); 
				contenedor.appendChild(ele); 
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function guardar_asignatura_horario(gru, dia, hora, pagina, nivel, tip_hor){
	asi=document.getElementById('txtasi_act').value;
	if(asi==""){
		alert("Seleccione una asignatura");
		document.getElementById('txtasi_act').focus();
		return;
	}
	
	cp=gru + ";" + dia + ";" + hora + ";" + asi +";" + nivel + ";";
	$.ajax({
		type:"POST",
		url:"consulta_cre_hor_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act!=""){

				if(respuesta.cre_act=="1"){
					alert("Advertencia ! \n \n No fue posible guardar la asignatura. \n \n Se supera la intensidad horaria para este grupo.");
				}
				if(respuesta.cre_act=="3"){
					alert("Advertencia ! \n \n No fue posible guardar la asignatura. \n \n El maestro ya tiene una clase en este día y hora.");
				}
				if(respuesta.cre_act=="4"){
					alert("Advertencia ! \n \n Nivel1:" + respuesta.nivel1 + ". \n \n Nivel2:." + respuesta.nivel2);
				}
				if(respuesta.cre_act=="5"){
					alert("Advertencia ! \n \n No fue posible guardar la asignatura. \n \n El grupo ya tiene una clase en este día y hora.");
				}
			}
			document.getElementById('contenedor_act_cal').style="visibility: hidden;";

			fi_contenedor = document.getElementById('contenedor_act_cal');
			fi = document.getElementById('act_cal');
		  	fi_contenedor.removeChild(fi);

			cp=gru + ";" + tip_hor;
			window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
			
		}
	});			
}

function eliminar_asignatura_horario(gru, dia, hora, pagina, nivel, tip_hor){
	if(confirm('¿Desea Eliminar esta Hora?')){
		asi=document.getElementById('txtasi_act').value;
		cp=gru + ";" + dia + ";" + hora + ";" + asi +";" + nivel + ";";
		$.ajax({
			type:"POST",
			url:"consulta_eli_hor_gua.php", 
			data:"cp=" + cp,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.cre_act!=""){
					if(respuesta.cre_act=="1"){
						alert("Advertencia ! \n \n No fue posible eliminar la asignatura.");
					}
					document.getElementById('contenedor_act_cal').style="visibility: hidden;";

					fi_contenedor = document.getElementById('contenedor_act_cal');
					fi = document.getElementById('act_cal');
				  	fi_contenedor.removeChild(fi);

					cp=gru + ";" + tip_hor;
					window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
				}
			}
		});
	}			
}

function mover_asignatura_horario(desde, hacia){
	
	//alert(desde);
	pagina = document.getElementById('txtpag_act').value;
	gru=document.getElementById('cbogrupos').value;
	cp=desde + ";" + hacia  + ";";
	$.ajax({
		type:"POST",
		url:"consulta_mov_hor_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.cre_act=="3"){
				alert("Advertencia ! \n \n No fue posible mover la asignatura. \n \n El maestro ya tiene una clase en este día y hora.");
			}
			cp=gru + ";";
			window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
			
		}
	});	
}


function crear_actividades_mapa(gru, valor_nivel, men_mos, dia, hora, ced_mae, pagina){
	fi_contenedor = document.getElementById('contenedor_act_cal');

	fi = document.createElement('div');
	fi.id = 'act_cal';
	fi.classList.add('Modal_60');
	fi_contenedor.appendChild(fi);

	contenedor = document.createElement('div');
	contenedor.id = 'encabezado';
	contenedor.style ='display: inline-block; width: 95%; text-align:right;';
	fi.appendChild(contenedor);

	ele1 = document.createElement('h3');
	ele1.appendChild(document.createTextNode("Grupo " + gru + ", Columna " + dia + " Fila " + hora));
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
	ele.addEventListener("click", function(){ocultar_actividades_mapa()},false);
	contenedor.appendChild(ele); 

	cp=gru + ";";


	$.ajax({
		type:"POST",
		url:"consulta_cre_map.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			if((respuesta.cre_act!="")||(respuesta.mat_asi!="")){

				contenedor = document.createElement('div');
				contenedor.id = 'formulario';
				fi.appendChild(contenedor);

				contenedor1 = document.createElement('ul');
				contenedor1.id = 'reg_act';
				contenedor.appendChild(contenedor1);

				contenedor2 = document.createElement('li');
				contenedor1.appendChild(contenedor2);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtgru_act');
				ele.innerHTML = "Grupo";
				contenedor.appendChild(ele);

				ele = document.createElement('input'); 
				ele.type = 'text'; 
				ele.name = 'txtgru_act'; 
				ele.id = 'txtgru_act';
				ele.value = gru; 
				ele.readOnly=true;
				contenedor.appendChild(ele);

				ele = document.createElement("Label");
				ele.setAttribute("for",'txtasi_act');
				ele.innerHTML = "Estudiante";
				contenedor.appendChild(ele);

				ele       = document.createElement('select'); 
				ele.type  = 'select'; 
				ele.name  = 'txtasi_act'; 
				ele.id    = 'txtasi_act'; 
				contenedor.appendChild(ele);

				mat_asi=respuesta.mat_asi.split("~");
				for(i=0;i<(mat_asi.length-1);i++){
					reg_asi=mat_asi[i].split(";");
					opt1 = document.createElement('option');
					opt1.value=reg_asi[0];
					opt1.title=reg_asi[1];
					opt1.text=reg_asi[1];
					ele.appendChild(opt1);
				}

				contenedor = document.createElement('div');
				contenedor.id= 'div_button';
				contenedor.style="width:100%;padding:15px;text-align:center;";
				fi.appendChild(contenedor);

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btnguardar_act'; 
				ele.id = 'btnguardar_act';
				ele.value = 'Guardar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){guardar_estudiante_mapa(gru, dia, hora, pagina, valor_nivel)},false); 
				contenedor.appendChild(ele); 

				ele = document.createElement('input'); 
				ele.type = 'button'; 
				ele.name = 'btneliminar_act'; 
				ele.id = 'btneliminar_act';
				ele.value = 'Eliminar';
				ele.style = "height:30px;";
				ele.className = 'bot_for';
				ele.addEventListener("click", function(){eliminar_estudiante_mapa(gru, dia, hora, pagina, valor_nivel)},false); 
				contenedor.appendChild(ele); 
			}
		}
	});
	document.getElementById('contenedor_act_cal').style="visibility: visible;";
}

function ocultar_actividades_mapa(){
	document.getElementById('contenedor_act_cal').style="visibility: hidden;";

	fi_contenedor = document.getElementById('contenedor_act_cal');
	fi = document.getElementById('act_cal');
  	fi_contenedor.removeChild(fi);
}

function guardar_estudiante_mapa(gru, dia, hora, pagina, nivel){
	asi=document.getElementById('txtasi_act').value;
	if(asi==""){
		alert("Seleccione un estudiante");
		document.getElementById('txtasi_act').focus();
		return;
	}
	
	cp=gru + ";" + dia + ";" + hora + ";" + asi +";" + nivel + ";";
	$.ajax({
		type:"POST",
		url:"consulta_cre_map_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			
			document.getElementById('contenedor_act_cal').style="visibility: hidden;";

			fi_contenedor = document.getElementById('contenedor_act_cal');
			fi = document.getElementById('act_cal');
		  	fi_contenedor.removeChild(fi);

			cp=gru + ";";
			window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
			
		}
	});			
}

function eliminar_estudiante_mapa(gru, dia, hora, pagina, nivel){
	if(confirm('¿Desea Eliminar este estudiante?')){
		asi=document.getElementById('txtasi_act').value;
		cp=gru + ";" + dia + ";" + hora + ";" + asi +";" + nivel + ";";
		$.ajax({
			type:"POST",
			url:"consulta_eli_map_gua.php", 
			data:"cp=" + cp,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.cre_act!=""){
					if(respuesta.cre_act=="1"){
						alert("Advertencia ! \n \n No fue posible eliminar al estudiante.");
					}
					document.getElementById('contenedor_act_cal').style="visibility: hidden;";

					fi_contenedor = document.getElementById('contenedor_act_cal');
					fi = document.getElementById('act_cal');
				  	fi_contenedor.removeChild(fi);

					cp=gru + ";";
					window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
				}
			}
		});
	}			
}

function mover_estudiante_mapa(desde, hacia){
	
	//alert(desde);
	pagina = document.getElementById('txtpag_act').value;
	gru=document.getElementById('cbogrupos').value;
	cp=desde + ";" + hacia  + ";";
	$.ajax({
		type:"POST",
		url:"consulta_mov_map_gua.php", 
		data:"cp=" + cp,
		dataType:"json",
		success: function(respuesta){
			cp=gru + ";";
			window.location.href = 'page.php?p=' + pagina + '&cp=' + cp;
			
		}
	});	
}

/*****************para el arrastre en el horario *********/
function enter_horario(e) {
  e.target.style.border = '3px dotted #555'; 
}

function leave_horario(e) {
  e.target.style.border = ''; 
}

function start_horario(e) {
      e.dataTransfer.effetcAllowed = 'move'; // Define el efecto como mover (Es el por defecto)
      e.dataTransfer.setData("Data", e.target.id); // Coje el elemento que se va a mover
      //e.dataTransfer.setDragImage(e.target, 0, 0); // Define la imagen que se vera al ser arrastrado el elemento y por donde se coje el elemento que se va a mover (el raton aparece en la esquina sup_izq con 0,0)
      e.target.style.opacity = '0.4'; 
      
      //alert(e.target.id);
}

function end_horario(e){
  e.target.style.opacity = ''; // Pone la opacidad del elemento a 1           
  e.dataTransfer.clearData("Data");
}

function over_horario(e) {
  var elemArrastrable = e.dataTransfer.getData("Data"); // Elemento arrastrado
  var id = e.target.draggable; // Elemento sobre el que se arrastra
  
  // return false para que se pueda soltar
  if (id == true){
      return false; // Cualquier elemento se puede soltar sobre el div destino 1
  }        
}

function drop_horario(e){

	var elementoArrastrado = e.dataTransfer.getData("Data"); // Elemento arrastrado
	e.target.style.border = '';  // Quita el borde
	mover_asignatura_horario(elementoArrastrado, e.target.id)
}

/*****************para el arrastre en el mapa *********/
function enter_mapa(e) {
  e.target.style.border = '3px dotted #555'; 
}

function leave_mapa(e) {
  e.target.style.border = ''; 
}

function start_mapa(e) {
      e.dataTransfer.effectAllowed = 'move'; // Define el efecto como mover (Es el por defecto)
      e.dataTransfer.setData("Data", e.target.id); // Coje el elemento que se va a mover
      //e.dataTransfer.setDragImage(e.target, 0, 0); // Define la imagen que se vera al ser arrastrado el elemento y por donde se coje el elemento que se va a mover (el raton aparece en la esquina sup_izq con 0,0)
      e.target.style.opacity = '0.4'; 
      
      //alert(e.target.id);
}

function end_mapa(e){
  e.target.style.opacity = ''; // Pone la opacidad del elemento a 1           
  e.dataTransfer.clearData("Data");
}

function over_mapa(e) {
  var elemArrastrable = e.dataTransfer.getData("Data"); // Elemento arrastrado
  var id = e.target.draggable; // Elemento sobre el que se arrastra
  
  // return false para que se pueda soltar
  if (id == true){
      return false; // Cualquier elemento se puede soltar sobre el div destino 1
  }        
}

function drop_mapa(e){

	var elementoArrastrado = e.dataTransfer.getData("Data"); // Elemento arrastrado
	e.target.style.border = '';  // Quita el borde
	mover_estudiante_mapa(elementoArrastrado, e.target.id)
}


function incluir_nomenclatura_crear() 
{
	num=document.getElementById('txtcon_nom').value;
	num++;

	fi = document.getElementById('nomenclaturas_listado'); 

	contenedor = document.createElement('li');
	fi.appendChild(contenedor);

	ele = document.createElement('LABEL');
	ele.id = 'lblinc_nom' + num;
	ele.name = 'lblinc_nom' + num;
	ele.style ='width:15%;';
	ele.innerHTML ='Nomenclatura '+ num + ':';
	contenedor.appendChild(ele); 

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtinc_nom' + num;
	ele.autocomplete = "off";
	ele.name = 'txtinc_nom' + num; 
	ele.style ='width:45%;';
	ele.title = "Digite la nomenclatura";
	ele.placeholder = 'Ej: Carrera, Avenida, #, Torre';
	ele.onkeyup = (function(){
						var current_num = num;
						return function(){
							CargaNomenclatura(event,current_num)
						}
					})();
	ele.onblur = (function(){
						var current_num = num;
						return function(){
							OcultaNomenclatura(current_num)
						}
					})();
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtinc_nom_nom' + num;
	ele.name = 'txtinc_nom_nom' + num;
	ele.style ='width:30%;';
	ele.title = "Nombre o denominación";
	ele.readOnly=true;
	ele.style ='display: none;';
	ele.onclick = (function(){
						var current_num = num;
						return function(){
							corregir_nom_nom(current_num)
						}
					})();
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'text'; 
	ele.id = 'txtinc_nom_tex' + num;
	ele.name = 'txtinc_nom_tex' + num; 
	ele.style ='width:30%;';
	ele.title = "Continua con la nomenclatura";
	ele.placeholder = '-->continuación de la nomenclatura';
	ele.onfocus = (function(){
						var current_num = num;
						return function(){
							VerificarNom_dian(current_num)
						}
					})();
	ele.onkeyup = (function(){
						var current_num = num;
						return function(){
							VerificarNomenclatura(event,current_num)
						}
					})(); 
	ele.onblur = (function(){
						var current_num = num;
						return function(){
							generar_direccion_dian(current_num)
						}
					})();
	contenedor.appendChild(ele);

	ele = document.createElement('input'); 
	ele.type = 'hidden'; 
	ele.id = 'txtinc_nom_dian' + num;
	ele.name = 'txtinc_nom_dian' + num;
	ele.style ='width:10%;'; 
	ele.title = ele.id;
	contenedor.appendChild(ele);

	ele = document.createElement('div'); 
	ele.id = 'divinc_nom' + num;
	ele.name = 'divinc_nom' + num;
	ele.className = 'autocomplete'; 
	ele.style ='display: none;';
	ele.title = "Haga click sobre la opción requerida";
	contenedor.appendChild(ele);

	contador_incluir_nomenclatura(num);

	document.getElementById('btnagregar').disabled = true;
	document.getElementById('txtinc_nom' + num).focus();
}

function contador_incluir_nomenclatura(numero) {
	document.getElementById('txtcon_nom').value=numero;
}


function indicador_crear(per_act) 
{ 
	num=document.frmdig_pla.txtcon.value;
	num2=document.frmdig_pla.txtcon.value;
	niv=document.frmdig_pla.txtniv.value;
	asi=document.frmdig_pla.txtasi.value;
					
	fi = document.getElementById('detalle1'); 

	contenedor = document.createElement('ul');
	contenedor.style='border:0.1em solid #0CC;'; 
	fi.appendChild(contenedor);

	contenedor = document.createElement('li');
	contenedor.style='width:3%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk'+num2;
	ele.id = 'chk'+num2; 
	ele.value = '1'; 
	ele.checked=true;
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num2);  
	lbl.title='Al desactivar esta casilla se borrará el indicador'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtid'+num2;
	ele.value = 0;
	contenedor.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtcod'+num2;
	ele.value = niv + "_" + asi + "_" + num2;
	contenedor.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:55%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('textarea');
	ele.style.width='100%';
	ele.name = 'txtind_des'+num2; 
	ele.title = 'Descripción';
	ele.placeholder = 'Digite Aquí';
	contenedor.appendChild(ele); 

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp1'+num2;
	ele.id = 'chkp1'+num2; 
	ele.value = '1'; 
	if(per_act=='1'){ele.checked=true;}
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp1'+num2);  
	lbl.title='Al activar esta casilla, el indicador se podrá incluir en el período 1'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp2'+num2;
	ele.id = 'chkp2'+num2; 
	ele.value = '1'; 
	if(per_act=='2'){ele.checked=true;}
	ele.title='Al activar esta casilla, el indicador se podrá incluir en el período 2'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp2'+num2);  
	lbl.title='Al activar esta casilla, el indicador se podrá incluir en el período 2'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp3'+num2;
	ele.id = 'chkp3'+num2; 
	ele.value = '1'; 
	if(per_act=='3'){ele.checked=true;}
	ele.title='Al activar esta casilla, el indicador se podrá incluir en el período 3'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp3'+num2);  
	lbl.title='Al activar esta casilla, el indicador se podrá incluir en el período 3'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp4'+num2;
	ele.id = 'chkp4'+num2;  
	ele.value = '1'; 
	if(per_act=='4'){ele.checked=true;}
	ele.title='Al activar esta casilla, el indicador se podrá incluir en el período 4'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp4'+num2);  
	lbl.title='Al activar esta casilla, el indicador se podrá incluir en el período 4'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:10%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chksin_val'+num2;
	ele.id = 'chksin_val'+num2;  
	ele.value = '1'; 
	ele.title='Al activar esta casilla, el indicador irá directamente al boletín sin requerir valoraciones'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chksin_val'+num2);  
	lbl.title='Al activar esta casilla, el indicador irá directamente al boletín sin requerir valoraciones'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:10%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkinc'+num2;
	ele.id = 'chkinc'+num2;  
	ele.value = '1'; 
	ele.title='Al activar esta casilla, el indicador será usado solo para inclusión'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkinc'+num2);  
	lbl.title='Al activar esta casilla, el indicador será usado solo para inclusión'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	num++;

	contador_indicadores(num);
}


function contador_indicadores(numero) {
	document.frmdig_pla.txtcon.value=numero;
}

function estandar_crear(per_act, nom_est) 
{ 
	num=document.frmdig_pla.txtcon.value;
	num2=document.frmdig_pla.txtcon.value;
	niv=document.frmdig_pla.txtniv.value;
	asi=document.frmdig_pla.txtasi.value;
					
	fi = document.getElementById('detalle1'); 

	contenedor = document.createElement('ul');
	contenedor.style='border:0.1em solid #0CC;'; 
	fi.appendChild(contenedor);

	contenedor = document.createElement('li');
	contenedor.style='width:3%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chk'+num2;
	ele.id = 'chk'+num2; 
	ele.value = '1'; 
	ele.checked=true;
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num2);  
	lbl.title='Al desactivar esta casilla se borrará el ' + nom_est
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtid'+num2;
	ele.value = 0;
	contenedor.appendChild(ele); 

	ele = document.createElement('input');
	ele.type = 'hidden';
	ele.name = 'txtcod'+num2;
	ele.value = niv + "_" + asi + "_" + num2;
	contenedor.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:70%; '; 
	fi.appendChild(contenedor);

	ele = document.createElement('textarea');
	ele.style.width='100%';
	ele.name = 'txtind_des'+num2; 
	ele.title = 'Descripción';
	ele.placeholder = 'Digite Aquí';
	contenedor.appendChild(ele); 

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp1'+num2;
	ele.id = 'chkp1'+num2; 
	ele.value = '1'; 
	if(per_act=='1'){ele.checked=true;}
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp1'+num2);  
	lbl.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 1'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp2'+num2;
	ele.id = 'chkp2'+num2; 
	ele.value = '1'; 
	if(per_act=='2'){ele.checked=true;}
	ele.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 2'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp2'+num2);  
	lbl.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 2'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp3'+num2;
	ele.id = 'chkp3'+num2; 
	ele.value = '1'; 
	if(per_act=='3'){ele.checked=true;}
	ele.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 3'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp3'+num2);  
	lbl.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 3'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	contenedor = document.createElement('li');
	contenedor.style='width:5%; text-align: center;'; 
	fi.appendChild(contenedor);

	ele = document.createElement('input'); 
	ele.type = 'checkbox'; 
	ele.name = 'chkp4'+num2;
	ele.id = 'chkp4'+num2;  
	ele.value = '1'; 
	if(per_act=='4'){ele.checked=true;}
	ele.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 4'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chkp4'+num2);  
	lbl.title='Al activar esta casilla, el ' + nom_est + ' se podrá incluir en el período 4'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele);

	num++;

	contador_estandares(num);
}


function contador_estandares(numero) {
	document.frmdig_pla.txtcon.value=numero;
}

function cambiar_fecha_nota(id_not, fec_act, des_act, per){
	if(confirm("¿Desea cambiar la fecha de la actividad?")){
		nue_fec=prompt("Digite la nueva fecha en formato Año-mes-día", fec_act)
		if((nue_fec != null)&&(nue_fec != "")){
			if(confirm("La Fecha actual de la actividad es " + fec_act + "\n\n Y se cambiará por " + nue_fec + "\n\n")){
				cp=id_not + ";" + nue_fec + ";"+ per + ";";
				$.ajax({
					type:"POST",
					url:"consulta_mod_fec_not.php", 
					data:"cp=" + cp,
					dataType:"json",
					success: function(respuesta){
						if(respuesta.cre_act=="1"){
							document.getElementById('th_' + id_not).title=nue_fec + ' - ' + des_act;
							document.getElementById('txtfec_act_' + id_not).value = nue_fec;
							alert("Se ha cambiado la fecha!");
						}else{
							if(respuesta.cre_act=="2"){
								alert("Advertencia!! \n\n La fecha no está dentro del período.\n\n ")
							}else{
								if(respuesta.cre_act==""){
									alert("Advertencia!! \n\n No fue posible cambiar la fecha de la actividad.\n\n ")
								}
							}
						}
					}
				});
			}
		}
	}
}

function mostrar_importar(id,per_act,fec,fec_cie){
	per=document.getElementById(id).value;
	if(per==per_act){
		if(fec<=fec_cie){
			document.getElementById('btnsubir').style="visibility:visible";
		}else{			
			document.getElementById('btnsubir').style="visibility:hidden";
		}
	}else{
		if(per>per_act){
			document.getElementById('btnsubir').style="visibility:visible";
		}else{			
			document.getElementById('btnsubir').style="visibility:hidden";
		}
	}
}

function quitar_asignaturas_grupo_focal(){
	fi = document.getElementById('uldig_val');
	for(i=0;i<document.getElementById('txtcon_asi').value;i++){
		fi2 = document.getElementById('li_asignatura' + i); 
		fi.removeChild(fi2);
	}
	document.getElementById('txtcon_asi').value=0;
	document.getElementById('lidig_val').style="display: none;";
	document.getElementById('chkman_val').checked=false;
}

function validar_digitar_valoraciones_grupo_focal(id){
	if(document.getElementById(id).checked==true){
		document.getElementById('lidig_val').style="display: block;";
	}else{
		fi = document.getElementById('uldig_val');
		for(i=0;i<document.getElementById('txtcon_asi').value;i++){
			fi2 = document.getElementById('li_asignatura' + i); 
			fi.removeChild(fi2);
		}
		document.getElementById('txtcon_asi').value=0;
		document.getElementById('lidig_val').style="display: none;";
	}
}

function incluir_asignatura_grupo_focal(mat_gru, mat_niv) 
{
	var contador=document.getElementById('txtcon_asi');
	num= contador.value;
	num2= contador.value;
	num3 = (num - 1);

	if(document.getElementById('cbogru_' + num3)){
		if(document.getElementById('cbogru_' +  num3).value=="-"){
			alert("Seleccione algún grupo");
			document.getElementById('cbogru_' +  num3).focus();
			return;
		}
	}

	fi = document.getElementById('uldig_val'); 

	contenedor_li = document.createElement('li');
	contenedor_li.id    = 'li_asignatura' + num;
	fi.appendChild(contenedor_li);

	contenedor = document.createElement('div');
	contenedor.style = "width:45%; display:inline-block;";
	contenedor_li.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.id = 'lblinc_gru_' + num;
	ele.innerHTML ='Grupo :';
	ele.style = 'width:30%; text-align:right;';
	contenedor.appendChild(ele);

	ele       = document.createElement('select');
	ele.type  = 'select'; 
	ele.name  = 'cbogru_' + num;
	ele.id    = 'cbogru_' + num;
	ele.title    = 'cbogru_' + num;
	ele.style = 'width:65%;';
	ele.addEventListener("change", function(){cargaAsignaturaGrupoFocal(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.title='Seleccione un grupo';
	opt1.text='...';
	ele.appendChild(opt1);

	res_gru = mat_gru.split(";");
	res_niv = mat_niv.split(";");

	for(i=0;i<(res_gru.length);i++){
		if((document.getElementById('txtniv').value=="T")||(document.getElementById('txtniv').value==res_niv[i])){
			existe=0;
			for(nasi=0;nasi<num2;nasi++){
				if(res_gru[i]==document.getElementById('cbogru_' + nasi).value){
					existe=1;
				}
			}
			if(existe==0){
				opt1 = document.createElement('option');
				opt1.value=res_gru[i];
				opt1.title=res_gru[i];
				opt1.text=res_gru[i];
				ele.appendChild(opt1);
			}
		}
	}
	contenedor = document.createElement('div');
	contenedor.style = "width:45%; display:inline-block;";
	contenedor_li.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.id = 'lblinc_asi_' + num;
	ele.innerHTML ='Asignatura :';
	ele.style = 'width:30%; text-align:right;';
	contenedor.appendChild(ele);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboasi_' + num; 
	ele.id    = 'cboasi_' + num;
	ele.title    = 'cboasi_' + num;
	ele.style = 'width:65%;';
	//ele.addEventListener("change", function(){cargaAnchoCampo_incluir(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='-';
	opt1.text='...';
	ele.appendChild(opt1);

	num++;
	contador_asignatura_grupo_focal(num);
}

function contador_asignatura_grupo_focal(numero) {
	document.getElementById('txtcon_asi').value=numero;
}

function cargaAsignaturaGrupoFocal(idSelectOrigen){
	var selectOrigen=document.getElementById(idSelectOrigen);
	mat_nom_SelectOrigen = idSelectOrigen.split("_");
	var numopcion=mat_nom_SelectOrigen[1];
	var idSelectDestino="cboasi_" +numopcion;
	
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	if(opcionSeleccionada=="-")
	{
		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option");
		nuevaOpcion.value="-";
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);
	}else{
		var selectDestino=document.getElementById(idSelectDestino);
		var ajax=nuevoAjax();
		ajax.open("GET", "select_gru_foc_asi.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&num="+numopcion, true);
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option");
				nuevaOpcion.value=0;
				nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion);
				selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			}
		}
		ajax.send(null);
	}
}

function GuardarGrupoFocal() {
	if(document.getElementById('txtdes').value==""){
		alert("Digite el nombre del grupo focal");
		document.getElementById('txtdes').focus();
		return;
	}
	if(document.getElementById('chkman_val').checked==true){
		if(document.getElementById('txtcon_asi').value==0){
			alert("Ha seleccionado Digitar Valoraciones! \n\nDebe agregar alguna asignatura");
			return;
		}else{
			can_gru=0;
			for(i=0;i<document.getElementById('txtcon_asi').value;i++){
				if(document.getElementById('cbogru_' + i).value!="-"){
					can_gru++;
					if(document.getElementById('cboasi_' + i).value=="-"){
						alert("Seleccione alguna asignatura");
						document.getElementById('cboasi_' + i).focus();
						return;
					}
				}
			}
			if(can_gru==0){
				alert("Seleccione algún grupo");
				document.getElementById('cbogru_0').focus();
				return;
			}
		}
	}
	document.getElementById('btnenviar').disabled = true;
	document.frmregistro_grupo_focal.submit();
}

function mostrar_tipo_piar(id){
	var select = document.getElementById(id);
	if(select.value=='PIAR'){
		document.getElementById('div_tip_piar').style='display : block;';
	}else{
		document.getElementById('div_tip_piar').style='display : none;';
	}
}

function cargar_inclusion_estudiante(pagina)
{
	per=document.getElementById('cboperiodo').value;
	cod_asi=document.getElementById('cboasi').value;
	idenc=document.getElementById('txtidenc').value;
	window.location.href = 'page.php?p=' + pagina + '&per=' + per + '&ca=' + cod_asi + '&c=' + idenc;

}

function mostrar_req_aju(id){
	var chkreq_aju = document.getElementById(id);
	var chkval_ind = document.getElementById('chkval_ind');
	var req = document.getElementById('txtreq').value;
	if(chkreq_aju.checked==true){
		if(req=='AR'){
			document.getElementById('div_req').style='display : block;';
			document.getElementById('div_est').style='display : block;';
			document.getElementById('div_dba').style='display : block;';
			document.getElementById('lireq_val_ind').style='display : block;';
			if(chkval_ind.checked==true){
				document.getElementById('div_not').style='display : block;';
				document.getElementById('div_ind').style='display : none;';		
			}else{
				document.getElementById('div_not').style='display : none;';
				document.getElementById('div_ind').style='display : block;';
			}		
		}else{
			document.getElementById('div_req').style='display : none;';
			document.getElementById('div_est').style='display : none;';
			document.getElementById('div_dba').style='display : none;';
			document.getElementById('lireq_val_ind').style='display : none;';
			if(chkval_ind.checked==true){
				document.getElementById('div_not').style='display : none;';
				document.getElementById('div_ind').style='display : none;';		
			}else{
				document.getElementById('div_not').style='display : none;';
				document.getElementById('div_ind').style='display : none;';
			}	
		}	
		document.getElementById('divaju').style='display : block;';
		document.getElementById('libar').style='display : block;';
		document.getElementById('lijus').style='display : none;';
		document.getElementById('txtjus').required=false;
		document.getElementById('txtbar').required=true;
		document.getElementById('txtaju_raz').required=true;
		document.getElementById('txteva_aju').required=true;

	}else{
		document.getElementById('div_est').style='display : none;';
		document.getElementById('div_dba').style='display : none;';
		document.getElementById('lireq_val_ind').style='display : none;';
		document.getElementById('div_ind').style='display : none;';
		document.getElementById('div_not').style='display : none;';
		document.getElementById('divaju').style='display : none;';
		document.getElementById('libar').style='display : none;';
		document.getElementById('lijus').style='display : block;';
		document.getElementById('txtjus').required=true;
		document.getElementById('txtbar').required=false;
		document.getElementById('txtaju_raz').required=false;
		document.getElementById('txteva_aju').required=false;
	}
}

function cambiar_periodo_inclusion(pagina)
{
	per=document.getElementById('cboperiodo').value;
	window.location.href = 'page.php?p=' + pagina + '&per=' + per;

}

function mostrar_pla_not_val_ind(id){
	var chkval_ind = document.getElementById(id);
	cboperiodo = document.getElementById('cboperiodo').value;
	cod_est = document.getElementById('txtcod_est').value;
	cod_asi = document.getElementById('cboasi').value;
	if(chkval_ind.checked==true){
		//alert("Estudiante : " + cod_est + ", Asignatura : " + cod_asi);
		//verificar si ya tiene valoraciones
		$.ajax({
			url: "consulta_val_inc.php",
			type: "POST",
			data:'cboperiodo='+cboperiodo+'&cod_est='+cod_est+'&cod_asi='+cod_asi,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.notas==0){
					document.getElementById('div_not').style='display : block;';
					document.getElementById('div_ind').style='display : none;';	
				}else{
					alert("El estudiante ya posee valoraciones en el grupo.\n\nIngrese a Académico / Valoraciones y eliminine las calificaciones que allí están digitadas.");
					document.getElementById('div_not').style='display : none;';
					document.getElementById('div_ind').style='display : block;';
					document.getElementById(id).checked = false;
				}
			}
		});
	}else{
		$.ajax({
			url: "consulta_val_inc.php",
			type: "POST",
			data:'cboperiodo='+cboperiodo+'&cod_est='+cod_est+'&cod_asi='+cod_asi,
			dataType:"json",
			success: function(respuesta){
				if(respuesta.notas==0){
					document.getElementById('div_ind').style='display : block;';
					document.getElementById('div_not').style='display : none;';
					document.getElementById('div_val_ind').style='display : none;';
				}else{
					alert("El estudiante ya posee valoraciones individuales.\n\nIngrese al botón de Valoraciones y Eliminine las calificaciones que ha digitado.");
					document.getElementById('div_ind').style='display : none;';
					document.getElementById('div_not').style='display : none;';
					document.getElementById('div_val_ind').style='display : block;';
					document.getElementById(id).checked = true;
				}
			}
		});
	}
}

function mostrar_val_ind(){
	document.getElementById('div_val_ind').style='display : block;';
	document.getElementById('div_not').style='display : none;';
}

function ocultar_val_ind(){
	document.getElementById('div_val_ind').style='display : none;';
	document.getElementById('div_not').style='display : block;';
}

function activarCheckNota(id){
	num = id.substring(3);
	var chknota = document.getElementById('chk' + num);
	if(chknota.checked==true){
		document.getElementById('txtpor' + num).required=true;
		document.getElementById('txtdes' + num).required=true;
	}else{
		document.getElementById('txtpor' + num).required=false;
		document.getElementById('txtdes' + num).required=false;
	}
}

function citaEstudiante(){
	document.getElementById('chkenv_ema').checked = false;
}

function incluir_orientador_actividad(mat_gru) 
{
	var contador=document.getElementById('txtcon_ori');
	num= contador.value;
	num2= contador.value;
	num3 = (num - 1);

	if(document.getElementById('cbotip_' + num3)){
		if(document.getElementById('cbotip_' +  num3).value==""){
			alert("Seleccione algún tipo");
			document.getElementById('cbotip_' +  num3).focus();
			return;
		}
	}

	if(document.getElementById('cboori_' + num3)){
		if(document.getElementById('cboori_' +  num3).value==""){
			alert("Seleccione algún orientador");
			document.getElementById('cboori_' +  num3).focus();
			return;
		}
	}

	fi = document.getElementById('uldig_val'); 

	contenedor_li = document.createElement('li');
	contenedor_li.id    = 'li_orientador' + num;
	fi.appendChild(contenedor_li);

	contenedor = document.createElement('div');
	contenedor.style = "width:45%; display:inline-block;";
	contenedor_li.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.id = 'lblinc_gru_' + num;
	ele.innerHTML ='Tipo :';
	ele.style = 'width:30%; text-align:right;';
	contenedor.appendChild(ele);

	ele       = document.createElement('select');
	ele.type  = 'select'; 
	ele.name  = 'cbotip_' + num;
	ele.id    = 'cbotip_' + num;
	ele.title    = 'cbotip_' + num;
	ele.style = 'width:65%;';
	ele.addEventListener("change", function(){cargaOrientadoresActividad(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='';
	opt1.text='...';
	ele.appendChild(opt1);

	res_gru = mat_gru.split(";");

	for(i=0;i<(res_gru.length);i++){
		opt1 = document.createElement('option');
		opt1.value=res_gru[i];
		opt1.title=res_gru[i];
		opt1.text=res_gru[i];
		ele.appendChild(opt1);
	}
	contenedor = document.createElement('div');
	contenedor.style = "width:45%; display:inline-block;";
	contenedor_li.appendChild(contenedor);

	ele = document.createElement('LABEL');
	nue_num=parseInt(num)+1; 
	ele.id = 'lblinc_asi_' + num;
	ele.innerHTML ='Nombre :';
	ele.style = 'width:30%; text-align:right;';
	contenedor.appendChild(ele);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboori_' + num; 
	ele.id    = 'cboori_' + num;
	ele.title    = 'cboori_' + num;
	ele.style = 'width:65%;';
	//ele.addEventListener("change", function(){cargaAnchoCampo_incluir(this.id)},false);
	contenedor.appendChild(ele);

	opt1 = document.createElement('option');
	opt1.value='';
	opt1.text='...';
	ele.appendChild(opt1);

	num++;
	contador_orientadores_actividad(num);
}

function contador_orientadores_actividad(numero) {
	document.getElementById('txtcon_ori').value=numero;
}

function cargaOrientadoresActividad(idSelectOrigen){
	var selectOrigen=document.getElementById(idSelectOrigen);
	mat_nom_SelectOrigen = idSelectOrigen.split("_");
	var numopcion=mat_nom_SelectOrigen[1];
	var idSelectDestino="cboori_" +numopcion;
	
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	if(opcionSeleccionada=="-")
	{
		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option");
		nuevaOpcion.value="-";
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);
	}else{
		var selectDestino=document.getElementById(idSelectDestino);
		var ajax=nuevoAjax();
		ajax.open("GET", "select_ori_tip_ser.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&num="+numopcion, true);
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option");
				nuevaOpcion.value=0;
				nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion);
				selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			}
		}
		ajax.send(null);
	}
}

function GuardarOrientadoresActividad() {
	if(document.getElementById('txtcon_ori').value==0){
		alert("Agregue Orientadores! \n\nDebe agregar algún orientador");
		return;
	}else{
		can_gru=0;
		for(i=0;i<document.getElementById('txtcon_ori').value;i++){
			if(document.getElementById('cbotip_' + i).value!=""){
				can_gru++;
				if(document.getElementById('cboori_' + i).value==""){
					alert("Seleccione algún orientador");
					document.getElementById('cboori_' + i).focus();
					return;
				}
			}
		}
		if(can_gru==0){
			alert("Seleccione algún tipo");
			document.getElementById('cbotip_0').focus();
			return;
		}
	}

	document.getElementById('btnenviar').disabled = true;
	document.frmregistro_orientadores.submit();
}

function guardarRegistroGeneralServicio(){
	var cod = document.getElementById('txtid_modal_contenedor_reg_gen_ser_soc').value;
	var i = document.getElementById('txtparam_modal_contenedor_reg_gen_ser_soc_1').value;

	var fecha = document.getElementById('txtfec_reg').value;
	var horas = document.getElementById('txthor_reg').value;
	var observacion = document.getElementById('txtobs_reg').value;

	if((parseInt(horas)==0)||(horas=='')){
		alert('Digite el número de horas');
		document.getElementById('txthor_reg').focus();
		return;
	}
	document.getElementById('contenedor_carga').style.visibility='visible';
	$.ajax({
		url: "consulta_gua_reg_gen_ser.php",
		type: "POST",
		data:'cod='+cod+'&fecha='+fecha+'&horas='+horas+'&observacion='+observacion,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.error==""){
				document.getElementById('contenedor_reg_gen_ser_soc').style.visibility='hidden';
				document.getElementById('txthor_reg').value='';
				document.getElementById('txtobs_reg').value='';
				document.getElementById('divpro_reg_' + i).innerHTML=respuesta.pro_reg + "%";
				if(respuesta.pro_reg<=30){
					clase_not='dat_val_asignatura_des_baj';
					
				}else{
					if(respuesta.pro_reg<=80){
						clase_not='dat_val_asignatura_des_bas';
					}else{
						if(respuesta.pro_reg<=90){
							clase_not='dat_val_asignatura_des_alt';
						}else{
							clase_not='dat_val_asignatura_des_sup';
						}
					}
				}
				document.getElementById('divpro_reg_' + i).className="";
				document.getElementById('divpro_reg_' + i).classList.add(clase_not);				
			}else{
				alert(respuesta.error);
			}
			document.getElementById('contenedor_carga').style.visibility='hidden';
		}
	});
}

function guardarRegistroIndividualServicio(){
	var cod = document.getElementById('txtid_modal_contenedor_reg_ind_ser_soc').value;
	var cod_est = document.getElementById('txtparam_modal_contenedor_reg_ind_ser_soc_1').value;
	var i = document.getElementById('txtparam_modal_contenedor_reg_ind_ser_soc_2').value;

	var fecha = document.getElementById('txtfec_reg_ind').value;
	var horas = document.getElementById('txthor_reg_ind').value;
	var observacion = document.getElementById('txtobs_reg_ind').value;

	if((parseInt(horas)==0)||(horas=='')){
		alert('Digite el número de horas');
		document.getElementById('txthor_reg_ind').focus();
		return;
	}
	document.getElementById('contenedor_carga').style.visibility='visible';
	$.ajax({
		url: "consulta_gua_reg_ind_ser.php",
		type: "POST",
		data:'cod='+cod+'&cod_est='+cod_est+'&fecha='+fecha+'&horas='+horas+'&observacion='+observacion,
		dataType:"json",
		success: function(respuesta){
			if(respuesta.error==""){
				document.getElementById('contenedor_reg_ind_ser_soc').style.visibility='hidden';
				document.getElementById('txthor_reg_ind').value='';
				document.getElementById('txtobs_reg_ind').value='';
				document.getElementById('divcan_hor_' + i).innerHTML=respuesta.hor_acu;
				if(respuesta.acu<=30){
					clase_not='dat_val_asignatura_des_baj';
					
				}else{
					if(respuesta.acu<=80){
						clase_not='dat_val_asignatura_des_bas';
					}else{
						if(respuesta.acu<=90){
							clase_not='dat_val_asignatura_des_alt';
						}else{
							clase_not='dat_val_asignatura_des_sup';
						}
					}
				}
				document.getElementById('divcan_hor_' + i).className="";
				document.getElementById('divcan_hor_' + i).classList.add(clase_not);

				fi = document.getElementById('uldat_val_asignatura_' + i); 

				contenedor = document.createElement('li');

				ele = document.createElement('div');
				ele.style='width:10%; ';
				ele.innerHTML =  fecha;
				ele.className = "col_val_asignatura";
				contenedor.appendChild(ele);

				ele = document.createElement('div');
				ele.style='width:75%; ';
				ele.innerHTML =  observacion;
				ele.className = "col_val_asignatura";
				contenedor.appendChild(ele);

				ele = document.createElement('div');
				ele.style='width: 9%; text-align: right;';
				ele.innerHTML =  horas;
				ele.className = "col_val_asignatura";
				contenedor.appendChild(ele);

				if (fi.firstChild) {
				    fi.insertBefore(contenedor, fi.firstChild);
				} else {
				    fi.appendChild(contenedor);
				}
			}else{
				alert(respuesta.error);
			}
			document.getElementById('contenedor_carga').style.visibility='hidden';
		}
	});
}