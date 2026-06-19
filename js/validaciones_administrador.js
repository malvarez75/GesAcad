function parametros_separar_cupo(id){
	if(document.getElementById(id).checked){
		document.getElementById('divsep_cup').style="display: block;";
		document.getElementById('txtfec_ini_sep_cup').focus();
	}else{
		document.getElementById('divsep_cup').style="display: none;";
	}
}

function parametros_edad_inscripcion(id){
	if(document.getElementById(id).checked){
		document.getElementById('diveda_ins').style="display: block;";
		document.getElementById("cbofec_ref_eda_ins").setAttribute("required", "");
		document.getElementById("cbofec_ref_eda_ins").required=true;
	}else{
		document.getElementById('diveda_ins').style="display: none;";
		document.getElementById("cbofec_ref_eda_ins").setAttribute("required", "");
		document.getElementById("cbofec_ref_eda_ins").required=false;
	}
}

function parametros_edad_inscripcion_crear(mat_niv, mat_des, mat_val){

	num=document.getElementById('txtcon_eda').value;

	num2 = parseInt(num);

	fi = document.getElementById('uleda_ins');

	contenedor = document.createElement('li');
	fi.appendChild(contenedor);

	contenedor2 = document.createElement('div');
	contenedor2.style='width:33%; display:inline-block;';
	contenedor.appendChild(contenedor2);

	ele       = document.createElement('select'); 
	ele.type  = 'select'; 
	ele.name  = 'cboniv_eda' + num2; 
	ele.id    = 'cboniv_eda' + num2; 
	ele.title = 'Nivel';
	ele.style = 'width:100%;';
	contenedor2.appendChild(ele);

	res_niv = mat_niv.split(";");
	res_des = mat_des.split(";");
	res_val = mat_val.split(";");

	for(i=0;i<res_niv.length;i++){
		opt1 = document.createElement('option');
		opt1.value=res_val[i];
		opt1.title=res_des[i];
		opt1.text=res_des[i];
		ele.appendChild(opt1);
	}

	contenedor2 = document.createElement('div');
	contenedor2.style='width:33%; display:inline-block;';
	contenedor.appendChild(contenedor2);

	ele = document.createElement('input'); 
	ele.type = 'number'; 
	ele.id = 'txteda_min'+num2; 
	ele.name = 'txteda_min'+num2; 
	ele.title = 'Edad Mínima para el Aspirante';
	ele.style ='width:100%;';
	contenedor2.appendChild(ele); 

	contenedor2 = document.createElement('div');
	contenedor2.style='width:33%; display:inline-block;';
	contenedor.appendChild(contenedor2);

	ele = document.createElement('input'); 
	ele.type = 'number'; 
	ele.id = 'txteda_max'+num2; 
	ele.name = 'txteda_max'+num2; 
	ele.title = 'Edad Máxima para el Aspirante';
	ele.style ='width:100%;';
	contenedor2.appendChild(ele);

	num2 = parseInt(num) + 1;

	aumentar_contador_edad(num2); 
}

function aumentar_contador_edad(num){
	document.getElementById('txtcon_eda').value = num;
}


function cambiarNivelesAsignarMaestros(id){
	var seccion = document.getElementById(id).value;

	$.ajax({
          type:"POST",
          url: "consulta_cam_niv_asi_mae.php",
          data:"seccion=" + seccion,
          dataType:"json",
          success: function(data){
          	if(data){
          		$('#cboniv').empty();
				$('#cboniv')
				  .append($('<option>', { value : '' })
				  .text('Seleccione un nivel...'));
				$('#cboniv')
				  .append($('<option>', { value : '-99' })
				  .text('Todos'));
				$.each(data, function(key, value) {
				$('#cboniv')
				  .append($('<option>', { value : value.valor })
				  .text(value.descripcion));
				});
				$('#cbogru').empty();
				$('#cbogru')
				  .append($('<option>', { value : '' })
				  .text('Seleccione un nivel...'));
          	}          	
          }
    });
}

