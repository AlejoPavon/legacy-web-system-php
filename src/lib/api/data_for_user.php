<?php

	include_once('config_database.php');
	include_once('vehicles.php');
	include_once('sql_inject.php');
	include_once('samp_query.php');
	include_once('defines.php');
	session_start();

	date_default_timezone_set("America/Argentina/Buenos_Aires");

	$special_objets = false;

	$config_query = $mysql_connect->prepare("SELECT * FROM `configuracion`");
	$config_query->execute();

	$config_row = $config_query->fetch();

	$db_server_name         =     	$config_row['NameServer'];
	$db_server_number 		= 		$config_row['ServerNumber'];
	$db_server_icon         =     	$config_row['ConfigIcon'];
	$db_server_port         =     	$config_row['ConfigPort'];
	$db_server_start		=		$config_row['ConfigStart'];
	$db_server_race			=		$config_row['ConfigRace'];
	$db_server_fb			=		$config_row['ConfigFB'];
	$db_server_np			=		$config_row['ConfigNP'];
	$db_server_status		=		$config_row['ConfigStatus'];

	$db_server_ip 			= 		$config_row['ConfigIp1'];
	$db_server_ip2 			= 		$config_row['ConfigIp2'];
	$db_server_ip3 			= 		$config_row['ConfigIp3'];
	$db_server_ip4 			= 		$config_row['ConfigIp4'];
	$db_server_ip5 			= 		$config_row['ConfigIp5'];
	$db_server_ip6 			= 		$config_row['ConfigIp6'];

	$db_server_port2        =     	$config_row['ConfigPort2'];
	$db_server_port3        =     	$config_row['ConfigPort3'];
	$db_server_port4        =     	$config_row['ConfigPort4'];
	$db_server_port5        =     	$config_row['ConfigPort5'];
	$db_server_port6        =     	$config_row['ConfigPort6'];

	$db_server_on2	        =     	$config_row['ConfigOn2'];
	$db_server_on3	        =     	$config_row['ConfigOn3'];
	$db_server_on4	        =     	$config_row['ConfigOn4'];
	$db_server_on5	        =     	$config_row['ConfigOn5'];
	$db_server_on6	        =     	$config_row['ConfigOn6'];

	$events_halloween 		= 		$config_row['Halloween'];
	$events_cerveza			=		$config_row['Cerveza'];
	$events_navidad			=		$config_row['Arbol'];
	$events_p_junio			= 		$config_row['PrendasJunio'];

	unset($config_row);

	$coppy = $db_server_name . ' Roleplay © '.$db_server_start.' - '.date('Y').'';

	$link_youtube 	= '';
	$link_facebook	= ''; 

	if(isset($_COOKIE['N']))
	{
			$cookie_query = $mysql_connect->prepare("SELECT * FROM usuarios WHERE ID = :usuario");
			$cookie_query->bindParam(':usuario', $_COOKIE['N'], PDO::PARAM_STR);
			$cookie_query->execute();

			$cookie_data = $cookie_query->fetch();

			$cookie_id 			= $cookie_data['ID'];
			$cookie_username 	= $cookie_data['Username'];
			$cookie_email 		= $cookie_data['Email'];

			if($_COOKIE['E'] != md5($cookie_email) || $_COOKIE['C'] != md5($cookie_username))
			{
				$stmt = $mysql_connect->prepare("DELETE FROM log_ingresos_web WHERE CoC = :Coc AND codtem = :codtem AND CoE = :CoE");
				$stmt->bindParam(':Coc', $_COOKIE['C'] ,PDO::PARAM_STR);
				$stmt->bindParam(':codtem', $_COOKIE['codtem'] ,PDO::PARAM_STR);
				$stmt->bindParam(':CoE', $_COOKIE['E'] ,PDO::PARAM_STR);
				$stmt->execute();
				// unset cookies
				$cookies = explode(';', $_SERVER['HTTP_COOKIE']);
				foreach($cookies as $cookie) 
				{
					$parts = explode('=', $cookie);
					$name = trim($parts[0]);
					setcookie($name, '', time()-1000);
					setcookie($name, '', time()-1000, '/');
				}
				session_destroy();
			}
			else $_SESSION['Account'] = $cookie_username;
	}

	if(!isset($_SESSION['Account'])) return false;

	$user_name = $_SESSION['Account'];
	
	$admin_query = $mysql_connect->prepare("SELECT * FROM admin_names WHERE Nickname = :usuario AND owner = 1");
	$admin_query->bindParam(':usuario', $user_name, PDO::PARAM_STR);
	$admin_query->execute();

	$admin_user = $admin_query->rowCount();
	
	$user_query = $mysql_connect->prepare("SELECT * FROM usuarios WHERE Username = :usuario");
	$user_query->bindParam(':usuario', $user_name, PDO::PARAM_STR);
	$user_query->execute();
	
	$user_row = $user_query->fetch();
	
	$user_date_id 				= $user_row['ID'];
	$user_date_skin 			= $user_row['Skin'];
	$user_date_name 			= $user_row['Username'];
	$user_date_password			= $user_row['Password'];
	$user_date_passwordD		= $user_row['PasswordDate'];
	$user_date_level			= $user_row['Nivel'];
	$user_date_temp_ban			= $user_row['TempBan'];
	$user_date_coin				= $user_row['Moneda'];
	$user_date_money			= $user_row['Money'];
	$user_date_bank			= $user_row['Banco'];
	$user_date_banned			= $user_row['Baneado'];
	$user_date_ban_for		= $user_row['razon'];
	$user_date_ban_date		= $user_row['Fecha_Ban'];
	$user_date_email			= $user_row['Email'];
	$user_date_e_check		= $user_row['EmailCheck'];
	$user_date_e_date			= $user_row['EmailDate'];
	$user_date_e_temp			= $user_row['EmailTemp'];
	$user_date_e_endtime		= $user_row['EmailEndTime'];
	$user_date_e_code			= $user_row['EmailCode'];
	$user_date_e_verif		= $user_row['EmailVerificado'];
	$user_date_clan 			= $user_row['Faccion'];
	$user_date_clan_rango	= $user_row['Rango'];
	$user_date_time_played	= $user_row['Experiencia'];
	$user_date_hour_played	= $user_row['horasjugadas'];
	$user_date_count_jail	= $user_row['arrestado'];
	$user_date_phone_num		= $user_row['Numero'];
	$user_date_healt			= $user_row['Vida'];
	$user_date_armor			= $user_row['Chaleco'];
	$user_date_medicine		= $user_row['Medicamentos'];
	$user_date_crack			= $user_row['Crack'];
	$user_date_mari			= $user_row['Marihuana'];
	$user_date_guide			= $user_row['Guia'];
	$user_date_pieces			= $user_row['Materiales'];
	$user_date_parts			= $user_row['Repuestos'];
	$user_date_radio			= $user_row['Radio'];
	$user_date_totems			= $user_row['totems'];
	$user_date_online			= $user_row['Online'];
	$user_date_regis			= $user_row['Pais_Registro'];
	$user_date_registro		= $user_row['RegistroH'];
	$user_date_name_chang 	= $user_row['changenamefree'];
	$user_date_sex 			= $user_row['Sexo'];
	$user_date_reg 			= $user_row['Registrado'];
	$user_date_avatar 		= $user_row['avatarenuso'];
	$user_date_u_avatar		= $user_row['avatarusando'];
	$user_date_vip				= $user_row['VIP'];

	$user_vip_year				= $user_row['FinAno'];
	$user_vip_month			= $user_row['FinMes'];
	$user_vip_day				= $user_row['FinDia'];

	$user_job_gunsmith		= $user_row['NivelArmero'];
	$user_job_fisherman		= $user_row['NivelPescador'];
	$user_job_pilot			= $user_row['NivelPiloto'];
	$user_job_truckdriver	= $user_row['NivelCamionero'];
	$user_job_truckman		= $user_row['NivelTransportista'];
	$user_job_dump				= $user_row['NivelBasurero'];
	$user_job_thief			= $user_row['NivelLadron'];
	$user_job_doctor			= $user_row['NivelMedico'];
	$user_job_miner			= $user_row['NivelMinero'];

	$user_exp_gunsmith		= $user_row['ExpArmero'];
	$user_exp_fisherman		= $user_row['ExpPescador'];
	$user_exp_pilot			= $user_row['ExpPiloto'];
	$user_exp_truckdriver	= $user_row['ExpCamionero'];
	$user_exp_truckman		= $user_row['ExpTransportista'];
	$user_exp_dump				= $user_row['ExpBasurero'];
	$user_exp_thief			= $user_row['ExpLadron'];
	$user_exp_doctor			= $user_row['ExpMedico'];
	$user_exp_miner			= $user_row['ExpMinero'];

	$user_date_dollar 		= $user_row['Dolares'];

	
	$user_date_money_all = $user_date_money + $user_date_bank;
	
	for($i = 0; $i < 12; $i++)
	{
		$user_date_weapon[$i] = $user_row['WP'.$i.''];
	}

	unset($user_row);

	if(empty($user_date_e_endtime))
	{
		$email_end = $mysql_connect->prepare("UPDATE usuarios SET EmailEndTime = :dates WHERE Username= :usuario");
		$email_end->bindParam(':dates', date('d-m-Y h:i:s'), PDO::PARAM_STR);
		$email_end->bindParam(':usuario', $user_date_name, PDO::PARAM_STR);
		$email_end->execute();
	}

	$user_actual_date 	= strtotime(date("Y-m-d",time()));
	$user_old_date 		= strtotime($user_date_passwordD."+ 1 year"); 
		
	if(($user_actual_date > $user_old_date) && $date == false)
	{
		header('location:cc_exp.php');
	}

	$invitaciones = $mysql_connect->prepare("SELECT * FROM invitaciones WHERE Invitado = :invitado");
	$invitaciones->bindParam(':invitado', $user_date_name, PDO::PARAM_STR);
	$invitaciones->execute();

	$invitaciones_row = $invitaciones->rowCount();

	$s_query = $mysql_connect->prepare("SELECT * FROM soporte WHERE nombre = :name");
	$s_query->bindParam(':name', $user_date_name, PDO::PARAM_STR);
	$s_query->execute();
	$soporte = $s_query->rowCount();

	// Sistema de cambio de correo.

	if(strtotime($user_date_e_date) < strtotime(date('d-m-Y h:i:s')) && $user_date_e_check == 1)
   {
		$email_query = $mysql_connect->prepare("UPDATE usuarios SET EmailCheck = 0, EmailVerificado = 0, Email = :email WHERE Username= :usuario");
		$email_query->bindParam(':email', $user_date_e_temp, PDO::PARAM_STR);
		$email_query->bindParam(':usuario', $user_date_name, PDO::PARAM_STR);
		$email_query->execute();

		$user_date_e_check = 0;
		$user_date_e_verif = 0;
	}

	//

	if($user_date_reg == 123 && $reg == false) 
	{
		header('location:registrado.php?a=1');
	}
	function UserStartSession()
	{
		if(isset($_SESSION['Account'])) return true;
		else return false;
	}
	
	function UserNoSpace($f_name)
	{
		$nospace 	= str_replace("_"," ",$f_name);
		return $nospace;
	} 

	function GetPlayerJail($count_jail)
	{
		if($count_jail == 0) $count_jail = "Nunca";
		else $count_jail = ''.$count_jail.' veces';
		return $count_jail;
	}

	function GetPlayerPhoneNumber($phone_number)
	{
		if($phone_number == "0") $phone_number = "No tiene";
		return $phone_number;
	}

	function GetPlayerGuide($player_guide)
	{
		if($player_guide == 0) $player_guide = "No tiene";
		else $player_guide = "Sí";
		return $player_guide;
	}

	function GetPlayerRadio($player_radio)
	{
		if($player_radio == 0) $player_radio = "No tiene";
		else $player_radio = "Sí";
		return $player_radio;
	}

	function SendPlayerGift($gift_id)
	{
		global $db_server_icon;

		switch($gift_id) 
		{
			case 10: 	$gift = '3 Totems';break;
			case 9:		$gift = '2 Totems';break;
			case 8: 	$gift = '15 '.$db_server_icon;break;
			case 7: 	$gift = '10 '.$db_server_icon;break;
			case 6:  	$gift = '1 Totem';break;
			case 5: 	$gift = '30 días de VIP2';break;
			case 4: 	$gift = '5 '.$db_server_icon;break;
			case 3; 	$gift = '15 días de VIP2';break;
			case 2; 	$gift = '7 días de VIP2';break;

			default: $gift = '$500.000';break;
		}
		return $gift;
	}

	function GetPlayerJobAndExp($player_job,$player_exp)
	{

		$player_job =  '<td align="center" bgcolor= "#FFFFFF" valign="middle">'.$player_job.'</td><td align="center" bgcolor="#FFFFFF" valign="middle">'.$player_exp.'/50</td>';

		return $player_job;
	}

	function GetPlayerEmailHashed()
	{
		global $user_date_email;

		$strOcutl = '*';
		$posArroba = strpos($user_date_email, '@');
		$getEmailDomain = substr($user_date_email, $posArroba);

		for($i = 0; $i < $posArroba; $i++) $strOcutl = $strOcutl . '*';

		return $getEmailOcult = $strOcutl . $getEmailDomain;
	}

	function GetPlayerWeapon($player_weapon)
	{
		switch($player_weapon)
		{
			case 1:		$player_weapon = "Manopla"; break;
			case 2:		$player_weapon = "Palo de golf"; break;
			case 3:		$player_weapon = "Palo de policia"; break;
			case 4:		$player_weapon = "Cuchillo"; break;
			case 5:		$player_weapon = "Bate de beisbol"; break;
			case 6:		$player_weapon = "Pala"; break;
			case 7:		$player_weapon = "Palo de billar"; break;
			case 8:		$player_weapon = "Katana"; break;
			case 9:		$player_weapon = "Motosierra";  break;
			case 10:	$player_weapon = "Consolador rosa"; 
			case 11:	$player_weapon = "Vibrador blanco"; break; 
			case 12:	$player_weapon = "Gran vibrador blanco"; break;
			case 13:	$player_weapon = "Vibrador plateado"; break;
			case 14:	$player_weapon = "Ramo de flores"; break;
			case 15:	$player_weapon = "Baston"; break;
			case 16:	$player_weapon = "Granada"; break;
			case 17:	$player_weapon = "Gas lacrimogeno"; break;
			case 18:	$player_weapon = "Molotov"; break;
			case 19:	$player_weapon = "Jetpack"; break;
			case 22:	$player_weapon = "9mm"; break;
			case 23:	$player_weapon = "9mm silenciada"; break;
			case 24:	$player_weapon = "Desert eagle"; break;
			case 25:	$player_weapon = "Escopeta"; break;
			case 26:	$player_weapon = "Sawn off"; break;
			case 27:	$player_weapon = "Escopeta de combate"; break;
			case 28:	$player_weapon = "Uzi"; break;
			case 29: 	$player_weapon = "MP5"; break;
			case 30: 	$player_weapon = "AK 47"; break;
			case 31: 	$player_weapon = "M4"; break;
			case 32: 	$player_weapon = "Tec 9"; break;
			case 33: 	$player_weapon = "Rifle"; break;
			case 34: 	$player_weapon = "Sniper"; break;
			case 35: 	$player_weapon = "Lanzacohetes"; break;
			case 36: 	$player_weapon = "Bazooka"; break;
			case 37:    $player_weapon = "Lanzallamas"; break;
			case 38:    $player_weapon = "Minigun"; break;
			case 39:    $player_weapon = "Bomba"; break;
			case 40:    $player_weapon = "Detonador"; break;
			case 41:    $player_weapon = "Spray"; break;
			case 42:    $player_weapon = "Extintor de incendios"; break;
			case 43:    $player_weapon = "Sí"; break;
			case 44:    $player_weapon = "Lentes de visión nocturna"; break;
			case 45:    $player_weapon = "Gafas termicas"; break;
			case 46:   	$player_weapon = "Paracaidas"; break;
			default:	$player_weapon = "No tiene"; break;
		}
		return $player_weapon;
	}

	function GetPlayerScore($level)
	{
		switch($level)
		{
			case 1: $end_score = 7; break;
			case 2: $end_score = 12; break;
			case 3: $end_score = 19; break;
			case 4: $end_score = 31; break;
			case 5: $end_score = 52; break;
			case 6: $end_score = 86; break;
			case 7: $end_score = 143; break;
			case 8: $end_score = 239; break;
			case 9: $end_score = 397; break;
			case 10: $end_score = 662; break;
			case 11: $end_score = 1103; break;
			case 12: $end_score = 3063; break;
			case 13: $end_score = 5105; break;
			case 14: $end_score = 7000; break;
			default: $end_score = 7000 + $level * $level;
		}
		return $end_score;
	}

	function CreateUserHeader()
	{

		global $user_date_skin;
		global $user_name;
		global $db_server_ip;
		global $link_facebook;
		global $link_youtube;
		global $events_navidad;
		global $soporte;
		global $db_server_number;

		global $db_server_ip2;
		global $db_server_ip3;
		global $db_server_ip4;

		$server_info = 'IP S1: 
		<b>
			<a href="samp://'.$db_server_ip.'" style="color:#FFFFFF" title="Agregar a favoritos">
				'.$db_server_ip.'
			</a>
		</b> &nbsp;|&nbsp; IP S2: 
		<b>
			<a href="samp://'.$db_server_ip2.'" style="color:#FFFFFF" title="Agregar a favoritos">
				'.$db_server_ip2.'
			</a>
		</b> &nbsp;|&nbsp; IP S3 (Privado): 
		<b>
			<a href="samp://'.$db_server_ip3.'" style="color:#FFFFFF" title="Agregar a favoritos">
				'.$db_server_ip3.'
			</a>
		</b> &nbsp;|&nbsp; IP S4: 
		<b>
			<a href="samp://'.$db_server_ip4.'" style="color:#FFFFFF" title="Agregar a favoritos">
				'.$db_server_ip4.'
			</a>
		</b>';

		if($events_navidad == 1) echo '<style>body{ background-image:url(/imagenes/bg-navidad.jpg); background-position:center top; background-repeat:no-repeat; margin:0; padding:0; background-color:#f8f98b; font-family:sans-serif; font-size:13px}</style>';

		if($db_server_number == 3) echo '<div style="background-color:#000; position:absolute; z-index:20; width:997px; height:164px; top:29px; background-image:url(/imagenes/fondos-cabecera/'.random_int(1, 6).'.jpg)"></div>';

		if(UserStartSession() == true && $db_server_number != 3 && UserStartSession() == true && $db_server_number != 6) $header_type = 'header2';
		else if(!UserStartSession() == true && $db_server_number != 3 && !UserStartSession() == true && $db_server_number != 6) $header_type = 'header';
		else if(UserStartSession() == true && $db_server_number == 3 || UserStartSession() == true && $db_server_number == 6) $header_type = 'header-s3-2';
		else if(!UserStartSession() == true && $db_server_number == 3 || !UserStartSession() == true && $db_server_number == 6) $header_type = 'header-s3-';

		echo '<div class="'.$header_type.'">
			<div class="ip">
				'.$server_info.'
			</div>';

			if($db_server_number != 3 && $db_server_number != 6)
			{
				if(UserStartSession() == false) echo '
				<div class="botones-login">
					<img src="/imagenes/login.png"><a href="/entrar.php" title="Iniciar sesi&oacute;n">Iniciar sesi&oacute;n</a>
				</div>';

				echo '<div class="botones-superiores">
					<a class="facebook-boton" href="'.$link_facebook.'" target="_blank" title="Cuenta oficial de Facebook">&nbsp;</a>&nbsp;<a class="youtube-boton" href="'.$link_youtube.'" target="_blank" title="Cuenta oficial de YouTube">&nbsp;</a>
				</div>';
				if(UserStartSession() == true) echo '
				<div class="logged-usuario">
						'.strtoupper(UserNoSpace($user_name)).'<br>
						<br>
						<a href="/cuenta.php" title="Tu cuenta">&raquo; TU CUENTA</a><br>
						<br>
						<a href="/logout.php" title="Cerrar sesi&oacute;n - Salir">&raquo; SALIR</a>
					</div>';
					if($soporte > 0) echo '<div class="alertas"><a href="/soporte.php">&raquo; Tienes solicitudes de revisi&oacute;n de pagos abiertas.</a></div>'; 
					if(UserStartSession() == true) echo'<div class="img-usuario"><img src="/imagenes/personajes-260/'.$user_date_skin.'.png"></div>';
				echo '</div>';
			}
			else
			{
				if(UserStartSession() == false) echo '
				<div class="casa"><a href="/entrar.php" title="Ingresa a tu cuenta"><img src="/imagenes/casa.png" align="absmiddle" border="0" /></a></div>
                  <div class="nologeado">
                     <a href="/entrar.php" title="Ingresa a tu cuenta">Iniciar sesi&oacute;n</a>
                  </div>';

				if(UserStartSession() == true) echo '
				<div class="logged-usuario">
						'.$user_name.'
				</div>
				';
				if(UserStartSession() == true) echo'<div class="img-usuario"><img src="../imagenes/personajes/'.$user_date_skin.'.png"></div>';
				if($soporte > 0) echo '<div class="alertas"><a href="/soporte.php">&raquo; Tienes solicitudes de revisi&oacute;n de pagos abiertas.</a></div>';

				if(UserStartSession() == true) echo '
				<div class="iconos-usuario">
					<a href="../cuenta.php" title="Tu cuenta">
					<img src="../imagenes/casa.png" align="absmiddle" border="0"/></a> &nbsp;
					<a href="../logout.php" title="Cerrar sesión - Salir"><img src="../imagenes/llave_salir.png" align="absmiddle" border="0"/></a>
				</div>';
					
				echo '</div>';
			}
	}

	function CreateUserMenu($action_route)
	{
		global $db_server_number;
		global $invitaciones_row;

		if($db_server_number == 3 || $db_server_number == 6) $menu = 'menu-superior-s3';
		else $menu = 'menu-superior';

		$route_menu[0] = '<li id="principal"><a href="/">Pincipal</a></li>';
		$route_menu[1] = '<li id="foro"><a href="/foro/">Foro</a></li>';
		$route_menu[2] = '<li id="tucuenta"><a href="/cuenta.php">Tu cuenta</a></li>';
		$route_menu[3] = '<li id="crear-cuenta"><a href="/nuevo_x.php">Crear cuenta</a></li>'; 

		if($action_route == 'index.php') $route_menu[0] = '<li id="principal-ac"><a href="/">Pincipal</a></li>';
		if($action_route == 'foro.php') $route_menu[1] = '<li id="foro-ac"><a href="/foro/">Foro</a></li>';
		if($action_route == 'cuenta.php' || $action_route == 'cs.php' || $action_route == 'comprar-ropa.php' || $action_route == 'cambiar-nombre.php' || $action_route == 'cc.php' || $action_route == 'sorteos.php' || $action_route == 'invitar-amigo.php' || $action_route == 'nuevo-s3.php' || $action_route == 'descargas.php' || $action_route == 'torneo-carreras.php' || $action_route == 'soporte.php') $route_menu[2] = '<li id="tucuenta-ac"><a href="/cuenta.php">Tu cuenta</a></li>';
		if($action_route == 'nuevo_x.php') $route_menu[3] = '<li id="crear-cuenta-ac"><a href="/nuevo_x.php">Crear cuenta</a></li>';
		if(UserStartSession() == true) $route_menu[3] = '<li id="cuenta-creada"><a></a></li>';

		echo '<div id="'.$menu.'">
					<ul>';

					for($i = 0; $i < sizeof($route_menu); $i++)
					{
						echo $route_menu[$i];
					}

		echo '</ul>
				<div class="invitaciones-pendientes">';

				if($invitaciones_row == 1) echo '<a href="/invitaciones.php" title="Ver invitaci&oacute;n">[ Tienes una invitaci&oacute;n de banda ]</a> </div>';
				else if($invitaciones_row > 1) echo '<a href="/invitaciones.php" title="Ver invitaciones">[ Tienes '.$invitaciones_row.' invitaciones de banda ]</a> </div>';
					
		echo '</div>
			</div>';
	}

	function CreateUserMessages()
	{
		
		if(UserStartSession() == true) 
		{

			global $user_date_email;
			global $user_date_e_check;
			global $user_date_e_temp;
			global $user_date_e_date;
			global $user_date_banned;
			global $user_date_ban_for;
			global $user_date_ban_date;
			global $user_date_e_verif;
			global $db_server_number;
			global $route;

			if($db_server_number == 2 || $db_server_number == 3 || $db_server_number == 4 || $db_server_number == 6) 
			{
				$rpm;
				$color = '#333333';
			}
			else
			{
				$rpm = '&raquo;';
				$color = '#431600';
			}
			if(($user_date_e_check == 0 || $user_date_e_check == 1 || $user_date_banned == 1) && $route != "cambiar-correo.php")
			{
				echo '
				<div style="float:left;width:997px; margin-top:5px; font-size:12px;">
					<table width="99%" cellspacing="1" cellpadding="4" border="0" bgcolor="#2A2A2A" align="center">
						<tbody>
							<tr bgcolor="'.$color.'"><td align="left" style="border-top: 1px solid #424242;border-left: 1px solid #424242; color:#FFFFFF;text-shadow: 0 1px 0 #000000;"><strong>'.$rmp.' Mensajes importantes</strong></td></tr>';
					if($user_date_banned == 1)
					{
						echo '
						<tr>
							<td valign="middle" bgcolor="#CC0000" align="left" colspan="2" style="color:#FFFFFF"><img src="/imagenes/alerta16.png" align="absmiddle"> Tu cuenta ha sido baneada por <strong>'.$user_date_ban_for.'</strong> el '.$user_date_ban_date.'</td>
							</tr>';
					}
					if($user_date_e_check == 0)
					{
						echo '
						<tr class="alerta-roja">
							<td valign="middle" bgcolor="#FFFFCC" align="left" colspan="2"><img src="/imagenes/alerta16.png" align="absmiddle"> Tu direcci&oacute;n de correo <strong>'.$user_date_email.'</strong> no ha sido verificada todavía. (<a href="/enviar-verificacion.php">Enviar email de verificaci&oacute;n</a> / <a href="/cambiar-correo.php" title="Cambiar direcci&oacute;n de correo.">Cambiar direcci&oacute;n de correo</a>)</td>
						</tr>';
					}
					else if($user_date_e_check == 1)
					{
						echo '
						<tr class="alerta-roja">
							<td valign="middle" bgcolor="#FFFFCC" align="left" colspan="2"><img src="/imagenes/alerta16.png" align="absmiddle"> La direcci&oacute;n de correo de tu cuenta se cambiar&aacute; a <strong>'.$user_date_e_temp.'</strong> el d&iacute;a '.str_replace("-","/",$user_date_e_date).' - <a href="/ccc.php?c='.md5($user_date_e_temp).'" title="Cancelar cambio de correo."><strong>Cancelar cambio</strong></a></td>
						</tr>';
					}
				echo '
					</tbody>
				</table>';
				
			}
		}
	}

	function UserCreatePanel($sv_coin)
	{ 


		global $route;
		global $db_server_icon;
		global $db_server_number;
		global $special_objets;

		$class[1] = "panel-principal";
		$class[2] = "panel-todo";
		$class[3] = "panel-todo";
		$class[4] = "panel-todo";
		$class[5] = "panel-todo";
		$class[6] = "panel-todo";
		$class[7] = "panel-todo";
		$class[8] = "panel-todo";
		$class[9] = "panel-todo";
		$class[10] = "panel-todo";
		$class[11] = "panel-todo";
		$class[12] = "panel-todo";
		$class[13] = "panel-todo";
		$class[14] = "panel-todo";
		$class[15] = "panel-todo";
		$class[16] = "panel-todo";
		$class[17] = "panel-todo";

		if($route == "cuenta.php") $class[1] = "actual";
		
		else if($route == "comprar-ropa.php") $class[2] = "actual";
		else if($route == "comprar-ropa-especial.php") $class[3] = "actual";
		else if($route == "comprar-vehiculos.php") $class[4] = "actual";
		else if($route == "comprar-vehiculos-especiales.php") $class[5] = "actual";
		else if($route == "cambiar-nombre.php") $class[6] = "actual";
		else if($route == "crear-banda.php") $class[7] = "actual";
		else if($route == "tubanda.php") $class[8] = "actual";
		else if($route == "cc.php") $class[9] = "actual";
		else if($route == "cs.php") $class[10] = "actual";
		else if($route == "vip.php") $class[11] = "actual";
		else if($route == "sorteos.php") $class[12] = "actual";
		else if($route == "invitar-amigo.php") $class[13] = "actual";
		else if($route == "entrar.php") $class[16] = "actual";

		if($db_server_number != 3 && $db_server_number != 6) $menu_s3 = '<a href="nuevo-s3.php" class="panel-todo" title="Registrar cuenta en '.strtoupper($db_server_icon).'RP S3">&raquo; Registrar cuenta en '.strtoupper($db_server_icon).'RP S3</a>';

		if($special_objets == true)
		{
			$objets_events[0] = '<a href="comprar-ropa-especial.php" class="'.$class[3].'" title="Compra ropa para tu personaje">&raquo; Comprar ropa (Especial)</a>';
			$objets_events[1] = '<a href="comprar-vehiculos-especiales.php" class="'.$class[5].'" title="Compra veh&iacute;culos especiales">&raquo; Comprar veh&iacute;culos (Especial)</a>';
			$objets_events[2] = '<a href="comprar-prendas-especiales.php" class="panel-todo" title="Comprar prendas">&raquo; Comprar prendas (Especial)</a>';
		}
		else for($i = 0; $i < 3; $i++) $objets_events[$i] = '';

		$name_option = array(
		
			1 => 	'<a href="cuenta.php" class="'.$class[1].'" title="Panel principal con informaci&oacute;n de tu cuenta">&raquo; Panel principal</a>',
			2 => 	'<a href="comprar-ropa.php" class="'.$class[2].'" title="Compra ropa para tu personaje">&raquo; Comprar ropa</a>',
			3 => 	$objets_events[0],
			4 =>	'<a href="comprar-vehiculos.php" class="'.$class[4].'" title="Compra veh&iacute;culos especiales">&raquo; Comprar veh&iacute;culos</a>',
			5 =>	$objets_events[1],
			6 =>	'<a href="cambiar-nombre.php" class="'.$class[6].'" title="Cambia tu nombre">&raquo; Cambiar nombre</a>',
			7 => array(
					
						1 =>	'<a href="crear-banda.php" class="'.$class[7].'" title="Crea una banda">&raquo; Crear banda</a>',
						2 =>	'<a href="tubanda.php" class="'.$class[8].'" title="Tu banda">&raquo; Tu banda</a>'
			),
			8 =>	'<a href="cc.php" class="'.$class[9].'" title="Cambia tu contrase&ntilde;a">&raquo; Cambiar contrase&ntilde;a</a>',
			9 =>	'<a href="cs.php" class="'.$class[10].'" title="Cambia el sexo de tu personaje">&raquo; Cambiar de sexo</a>',
			10 =>	'<a href="vip.php" class="'.$class[11].'" title="Area VIP">&raquo; Comprar membresía VIP</a>',
			11 =>	'<a href="sorteos.php" class="'.$class[12].'" title="Sorteos semanales">&raquo; Sorteos semanales (Nuevo)</a>',
			12 =>	'<a href="invitar-amigo.php" class="'.$class[13].'" title="Invita a un amigo">&raquo; Invitar a un amigo</a>',
			13 =>	'<a href="comprar-prendas.php" class="panel-todo" title="Comprar prendas">&raquo; Comprar prendas</a>',
			14 =>	$objets_events[2],
			15 =>	$menu_s3,
			16 => array(
					
						1 =>	'<a href="entrar.php" class="'.$class[15].'" title="Ingresar">&raquo; Ingresar</a>',
						2 =>	'<a href="logout.php" class="panel-todo" title="Cerrar sesi&oacute;n">&raquo; Salir</a>'
						)
		);
	
		$max_option = sizeof($name_option);
		$number = 1;
		
		if(UserStartSession() == true)
		{

			global $user_date_coin;
			global $user_date_level;
			global $user_date_money_all;
			global $user_date_clan;

			echo '
			<div class="td">
				<div class="icono-td"><img src="/imagenes/dinero_p.png"></div>
				<div class="titulo-td">
					Tu cuenta
				</div>
			</div>
			<div class="bloque-monedas">
				<div style="float:left; margin-left:170px; font-size:18px; color:#003366; margin-bottom:4px">
					'.$user_date_coin.' '.$sv_coin.'
				</div>
				<div class="hr2"></div>
				<div style="float:left; margin-left:170px; font-size:18px; color:#003366;">
					$'.number_format($user_date_money_all, 0, '', '.').'
				</div>
				<div class="hr2"></div>
				<div style="float:left; margin-left:170px; font-size:18px; color:#003366;">
					'.$user_date_level.'
				</div>
				<div class="hr2"></div>
			</div>
			<hr>
			<a href="comprar-wz.php"><img border="0" src="/imagenes/comprar.png" title="Comprar Fz"></a>
			<hr>';
		}
		
		echo '
			<div class="td-menu">
				<div class="icono-td"><img src="/imagenes/casa.png"></div>
				<div class="titulo-td">
						Tus opciones
				</div>
			  </div>
			  <div class="bloque-menu">';
				while ($number <= $max_option) 
				{
					if(UserStartSession() == true && $number == 16) echo $name_option[$number][2];
					else if(UserStartSession() == false && $number == 16) echo $name_option[$number][1];
					else if($user_date_clan == 0 && $number == 7) echo $name_option[$number][1];
					else if($user_date_clan != 0 && $number == 7) echo $name_option[$number][2];
					else echo $name_option[$number];
					$number++;
				}
		echo '</div>
			  <hr>';
	}
	function CreateDownload()
	{
		echo '<a href="/descargas.php" style="padding-top: 5px;float: left;margin-bottom: 8px;border-top: #DEDEDE 1px solid;margin-top: 5px;border-bottom: #DEDEDE 1px solid;padding-bottom: 5px;" title="Descargas"><img src="imagenes/descargas-boton.png"></a>
							<hr>';
	}
	function CountPlayersOnline($action,$ip_server,$max_players)
	{
		global $db_server_ip2;
		global $db_server_ip3;

		global $count_players_s1;
		global $count_players_s2;
		global $count_players_s3;

		if($action == 1)
		{
			echo '<hr>
						<div class="td">
							<div class="icono-td"><img src="/imagenes/diario.png"></div>
							<div class="titulo-td">
								Jugadores conectados
							</div>
						</div>
						<div class="bloque">
							<span id="rols1" style="font-size:35px; color:#050;text-shadow: 0 1px 0 #FFFFFF; margin-left:45%">'.($count_players_s1+$count_players_s2+$count_players_s3).'</span>
						</div>
						<hr>
						<div class="td">
							<div class="icono-td"><img src="/imagenes/estadisticas.png"></div>
							<div class="titulo-td">
								Estado de los servidores
							</div>
						</div>
						<div class="bloque">
							<span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S1:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">'.$ip_server.'</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols2" style="color:#030">'.$count_players_s1.'</span>/900</span>
							<div class="hr"></div>
							<span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S2:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">'.$db_server_ip2.'</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols3" style="color:#030">'.$count_players_s2.'</span>/900</span>
							<div class="hr"></div>
							<span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S3:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">'.$db_server_ip3.'</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols4" style="color:#030">'.$count_players_s3.'</span>/300</span>

							<!--div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S2:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">s2.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols2" style="color:#030">288</span>/600</span>
							<div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S3:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">s3.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols3" style="color:#030">0</span>/300</span>
							<div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S4:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">s4.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols4" style="color:#030">234</span>/600</span>
							<div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Roleplay S5:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">s5.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rols5" style="color:#030">119</span>/600</span>
							<div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Roleplay BR:&nbsp;&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">br.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="rolsbr" style="color:#030">194</span>/550</span>
							<div class="hr"></div><span style="font-weight:bold;font-size:12px; color:#003366">Deathmatch:&nbsp;&nbsp;</span> <span style="font-size:12px; font-weight:bold; color:#305B79">dm.fenixzone.com</span><span style="float:right; width:68px"><img align="absmiddle" src="/imagenes/en-linea.png" title="En linea"><span id="dm1" style="color:#030">4</span>/200</span-->
						</div>
						<script>
						var timeout;
						var inactivo = 0;
						document.onmousemove = function(){
							inactivo = 0;
						  clearTimeout(timeout);
						  timeout = setTimeout(function(){inactivo = 1;}, 10000);
						}
						$(document).ready(function(){ 
						CargarJugadores();
						function CargarJugadores(){
							if(inactivo == 0){
								$( "#rols1" ).load( "/GetPlayers.php?s=total", function() 
								{
									$( "#rols2" ).load( "/GetPlayers.php?s=1", function() 
									{
										$( "#rols3" ).load( "/GetPlayers.php?s=2", function() 
										{
											$( "#rols4" ).load( "/GetPlayers.php?s=3", function() 
											{
												$( "#rols5" ).load( "/GetPlayers.php?s=5", function()
												 {
													$( "#rolsbr" ).load( "/GetPlayers.php?s=br", function() 
													{
														$( "#dm1" ).load( "/GetPlayers.php?s=0", function() 
														{
															$( "#total" ).load( "/GetPlayers.php?s=total", function() 
															{
																setTimeout(function () {CargarJugadores();},10000);
															});
														});
													});
												});
											});
										});
									});
								});
							}else{
								setTimeout(function () {CargarJugadores();},60000);
							}
						}
						});
						</script>
						<hr>';
		}
		else echo '<hr>';
	}

	function CreatePeriodistTable($action)
	{
		if($action == 1)
		{
			echo '
			<div class="td">
				<div class="icono-td"><img src="/imagenes/diario.png"></div>
				<div class="titulo-td">
					&Uacute;ltimos art&iacute;culos periodísticos
				</div>
			</div>
			<div class="bloque">
				<a href="apsa/485/" title="Leer art&iacute;culo" target="_blank">Jornadas de capacitación nuevos aspirantes a policía</a>
				<div class="hr"></div>
				<a href="apsa/el-gobierno-de-san-andreas-adquiere-nuevos-trenes-de-pasajeros/" title="Leer art&iacute;culo" target="_blank">El gobierno de San Andreas adquiere nuevos trenes de pasajeros</a>
				<div class="hr"></div>
				<a href="apsa/regresan-las-gaseosas-mas-polemicas-sprunk/" title="Leer art&iacute;culo" target="_blank">Regresan las gaseosas más polémicas (Sprunk)</a><div class="hr"></div><a href="apsa/incendioenpizzeria/" title="Leer art&iacute;culo" target="_blank">Incendio en una pizzería</a>
				<div class="hr"></div><a href="apsa/gobernacion-confisca-fabrica-de-bebidas-sprunk/" title="Leer art&iacute;culo" target="_blank">Gobernación confisca fábrica de bebidas Sprunk</a>
				<div class="hr"></div>
				
			</div>
			<hr>';
		}
	}

	function CreateFbPlugin($action,$icon)
	{
		if($action == 1)
		{
			echo '<div class="td">
				<div class="icono-td"><img src="/imagenes/facebook.png"></div>
				<div class="titulo-td">
					'.strtoupper($icon).':RP en Facebook
				</div>
			</div>
			<div class="bloque">
				<iframe frameborder="0" scrolling="no" src="https://www.facebook.com/plugins/likebox.php?href=http%3A%2F%2Fwww.facebook.com%2Fpages%2FFenixZone-Roleplay%2F107865062663817&width=280&colorscheme=light&show_faces=false&stream=false&header=false&height=62" style="border:none; overflow:hidden; width:280px; height:62px;"></iframe>
			</div>';
		}
	}

	function DetectCaptcha($code)
	{
		if($code == 'mhdovd' || $code == 'mhprju' || $code == 'hbdvsn' || $code == 'mepbhu' || $code == 'wbtpag' || $code == 'wpoxhf' || $code == 'hckwde' || $code == 'fswsux' || $code == 'phkwup' || $code == 'dogowh' || $code == 'hxonfh' || $code == 'ogzpbw' || $code == 'dfotwa' || $code == 'etxozd' || $code == 'oruvzs' || $code == 'aoeyho' || $code == 'omerjo' || $code == 'rwnzyw' || $code == 'fvuffm' || $code == 'juobkz' || $code == 'sbjmhf' || $code == 'omkdvu' || $code == 'gyyvpp' || $code == 'ybttwu' || $code == 'ywkvha' || $code == 'gcpowe' || $code == 'zyxror' || $code == 'thzxfw' || $code == 'enmscf' || $code == 'bodawv' || $code == 'vafwzj' || $code == 'msnpgm' || $code == 'drmgkh' || $code == 'vwrmyc' || $code == 'kfzpvd' || $code == 'oyeaok' || $code == 'kpsxfz' || $code == 'zufzpw' || $code == 'brhujp' || $code == 'dsoawu' || $code == 'gbjzwy' || $code == 'hhbwmh' || $code == 'rohyoe' || $code == 'orjdfh' || $code == 'kwbppa')
		{
			return true;
		}
		return false;
	}

	function CreateCarRacePoints($action)
	{

		global $mysql_connect;

		if($action == 1)
		{
			$race_query = $mysql_connect->prepare("SELECT Username,PuntosCarrera FROM usuarios ORDER BY PuntosCarrera DESC LIMIT 5");
			$race_query->execute();

			$l = 0;

			echo '<hr>
				<div class="td">
					<div class="icono-td"><img src="/imagenes/auto2.png"></div>
					<div class="titulo-td">
						Torneo de carreras LV (Posiciones)
					</div>
				</div>
				<div class="bloque">
					';
					

			if($row = $race_query->fetch(PDO::FETCH_ASSOC))
			{
				do
				{
					if($row["PuntosCarrera"] > 0)
					{
						$name = UserNoSpace($row['Username']);
						$l++;
						echo ''.$l.'. '.$name.' <span style="float:right; font-size:11px;">'.$row["PuntosCarrera"].' Puntos</span>
						<div class="hr"></div>';
					}
				}
				while($row = $race_query->fetch(PDO::FETCH_ASSOC));
			}

			if($l == 0) echo 'Sin datos';

			echo '<center>
						<a href="/torneo-carreras.php">Ver tabla de posiciones</a>
					</center>
				</div>';
		}
		
	}

	/*


		// NAVIDAD 
		<style>body{ background-image:url(/imagenes/bg-navidad.jpg); background-position:center top; background-repeat:no-repeat; margin:0; padding:0; background-color:#f8f98b; font-family:sans-serif; font-size:13px}</style><div class="header">
		

		// NAVIDAD PRENDAS

// AVIONETA SEPTIEMBRE EMPIEZA

<link rel="stylesheet" href="/css/popup-azul3.css" type="text/css" media="screen"/>
<div id="popup1" style="top: 50%;left: 50%;position: absolute;">
<div class="overlay" id="overlay">
<div class="popup" id="rect">
<span class="close" title="Cerrar" id="cerrar">&times;</span>
<div class="content">
<div class="popup-caption" style="display: block; padding: 10px;top: 0;left: 0;">
<span style="" id="msnd">
<span style="font-family: 'Oswald', sans-serif; font-size:22px;">AVIONETAS EN <font color="#00bdff">VENTA</font></span>
<br>Conquista los cielos de San Andreas y disfruta de una vista diferente.
</span>
</div>
<div class="popup-caption" style="display: block; padding: 10px; bottom:0; left: 0;">
<span style="" id="msnd">
<span style="font-family: 'Oswald', sans-serif; font-size:18px;" class="botoncomprar"><a href="comprar-vehiculos.php">VER PRECIO</a></span>
<br>Requiere licencia de vuelo v&aacute;lida para aviones y helic&oacute;pteros.
</span>
</div>
<div id="efecto-fuego"></div>
<div id="efecto-fuego2"></div>
<div id="logo-min"></div>
</div>
</div>
</div>
</div>
<script type="text/javascript">
    $("#cerrar").click(function(){
		$("#popup1").hide();
	});
	 $("#overlay").click(function(event){
		 if($(event.target).html().indexOf("rect") >= 0){
		 	$("#popup1").hide();
		 }
	});
</script>
	}*/


	// Accesorios // status = 0 = null, 1 = esp, 2 = pro;

	define("ACCESORIE_ESPECIAL",    	1);
	define("ACCESORIE_PROMO",		   	2);
	define("ACCESORIE_NAVIDAD",    		3);

	function GetStatusAccesories($a_id)
	{
		global $events_navidad;
		global $events_halloween;
		global $events_p_junio;
		global $events_cerveza;

		if($events_navidad == 1 || $events_cerveza == 1 || $events_halloween == 1 || $events_p_junio == 1)
		{
			$status = array(

			/* PRENDAS JUNIO*/

			18912 => ACCESORIE_ESPECIAL,
			18915 => ACCESORIE_ESPECIAL,
			19801 => ACCESORIE_ESPECIAL,
			18976 => ACCESORIE_ESPECIAL,
			19352 => ACCESORIE_ESPECIAL,
			19033 => ACCESORIE_ESPECIAL,
			18964 => ACCESORIE_ESPECIAL,
			19086 => ACCESORIE_ESPECIAL,

			/* PRENDAS NAVIDAD */

			18949 => ACCESORIE_ESPECIAL,
			19009 => ACCESORIE_ESPECIAL,
			19078 => ACCESORIE_ESPECIAL,
			18640 => ACCESORIE_ESPECIAL,
			19472 => ACCESORIE_ESPECIAL,
			19064 => ACCESORIE_ESPECIAL,
			18961 => ACCESORIE_ESPECIAL,
			18645 => ACCESORIE_ESPECIAL,

			/* PRENDAS HALLOWEEN */

			19085 => ACCESORIE_ESPECIAL,
			19036 => ACCESORIE_ESPECIAL,
			19583 => ACCESORIE_ESPECIAL,
			11704 => ACCESORIE_ESPECIAL,
			19528 => ACCESORIE_ESPECIAL,
			19314 => ACCESORIE_ESPECIAL,
			19274 => ACCESORIE_ESPECIAL,

			/* PRENDAS DINERO FP*/

			3524 => ACCESORIE_ESPECIAL,
			18691 => ACCESORIE_ESPECIAL,
			18689 => ACCESORIE_ESPECIAL,
			18963 => ACCESORIE_ESPECIAL,

			18962 => ACCESORIE_PROMO,
			19112 => ACCESORIE_PROMO,
			18916 => ACCESORIE_PROMO,
			19030 => ACCESORIE_PROMO
		);
		} 

		return $status[$a_id];
	}

	function GetPriceAccesories($a_id)
	{
		global $events_navidad;
		global $events_halloween;
		global $events_p_junio;
		global $events_cerveza;

		if(($a_id == 19801 || $a_id == 19086 || $a_id == 19078) && ($events_navidad == 1 || $events_cerveza == 1 || $events_halloween == 1 || $events_p_junio == 1))
		{
			$price[$a_id] = 30;
		}
		else if(($a_id == 19064 || $a_id == 18962 || $a_id == 19112 || $a_id == 18916 || $a_id == 19030 || $a_id == 19528) && ($events_navidad == 1 || $events_cerveza == 1 || $events_halloween == 1 || $events_p_junio == 1))
		{
			$price[$a_id] = 20;
		}
		else
		{
			$price[$a_id] = 25;
		}
		return $price[$a_id];
	}

	function GetPriceAccesoriesSpecial($a_id)
	{
		if($a_id == 3524) $price[$a_id] = 14.99;
		else if($a_id == 18691 || $a_id == 18689) $price[$a_id] = 9.99;
		else if($a_id == 18963) $price[$a_id] = 7.99;
		else $price[$a_id] = 4.99;

		return $price[$a_id];
	}

	if($events_p_junio == 1)
	{
		$accesorie_evento[0] = 18912;
		$accesorie_evento[1] = 18915;
		$accesorie_evento[2] = 19801;
		$accesorie_evento[3] = 18976;
		$accesorie_evento[4] = 19352;
		$accesorie_evento[5] = 19033;
		$accesorie_evento[6] = 18964;
		$accesorie_evento[7] = 19086;

		$accesorie_id = array(

		$accesorie_evento[0], 
		$accesorie_evento[1], 
		$accesorie_evento[2], 
		$accesorie_evento[3], 
		$accesorie_evento[4], 
		$accesorie_evento[5], 
		$accesorie_evento[6], 
		$accesorie_evento[7],

		/* PRENDAS COMUNES */

		18966,
		18933,
		18962,
		19010,
		19029,
		19023,
		19025,
		19022,
		19069,
		19114,
		19112,
		19488,
		18919,
		18914,
		18920,
		18918,
		18916,
		18946,
		18967,
		19469,
		19096,
		18929,
		18958,
		18959,
		19030,
		19136,
		18913,
		18978,
		18979,
		18895,
		18893,
		18941



	);

	}
	else if($events_navidad == 1)
	{
		$accesorie_evento[0] = 18949;
		$accesorie_evento[1] = 19009;
		$accesorie_evento[2] = 19078;
		$accesorie_evento[3] = 18640;
		$accesorie_evento[4] = 19472;
		$accesorie_evento[5] = 19064;
		$accesorie_evento[6] = 18961;
		$accesorie_evento[7] = 18645;

		$accesorie_id = array(

		$accesorie_evento[0], 
		$accesorie_evento[1], 
		$accesorie_evento[2], 
		$accesorie_evento[3], 
		$accesorie_evento[4], 
		$accesorie_evento[5], 
		$accesorie_evento[6], 
		$accesorie_evento[7],

		/* PRENDAS COMUNES */

		18966,
		18933,
		18962,
		19010,
		19029,
		19023,
		19025,
		19022,
		19069,
		19114,
		19112,
		19488,
		18919,
		18914,
		18920,
		18918,
		18916,
		18946,
		18967,
		19469,
		19096,
		18929,
		18958,
		18959,
		19030,
		19136,
		18913,
		18978,
		18979,
		18895,
		18893,
		18941



	);
	}
	else if($events_halloween == 1)
	{
		$accesorie_evento[0] = 19085;
		$accesorie_evento[1] = 19036;
		$accesorie_evento[2] = 19583;
		$accesorie_evento[3] = 11704;
		$accesorie_evento[4] = 19528;
		$accesorie_evento[5] = 19314;
		$accesorie_evento[6] = 19274;

		$accesorie_id = array(

		$accesorie_evento[0], 
		$accesorie_evento[1], 
		$accesorie_evento[2], 
		$accesorie_evento[3], 
		$accesorie_evento[4], 
		$accesorie_evento[5], 
		$accesorie_evento[6],

		/* PRENDAS COMUNES */

		18966,
		18933,
		18962,
		19010,
		19029,
		19023,
		19025,
		19022,
		19069,
		19114,
		19112,
		19488,
		18919,
		18914,
		18920,
		18918,
		18916,
		18946,
		18967,
		19469,
		19096,
		18929,
		18958,
		18959,
		19030,
		19136,
		18913,
		18978,
		18979,
		18895,
		18893,
		18941



	);
	}
	else
	{
		$accesorie_id = array(

		/* PRENDAS COMUNES */

		18966,
		18933,
		18962,
		19010,
		19029,
		19023,
		19025,
		19022,
		19069,
		19114,
		19112,
		19488,
		18919,
		18914,
		18920,
		18918,
		18916,
		18946,
		18967,
		19469,
		19096,
		18929,
		18958,
		18959,
		19030,
		19136,
		18913,
		18978,
		18979,
		18895,
		18893,
		18941
	);
	}
	
	$accesorie_id_special = array(3524,18691,18689,18963,19137,19330,19331,19558,6865,19487,19141,19094,


	18891,
	18892,
	18894,
	18896,

	2052,
	2053,
	18638,
	18639,

	18930,
	18931,
	18932,
	18940,

	19037,
	19038,
	19065,
	19066,

	18906,
	18907,
	18908,
	18910,

	18921,
	18922,
	18923,
	18924,

	19024,
	19026,
	19027,
	19028

	);

