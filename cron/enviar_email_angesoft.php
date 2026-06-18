<?php
date_default_timezone_set("America/Bogota");

// Crear token único para esta ejecución
$token = uniqid("cron_", true);
$token_file = __DIR__ . '/cron.token';

file_put_contents($token_file, $token);

function cron_aun_valido($mi_token, $archivo) {
    return file_exists($archivo) && trim(file_get_contents($archivo)) === $mi_token;
}

function save_mail($mail, $imap_host, $imap_port, $smtp_seg, $imap_certificate, $imap_inbox_path)
{
    //You can change 'Sent Mail' to any other folder or tag
    //$path = "{mail.angesoft.com.co:993/imap/ssl/novalidate-cert}INBOX.Sent";
    $path = "{".$imap_host.":".$imap_port."/imap/".$smtp_seg.$imap_certificate."}". $imap_inbox_path;
    //Tell your server to open an IMAP connection using the same username and password as you used for SMTP
    $imapStream = imap_open($path, $mail->Username, $mail->Password);
    $result = imap_append($imapStream, $path, $mail->getSentMIMEMessage());
    imap_close($imapStream);
    return $result;
}

function buscar_smtp($ie){
	@session_start();
	$obj_fun= new functions();
	$abrir=0;
	if(!isset($_SESSION['nom_usu'])){
		$abrir=1;
	}else{
		if($_SESSION['nom_usu']!=""){
			$abrir=1;
		}
	}
	if($abrir==1){
		$obj_bd1 = new data ();
		
		$obj_bd1->bd_consultar("Select * from m01t");
		if ($obj_bd1->numregistros > 0){   
			$registro1 = $obj_bd1->bd_extraer();
			$_SESSION['nom_pla']=$obj_fun->decrypt($registro1['nom_pla']);						
			$_SESSION['cor_rec']=$obj_fun->decrypt($registro1['cor_rec']);
			$_SESSION['smtp_user']=$obj_fun->decrypt($registro1['smtp_user']);
			$_SESSION['smtp_pas']=$obj_fun->decrypt($registro1['smtp_pas']);
			$_SESSION['smtp_host']=$obj_fun->decrypt($registro1['smtp_host']);
			$_SESSION['smtp_pue']=$obj_fun->decrypt($registro1['smtp_pue']);
			$_SESSION['smtp_seg']=$obj_fun->decrypt($registro1['smtp_seg']);
			$_SESSION['imap_host']=$obj_fun->decrypt($registro1['imap_host']);
			$_SESSION['imap_port']=$obj_fun->decrypt($registro1['imap_port']);
			$_SESSION['imap_certificate']=$obj_fun->decrypt($registro1['imap_certificate']);
			$_SESSION['imap_inbox_path']=$obj_fun->decrypt($registro1['imap_inbox_path']);
			$_SESSION['can_cor_hor']=$obj_fun->decrypt($registro1['can_cor_hor']);
		}else{
			$obj_bd1->bd_base($obj_bd1->bdatos_pacad.($obj_bd1->ano_act - 1));
			$obj_bd1->bd_consultar("Select * from m01t");
			if ($obj_bd1->numregistros > 0){   
				$registro1 = $obj_bd1->bd_extraer();
				$_SESSION['nom_pla']=$obj_fun->decrypt($registro1['nom_pla']);						
				$_SESSION['cor_rec']=$obj_fun->decrypt($registro1['cor_rec']);
				$_SESSION['smtp_user']=$obj_fun->decrypt($registro1['smtp_user']);
				$_SESSION['smtp_pas']=$obj_fun->decrypt($registro1['smtp_pas']);
				$_SESSION['smtp_host']=$obj_fun->decrypt($registro1['smtp_host']);
				$_SESSION['smtp_pue']=$obj_fun->decrypt($registro1['smtp_pue']);
				$_SESSION['smtp_seg']=$obj_fun->decrypt($registro1['smtp_seg']);
				$_SESSION['imap_host']=$obj_fun->decrypt($registro1['imap_host']);
				$_SESSION['imap_port']=$obj_fun->decrypt($registro1['imap_port']);
				$_SESSION['imap_certificate']=$obj_fun->decrypt($registro1['imap_certificate']);
				$_SESSION['imap_inbox_path']=$obj_fun->decrypt($registro1['imap_inbox_path']);
				$_SESSION['can_cor_hor']=$obj_fun->decrypt($registro1['can_cor_hor']);
			}
		}
	}
}