function cambiarGruposAsignarMaestros(id){
	var seccion = document.getElementById('cbosec').value;
	var nivel = document.getElementById(id).value;

	if(nivel=="-99"){
		$('#cbogru').empty();
		$('#cbogru')
		  .append($('<option>', { value : '-99' })
		  .text('Todos'));
	}else{
		$.ajax({
	          type:"POST",
	          url: "consulta_cam_gru_asi_mae.php",
	          data:"seccion=" + seccion + "&nivel=" + nivel,
	          dataType:"json",
	          success: function(data){
	          	if(data){
	          		$('#cbogru').empty();
					$('#cbogru')
					  .append($('<option>', { value : '' })
					  .text('Seleccione un grupo...'));
					$('#cbogru')
					  .append($('<option>', { value : '-99' })
					  .text('Todos'));
					$.each(data, function(key, value) {
					$('#cbogru')
					  .append($('<option>', { value : value.gru })
					  .text(value.gru));
					});				
	          	}          	
	          }
	    });
	}
}

function mostrar_cantidad_llegadas_tarde(id){
	var objeto = document.getElementById(id);

	if(objeto.checked){
		document.getElementById('txtcan_lleg_tar').style="width: 100px; display: inline-block;";
	}else{
		document.getElementById('txtcan_lleg_tar').style="width: 100px; display: none;";
		document.getElementById('txtcan_lleg_tar').value = "";
	}
}

function mostrar_dir_pad_sem(id){
	var objeto = document.getElementById(id);
	if(objeto.checked){
		document.getElementById('dir_pad_sem').style="display: block;";
	}else{
		document.getElementById('dir_pad_sem').style="display: none;";
		document.getElementById('chkgen_cue_sem').checked=false;
		document.getElementById('cbocod_con_car_sem').selectedIndex = -1;
		document.getElementById('chkcob_ind_pad_sem').checked=false;
		document.getElementById("cbocod_con_car_sem").setAttribute("required", "");
		document.getElementById("cbocod_con_car_sem").required=false;
	}
}

function mostrar_cob_pad_sem(id){
	var objeto = document.getElementById(id);
	if(objeto.checked){
		document.getElementById('cob_pad_sem').style="display: block;";
		document.getElementById("cbocod_con_car_sem").setAttribute("required", "");
		document.getElementById("cbocod_con_car_sem").required=true;
	}else{
		document.getElementById('cob_pad_sem').style="display: none;";
		document.getElementById('cbocod_con_car_sem').selectedIndex = -1;
		document.getElementById('chkcob_ind_pad_sem').checked=false;
		document.getElementById("cbocod_con_car_sem").setAttribute("required", "");
		document.getElementById("cbocod_con_car_sem").required=false;
	}
}

/*****************para el arrastre en el archivo *********/
function start_archivo(e) {
    // Obtenemos el elemento LI que contiene el archivo
    const liElement = e.currentTarget.closest('li');
    
    // Crear un selector único para este elemento
    const uniqueSelector = `li[data-drag-id="${liElement.dataset.dragId || Date.now()}"]`;
    liElement.dataset.dragId = liElement.dataset.dragId || Date.now();
    
    e.dataTransfer.setData('text/plain', JSON.stringify({
        origen: liElement.innerHTML,
        carpeta: liElement.querySelector('.linkMostrarArchivo').getAttribute('data-carpeta'),
        archivo: liElement.querySelector('.linkMostrarArchivo').getAttribute('data-archivo'),
        selector: uniqueSelector  // Guardamos el selector en lugar del elemento
    }));
    
    // Efecto visual durante el arrastre
    e.currentTarget.style.opacity = '0.4';
}

// Función cuando un archivo entra en una zona de destino
function enter_archivo(e) {
    e.preventDefault();
    // Resaltamos visualmente la carpeta destino
    if (e.currentTarget.classList.contains('linkCarpeta')) {
        e.currentTarget.style.backgroundColor = '#e8f4f8';
        e.currentTarget.style.borderRadius = '3px';
    }
}

// Función cuando un archivo sale de una zona de destino
function leave_archivo(e) {
    e.preventDefault();
    // Quitamos el resaltado visual
    if (e.currentTarget.classList.contains('linkCarpeta')) {
        e.currentTarget.style.backgroundColor = '';
        e.currentTarget.style.borderRadius = '';
    }
    e.currentTarget.classList.remove(
		"carpeta-drag-hover"
	);
}

// Función para permitir el drop
function over_archivo(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'copy';
	/*let carpeta = e.currentTarget;
	carpeta.classList.add(
		"carpeta-drag-hover"
	);*/
}

