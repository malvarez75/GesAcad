
function convivencia_crear(obj, fec) 
{
	num=document.frming_obs_est.txtcon.value
	ced=document.frming_obs_est.txtcedula.value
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
	ele.title='Al desactivar esta casilla no se incluirá la observación'
	contenedor.appendChild(ele); 

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num);  
	lbl.title='Al desactivar esta casilla no se incluirá la observación'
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
	ele.name = 'txtord'+num; 
	ele.value = num; 
	ele.maxLength = 2;
	ele.disabled=true;
	ele.title = num;
	ele.size=2;
	contenedor.appendChild(ele); 
	
	ele = document.createElement('input'); 
	ele.type = 'date'; 
	ele.name = 'txtfec'+num; 
	ele.value = fec;
	ele.style='width:10%; ';  
	ele.title = fec;
	
	contenedor.appendChild(ele); 	

	ele = document.createElement('select'); 
	ele.type = 'select';
	ele.style='width:10%; '; 
	ele.name = 'txttip'+num; 
	
	opt1 = document.createElement('option');
	opt2 = document.createElement('option');
	opt3 = document.createElement('option');
	
	opt1.value='1';
	opt1.text='Falta';
	opt1.selected=true;
	opt2.value='2';
	opt2.text='Felicitación';
	opt3.value='3';
	opt3.text='Otro';
	
	ele.title='Tipo'
	contenedor.appendChild(ele); 
	ele.appendChild(opt1);
	ele.appendChild(opt2);
	ele.appendChild(opt3);
	
	ele = document.createElement('textarea'); 
	ele.style.width='100%';
	ele.name = 'txtdes'+num; 
	ele.id = 'txtdes'+num;
	ele.title = 'Digite aquí la observación';
	ele.placeholder = 'Digite aquí la observación';
	contenedor.appendChild(ele); 
	
	ele = document.createElement('input'); 
	ele.type = 'hidden'; 
	ele.name = 'txtced'+num; 
	ele.value = ced; 
	contenedor.appendChild(ele);
	
	
	contador(num);
}
function contador(numero) {
	document.frming_obs_est.txtcon.value=numero;
}
function guardar() 
{
	can=document.frming_obs_est.txtcon.value;
	if(can==0)
	{
		alert('Debe Agregar alguna observación');
	}
	else
	{
		if (confirm('Desea guardar?')) 
		{
			document.frming_obs_est.submit()
		}
	}
}		


function validar_digitar(pagina)
{
	grupo=document.frmgru_asi.cbogrupos.value;
	per=document.frmgru_asi.cboperiodo.value;
	if(grupo=='0')
	{
		alert('Seleccione un grupo');
	}
	else
	{
		if (confirm('Desea ingresar observaciones?')) 
		{
			window.location.href = 'page.php?p=' + pagina + '&g=' + grupo + '&per=' + per;
		}
	}
}
function condensado_valoraciones(pagina)
{
	grupo=document.frmgru_asi.cbogrupos.value;
	per=document.frmgru_asi.cboperiodo.value;
	if(grupo=='0')
	{
		alert('Seleccione un grupo');
	}
	else
	{
		if (confirm('Desea ver las observaciones del grupo?')) 
		{
			window.location.href = 'page.php?p=' + pagina + '&g=' + grupo + '&per=' + per;
		}
	}
}

function condensado_valoraciones_sec(s)
{
	per=document.frmgru_asi.cboperiodo.value;
	if (confirm('Desea ver las observaciones de la sección?')) 
	{
		window.location.href = 'page.php?p=condensado_valoraciones_seccion&s=' + s + '&per=' + per;
	}
}
function comparativo_valoraciones_sec(s)
{
	per=document.frmgru_asi.cboperiodo.value;
	if (confirm('Desea ver los comparativos de la sección?')) 
	{
		window.location.href = 'page.php?p=comparativo_valoraciones_seccion&s=' + s + '&per=' + per;
	}
}
function volver_ingresar_observacion(pagina)
{
	gru=document.frming_obs_est.txtgru.value;
	per=document.frming_obs_est.txtper.value;
	if (confirm('Desea salir?')) 
	{
		window.location.href = 'page.php?p=' + pagina + '&g=' + gru + '&per=' + per;
	}
}
function volver_seleccionar_grupo(pagina)
{
	per=document.frming_obs.txtper.value;
	window.location.href = 'page.php?p=' + pagina + '&per=' + per;
}


function observacion_maestro_crear(obj, fec) 
{
	num=document.frming_obs_est.txtcon.value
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
	ele.title='Al desactivar esta casilla no se incluirá la observación'
	contenedor.appendChild(ele);

	lbl = document.createElement('Label'); 
	lbl.setAttribute('for','chk'+num);  
	lbl.title='Al desactivar esta casilla no se incluirá la observación'
	contenedor.appendChild(lbl);

	ele = document.createElement('span'); 
	lbl.appendChild(ele); 

	ele = document.createElement('input'); 
	ele.type = 'hidden'; 
	ele.name = 'txtid'+num; 
	ele.value = 0; 
	contenedor.appendChild(ele); 
	
	ele = document.createElement('input'); 
	ele.type = 'date'; 
	ele.name = 'txtfec'+num; 
	ele.value = fec; 
	ele.title = fec;
	
	contenedor.appendChild(ele); 	

	ele = document.createElement('select'); 
	ele.type = 'select'; 
	ele.name = 'txttip'+num; 
	
	opt1 = document.createElement('option');
	opt2 = document.createElement('option');
	opt3 = document.createElement('option');
	
	opt1.value='0';
	opt1.text='Falta';
	opt1.selected=true;
	opt2.value='1';
	opt2.text='Felicitación';
	opt3.value='2';
	opt3.text='Otro';
	
	ele.title='Tipo'
	contenedor.appendChild(ele); 
	ele.appendChild(opt1);
	ele.appendChild(opt2);
	ele.appendChild(opt3);
	
	ele = document.createElement('input'); 
	ele.type = 'textarea'; 
	ele.name = 'txtobs'+num; 

	ele = document.createElement('textarea');
	ele.style.width='100%';
	ele.name = 'txtobs'+num; 
	ele.title = 'Digite aquí la observación';
	ele.placeholder = 'Digite aquí la observación';
	contenedor.appendChild(ele); 
	
	contador(num);
}