function GetOffsetX($objetid)
{
	if($objetid == 18966) $xyz = 0.122999;
	if($objetid == 18933 || $objetid == 18929) $xyz = 0.148000;
	if($objetid == 18962 || $objetid == 19096) $xyz = 0.167000;
	if($objetid == 19010) $xyz = 0.093000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 0.102000;
	if($objetid == 19488 || $objetid == 18946) $xyz = 0.145999;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 0.069999;
	else $xyz = 0.069999;
	return $xyz;
}

function GetOffsetY($objetid)
{
	if($objetid == 18966) $xyz = 0.010999;
	if($objetid == 18933 || $objetid == 18929) $xyz = 0.013000;
	if($objetid == 18962 || $objetid == 19096) $xyz = 0.004000;
	if($objetid == 19010) $xyz = 0.049000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 0.049000;
	if($objetid == 19488 || $objetid == 18946) $xyz = 0.000000;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 0.033000;
	else $xyz = 0.033000;
	return $xyz;
}

function GetOffsetZ($objetid)
{
	if($objetid == 18966) $xyz = -0.003000;
	if($objetid == 18933 || $objetid == 18929) $xyz = -0.010999;
	if($objetid == 18962 || $objetid == 19096) $xyz = -0.010000;
	if($objetid == 19010) $xyz = 0.000000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = -0.004999;
	if($objetid == 19488 || $objetid == 18946) $xyz = 0.000000;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = -0.001999;
	else $xyz = -0.001999;
	return $xyz;
}