@session_start();

require('../class/functions.php');
$obj_fun= new functions();

$_SESSION['ie']=$obj_fun->getSessionValue('../class/class.php','ie');

require('../class_'.$_SESSION['ie'].'/sources.php');
require('../class/data.php');

buscar_smtp($_SESSION['ie']);
$ult_ins_edu = $_SESSION['ie'];
$ult_smtp_ser = $_SESSION['smtp_host'];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once '../class/phpmailer/Exception.php';
require_once '../class/phpmailer/PHPMailer.php';
require_once '../class/phpmailer/SMTP.php';

$obj_bd = new data ();
$obj_bd->bd_base_gen();
$obj_bd1 = new data ();
$obj_bd2 = new data ();
$obj_bd2->bd_base_gen();

$total_enviados = 0;
$obj_bd2->bd_consultar("SELECT * FROM m61t WHERE smtp_ser='".$_SESSION['smtp_host']."' order by Id DESC");
if ($obj_bd2->numregistros > 0){
	$r_m61t = $obj_bd2->bd_extraer();
	$id_m61t = $r_m61t['id'];

	$inicio_ventana = $r_m61t['ini_env'];
	$total_enviados = $r_m61t['tot_env'];

	// Si pasaron más de 60 minutos desde el inicio de la ventana, reiniciar
	if (strtotime($inicio_ventana) <= strtotime('-60 minutes')) {
	    $inicio_ventana = date('Y-m-d H:i:s');
	    $total_enviados = 0;

	    $campos = "smtp_ser, ini_env, tot_env";
		$valores = "'".$_SESSION['smtp_host']."', '$inicio_ventana', '$total_enviados'";
		$id_m61t = $obj_bd2->bd_insertar('m61t',$campos,$valores,"No");
	}
}else{
	$ahora = date('Y-m-d H:i:s');

	$campos = "smtp_ser, ini_env, tot_env";
	$valores = "'".$_SESSION['smtp_host']."', '$ahora', '$total_enviados'";
	$id_m61t = $obj_bd2->bd_insertar('m61t',$campos,$valores,"No");
}

$disponibles = $_SESSION['can_cor_hor'] - $total_enviados;

