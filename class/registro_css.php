<?php

class registro_css
{

	function estilos_css(){
		@session_start();
		$obj_fun = new functions();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("select * from c02t where (ins='{$_SESSION['ie']}')");
		if($obj_bd->numregistros>0){
			$r=$obj_bd->bd_extraer();
			$col0=$obj_fun->decrypt($r['cp0']);
			$col1=$obj_fun->decrypt($r['cp1']);
			$col2=$obj_fun->decrypt($r['cp2']);
			$col3=$obj_fun->decrypt($r['cp3']);
			$col4=$obj_fun->decrypt($r['cp4']);
			$col5=$obj_fun->decrypt($r['cp5']);
			$col6=$obj_fun->decrypt($r['cp6']);
			$col7=$obj_fun->decrypt($r['cp7']);
			$col8=$obj_fun->decrypt($r['cp8']);
			$col9=$obj_fun->decrypt($r['cp9']);
			$col10=$obj_fun->decrypt($r['cp10']);
			$col11=$obj_fun->decrypt($r['cp11']);
		}
		$texto="
		<style>
			*{
				border:0;
				margin:0;
				padding:0;	
			}

			article, figcaption, figure, footer, header, hgroup, nav, section {
				display:block;
			} 

			/*estilos del sitio*/

			html, body {
		      height: 100%;
		      box-sizing: border-box;
		      
		      overflow: hidden;
		    }

			body{";
				$texto.="background:".$col0.";
				color:#FFF;
				font-family:Arial;
				font-size: 1em;	
			}

			a{
				color:".$col2.";
				text-decoration:none;
			}

			a:hover{
				color:".$col3.";	
			}

			figcaption{
				font-size:0.85em;
				padding:0.25em;
				text-align:center;
			}

			img, video{
				max-width: 100%;	
			}

			header, section#contenido, footer{
				background:#FFF; 
				//margin: 0 auto;
				//max-width: 95%;
				text-align: center;
				//border:0.1em solid #FF0000;
				
			}
			/* Estilos para el header */
			header {
			    position: relative;
			    width: 100%;
			    padding: 10px 0;
			    text-align: left; /* Alineación general a la izquierda */
			    display: flex;
			    justify-content: space-between;
			    align-items: flex-start; /* Alinear elementos en la parte superior */
			    flex-wrap: wrap;
			    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
			}

			/* Estilos para el título/logo */
			header h1 {
			    margin: 0;
			    padding: 0;
			    text-align: left;
			    align-self: flex-start; /* Forzar alineación superior */
			    flex-grow: 1;
			}

			/* Estilos para la imagen del logo */
			header h1 a img {
			    max-height: 80px; /* Altura máxima para controlar el tamaño */
			    width: auto;
			    object-fit: contain;
			    vertical-align: top; /* Alinear imagen en la parte superior */
			    margin: 0;
			    padding-left: 20px;
			}

			/* Estilos para el menú de navegación */
			header nav {
			    align-self: flex-start; /* Alinear en la parte superior */
			    text-align: right;
			    padding-top: 0;
			    margin-top: 0;
			}
			header h1, nav{
				display:inline-block;
				max-width:100%;
				vertical-align:middle;
			}