// Función que se ejecuta al soltar el archivo en una carpeta
function drop_archivo(e) {
    e.preventDefault();

    e.currentTarget.classList.remove(
		"carpeta-drag-hover"
	);

    // CASO 1:
    // viene desde Windows
    if(e.dataTransfer.files.length > 0){
    	let archivos = e.dataTransfer.files;

		let carpeta =
		e.currentTarget.dataset.directorio;

		let mensaje =
		"Va a cargar " +
		archivos.length +
		" archivo(s) en la carpeta:\n\n" +
		carpeta +
		"\n\n¿Desea continuar?";

		if(!confirm(mensaje)){
			return false;
		}
        cargarArchivosDesdeDrop(e);
        return false;
    }
    
    // Restaura el estilo de la carpeta destino
    if (e.currentTarget.classList.contains('linkCarpeta')) {
        e.currentTarget.style.backgroundColor = '';
        e.currentTarget.style.borderRadius = '';
    }
    
    const data = JSON.parse(e.dataTransfer.getData('text/plain'));
    const destinoCarpeta = e.currentTarget.getAttribute('data-carpeta');
    const destinoDirectorio = e.currentTarget.getAttribute('data-directorio');
    const nuevaRuta = `${destinoCarpeta}/${destinoDirectorio}`;
    
    if (!confirm(`¿Mover ${data.archivo} a ${destinoDirectorio}?`)) {
        end_archivo({ target: data.elemento });
        return;
    }
    
    const cp = `${data.carpeta};${nuevaRuta};${data.archivo}`;
    
    $.ajax({
        type: "POST",
        url: "consulta_mov_arc_gua.php", 
        data: { cp: cp },
        dataType: "json",
        success: function(respuesta) {
            if (respuesta.success) {
                // Eliminar el elemento original
                const originalElement = document.querySelector(data.selector);
                originalElement?.remove();
                
                // Agregar al nuevo destino
                const destinoDiv = document.getElementById(
                    `${destinoCarpeta.replace(/\//g, '_')}_${destinoDirectorio}`
                );
                
                if (destinoDiv) {
                    const ulElement = destinoDiv.querySelector('ul');
                    if (ulElement) {
                        // Clonar el elemento original (para mantener todos sus atributos y estilos)
                        const nuevoLi = originalElement?.cloneNode(true) || document.createElement('li');
                        
                        // Actualizar el data-carpeta del enlace interno
                        const linkArchivo = nuevoLi.querySelector('.linkMostrarArchivo');
                        if (linkArchivo) {
                            linkArchivo.setAttribute('data-carpeta', nuevaRuta);
                            
                            // También actualizar data-carpeta en el botón de eliminar si es necesario
                            const btnEliminar = nuevoLi.querySelector('.ArchivoEliminar');
                            if (btnEliminar) {
                                btnEliminar.setAttribute('data-carpeta', nuevaRuta);
                            }
                        }

                        const ArchivoPermisos = nuevoLi.querySelector('.ArchivoPermisos');
                        if (ArchivoPermisos) {
                            ArchivoPermisos.setAttribute('data-carpeta', nuevaRuta);
                            nombre_carpeta=nuevaRuta.split("/");
                            nombre = nombre_carpeta[nombre_carpeta.length - 1];
                            ArchivoPermisos.setAttribute('data-nombre_carpeta', nombre);
                        }
                        
                        // Asegurar que el LI mantenga los atributos de drag
                        nuevoLi.setAttribute('draggable', 'true');
                        nuevoLi.setAttribute('ondragstart', 'start_archivo(event)');
                        nuevoLi.setAttribute('ondragenter', 'return enter_archivo(event)');
                        nuevoLi.setAttribute('ondragleave', 'return leave_archivo(event)');
                        nuevoLi.setAttribute('ondragend', 'end_archivo(event)');
                        
                        // Agregar al inicio de la lista
                        ulElement.prepend(nuevoLi);
                    }
                }
            } else {
                alert(`Error: ${respuesta.message}`);
                end_archivo({ target: data.elemento });
            }
        },
        error: function(xhr, status, error) {
            console.error("Error AJAX:", error);
            alert("Error al mover el archivo");
            end_archivo({ target: data.elemento });
        }
    });
}

// Función que se ejecuta al finalizar el arrastre (éxito o cancelación)
function end_archivo(e) {
    // Restauramos la opacidad del elemento
    if (e.currentTarget.style) {
        e.currentTarget.style.opacity = '1';
    }
}

