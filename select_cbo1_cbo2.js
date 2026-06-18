// Declaro los selects que componen el documento HTML. Su atributo ID debe figurar aqui.

var listadoSelects=new Array();
listadoSelects[0]="cbogrupos";
listadoSelects[1]="cboasignaturas";

var listadoSelects1=new Array();
listadoSelects1[0]="cboareas";
listadoSelects1[1]="cbomaestros";

var listadoSelects2=new Array();
listadoSelects2[0]="cbomaestros";
listadoSelects2[1]="cbogrupos";

var listadoSelects3=new Array();
listadoSelects3[0]="cbocat_bus";
listadoSelects3[1]="cbobus";

var listadoSelects4=new Array();
listadoSelects4[0]="cbodep";
listadoSelects4[1]="cbociu";

var listadoSelects5=new Array();
listadoSelects5[0]="cbotip_res";
listadoSelects5[1]="cboced_res";

function nuevoAjax()
{ 
	/* Crea el objeto AJAX. Esta funcion es generica para cualquier utilidad de este tipo, por
	lo que se puede copiar tal como esta aqui */
	var xmlhttp=false;
	try
	{
		// Creacion del objeto AJAX para navegadores no IE
		xmlhttp=new ActiveXObject("Msxml2.XMLHTTP");
	}
	catch(e)
	{
		try
		{
			// Creacion del objet AJAX para IE
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
		catch(E)
		{
			if (!xmlhttp && typeof XMLHttpRequest!='undefined') xmlhttp=new XMLHttpRequest();
		}
	}
	return xmlhttp; 
}


function buscarEnArray(array, dato)
{
	// Retorna el indice de la posicion donde se encuentra el elemento en el array o null si no se encuentra
	var x=0;
	while(array[x])
	{
		if(array[x]==dato) return x;
		x++;
	}
	return null;
}

function cargaGruposReemplazo(idSelectDestino,opcionSeleccionada2)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	tipo="";
	var ree=document.getElementById('chkree').checked;
	if(ree==true){
		tipo="TODOS";
	}
	var selectDestino=document.getElementById(idSelectDestino);
	var ajax=nuevoAjax();
	ajax.open("GET", "select_gru_com.php?select="+idSelectDestino+"&opcion2="+opcionSeleccionada2+"&tipo="+tipo, true);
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
		var selectDestino2=document.getElementById("cboasignaturas");
		selectDestino2.length=0;
		var nuevaOpcion2=document.createElement("option");
		nuevaOpcion2.value=0;
		nuevaOpcion2.innerHTML="Selecciona una asignatura...";
		selectDestino2.appendChild(nuevaOpcion2);
		selectDestino2.disabled=true;		 
	}
	ajax.send(null);
	
}