			#login{
				color:#000;
				padding: 5px;
				margin: 5px;
			}

			#img_menu{
				visibility: hidden; 
				position: relative; 
				top: 100; 
				right:10;
			}

			ul{
				list-style:none;	
			}

			nav li{
				display:inline-block;
				padding: 0.1em;
				vertical-align:top;
			}

			nav ul a{
				background:".$col4.";
				border:0.1em solid ".$col5.";
				border-radius:0em;
				display:block;
				color:".$col6.";
				font-size:1.2em;
				/*font-weight:bold;*/
				padding 0.2em;
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
			}

			nav ul a:hover{
				background:".$col5.";
				border: 0.1em solid ".$col4.";
				border-radius: 0em;
				color: ".$col7.";
			}
			input[name='txtusu'], input[name='txtpas']{
				width:65px;	
			}

			input,  textarea,  select{ 
			    border:1px solid #c5c5c5;
			    border-radius:4px;
			    color: #000;
			    font-size: 12px;
			    height: 30px;
			    padding:3px;
			    width: 50%;
			    text-align: left;
			}

			input:focus,  textarea:focus,  select:focus {
			    background: #fff; 
			    border:1px solid #555;
			    border-radius:4px; 
			    box-shadow: 0 0 3px #aaa; 
			}

			/* === Estilos de Validacion === */

			input:required:valid,  textarea:required:valid,  select:required:valid {
			    box-shadow: 0 0 5px #bdebf0;
			    border-color: #c5c5c5;
			}

			input:focus:invalid,  textarea:focus:invalid,  select:focus:invalid {
			    box-shadow: 0 0 5px #d45252;
			    border-color: #c5c5c5;
			}

			input:disabled,  textarea:disabled,  select:disabled {
			    color:#000;
				font-weight:bold;	
			}

			.bot_log{
				background:".$col8.";
				border:0.1em solid #0CC;
				border-radius: 3px;
				color:#".$col10.";
				font-size:0.8em;
				font-weight:bold;
				padding 0.2em;
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
				width:100px;
			}

			.bot_log:hover{
				background:".$col9.";
				border: 0.1em solid #006;
				border-radius: 0em;
				color: ".$col11.";
			}
			
			#portapdf {
			    width: 95%;
			    height: 300px;
			    border: 1px solid #484848;
			    margin: 0 auto;
			}


			section#principal, aside{
				//background:".$col1.";
				border-radius: 0em;
				display:inline-block;
				margin: 0 auto;
				max-width:100%;
				padding: 0.25em;
				vertical-align:top;
				width:83%;
				box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
				min-height: calc(100vh - 185px);
				max-height: calc(100vh - 185px);
				overflow-y: auto;
			}

			aside h2 {
			    background: none repeat scroll 0 0 #c1c1c1;
				//border:#FF6 solid 1px;
			    border-radius: 5px;
			    color: #003;
			    display: block;
			    
			    font-size: 14px;
			    padding: 5px;
			    max-width: 600px;
				margin:0 auto;
			}

			article#galeria-inicio{
				border-radius:0em;
				margin:0.5em;
				padding:0.5em;
				text-align:left;
				width:95%;
			}

			aside{
				width:15%;
				display: inline-block;
			}

			aside img{
				border-radius:0em;
				
			}

			aside a{
				background:".$col4.";
				border-radius:0em;
				display:block;
				color:".$col6.";
				font-size:0.8em;
				padding: 10px;
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
				max-width:100%;
				text-align: left;
			}

			aside a:hover{
				background:".$col5.";
				border-radius: 0;
				color: ".$col7.";
				max-width:95%;
			}

			footer{
				color:#000;
				font-size: 0.85em;
				padding: 0.75em 0;
				/*position: fixed; 
    			bottom: 0;
    			border-top: solid 0.1em;
    			width:100%;*/	
			}

			#asignaturas_estudiante ul{
				max-width: 95%;
				margin: auto;
			}

			.enc_asignatura{
				background: #FFFFFF;
				color: #000000;
				border-bottom: 0.1em solid #9D9D9D;
				text-align: left;
				border-radius: 5px;
				font-size: 0.8em;
				padding: 10px;
			}

			.enc_asignatura_activo{
				background: #747474;
				color: #FFFFFF;
				border-bottom: 0.1em solid #9D9D9D;
				text-align: left;
				font-size: 0.8em;
				font-weight: bold;
				border-radius: 5px;
				font-style: italic;
				padding: 10px;
			}

			#aside_menu ul {
			    padding: 0;
			    margin: 0;
			}

			#aside_menu li {
			    display: block;
			    margin: 3px 0;
			}

			#aside_menu a {
			    padding: 10px 15px;
			    font-size: 0.8em;
			    border-radius: 5px 0px;
			    margin: 0 10px;
			}

			#aside_menu a:hover {
			    background: #1d1d1b;
			    color: #ffffff;
			}

			/* Overlay para fondo oscuro cuando el menú está abierto */
			.menu-overlay {
			    position: fixed;
			    top: 0;
			    left: 0;
			    width: 100%;
			    height: 100%;
			    background: rgba(0,0,0,0.5);
			    z-index: 999;
			    display: none;
			}

			#cont_val_asignatura_1,#cont_val_asignatura_2,#cont_val_asignatura_3,#cont_val_asignatura_4,#cont_val_asignatura_5,#cont_val_asignatura_6,#cont_val_asignatura_7,#cont_val_asignatura_8,#cont_val_asignatura_9,#cont_val_asignatura_10,#cont_val_asignatura_11,#cont_val_asignatura_12,#cont_val_asignatura_13,#cont_val_asignatura_14,#cont_val_asignatura_15,#cont_val_asignatura_16,#cont_val_asignatura_17,#cont_val_asignatura_18,#cont_val_asignatura_19,#cont_val_asignatura_20,#cont_val_asignatura_21,#cont_val_asignatura_22,#cont_val_asignatura_23,#cont_val_asignatura_24,#cont_val_asignatura_25,#cont_val_asignatura_26,#cont_val_asignatura_27,#cont_val_asignatura_28,#cont_val_asignatura_29,#cont_val_asignatura_30,#cont_val_asignatura_31,#cont_val_asignatura_32,#cont_val_asignatura_33,#cont_val_asignatura_34,#cont_val_asignatura_35,#cont_val_asignatura_36,#cont_val_asignatura_37,#cont_val_asignatura_38,#cont_val_asignatura_39,#cont_val_asignatura_40{
				-moz-transition: height .5s;
				-ms-transition: height .5s;
				-o-transition: height .5s;
				-webkit-transition: height .5s;
				transition: height .5s;
				height: 0;
				overflow: hidden;
				box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
			}

			#cont_val_asignatura_act_1,#cont_val_asignatura_act_2,#cont_val_asignatura_act_3,#cont_val_asignatura_act_4,#cont_val_asignatura_act_5,#cont_val_asignatura_act_6,#cont_val_asignatura_act_7,#cont_val_asignatura_act_8,#cont_val_asignatura_act_9,#cont_val_asignatura_act_10,#cont_val_asignatura_act_11,#cont_val_asignatura_act_12,#cont_val_asignatura_act_13,#cont_val_asignatura_act_14,#cont_val_asignatura_act_15,#cont_val_asignatura_act_16,#cont_val_asignatura_act_17,#cont_val_asignatura_act_18,#cont_val_asignatura_act_19,#cont_val_asignatura_act_20,#cont_val_asignatura_act_21,#cont_val_asignatura_act_22,#cont_val_asignatura_act_23,#cont_val_asignatura_act_24,#cont_val_asignatura_act_25,#cont_val_asignatura_act_26,#cont_val_asignatura_act_27,#cont_val_asignatura_act_28,#cont_val_asignatura_act_29,#cont_val_asignatura_act_30,#cont_val_asignatura_act_31,#cont_val_asignatura_act_32,#cont_val_asignatura_act_33,#cont_val_asignatura_act_34,#cont_val_asignatura_act_35,#cont_val_asignatura_act_36,#cont_val_asignatura_act_37,#cont_val_asignatura_act_38,#cont_val_asignatura_act_39,#cont_val_asignatura_act_40{
				-moz-transition: height .5s;
				-ms-transition: height .5s;
				-o-transition: height .5s;
				-webkit-transition: height .5s;
				transition: height .5s;
				height: auto;
				overflow: hidden;
				box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
			}

			.val_asignatura{
				background: #FFFFFF;
				color: #000000;
				text-align: left;
				font-size: 0.8em;
				border-bottom: 0.1em solid #9D9D9D;
				padding: 5px;
				height: auto;
			}

			.enc_val_asignatura{
				background: #9BCDFF;
				color: #000000;
				text-align: left;
				font-size: 0.9em;
				font-weight: bold;
				border-radius: 5px;

			}

			.enc_val_asignatura li{
				padding: 5px;
			}

			.col_val_asignatura{
				display: inline-block;
				padding: 5px;
				margin: 1px;
			}

			.dat_val_asignatura{
				font-size: 0.9em;
			}

			.dat_val_asignatura li{
				border-bottom: 0.1em solid #9D9D9D;
				padding: 5px;
			}

			.dat_val_asignatura_des_baj{
				border-radius: 5px;
				background: #ffb0b3;
				text-align: center;
			}

			.dat_val_asignatura_des_bas{
				border-radius: 5px;
				background: #fee88d;
				text-align: center;
			}

			.dat_val_asignatura_des_alt{
				border-radius: 5px;
				background: #bbffc4;
				text-align: center;
			}

			.dat_val_asignatura_des_sup{
				border-radius: 5px;
				background: #75c5ff;
				text-align: center;
			}

			.fade{
				opacity:1;	
				filter:alpha(opacity=10);
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
			}

			.fade:hover{
				opacity:0.7;	
				filter:alpha(opacity=7);
				-ms-transition:all 0.5s ease-out;
				-moz-transition:all 0.5s ease-out;
				-o-transition:all 0.5s ease-out;
				-webkit-transition:all 0.5s ease-out;
				transition:all 0.5s ease-out;
			}

			.parpadea {
			  
			  animation-name: parpadeo;
			  animation-duration: 1s;
			  animation-timing-function: linear;
			  animation-iteration-count: infinite;

			  -webkit-animation-name:parpadeo;
			  -webkit-animation-duration: 1s;
			  -webkit-animation-timing-function: linear;
			  -webkit-animation-iteration-count: infinite;
			}

			.planeador_indicador_mostrar{
				width:83%;
				display:inline-block;
			}

			.planeador_indicador_ocultar{
				width:0%;
				display:none;
			}

			input[type='checkbox'] {
			    display:none;
			}

			input[type='checkbox'] + label span {
			    display:inline-block;
			    width:19px;
			    height:19px;
			    margin:-1px 4px 0 0;
			    vertical-align:middle;
			    background:url('img/check_radio_sheet.png') left top no-repeat;
			    cursor:pointer;
			}

			input[type='checkbox']:checked + label span {
			    background:url('img/check_radio_sheet.png') -19px top no-repeat;
			}

			.enlace_pse:hover{
				border-radius:50%;
				-webkit-border-radius:50%;
				box-shadow: 0px 0px 15px 15px #ec731e;
				-webkit-box-shadow: 0px 0px 15px 15px #ec731e;
				transform: rotate(360deg);
				-webkit-transform: rotate(360deg);
				cursor:pointer;
			}

			.contenedor_carpetas {
				vertical-align: top;
				color: #000000;
				text-align: left;
				width: 38%;
				margin-left: 4px;
				margin: auto;
				padding: 15px;
				background: #f3f6fa;
				-webkit-border-radius: 3px;
				-moz-border-radius: 3px;
				border-radius: 3px;
				-webkit-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
				-moz-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
				box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
			}

			.contenedor_carpetas_carpeta{
				font-size: 13px;
				//border: 1px solid;
				padding-left: 15px;
				padding-right: 0;
			}

			.contenedor_carpetas_carpeta_li:hover{
				background: #97AAA8;
			}

			.contenedor_carpetas_archivo {
				vertical-align: top;
				color: #000000;
				text-align: left;
				width: 58%;
				margin-left: 4px;
				margin: auto;
				padding: 15px;
				background: #f3f6fa;
				-webkit-border-radius: 3px;
				-moz-border-radius: 3px;
				border-radius: 3px;
				-webkit-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
				-moz-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
				box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
			}

			.campos_llegada_tarde{
				width: 45%;
			}

			.progreso-contenedor{
				width:100%;
				height:25px;
				background:#e9ecef;
				border-radius:15px;
				overflow:hidden;
				box-shadow:inset 0 1px 3px rgba(0,0,0,.2);
				margin-top:15px;
			}


			.progreso-barra{
				height:100%;
				width:0%;
				background:linear-gradient(
					90deg,
					#3498db,
					#2ecc71
				);
				border-radius:15px;
				transition:width .3s ease;
				position:relative;
				display:flex;
				align-items:center;
				justify-content:center;
				color:white;
				font-weight:bold;
				font-size:13px;
			}


			.progreso-barra::after{
				content:'';
				position:absolute;
				top:0;
				left:0;
				width:100%;
				height:100%;
				background:
					linear-gradient(
						45deg,
						rgba(255,255,255,.25) 25%,
						transparent 25%,
						transparent 50%,
						rgba(255,255,255,.25) 50%,
						rgba(255,255,255,.25) 75%,
						transparent 75%
					);

				background-size:30px 30px;
				animation:movimiento 1s linear infinite;
			}

			.carpeta-drag-hover{
				background:linear-gradient(
					135deg,
					#e8f8ff,
					#dfffe8
				) !important;
				border:2px dashed #3498db !important;
				border-radius:12px;
				box-shadow:
					0 0 15px rgba(52,152,219,.35);
				transform:scale(1.03);
				transition:all .2s ease;
				position:relative;
			}

			@keyframes parpadeo_carpeta{
				50%{
					opacity:.5;
				}
			}

			@keyframes movimiento{
				from{
					background-position:0 0;
				}
				to{
					background-position:30px 0;
				}
			}

			@-moz-keyframes parpadeo{  
			  0% { opacity: 1.0; }
			  50% { opacity: 0.0; }
			  100% { opacity: 1.0; }
			}

			@-webkit-keyframes parpadeo {  
			  0% { opacity: 1.0; }
			  50% { opacity: 0.0; }
			   100% { opacity: 1.0; }
			}

			@keyframes parpadeo {  
			  0% { opacity: 1.0; }
			   50% { opacity: 0.0; }
			  100% { opacity: 1.0; }
			}

			@media(min-width:1081px){
				a.con_imagen {
			      position: relative;
			    }
			     
			    a.con_imagen img {
			      position: absolute;
			      z-index:1;
			      top: 100%;
			      left: 100%;
			      display: none;
			      border:0.1em solid #86C352;
				  border-radius:0.5em;
				  box-shadow: 0px 0px 20px #ccc, 0 10px 15px #eee inset;
			    }
			     
			    a.con_imagen:hover img {
			      display: block;
			      min-width: 100px;
			      max-width: 100px;
			      transform: translateY(-30%);
			    }
				header h1{
					text-align:left;
					width: 35%;
				}
				nav{
					text-align:right;
					width:60%;	
				}
				input[name='txtano_lec']{
					width: 10%;
				}

			}

			@media(max-width:1080px){
				a.con_imagen {
			      position: relative;
			    }
			     
			    a.con_imagen img {
			      position: absolute;
			      z-index:1;
			      top: 100%;
			      left: 100%;
			      display: none;
			      border:0.1em solid #86C352;
				  border-radius:0.5em;
				  box-shadow: 0px 0px 20px #ccc, 0 10px 15px #eee inset;
			    }
			     
			    a.con_imagen:hover img {
			      display: block;
			      min-width: 100px;
			      max-width: 100px;
			      transform: translateY(-30%);
			    }
				nav li{
					font-size:1em;
				}
				article#galeria-inicio{
					width:90%;	
				}
				aside{
					width: 20%;
				}
				#aside_menu{
					display: inline-block;
					height: 0;
				}
				section#principal{
					display: inline-block;
				}
				input[name='txtano_lec']{
					width: 20%;
				}
			}

			@media(max-width:900px){
				a.con_imagen {
			      position: relative;
			    }
			     
			    a.con_imagen img {
			      position: absolute;
			      z-index:1;
			      top: 100%;
			      left: 100%;
			      display: none;
			      border:0.1em solid #86C352;
				  border-radius:0.5em;
				  box-shadow: 0px 0px 20px #ccc, 0 10px 15px #eee inset;
			    }
			     
			    a.con_imagen:hover img {
			      display: block;
			      min-width: 100px;
			      max-width: 100px;
			      transform: translateY(-30%);
			    }
				nav li{
					font-size: 0.95em;	
				}
				article#galeria-inicio {
					width:88%;
				}
				input[name='txtano_lec']{
					width: 30%;
				}
				
				section#principal{
					display:inline-block;
					width:95%;
				}
				
				.dat_val_asignatura{
					font-size: 0.8em;
				}
				#aside_menu {
			        position: fixed;
			        top: 0;
			        left: -100%;
			        width: 80%;
			        height: 100vh;
			        background: #fff;
			        z-index: 1000;
			        transition: all 0.3s ease;
			        overflow-y: auto;
			        box-shadow: 2px 0 5px rgba(0,0,0,0.2);
			    }
			    
			    #aside_menu.menu-visible {
			        left: 0;
			    }
			    
			    #img_menu {
			        position: absolute;
			        top: 67px;
			        right: 10px;
			        z-index: 1001;
			        visibility: visible !important;
			    }
			    
			    #aside_menu h2 {
			        padding-top: 10px; /* Espacio para el botón de cerrar */
			    }
			    
			    /* Botón para cerrar el menú */
			    .menu-close-btn {
			        position: absolute;
			        top: 10px;
			        right: 10px;
			        font-size: 1.5em;
			        background: none;
			        border: none;
			        color: #1d1d1b;
			    }
			}

			@media(max-width:600px){
				header h1 a img {
				    content: url('img/logos_".$_SESSION['ie']."/identidad_mobil.png');
				    title: 'img/logos_".$_SESSION['ie']."/identidad_mobil.png';
				    max-width: 130px;
				}

				header{
					padding: 10px 0;
				}

				#login{
					font-size: 0.8em;
				}

				a.con_imagen {
			      position: relative;
			    }
			     
			    a.con_imagen img {
			      position: absolute;
			      z-index:1;
			      top: 100%;
			      left: 100%;
			      display: none;
			      border:0.1em solid #86C352;
				  border-radius:0.5em;
				  box-shadow: 0px 0px 20px #ccc, 0 10px 15px #eee inset;
			    }
			     
			    a.con_imagen:hover img {
			      display: none;
			      min-width: 100px;
			      max-width: 100px;
			      transform: translateY(-30%);
			    }
				nav li{
					display:inline-block;
					margin: 0px;
					width:98%;
				}
				.are_arc{
					height: 20%;
				}
				.dat_val_asignatura{
					font-size: 0.5em;
				}
				
				section#principal{
					margin-bottom: 0.2em;
				}
				section#principal, aside {
					display:block;
					width:95%;
				}
				#matricula label{
					display:block;
					margin: 0px;
					width:98%;
				}
				#matricula input, select{
					display:block;
					margin: auto;
					width:98%;
				}
				input[name='txtano_lec']{
					width: 40%;
				}

				#aside_menu {
			        position: fixed;
			        top: 0;
			        left: -100%;
			        width: 80%;
			        height: 100vh;
			        background: #fff;
			        z-index: 1000;
			        transition: all 0.3s ease;
			        overflow-y: auto;
			        box-shadow: 2px 0 5px rgba(0,0,0,0.2);
			    }
			    
			    #aside_menu.menu-visible {
			        left: 0;
			    }
			    
			    #img_menu {
			        position: absolute;
			        top: 67px;
			        right: 10px;
			        z-index: 1001;
			        visibility: visible !important;
			    }
			    
			    #aside_menu h2 {
			        padding-top: 10px; /* Espacio para el botón de cerrar */
			    }
			    
			    /* Botón para cerrar el menú */
			    .menu-close-btn {
			        position: absolute;
			        top: 10px;
			        right: 10px;
			        font-size: 1.5em;
			        background: none;
			        border: none;
			        color: #1d1d1b;
			    }
				.campos_llegada_tarde{
					width: 100%;
				}

			}
		</style>";
		return $texto;
	}

	function login_css(){
		@session_start();
		$obj_fun = new functions();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("select * from c02t where (ins='{$_SESSION['ie']}')");
		if($obj_bd->numregistros>0){
			$r=$obj_bd->bd_extraer();
			$col0=$obj_fun->decrypt($r['cp0']);
			$col1=$obj_fun->decrypt($r['cp1']);
			$col2=$obj_fun->decrypt($r['cp2']);
			$col3=$obj_fun->decrypt($r['cp3']);
			$col4=$obj_fun->decrypt($r['cp4']);
			$col5=$obj_fun->decrypt($r['cp5']);
			$col6=$obj_fun->decrypt($r['cp6']);
			$col7=$obj_fun->decrypt($r['cp7']);
			$col8=$obj_fun->decrypt($r['cp8']);
			$col9=$obj_fun->decrypt($r['cp9']);
			$col10=$obj_fun->decrypt($r['cp10']);
			$col11=$obj_fun->decrypt($r['cp11']);
		}
		$texto="
		<style>
			html, body, div, span, applet, object, iframe, h1, h2, h3, h4, h5, h6, p, blockquote, pre, a, abbr, acronym, address, big, cite, code, del, dfn, em, img, ins, kbd, q, s, samp, small, strike, strong, sub, sup, tt, var, b, u, i, center, dl, dt, dd, ol, ul, li, fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td, article, aside, canvas, details, embed, figure, figcaption, footer, header, hgroup, menu, nav, output, ruby, section, summary, time, mark, audio, video {
			margin: 0;
			padding: 0;
			border: 0;
			font-size: 100%;
			font: inherit; 
			vertical-align: baseline;
			outline: none;
			-webkit-font-smoothing: antialiased;
			-webkit-text-size-adjust: 100%;
			-ms-text-size-adjust: 100%;
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			}
			html { height: 101%; }
			body { 
				background: ".$col0." url('img/slides_".$_SESSION['ie']."/fondo.jpg') no-repeat center center fixed;
				animation: changeBackground 1s infinite;
				-webkit-background-size: cover;
			  	-moz-background-size: cover;
			  	-o-background-size: cover;
			  	background-size: cover; 
				font-family: Arial;
				color: #313131;
				font-size: 62.5%; 
				line-height: 1; 
			}

			a{
			font-size: 1.5em;
			padding: 5px;
			}

			::selection { background: #a4dcec; }
			::-moz-selection { background: #a4dcec; }
			::-webkit-selection { background: #a4dcec; }

			::-webkit-input-placeholder { /* WebKit browsers */
			color: #ccc;
			font-style: italic;
			}
			:-moz-placeholder { /* Mozilla Firefox 4 to 18 */
			color: #ccc;
			font-style: italic;
			}
			::-moz-placeholder { /* Mozilla Firefox 19+ */
			color: #ccc;
			font-style: italic;
			}
			:-ms-input-placeholder { /* Internet Explorer 10+ */
			color: #ccc !important;
			font-style: italic;  
			}

			br { display: block; line-height: 2.2em; } 

			article, aside, details, figcaption, figure, footer, header, hgroup, menu, nav, section { display: block; }
			ol, ul { list-style: none; }

			input, textarea { 
			-webkit-font-smoothing: antialiased;
			-webkit-text-size-adjust: 100%;
			-ms-text-size-adjust: 100%;
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			outline: none; 
			}

			blockquote, q { quotes: none; }
			blockquote:before, blockquote:after, q:before, q:after { content: ''; content: none; }
			strong { font-weight: bold; } 

			table { border-collapse: collapse; border-spacing: 0; }
			img { border: 0; max-width: 100%; }

			#encabezado_login {
			width: 100%;
			text-align: center;
			vertical-align: middle;
			}

			#encabezado_login img{

			}

			#ingreso label{
			font-size: 1.5em;
			}

			#topbar {
			background: #4f4a41;
			padding: 10px 0 10px 0;
			text-align: center;
			}

			#topbar a {
			color: #fff;
			font-size:1.3em;
			line-height: 1.25em;
			text-decoration: none;
			opacity: 0.5;
			font-weight: bold;
			}

			#topbar a:hover {
			opacity: 1;
			}

			/** typography **/
			h1 {
			//font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
			font-size: 2.5em;
			line-height: 1.5em;
			letter-spacing: -0.05em;
			margin-bottom: 20px;
			padding: .1em 0;
			color: #444;
			position: relative;
			overflow: hidden;
			white-space: nowrap;
			text-align: center;
			}
			h1:before,
			h1:after {
			content: '';
			position: relative;
			display: inline-block;
			width: 50%;
			height: 1px;
			vertical-align: middle;
			background: #f0f0f0;
			}
			h1:before {    
			left: -.5em;
			margin: 0 0 0 -50%;
			}
			h1:after {    
			left: .5em;
			margin: 0 -50% 0 0;
			}
			h1 > span {
			display: inline-block;
			vertical-align: middle;
			white-space: normal;
			}

			p {
			display: block;
			font-size: 1.35em;
			line-height: 1.5em;
			margin-bottom: 22px;
			}

			.center { display: block; text-align: center; }


			/** page structure **/
			#w {
			display: block;
			width: 750px;
			margin: 0 auto;
			padding-top: 30px;
			}

			#content {
			display: block;
			width: 100%;
			background: #fff;
			padding: 25px 20px;
			padding-bottom: 35px;
			-webkit-box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
			-moz-box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
			box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
			}


			.flatbtn {
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			display: inline-block;
			outline: 0;
			border: 0;
			color: #f3faef;
			text-decoration: none;
			background-color: #6bb642;
			border-color: rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.25);
			font-size: 1.2em;
			font-weight: bold;
			padding: 12px 22px 12px 22px;
			line-height: normal;
			text-align: center;
			vertical-align: middle;
			cursor: pointer;
			text-transform: uppercase;
			/*text-shadow: 0 1px 0 rgba(0,0,0,0.3);*/
			-webkit-border-radius: 3px;
			-moz-border-radius: 3px;
			border-radius: 3px;
			-webkit-box-shadow: 0 1px 0 rgba(15, 15, 15, 0.3);
			-moz-box-shadow: 0 1px 0 rgba(15, 15, 15, 0.3);
			box-shadow: 0 1px 0 rgba(15, 15, 15, 0.3);
			}
			.flatbtn:hover {
			color: #fff;
			background-color: #73c437;
			}
			.flatbtn:active {
			-webkit-box-shadow: inset 0 1px 5px rgba(0, 0, 0, 0.1);
			-moz-box-shadow:inset 0 1px 5px rgba(0, 0, 0, 0.1);
			box-shadow:inset 0 1px 5px rgba(0, 0, 0, 0.1);
			}

			/** custom login button **/
			.flatbtn-blu { 
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			display: inline-block;
			outline: 0;
			border: 0;
			color: ".$col10.";
			text-decoration: none;
			background-color: ".$col8.";
			border-color: rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.25);
			font-size: 1.3em;
			font-weight: bold;
			padding: 12px 26px 12px 26px;
			line-height: normal;
			text-align: center;
			vertical-align: middle;
			cursor: pointer;
			text-transform: uppercase;
			/*text-shadow: 0 1px 0 rgba(0,0,0,0.3);*/
			-webkit-border-radius: 3px;
			-moz-border-radius: 3px;
			border-radius: 3px;
			-webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
			-moz-box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
			box-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
			}
			.flatbtn-blu:hover {
			color: ".$col11.";
			background-color: ".$col9.";
			}
			.flatbtn-blu:active {
			-webkit-box-shadow: inset 0 1px 5px rgba(0, 0, 0, 0.1);
			-moz-box-shadow:inset 0 1px 5px rgba(0, 0, 0, 0.1);
			box-shadow:inset 0 1px 5px rgba(0, 0, 0, 0.1);
			}


			/** modal window styles **/
			#lean_overlay {
			position: fixed;
			z-index:100;
			top: 0px;
			left: 0px;
			height:100%;
			width:100%;
			background: #000;
			display: none;
			}


			#loginmodal {
			width: 300px;
			padding: 15px 20px;
			background: #f3f6fa;
			-webkit-border-radius: 6px;
			-moz-border-radius: 6px;
			border-radius: 6px;
			-webkit-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
			-moz-box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
			box-shadow: 0 1px 5px rgba(0, 0, 0, 0.5);
			}

			#loginform { /* no default styles */ }

			#loginform label { display: block; font-size: 1.1em; font-weight: bold; color: #7c8291; margin-bottom: 3px; }


			.txtfield { 
			display: block;
			width: 100%;
			padding: 6px 5px;
			margin-bottom: 15px;
			//font-family: 'Helvetica Neue', Helvetica, Verdana, sans-serif;
			color: #7988a3;
			font-size: 1.4em;
			/*text-shadow: 1px 1px 0 rgba(255, 255, 255, 0.8);*/
			background-color: #fff;
			background-image: -webkit-gradient(linear, left top, left bottom, from(#edf3f9), to(#fff));
			background-image: -webkit-linear-gradient(top, #edf3f9, #fff);
			background-image: -moz-linear-gradient(top, #edf3f9, #fff);
			background-image: -ms-linear-gradient(top, #edf3f9, #fff);
			background-image: -o-linear-gradient(top, #edf3f9, #fff);
			background-image: linear-gradient(top, #edf3f9, #fff);
			border: 1px solid;
			border-color: #abbce8 #c3cae0 #b9c8ef;
			-webkit-border-radius: 4px;
			-moz-border-radius: 4px;
			border-radius: 4px;
			-webkit-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.25), 0 1px rgba(255, 255, 255, 0.4);
			-moz-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.25), 0 1px rgba(255, 255, 255, 0.4);
			box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.25), 0 1px rgba(255, 255, 255, 0.4);
			-webkit-transition: all 0.25s linear;
			-moz-transition: all 0.25s linear;
			transition: all 0.25s linear;
			}

			.txtfield:focus {
			outline: none;
			color: #525864;
			border-color: #84c0ee;
			-webkit-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.15), 0 0 7px #96c7ec;
			-moz-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.15), 0 0 7px #96c7ec;
			box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.15), 0 0 7px #96c7ec;
			}

			@media(min-width:1081px){

			}

			@media(max-width:1080px){

			}

			@media(max-width:800px){

			}

			@media(max-width:600px){

			}
		</style>";
		return $texto;
	}
	function formularios_css(){
		$obj_fun = new functions();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("select * from c02t where (ins='{$_SESSION['ie']}')");
		if($obj_bd->numregistros>0){
			$r=$obj_bd->bd_extraer();
			$col8=$obj_fun->decrypt($r['cp8']);
			$col9=$obj_fun->decrypt($r['cp9']);
			$col10=$obj_fun->decrypt($r['cp10']);
			$col11=$obj_fun->decrypt($r['cp11']);
			$col12=$obj_fun->decrypt($r['cp12']);
			$col13=$obj_fun->decrypt($r['cp13']);
			$col14=$obj_fun->decrypt($r['cp14']);
			$col15=$obj_fun->decrypt($r['cp15']);
			$col16=$obj_fun->decrypt($r['cp16']);
			$col17=$obj_fun->decrypt($r['cp17']);
			$col18=$obj_fun->decrypt($r['cp18']);
			$col19=$obj_fun->decrypt($r['cp19']);
		}
		$texto="
		<style>
			#titulos{
			    background: none repeat scroll 0 0 #F3F3F3;
			    border-radius: 0px;
			    color: #003;
			    
			    font-size: 20px;
			    max-width: 95%;
			    display:inline-block;
			    padding: 0.1em;
			    vertical-align:top;
			}

			#encabezado h2{
			    background: none repeat scroll 0 0 ".$col16.";
			    border-radius: 5px 0px 0px;
			    color: ".$col17.";
			    display: block;
			    font-size: 14px;
			    padding: 10px;
			    max-width: 100%;
				margin:0 auto;
			}

			#encabezado h3{
			    background: none repeat scroll 0 0 ".$col18.";
			    border-radius: 0px;
			    color: ".$col19.";
			    display: block;
			    
			    font-size: 14px;
			    padding: 10px;
			    max-width: 100%;
				margin:0 auto;
			}

			#menu_formulario ul{
			    list-style:none;
			    text-align: left;
			    max-width: 95%;
			    padding: 5px;
			    margin:0 auto;
			}

			#menu_formulario li{
			    display:inline-block;
			    padding: 0.1em;
			    vertical-align:top;
			}

			#menu_formulario ul a{
			    background:".$col12.";
			    border:0.1em solid #92852E;
			    border-radius:0em;
			    display:block;
			    color:".$col14.";
			    font-size:1em;
			    /*font-weight:bold;*/
			    padding: 0.2em;
			    -ms-transition:all 0.5s ease-in;
			    -moz-transition:all 0.5s ease-in;
			    -o-transition:all 0.5s ease-in;
			    -webkit-transition:all 0.5s ease-in;
			    transition:all 0.5s ease-in;
			}

			#menu_formulario ul a:hover{
			    background:".$col13.";
			    border: 0.1em solid #FFFFFF;
			    border-radius: 0;
			    color: ".$col15.";
			}

			#formulario, .detalle, fieldset{
				display:block;
				background:#fff;
				color:#000;	
			    border-radius: 0px;
				max-width: 95%;
				margin:0 auto;
				font-size:10px;
				padding: 5px;
			}

			#formulario ul {
			    list-style-type:none;
			    margin:0px;
			    padding:0px;
			}

			#formulario li{
				text-align:left;
			    padding:5px; 
			}

			#formulario label {
			    color: #555555;
			    display: inline-block;
			    font-size: 13px;
			    padding-bottom:5px;
			    width: 29%;
			}

			#formulario button {
			    margin-left:1%;
			}

			#foto_formulario{
			    background: #FFFFFF;
			    width: 20%;
			    display:inline-block;
			    vertical-align: top;
			    border:0.1em solid #86C352;
			    border-radius:0.5em;
			    box-shadow: 0px 0px 20px #ccc, 0 10px 15px #eee inset;   
			}

			#foto_formulario img{
			    border-radius:0.5em;
			}

			#matricula{
			    display:block;
			    background:#fff;
			    color:#000; 
			    border-radius: 0px;
			    max-width: 95%;
			    margin:0 auto;
			    font-size:24px;
			    padding: 5px;
			}
			#matricula ul {
			    list-style-type:none;
			    margin:0px;
			    padding:0px;
			}

			#matricula li{
			    text-align:center;
			    padding:0px; 
			    position:relative;
			}
			#matricula label {
			    color: #555555;
			    display: inline-block;
			    /*float: left;*/
			    
			    font-size: 56px;
			    font-weight: bold;
			    margin-top: 3px;
			    padding: 3px;
			    width: 30%;
			}

			#matricula input{
			    height:60px;
			    font-size:56px;
			    width: 50%;
			}

			#matricula select{
			    height:60px;
			    font-size:56px;
			    width: 50%;
			}

			#matricula input[type=checkbox]
			{
			  /* Double-sized Checkboxes */
			  -ms-transform: scale(2); /* IE */
			  -moz-transform: scale(2); /* FF */
			  -webkit-transform: scale(2); /* Safari and Chrome */
			  -o-transform: scale(2); /* Opera */
			  padding: 10px;
			}

			/* Might want to wrap a span around your checkbox text */
			.checkboxtext
			{
			  /* Checkbox text */
			  font-size: 110%;
			  display: inline;
			}

			#enlinea {
			    display:inline-block;
			}
			/*----- estilos visuales de los elementos --------*/



			/* === Estilos del boton de Envio === */

			

			.detalle ul {
			    list-style-type:none;
			    margin:0px;
			    padding:0px;
			}

			.detalle li{
			    display: inline-block;
			    text-align:left;
			    padding:0px; 
			    position:relative;
			}

			.detalle label {
			    color: #555555;
			    display: inline-block;
			    /*float: left;*/
			    
			    font-size: 13px;
			    font-weight: bold;
			    margin-top: 3px;
			    padding: 0px;
			    
			}

			.bot_for{
				background:".$col8.";
				border:0.1em solid #86C352;
				border-radius: 5px;
				color:".$col10.";
				//font-family: Arial, Helvetica, sans;
			    padding:10px;
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
				/*width:80px;*/
			}

			.bot_for:hover{
				background:".$col9.";
				border: 0.1em solid #006;
				color: ".$col11.";
				cursor:pointer;
			}

			.bot_for_inactivo{
				background: #BEBEBE;
				border:0.1em solid #86C352;
				border-radius: 5px;
				color: #000000;
				font-size: 13px;
				font-style: italic;
			    //font-family: Arial, Helvetica, sans;
			    /*text-shadow: 0px -1px 0px rgba(0,0,0,0.2);*/
				padding:5px;
				-ms-transition:all 0.5s ease-in;
				-moz-transition:all 0.5s ease-in;
				-o-transition:all 0.5s ease-in;
				-webkit-transition:all 0.5s ease-in;
				transition:all 0.5s ease-in;
				/*width:80px;*/
			}

			.bot_for_inactivo:hover{
				background: #6E6E6E;
				border: 0.1em solid #006;
				color: #DDDDDD;
			}

			.grande {
			    font-size: 54px;
			}

			.li_busquedas{
				width:100%;
				border:0.1em solid #bebebe;
				border-radius: 5px;
				padding: 5px 5px 5px 5px;
			}

			.li_pse{
				display: inline-block;
				vertical-align: middle;
			}

			.w-10{
				width: 10%;
			}
			.w-15{
				width: 15%;
			}
			.w-20{
				width: 20%;
			}
			.w-30{
				width: 30%;
			}
			.w-40{
				width: 40%;
			}
			.w-50{
				width: 50%;
			}
			.w-60{
				width: 60%;
			}
			.w-70{
				width: 70%;
			}
			.w-80{
				width: 80%;
			}
			.w-90{
				width: 90%;
			}
			.w-100{
				width: 100%;
			}

			.contenedor_pse_cartera {
			  text-align: left;
			}

			.pse_cartera{
				display: inline-block;
				width: 49%;
				vertical-align: top;
    			
			}

			textarea{
				//width:90%;
				height:50px;
			}

			fieldset div{
				display:block;
			}
				
			@media(min-width:1081px){
				.bot_for{
			        font-size: 14px;
			    }
			}

			@media(max-width:1080px){
				#formulario input, #formulario textarea, #formulario select { 
					width:300px;
				}
			    .bot_for{
			        font-size: 14px;
			    }

			    #foto_formulario{
					width:  20%;
				}
			}

			@media(max-width:800px){
				#formulario input, #formulario textarea, #formulario select { 
					width:200px;
				}
			    .bot_for{
			        font-size: 14px;
			    }

			    .li_pse{
			    	display: inline-block;
					vertical-align: middle;
			    }
			    .li_pse input{
			    	width:100%;
			    }
			    
				.pse_cartera{
					display: block;
					width: 98%;
				}
				#foto_formulario{
					width: 50%;
				} 
			}

			@media(max-width:600px){
				#formulario input, #formulario textarea, #formulario select, #formulario label { 
					display: block;
					width:100%;
				}
			    .bot_for{
			        font-size: 12px;
			        display: block;
			        margin: 4px;
			    }
			    .li_pse{
			    	display: block;
					vertical-align: middle;
			    }
			    .li_pse input{
			    	width:100%;
			    }
			    .w-10{
					width: 100%;
				}
				.w-15{
					width: 100%;
				}
				.w-20{
					width: 100%;
				}
				.w-30{
					width: 100%;
				}
				.w-40{
					width: 100%;
				}
				.w-50{
					width: 100%;
				}
				.w-60{
					width: 100%;
				}
				.w-70{
					width: 100%;
				}
				.w-80{
					width: 100%;
				}
				.w-90{
					width: 100%;
				}
				.w-100{
					width: 100%;
				}
				.pse_cartera{
					display: block;
					width: 98%;
				}
				#foto_formulario{
					width: 100%;
				} 
			}
		</style>";
		return $texto;
	}
	function listados_css(){
		$obj_fun = new functions();
		$obj_bd = new data();
		$obj_bd->bd_base_gen();
		$obj_bd->bd_consultar("select * from c02t where (ins='{$_SESSION['ie']}')");
		if($obj_bd->numregistros>0){
			$r=$obj_bd->bd_extraer();
			$col16=$obj_fun->decrypt($r['cp16']);
			$col17=$obj_fun->decrypt($r['cp17']);
			$col18=$obj_fun->decrypt($r['cp18']);
			$col19=$obj_fun->decrypt($r['cp19']);
			$col20=$obj_fun->decrypt($r['cp20']);
		}
		$texto="
		<style>
			#superior_lista{
			    display:inline-block;
			    padding-bottom:5px;
			    max-width:100%;
			}
			#superior_lista li{
			    display: inline-block;
			}

			#crear, #buscar{
			    display:inline-block;
			    padding: 5px;   
			}
			#papelera{
			    display:inline-block;   
			}

			#crear{
			    padding: 5px;
			}

			#superior_lista_boton1, #superior_lista_boton2, #superior_lista_boton3, #superior_lista_boton4, #superior_lista_boton5, #superior_lista_boton6{
			    display:inline-block;
			    padding:5px;
			}

			#menu_buscar{
			    background:#ffffff;
			    border-radius: 5px;
			    font-size:12px;
			    max-width:100%;
			    padding: 5px;
			}

			#menu_buscar ul{
			    list-style:none;    
			}

			#menu_buscar li{
			    display:inline-block;
			    padding:10px;
			    transition:all 0.5s ease-in;
			}

			#menu_buscar a{
			    color:#00c;
			    text-decoration:none;   
			}

			#menu_buscar a:hover{
			    color:#fff; 
			}

			#menu_buscar a:visited{
			    color:#00C; 
			}

			#encabezado_lista h2 {
			    background: none repeat scroll 0 0 ".$col16.";
			    border-radius: 5px 5px 0px 0px;
			    color: ".$col17.";
			    display: block;
			    
			    font-size: 14px;
			    padding: 10px;
			    /*max-width: 600px;*/
			    margin:0 auto;
			    text-align:center;
			}

			#listado{
			    background:#fff;
			    border:0px solid #fff;  
			    border-radius: 0px;
			    /*max-width: 800px;*/
			    margin:0 auto;
			    padding: 0px;
			    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
			}

			#listado h4{
			    background: #bfc5ff; //".$col18.";
			    border-radius: 5px;
			    color:".$col19.";
			    padding:8px;
			}

			#listado ul {
			    
			    list-style-type:none;
			    margin:0px;
			    padding:0px;
			}

			#listado li{
			    position:relative;
			    font-size: 0.8em;
			}

			#listado label {
			    color: #555555;
			    display: inline-block;
			    
			    font-size: 10px;
			    font-weight: bold;
			    margin-top: 3px;
			    padding: 3px;
			    width: 190px;
			}

			#listado input {
			    width:220px; 
			}

			#listado textarea {
			    padding:8px; 
			    width:300px;
			}

			#listado button {
			    margin-left:90px;
			}

			#fila1{
			    background:#f3f3f3;
			    color:#000;
			    margin:0;
			    padding:8px;   
			    transition: background 1s;
			}

			#fila1:hover{
			    background:#d3d3d3;//".$col20.";
			    color:#000;
			}

			#fila{
			    background:#FFF;
			    color:#000;
			    margin:0;
			    padding:8px;  
			    transition: background 1s;
			}

			#fila:hover{
			    background:#d3d3d3;//".$col20.";
			    color:#000;
			}

			#fila:click{
			    background:#FF0;
			}


			#fila a{
			    color:#000;
			    text-decoration:none;
			}

			#fila_sel{
			    background:#FBF2C4;
			    color:#000;
			    margin:0;
			    padding:0;  
			    transition: background 1s;
			}

			#fila_sel:hover{
			    background:#d3d3d3;
			}

			#fila_sel a{
			    color:#000;
			    text-decoration:none;
			}

			/***************************/

			.fila{
			    background:#FFF;
			    color:#000;
			    margin:0;
			    padding:0;  
			    transition: background 1s;
			}

			.fila:hover{
			    background: #d3d3d3; //".$col20.";
			}

			.fila:click{
			    background:#FF0;
			}


			.fila a{
			    color:#000;
			    text-decoration:none;
			}

			.fila1{
			    background:#f3f3f3;
			    color:#000;
			    margin:0;
			    padding:0;  
			    transition: background 1s;
			}

			.fila1:hover{
			    background: #d3d3d3; //".$col20.";
			}

			.fila_sel{
			    background:#FBF2C4;
			    color:#000;
			    margin:0;
			    padding:0;  
			    transition: background 1s;
			}

			.fila_sel:hover{
			    background:#d3d3d3;;
			}

			.fila_sel a{
			    color:#000;
			    text-decoration:none;
			}

			/***************************/
			#fila1 a{
			    color:#000;
			    text-decoration:none;
			}

			#col0, #col1, #col2, #col3, #col4, #col5, #col6, #col7, #col8, #col9, #col10, #col11, #col12, #col13, #col14, #col15, #col16, #col17, #col18, #col19, #col20{
			    display:inline-block;
			    /*border:1px solid #aaa;*/
			}

			.ocultar{
			    opacity:0.3;
			    filter:alpha(opacity=30);
			}
			.ocultar:hover{
			    opacity:1;  
			    filter:alpha(opacity=100);
			    
			}

			.autocomplete {
			    background-color: #F8F8F8;
			    position: absolute;
			    box-shadow: 0 1px 3px 0px;
			    border-radius: 3px;
			    border: 1px solid #FAFAFA;
			    z-index: 100;
			    max-height: 250px;
			    overflow-y: auto;
			    font-size: 1.5em;
			}

			.autocomplete ul {
			    list-style: none;
			    margin: 0;
			    padding: 0;
			}

			.autocomplete ul li {
			    padding: 4px 12px;
			}

			.autocomplete ul li:hover {
			    cursor: pointer;
			}

			.autocomplete ul li.selected {
			    background-color: #DFDFDF;
			}

			@media(min-width:1081px){
			    #listado{
			        font-size:1.0em;    
			    }
			}

			@media(max-width:1080px){
			    #listado{
			        font-size:0.8em;    
			    }
			}

			@media(max-width:800px){
			    #listado{
			        font-size:0.8em;    
			    }
			}

			@media(max-width:600px){
			    #listado{
			        font-size:1em;    
			    }
			}
		</style>";
		return $texto;
	}
	function tablas(){
		$texto="
		<style>
			@charset 'utf-8';
			/* CSS Document Reseteo Universal */

			.styled-table {
			    border-collapse: collapse;
			    margin: 25px 0;
			    font-size: 0.8em;
			    //font-family: sans-serif;
			    min-width: 400px;
			    width: 100%;
			    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
			}
			.styled-table thead tr {
			    background-color: #bfc5ff;
			    color: #ffffff;
			    text-align: left;
			}
			.styled-table th,
			.styled-table td {
				color: #000000;
			    padding: 8px 15px;
			}
			.styled-table tbody tr {
			    border-bottom: 1px solid #dddddd;
			}

			.styled-table tbody tr:nth-of-type(even) {
			    background-color: #f3f3f3;
			}

			.styled-table tbody tr:last-of-type {
			    border-bottom: 2px solid #009879;
			}
			.styled-table tbody tr:hover {
				background-color: #d3d3d3;
			    color: #009879;
			}
			.table-td-empty{
				background-color:#B4B4B4;
				box-shadow: 0 0 5px #d45252;
			}
		</style>";
		return $texto;
	}

	function calendario(){
		$texto="
		<style>
			#calendario{
				margin:0;
				width:100%;
				border:solid #ccc;
				border-width:2px 0 0 1px;
			}

			#horario{
				margin:0;
				width:100%;
				border:solid #ccc;
				border-width:2px 0 0 1px;
			}

			#mapa{
				margin:0;
				width:100%;
				border:solid #ccc;
				border-width:2px 0 0 1px;
			}

			#encabezado_calendario{
				background: none repeat scroll 0 0 #E1E4D7;
			    margin:0 auto;
			    border-radius: 5px;
			}

			#encabezado_calendario h2, #mes{
			    border-radius: 5px;
			    color: #000000;
			    display: block;
			    
			    font-size: 14px;
			    padding: 5px;
			    text-align: left;
			}

			#encabezado_calendario h2{
				display: inline-block;
			    width: 55%;
			}

			#mes{
				display: inline-block;
				/*max-width: 50%;*/
			}

			#titulos_calendario li{
				display: inline-block;
				border:0;
				font-weight:500;
				background:#666;
				color:white;
				padding:10px;
				font-size:0.85em;
				height:40px;
				width: 16%;
			}

			#titulos_horario li{
				display: inline-block;
				border:0;
				font-weight:500;
				background:#666;
				color:white;
				padding:10px;
				font-size:0.85em;
				height:40px;
				width: 19%;
			}

			#titulos_mapa li{
				display: inline-block;
				border:0;
				font-weight:500;
				background:#666;
				color:white;
				padding:10px;
				font-size:0.85em;
				height:40px;
				width: 19%;
			}

			#titulos_reservas li{
				display: inline-block;
				border:0;
				font-weight:500;
				background:#666;
				color:white;
				padding:10px;
				font-size:0.85em;
				height:40px;
				width: 13.7%;
			}

			#dias_calendario li{
				display: inline-block;
				padding:10px;
				text-align:left;
				vertical-align: top;
				border:solid #ccc;
				border-width:0 1px 1px 0;
				white-space:pre-line;
				
				width:14.28%;
				position:relative;
				height:80px;
				width: 16%;
			}

			#dias_calendario li.dia_normal:Hover, #dias_calendario li.dia_hoy:Hover{
				background:#C2D8B8;
				color:#496B3A;
				font-weight: bold;
			}

			#horas_horario li{
				display: inline-block;
				padding:5px;
				text-align:left;
				vertical-align: top;
				border:solid #ccc;
				border-width:0 1px 1px 0;
				white-space:pre-line;
				
				width:14.28%;
				position:relative;
				height:40px;
				width: 19%;
			}

			#horas_horario a{
				width: 100%;
				height: 100%;
			}

			#horas_horario li.hora_normal:Hover{
				background:#C2D8B8;
				color:#496B3A;
				font-weight: bold;
			}

			#dias_reserva li{
				display: inline-block;
				padding:10px;
				text-align:left;
				vertical-align: top;
				border:solid #ccc;
				border-width:0 1px 1px 0;
				white-space:pre-line;
				
				position:relative;
				height:80px;
				width: 13.7%;
			}

			#dias_reserva li.dia_normal:Hover, #dias_reserva li.dia_hoy:Hover{
				background:#C2D8B8;
				color:#496B3A;
				font-weight: bold;
			}

			#filas_mapa ul{
				padding: 0px;
			}
			#filas_mapa li{
				display: inline-block;
				padding:5px 5px;
				text-align:left;
				vertical-align: top;
				border:solid #ccc;
				border-width:0 1px 1px 0;
				white-space:pre-line;
				
				width:14.28%;
				position:relative;
				width: 90px;
				height:120px;
			}

			#filas_mapa a{
				width: 100%;
				height: 100%;
			}

			#filas_mapa li.fila_normal:Hover{
				background:#C2D8B8;
				color:#496B3A;
				font-weight: bold;
			}

			#img_act{
				display:inline-block;
				width: 45%;
				text-align: center;
				margin: auto;
				font-size:0.7em;
			}

			.dia_normal{
				background:#fff;
				color:#666;
				font-size:1em;
			}

			.dia_desactivado{
				background:#e9e9e9;
				font-style: italic;
				color:#9A9A9A;
				font-size:0.8em;
			}

			.dia_hoy{
				background:#FFFF66;
				color:#666;
				font-weight:500;
				font-size:1em;
				font-weight: bold;
			}

			.hora_normal{
				background:#fff;
				color:#666;
				font-size:0.7em;
			}

			.hora_desactivado{
				background:#e9e9e9;
				font-style: italic;
				color:#000000;
				font-size:0.7em;
				opacity:0.7;  
			    filter:alpha(opacity=70);
			}

			.hora_hoy{
				color:#666;
				font-weight:500;
				font-size:0.7em;
				font-weight: bold;
				box-shadow: 0 0 5px #5cd053;
			    border-color: #28921f;
			    opacity:1;  
			    filter:alpha(opacity=100);
			}

			.hora_registrada{
				background:#96F894;
				color:#000;
				font-weight:500;
				font-size:0.7em;
				font-weight: bold;
				box-shadow: 0 0 5px #5cd053;
			    border-color: #28921f;
			    opacity:1;  
			    filter:alpha(opacity=100);
			}

			.hora_sin_registrar{
				background:#CACACA;
				font-style: italic;
				color:#000000;
				font-size:0.7em;
				opacity:0.7;  
			    filter:alpha(opacity=70);
			}

			.fila_normal{
				background:#fff;
				color:#666;
				font-size:1em;
			}

			.fila_desactivado{
				background:#e9e9e9;
				font-style: italic;
				color:#9A9A9A;
				font-size:0.8em;
			}

			.fila_hoy{
				color:#666;
				font-weight:500;
				font-size:0.8em;
				font-weight: bold;
				box-shadow: 0 0 5px #5cd053;
			    border-color: #28921f;
			}

			#nom_est{
				font-size:0.7em;
				color: #000;
			}

			.agregar_evento{
				display:block;
				position:absolute;
				right:0;
				top:0;
				background:#e9e9e9 url(img/calendario/add.png) 50% 50% no-repeat;
			 	border-radius:0 0 10px 10px;
				width:24px;
				height:24px;
				text-decoration:none;
			}

			@media(max-width:800px){
				#encabezado_calendario h2{
					display: block;
				    width: 95%;
				}

				#mes{
					display: block;
					/*max-width: 50%;*/
				}
				#dias_calendario li{
					padding:5px;
				}
				#img_act{
					display: block;
					width: 90%;
					font-size:0.6em;
				}
				#img_act img{
					height: 17px;
					width: 17px;
				}

				h3{
					width: 90%;
				}
			}
			@media(max-width:600px){
				#horas_horario li{
					height:40px;
					width: 19%;
					font-size:0.6em;
				}
				#filas_mapa li{
					display: inline-block;
					padding:2px 2px;
					text-align:left;
					vertical-align: top;
					border:solid #ccc;
					border-width:0 1px 1px 0;
					white-space:pre-line;
					
					position:relative;
					width: 50px;
					height:75px;
				}
				#nom_est{
					font-size:0.4em;
				}

			}
		</style>";
		return $texto;
	}
	
}

?>