function GetRotX($objetid)
{
	if($objetid == 18966) $xyz = 94.000007;
	if($objetid == 18933 || $objetid == 18929) $xyz = -4.899999;
	if($objetid == 18962 || $objetid == 19096) $xyz = -0.200000;
	if($objetid == 19010) $xyz = 88.900016;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 101.299957;
	if($objetid == 19488 || $objetid == 18946) $xyz = 9.399979;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = -85.100120;
	else $xyz = -85.100120;
	return $xyz;
}

function GetRotY($objetid)
{
	if($objetid == 18966) $xyz = 93.700019;
	if($objetid == 18933 || $objetid == 18929) $xyz = 0.000000;
	if($objetid == 18962 || $objetid == 19096) $xyz = -1.199999;
	if($objetid == 19010) $xyz = 85.500000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 90.100028;
	if($objetid == 19488 || $objetid == 18946) $xyz = 88.799980;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 6.400014;
	else $xyz = 6.400014;
	return $xyz;
}

function GetRotZ($objetid)
{
	if($objetid == 18966) $xyz = 0.000000;
	if($objetid == 18933 || $objetid == 18929) $xyz = 0.000000;
	if($objetid == 18962 || $objetid == 19096) $xyz = -7.199998;
	if($objetid == 19010) $xyz = -1.500002;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = -11.099992;
	if($objetid == 19488 || $objetid == 18946) $xyz = 87.399986;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = -91.500022;
	else $xyz = -91.500022;
	return $xyz;
}