function cargaContenido(idSelectOrigen,opcionSeleccionada2,tipo="")
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada==0)
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects[x])
		{
			selectActual=document.getElementById(listadoSelects[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Selecciona una asignatura...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		
		if(tipo==""){
			if(document.getElementById('chkree')){
				var ree=document.getElementById('chkree').checked;
				if(ree==true){
					tipo="1";
				}
			}
		}
		var ajax=nuevoAjax();
		ajax.open("GET", "select_gru_asi.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&opcion2="+opcionSeleccionada2+"&tipo="+tipo, true); //+"&periodo="+perSeleccionado		
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}


function cargaAsignatura(idSelectOrigen)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada==0)
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects[x])
		{
			selectActual=document.getElementById(listadoSelects[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Selecciona una asignatura...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_gru_asi_car.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada, true); //+"&periodo="+perSeleccionado
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaContenidoNivel(idSelectOrigen,opcionSeleccionada2,tipo="")
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada=="")
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects[x])
		{
			selectActual=document.getElementById(listadoSelects[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Selecciona una asignatura...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		
		if(tipo==""){
			if(document.getElementById('chkree')){
				var ree=document.getElementById('chkree').checked;
				if(ree==true){
					tipo="1";
				}
			}
		}
		var ajax=nuevoAjax();
		ajax.open("GET", "select_niv_asi.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&opcion2="+opcionSeleccionada2+"&tipo="+tipo, true); //+"&periodo="+perSeleccionado		
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaNivelesTodos(idSelectDestino,opcionSeleccionada2)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	tipo="";
	var ree=document.getElementById('chkree').checked;
	if(ree==true){
		tipo="TODOS";
	}
	var selectDestino=document.getElementById(idSelectDestino);
	var ajax=nuevoAjax();
	ajax.open("GET", "select_niv_com.php?select="+idSelectDestino+"&opcion2="+opcionSeleccionada2+"&tipo="+tipo, true);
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
		var selectDestino2=document.getElementById("cboasignaturas");
		selectDestino2.length=0;
		var nuevaOpcion2=document.createElement("option");
		nuevaOpcion2.value=0;
		nuevaOpcion2.innerHTML="Selecciona una asignatura...";
		selectDestino2.appendChild(nuevaOpcion2);
		selectDestino2.disabled=true;		 
	}
	ajax.send(null);
	
}

function cargaMaestros(idSelectOrigen)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects1, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada==0)
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects1[x])
		{
			selectActual=document.getElementById(listadoSelects1[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Selecciona un maestro...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects1.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects1[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_are_mae.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada, true);
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaPortales(idSelectOrigen, idSelectDestino)
{

	var selectOrigen=document.getElementById(idSelectOrigen);
	var opcionSeleccionada=document.getElementById(idSelectOrigen).value;
	if(opcionSeleccionada=="")
	{
		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option"); 
		nuevaOpcion.value=""; 
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);
		selectActual.disabled=true;
	}else{
		// Obtengo el elemento del select que debo cargar
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_cat_por.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada, true); //+"&periodo="+perSeleccionado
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

function cargaTitulos(idSelectOrigen)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects3, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(idSelectOrigen!=listadoSelects[listadoSelects3.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects3[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_cat_tit.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada, true);
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=-1; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaTitulos_incluir(idSelectOrigen)
{
	
	var selectOrigen=document.getElementById(idSelectOrigen);

	mat_pos=idSelectOrigen.split("_");
	posicion=mat_pos[2];

	idSelectDestino = "cboinc_cam_" + posicion;

	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	
	var selectDestino=document.getElementById(idSelectDestino);


	var i;
    for(i = selectDestino.options.length - 1 ; i >= 0 ; i--)
    {
        selectDestino.remove(i);
    }

	opt1 = document.createElement('option');
	opt1.value='';
	opt1.title='Seleccione una opción';
	opt1.text='...';
	selectDestino.appendChild(opt1);

	switch(opcionSeleccionada){
		case 'm10t':
			var res_tip= new Array('Grupo', 'Tipo de Documento', 'Núm. Documento', 'Sexo', 'Fecha de Nacimiento', 'Edad', 'Departamento de Nacimiento', 'Ciudad de Nacimiento', 'Dirección', 'Ciudad de Residencia', 'Teléfono', 'Celular', 'Correo', 'Institución de Procedencia', 'Fecha de Ingreso', 'Observación','Nuevo','Fecha de Matrícula','Admitido','Fecha de Admisión','Estrato');
			var cam_enc= new Array('m10t.gru','m10t.tip_doc-m25t.cod-m25t.des','m10t.num_doc','m10t.gen','m10t.fec_nac', '@edad','m10t.dep_nac-m23t.cod-m23t.des','m10t.ciu_nac-m24t.cod-m24t.des','m10t.dir','m10t.ciu_dir-m24t.cod-m24t.des','m10t.tel','m10t.cel_est','m10t.cor_est','m10t.col_ant','m10t.fec_ing','m10t.obs','m10t.nue','m10t.fec_mat','m10t.adm','m10t.fec_adm','m10t.est');
			break;
		case 'm12t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduado', 'Año Promoción', 'Es Acudiente');
			var cam_enc= new Array('m12t.ced','m12t.nom','m12t.nom2','m12t.ape1','m12t.ape2','m12t.cel','m12t.cor','m12t.niv_acad','m12t.pro','m12t.emp','m12t.car','m12t.tel_emp','m12t.es_gra','m12t.ano_gra','m12t.es_acu');
			break;
		case 'm13t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduada', 'Año Promoción', 'Es Acudiente');
			var cam_enc= new Array('m13t.ced','m13t.nom','m13t.nom2','m13t.ape1','m13t.ape2','m13t.cel','m13t.cor','m13t.niv_acad','m13t.pro','m13t.emp','m13t.car','m13t.tel_emp','m13t.es_gra','m13t.ano_gra','m13t.es_acu');
			break;
		case 'm11t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre', 'Primer Apellido', 'Segundo Apellido','Dirección','Teléfono', 'Celular', 'Correo');
			var cam_enc= new Array('m11t.ced','m11t.nom1','m11t.nom2','m11t.ape1','m11t.ape2','m11t.dir','m11t.tel','m11t.cel','m11t.cor');
			break;
		case 'm11t_1':
			var res_tip= new Array('Cédula','Nombre','Teléfono', 'Correo');
			var cam_enc= new Array('m11t.ced_con_adi','m11t.con_adi','m11t.tel_con_adi','m11t.cor_con_adi');
			break;
		case 'm15t':
			var res_tip= new Array('Grupo Sanguíneo','EPS');
			var cam_enc= new Array('m15t.gru_san','m15t.eps');
			break;	
	}
	
	for(i=0;i<(res_tip.length);i++){
		opt1 = document.createElement('option');
		opt1.value=cam_enc[i];
		opt1.text=res_tip[i];
		selectDestino.appendChild(opt1);
	}
	
	
}

function cargaAnchoCampo_incluir(idSelectOrigen)
{
	
	var selectOrigen=document.getElementById(idSelectOrigen);
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	mat_pos=idSelectOrigen.split("_");
	posicion=mat_pos[2];

	opcion=selectOrigen.selectedIndex - 1;

	idSelectOrigen2 = "cboinc_cat_" + posicion;
	var selectOrigen2=document.getElementById(idSelectOrigen2);
	var opcionSeleccionada2=selectOrigen2.options[selectOrigen2.selectedIndex].value;

	switch(opcionSeleccionada2){
		case 'm10t':
			var res_tip= new Array('Grupo', 'Tip. Doc.', 'Núm. Documento', 'Sexo', 'Fecha de Nacimiento', 'Departamento de Nacimiento', 'Ciudad de Nacimiento', 'Dirección', 'Ciudad de Residencia', 'Teléfono', 'Celular', 'Correo', 'Institución de Procedencia', 'Fecha de Ingreso', 'Observación','Nuevo','Fecha de Matrícula','Admitido','Fecha de Admisión','Estrato');
			var anc_col= new Array('10', '30', '20', '10', '20', '30', '30', '65', '30', '20', '25', '50', '50', '15', '50','10','20','20');
			break;
		case 'm12t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduado', 'Año Promoción', 'Es Acudiente');
			var anc_col= new Array('20', '30', '30', '30', '30', '25', '50', '30', '30', '50', '30', '20', '20', '20', '20');
			break;
		case 'm13t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre','Primer Apellido','Segundo Apellido','Celular', 'Correo', 'Nivel Académico','Profesión','Empresa', 'Cargo', 'Teléfono Empresa', 'Es Graduada', 'Año Promoción', 'Es Acudiente');
			var anc_col= new Array('20', '30', '30', '30', '30', '25', '50', '30', '30', '50', '30', '20', '20', '20', '20');
			break;
		case 'm11t':
			var res_tip= new Array('Cédula','Primer Nombre','Segundo Nombre', 'Primer Apellido', 'Segundo Apellido','Dirección','Teléfono', 'Celular', 'Correo');
			var anc_col= new Array('20', '30', '30', '30', '30', '50', '30', '30', '50');
			break;
		case 'm11t_1':
			var res_tip= new Array('Cédula','Nombre','Teléfono', 'Correo');
			var anc_col= new Array('20', '50', '30', '50');
			break;
		case 'm15t':
			var res_tip= new Array('Grupo Sanguíneo','EPS');
			var anc_col= new Array('20', '50');
			break;	
	}
	document.getElementById('txtanc_cam' + posicion).value = anc_col[opcion];
}