$obj_bd->bd_consultar("SELECT * from m60t WHERE (est='') OR ((est!='1') AND (n_int<3)) ORDER BY id", "no");
if ($obj_bd->numregistros > 0){
	
	$i=0;
	while($i<$obj_bd->numregistros){
		$r_m60t = $obj_bd->bd_extraer();

		if (!cron_aun_valido($token, $token_file)) {
	        exit;
	    }
	    if (filter_var($r_m60t['des'], FILTER_VALIDATE_EMAIL)) {
	    	
	    	if($ult_ins_edu!=$r_m60t['ins']){
	    		$_SESSION['ie']=$r_m60t['ins'];
	    		buscar_smtp($r_m60t['ins']);
	    		$ult_ins_edu=$r_m60t['ins'];

		    	if($ult_smtp_ser!=$_SESSION['smtp_host']){
		    		$ult_smtp_ser = $_SESSION['smtp_host'];
			    	$total_enviados = 0;
					$obj_bd2->bd_consultar("SELECT * FROM m61t WHERE smtp_ser='".$_SESSION['smtp_host']."' order by Id DESC");
					if ($obj_bd2->numregistros > 0){
						$r_m61t = $obj_bd2->bd_extraer();
						$id_m61t = $r_m61t['id'];

						$inicio_ventana = $r_m61t['ini_env'];
						$total_enviados = $r_m61t['tot_env'];

						// Si pasaron más de 60 minutos desde el inicio de la ventana, reiniciar
						if (strtotime($inicio_ventana) <= strtotime('-60 minutes')) {
						    $inicio_ventana = date('Y-m-d H:i:s');
						    $total_enviados = 0;

						    $campos = "smtp_ser, ini_env, tot_env";
							$valores = "'".$_SESSION['smtp_host']."', '$inicio_ventana', '$total_enviados'";
							$id_m61t = $obj_bd2->bd_insertar('m61t',$campos,$valores,"No");
						}
					}else{
						$ahora = date('Y-m-d H:i:s');

						$campos = "smtp_ser, ini_env, tot_env";
						$valores = "'".$_SESSION['smtp_host']."', '$ahora', '$total_enviados'";
						$id_m61t = $obj_bd2->bd_insertar('m61t',$campos,$valores,"No");
					}

					$disponibles = $_SESSION['can_cor_hor'] - $total_enviados;
				}
	    		$obj_bd1 = new data ();
	    	}
	    	if($disponibles>0){
				$mail = new PHPMailer(true);
				try {
				    //Server settings
				    $mail->SMTPDebug = SMTP::DEBUG_OFF; 						//DEBUG_SERVER; //Enable verbose debug output
				    $mail->isSMTP();                                            //Send using SMTP
				    $mail->Host       = $_SESSION['smtp_host'];                 //Set the SMTP server to send through
				    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
				    $mail->Username   = $_SESSION['smtp_user'];                 //SMTP username
				    $mail->Password   = $_SESSION['smtp_pas'];                  //SMTP password
				    switch ($_SESSION['smtp_seg']){
				    	case 'ssl':
				    		$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
				    		break;
				    	case 'tls':
				    		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
				    		break;
				    }
				    $mail->SMTPOptions = array(
					    'ssl' => array(
					        'verify_peer' => false,
					        'verify_peer_name' => false,
					        'allow_self_signed' => true
					    )
					);
				    
				    $mail->Port       = $_SESSION['smtp_pue'];                  //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

				    //Recipients
				    $mail->setFrom($_SESSION['cor_rec'], $_SESSION['nom_pla']);

		    	
		    		$mail->addAddress($r_m60t['des']);     //Add a recipient
		    		
		    		$mail->addReplyTo($r_m60t['rem']);

				    if($r_m60t['adj']!=''){
					    $array_archivos=json_decode($r_m60t['adj']);

					    //Attachments
					    if(!empty($array_archivos)){
							foreach($array_archivos as $archivo){
								$mail->AddAttachment($archivo[0],$archivo[1]);
							}
						}
					}
					$mail->CharSet  = 'UTF-8';
	    			$mail->Encoding = 'base64';
					$mail->isHTML(true);                                  //Set email format to HTML
					$mail->Subject = $r_m60t['asu'];
					$mail->Body = $r_m60t['men'];

				    if($r_m60t['cre_cal']=='1'){
					    $id_cit = $r_m60t['id_cit'];

				    	
				    	$obj_bd1->bd_consultar("SELECT * from v11t WHERE (id='$id_cit')");
						if ($obj_bd1->numregistros > 0){
							$r_v11t = $obj_bd1->bd_extraer();

							$fecha = $r_v11t['fec_cit'];
							$hora = $r_v11t['hor_cit'];
							$ced_mae = $r_v11t['ced_mae'];
							//$comentarios = $r_v11t['asunto'];
							$comentarios = htmlspecialchars($r_v11t['asunto'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

							$r_m02t = array();
					    	$obj_bd1->bd_consultar("SELECT * from m02t WHERE (ced_pro='$ced_mae')");
							if ($obj_bd1->numregistros > 0){
								$r_m02t = $obj_bd1->bd_extraer();
							}else{
								$obj_bd1->bd_consultar("SELECT * from m09t WHERE (ced_pro='$ced_mae')");
								if ($obj_bd1->numregistros > 0){
									$r_m02t = $obj_bd1->bd_extraer();
								}
							}
							if(!empty($r_m02t)){
								//$nombre = $r_m02t['nom_pro']." ".$r_m02t['ape_pro'];
								$nombre = htmlspecialchars($r_m02t['nom_pro']." ".$r_m02t['ape_pro'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
								$correo_emp = $r_m02t['cor_pro'];
								$correo_cli = $r_m60t['des'];

						    	// Crear evento iCalendar
							    $startUTC = gmdate("Ymd\THis\Z", strtotime("$fecha $hora"));
							    $endUTC   = gmdate("Ymd\THis\Z", strtotime("$fecha $hora +1 hour"));
							    $uid      = uniqid();

							    $organizer_email = $_SESSION['cor_rec'];

							    $ical = "BEGIN:VCALENDAR
VERSION:2.0
CALSCALE:GREGORIAN
PRODID:-//Portal Academico//Agenda
METHOD:REQUEST
BEGIN:VEVENT
UID:$uid
DTSTAMP:$startUTC
DTSTART:$startUTC
DTEND:$endUTC
SUMMARY:Cita programada con $nombre
DESCRIPTION:$comentarios
ORGANIZER;CN=Portal Academico:mailto:$organizer_email
ATTENDEE;CN=Remitente;RSVP=TRUE:mailto:$correo_emp
ATTENDEE;CN=Invitado;RSVP=TRUE:mailto:$correo_cli
STATUS:CONFIRMED
TRANSP:OPAQUE
SEQUENCE:0
BEGIN:VALARM
TRIGGER:-PT24H
ACTION:DISPLAY
DESCRIPTION:Recordatorio: Cita programada para mañana
END:VALARM
END:VEVENT
END:VCALENDAR";

								$mail->addStringAttachment(
				                    $ical,
				                    'cita.ics',
				                    '8bit',
				                    'text/calendar; charset=UTF-8; method=REQUEST'
				                );
							}
						}
				    }

				    if ($mail->send()) {
		    			$fec_hor=date('Y/m/d H:i', time());

				    	$condicion = "id='".$r_m60t['id']."'";
				    	$valores = "est='1', fec_env='$fec_hor', n_int = n_int + 1";
				    	$obj_bd2->bd_modificar_cond('m60t',$valores,$condicion,"no");

				    	//Section 2: IMAP
					    $carpeta=$_SESSION['imap_inbox_path'];
					    if($r_m60t['car_env']!=''){
							$carpeta.='.'.trim($r_m60t['car_env']);
						}
					    if (save_mail($mail, $_SESSION['imap_host'], $_SESSION['imap_port'], $_SESSION['smtp_seg'], $_SESSION['imap_certificate'], $carpeta)) {
					        
					    }
					}
				} catch (Exception $e) {
					$fec_hor=date('Y/m/d H:i', time());
					
					$log = "[$fec_hor]  id : ".$r_m60t['id']." , Error : ".$mail->ErrorInfo."\n";
					file_put_contents('log_error_enviar_email.log', $log, FILE_APPEND);

				    $condicion = "id='".$r_m60t['id']."'";
			    	$valores = "est='2', fec_env='$fec_hor', err='".$mail->ErrorInfo."', n_int = n_int + 1";
			    	$obj_bd2->bd_modificar_cond('m60t',$valores,$condicion,"no");
					
				}

				$condicion = "id='".$id_m61t."'";
		    	$valores = "tot_env = tot_env + 1";
		    	$obj_bd2->bd_modificar_cond('m61t',$valores,$condicion,"no");

		    	$disponibles--;
		    }
		}else{
			$condicion = "id='".$r_m60t['id']."'";
	    	$valores = "est='2', fec_env='$fec_hor', err='Correo inválido', n_int = n_int + 1";
	    	$obj_bd2->bd_modificar_cond('m60t',$valores,$condicion,"no");
		}
		$i++;
	}
}

if (cron_aun_valido($token, $token_file)) {
    unlink($token_file);
}

?>