function GetScaleX($objetid)
{
	if($objetid == 18966) $xyz = 1.052000;
	if($objetid == 18933 || $objetid == 18929) $xyz = 1.266999;
	if($objetid == 18962 || $objetid == 19096) $xyz = 1.113000;
	if($objetid == 19010) $xyz = 1.048000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 1.050999;
	if($objetid == 19488 || $objetid == 18946) $xyz = 1.000000;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 1.056999;
	else $xyz = 1.056999;
	return $xyz;
}

function GetScaleY($objetid)
{
	if($objetid == 18966) $xyz = 1.106999;
	if($objetid == 18933 || $objetid == 18929) $xyz = 1.188999;
	if($objetid == 18962 || $objetid == 19096) $xyz = 1.119000;
	if($objetid == 19010) $xyz = 1.075999;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 1.104000;
	if($objetid == 19488 || $objetid == 18946) $xyz = 1.000000;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 1.042999;
	else $xyz = 1.042999;
	return $xyz;
}

function GetScaleZ($objetid)
{
	if($objetid == 18966) $xyz = 1.117999;
	if($objetid == 18933 || $objetid == 18929) $xyz = 1.166999;
	if($objetid == 18962 || $objetid == 19096) $xyz = 1.107000;
	if($objetid == 19010) $xyz = 1.115000;
	if($objetid == 19029 || $objetid ==  19023 || $objetid ==  19025 || $objetid ==  19022) $xyz = 1.110999;
	if($objetid == 19488 || $objetid == 18946) $xyz = 1.000000;
	if($objetid == 18919 || $objetid == 18914 || $objetid == 18920 || $objetid == 18918 || $objetid == 18916) $xyz = 1.047000;
	else $xyz = 1.047000;
	return $xyz;
}