function cargaActividades(idSelectOrigen, perSeleccionado)
{

	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.value;

	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada=="")
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects[x])
		{
			selectActual=document.getElementById(listadoSelects[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); 
			nuevaOpcion.value=0; 
			nuevaOpcion.innerHTML="Digite el código...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
		alert("Digite el Código");
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		//alert("select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&periodo="+perSeleccionado);
		ajax.open("GET", "select_cod_act.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&periodo="+perSeleccionado, true); //
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaDepartamentos(idSelectOrigen, idSelectDestino1, idSelectDestino2, Requerido){
	var selectOrigen=document.getElementById(idSelectOrigen);
	var opcionSeleccionada=document.getElementById(idSelectOrigen).value;
	if(opcionSeleccionada=="")
	{
		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino1);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option"); 
		nuevaOpcion.value=""; 
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);

		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino2);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option"); 
		nuevaOpcion.value=""; 
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);
	}
	else{
		if(opcionSeleccionada=="-1")
		{
			var selectActual=null;
			selectActual=document.getElementById(idSelectDestino1);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); 
			nuevaOpcion.value="-1"; 
			nuevaOpcion.innerHTML="(NO/APLICA)";
			selectActual.appendChild(nuevaOpcion);
			

			var selectActual=null;
			selectActual=document.getElementById(idSelectDestino2);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); 
			nuevaOpcion.value="-1"; 
			nuevaOpcion.innerHTML="(NO/APLICA)";
			selectActual.appendChild(nuevaOpcion);
			
		}else{
			if(opcionSeleccionada=="1")
			{
				// Obtengo el elemento del select que debo cargar
				var selectDestino1=document.getElementById(idSelectDestino1);
				var selectDestino2=document.getElementById(idSelectDestino2);
				// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
				var ajax=nuevoAjax();
				ajax.open("GET", "select_pai_dep.php?select1="+idSelectDestino1+"&select2="+idSelectDestino2+"&opcion="+opcionSeleccionada+"&requerido="+Requerido, true); //+"&periodo="+perSeleccionado
				ajax.onreadystatechange=function() 
				{ 
					if (ajax.readyState==1)
					{
						// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
						selectDestino1.length=0;
						var nuevaOpcion=document.createElement("option");
						nuevaOpcion.value=0;
						nuevaOpcion.innerHTML="Cargando...";
						selectDestino1.appendChild(nuevaOpcion);
						

						selectDestino2.length=0;
						var nuevaOpcion=document.createElement("option");
						nuevaOpcion.value=0;
						nuevaOpcion.innerHTML="Cargando...";
						selectDestino2.appendChild(nuevaOpcion);
						
					}
					if (ajax.readyState==4)
					{
						selectDestino1.parentNode.innerHTML=ajax.responseText;

						var selectActual=null;
						selectActual=document.getElementById(idSelectDestino2);
						selectActual.length=0;
						
						var nuevaOpcion=document.createElement("option"); 
						nuevaOpcion.value=""; 
						nuevaOpcion.innerHTML="...";
						selectActual.appendChild(nuevaOpcion);
						
					} 
				}
				ajax.send(null);
			}else{
				var nueva_opcion = prompt("Digite Pais/Región/Ciudad", "")
				if (nueva_opcion == null || nueva_opcion == ""){
					document.getElementById(idSelectOrigen).value="";

					var selectActual=null;
					selectActual=document.getElementById(idSelectDestino1);
					selectActual.length=0;
					
					var nuevaOpcion=document.createElement("option"); 
					nuevaOpcion.value=""; 
					nuevaOpcion.innerHTML="...";
					selectActual.appendChild(nuevaOpcion);

					var selectActual=null;
					selectActual=document.getElementById(idSelectDestino2);
					selectActual.length=0;
					
					var nuevaOpcion=document.createElement("option"); 
					nuevaOpcion.value=""; 
					nuevaOpcion.innerHTML="...";
					selectActual.appendChild(nuevaOpcion);
				}else{

					var selectActual=null;
					selectActual=document.getElementById(idSelectDestino1);
					selectActual.length=0;
					
					opt1 = document.createElement('option');
					opt1.value=nueva_opcion;
					opt1.text=nueva_opcion;
					selectActual.appendChild(opt1);
					document.getElementById(idSelectDestino1).value=nueva_opcion;

					var selectActual=null;
					selectActual=document.getElementById(idSelectDestino2);
					selectActual.length=0;
					
					var nuevaOpcion=document.createElement("option");
					nuevaOpcion.value="-1";
					nuevaOpcion.innerHTML="(NO/APLICA)";
					selectActual.appendChild(nuevaOpcion);
				}
			}
		}
	}

}