?>

<?php 
function InviteFriends()
	{
		if(UserStartSession() == true) 
		{
?>
			<span class="rounded-img" style="background:url(imagenes/invitaramigo.png) no-repeat center center; width: 300px; height: 320px;"><a href="invitar-amigo.php" title="Click aquí para más información"><img class="rounded-img" src="imagenes/invitaramigo.png" style="opacity: 0; border:0"></a></span> 
							<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js">
							</script>
							<script type="text/javascript">
							$(document).ready(function()
							{
								$(".rounded-img").load(function() 
								{
									$(this).wrap(function(){
									return '<span class="' + $(this).attr('class') + '" style="background:url(' + $(this).attr('src') + ') no-repeat center center; width: ' + $(this).width() + 'px; height: ' + $(this).height() + 'px;" />';
									});
								$(this).css("opacity","0");
							});

							});
							</script>
<?php
		}	
	}
?>
<?php 
	function CheckEvent()
	{
		global $events_halloween;
		global $events_cerveza;
		global $events_navidad;	
		global $events_p_junio;

		if($events_halloween == 1)
		{
			$css = "popup-fuego-hw";
			$text_up[0] = "LLEGÓ";
			$text_up[1] = "HALLOWEEN";

			$text_down = "PRENDAS EN VENTA";

			$text_des[0] = "Entra a buscar tus dulces y completa los nuevos logros.";
			$text_des[1] = "Venta única desde el 31 de Octubre hasta el 15 de Noviembre.";

			$event = true;
		}
		else if($events_p_junio == 1)
		{
			$css = "popup-fuego";
			$text_up[0] = "PRENDAS EN";
			$text_up[1] = "VENTA";

			$text_down = "VER PRENDAS";

			$text_des[0] = "Oportunidad única para destacarte en San Andreas ¡No te la pierdas!";
			$text_des[1] = "Venta única desde el 15 de Junio hasta el 15 de Agosto.";

			$color_event = "#FF9900";

			$event = true;
		}
		else if($events_navidad == 1)
		{
			$css = "popup-azul2";
			$text_up[0] = "PRENDAS EN";
			$text_up[1] = "VENTA";

			$text_down = "VER PRENDAS";

			$text_des[0] = "Prendas especiales para comenzar un nuevo a&ntilde;o con personalidad.";
			$text_des[1] = "Venta única desde el 1 de Diciembre hasta el 31 de Enero del año próximo.";

			$event = true;

			$color_event = "#00bdff";

			$popu = 1;
		}


		if($event == true)
		{
			?>
			<link rel="stylesheet" href="./css/<?php echo $css; ?>.css" type="text/css" media="screen"/>
			<div id="popup1" style="top: 50%;left: 50%;position: absolute;">
			   <div class="overlay" id="overlay">
			      <div class="popup" id="rect">
			         <span class="close" title="Cerrar" id="cerrar">&times;</span>
			         <div class="content">
			            <div class="popup-caption" style="display: block; padding: 10px;top: 0;left: 0;">
			               <span style="" id="msnd">
			               <span style="font-family: 'Oswald', sans-serif; font-size:22px;"><?php echo $text_up[0]; ?> <font color="<?php echo $color_event;?>"><?php echo $text_up[1]; ?></font></span>
			               <br><?php echo $text_des[0]; ?>
			               </span>
			            </div>
			            <div class="popup-caption" style="display: block; padding: 10px; bottom:0; left: 0;">
			               <span style="" id="msnd">
			               <span style="font-family: 'Oswald', sans-serif; font-size:18px;" class="botoncomprar"><a href="comprar-prendas.php"><?php echo $text_down; ?></a></span>
			               <br><?php echo $text_des[1]; ?>
			               </span>
			            </div>
			            <div id="efecto-fuego"></div>
			            <div id="efecto-fuego2"></div>
			            <div id="logo-min"></div>
			         </div>
			      </div>
			   </div>
			</div>
			<script type="text/javascript">
			   $("#cerrar").click(function(){
			   $("#popup1").hide();
			   });
			   $("#overlay").click(function(event){
			   if($(event.target).html().indexOf("rect") >= 0){
			   $("#popup1").hide();
			   }
			   });
			</script>
			<?php
		}
	}
?>