function cargaCiudades(idSelectOrigen, idSelectDestino, Requerido)
{
	var selectOrigen=document.getElementById(idSelectOrigen);
	var opcionSeleccionada=document.getElementById(idSelectOrigen).value;
	if(opcionSeleccionada=="")
	{
		var selectActual=null;
		selectActual=document.getElementById(idSelectDestino);
		selectActual.length=0;
		
		var nuevaOpcion=document.createElement("option"); 
		nuevaOpcion.value=""; 
		nuevaOpcion.innerHTML="...";
		selectActual.appendChild(nuevaOpcion);
		selectActual.disabled=true;
	}else{
		// Obtengo el elemento del select que debo cargar
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_dep_ciu.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&requerido="+Requerido, true); //+"&periodo="+perSeleccionado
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

function cargaGrupos(idSelectOrigen, cod_are)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects2, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Si el usuario eligio la opcion "Elige", no voy al servidor y pongo los selects siguientes en estado "Selecciona opcion..."
	if(opcionSeleccionada==0)
	{
		var x=posicionSelectDestino, selectActual=null;
		// Busco todos los selects siguientes al que inicio el evento onChange y les cambio el estado y deshabilito
		while(listadoSelects2[x])
		{
			selectActual=document.getElementById(listadoSelects2[x]);
			selectActual.length=0;
			
			var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Selecciona un grupo...";
			selectActual.appendChild(nuevaOpcion);	selectActual.disabled=true;
			x++;
		}
	}
	// Compruebo que el select modificado no sea el ultimo de la cadena
	else if(idSelectOrigen!=listadoSelects[listadoSelects2.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects2[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_mae_gru.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada+"&opcion2="+cod_are, true); //+"&periodo="+perSeleccionado
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}

function cargaResponsable(idSelectOrigen)
{
	// Obtengo la posicion que ocupa el select que debe ser cargado en el array declarado mas arriba
	var posicionSelectDestino=buscarEnArray(listadoSelects5, idSelectOrigen)+1;
	// Obtengo el select que el usuario modifico
	var selectOrigen=document.getElementById(idSelectOrigen);
	//var perSeleccionado=document.getElementByname("txtper").value;
	// Obtengo la opcion que el usuario selecciono
	var opcionSeleccionada=selectOrigen.options[selectOrigen.selectedIndex].value;
	// Compruebo que el select modificado no sea el ultimo de la cadena
	if(idSelectOrigen!=listadoSelects5[listadoSelects5.length-1])
	{
		// Obtengo el elemento del select que debo cargar
		var idSelectDestino=listadoSelects5[posicionSelectDestino];
		var selectDestino=document.getElementById(idSelectDestino);
		// Creo el nuevo objeto AJAX y envio al servidor el ID del select a cargar y la opcion seleccionada del select origen
		var ajax=nuevoAjax();
		ajax.open("GET", "select_tip_res.php?select="+idSelectDestino+"&opcion="+opcionSeleccionada, true); //+"&periodo="+perSeleccionado
		ajax.onreadystatechange=function() 
		{ 
			if (ajax.readyState==1)
			{
				// Mientras carga elimino la opcion "Selecciona Opcion..." y pongo una que dice "Cargando..."
				selectDestino.length=0;
				var nuevaOpcion=document.createElement("option"); nuevaOpcion.value=0; nuevaOpcion.innerHTML="Cargando...";
				selectDestino.appendChild(nuevaOpcion); selectDestino.disabled=true;	
			}
			if (ajax.readyState==4)
			{
				selectDestino.parentNode.innerHTML=ajax.responseText;
			} 
		}
		ajax.send(null);
	}
}