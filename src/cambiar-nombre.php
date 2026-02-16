<?php

$route = 'cambiar-nombre.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
      <title><?php echo $db_server_name ?> Roleplay - Cambio de nombre</title>
      <link rel="stylesheet" type="text/css" href="/estilo<?php echo $db_server_number;?>.css" />
      <script src="https://code.jquery.com/jquery-latest.js"></script>
      <style>
         DIV#loader.loading {
         background: url(/imagenes/spinner.gif) no-repeat center center;
         }
         #loader { width:300px;height:344px; background-color:#000000}
         #negro{ background-color:#FFFFFF;width:300px; border:solid 1px #DEDEDE; padding:3px; margin-top:5px; margin-left:15px; margin-bottom:5px; float:left;}
         .skinid{border:solid 1px #DEDEDE; font-size:11px; width:20px; margin:3px 3px 0 3px; padding:3px}
         .botonskin{border:solid 1px #DEDEDE; font-size:11px; margin:3px 3px 0 3px; padding:2px; background-color:#FFFFFF; cursor:pointer}
         .bloquederecho{ float:left; width:345px; }
         .bloq{background-color:#FFFFFF;border:solid 1px #DEDEDE; margin:5px; padding:5px;}
      </style>
   </head>
   <body>
      <table width="997" border="0" cellpadding="0" cellspacing="0" bgcolor="#E4E4E4" align="center">
         <tr>
            <td width="997">
               <script>
                  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
                  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');
                  
                  ga('create', 'UA-16687198-9', 'auto');
                  ga('send', 'pageview');
                  
               </script>
               <style>
                  .alertas{
                  float: left;margin-left: 660px;margin-top: 170px;position: absolute; background-color:#0081ff;border-radius: 3px; padding: 0.2em 0.4em 0.2em;color:#FFFFFF;font-weight: bold;
                  }
                  .alertas a{
                  color:#FFF;	
                  }
                  .alertas:hover{
                  background-color:#0068ce;
                  }
                  .alertas a:hover{
                  color:#f0f0f0;
                  }
               </style>
               <?php 

				CreateUserHeader();
				CreateUserMenu($route);
				CreateUserMessages();

				?>
               <div id="contenido">
                  <div id="contenido-izquierdo">
                  	<?php 

					$time_finish = strtotime($user_date_registro.'+1 hour');

					$year    = date('Y', $time_finish);
					$month    = date('m', $time_finish);
					$day    = date('d', $time_finish);
					$hour    = date('H', $time_finish);
					$minute    = date('i', $time_finish);
					$second    = date('s', $time_finish);

					$countdown_date = mktime($hour, $minute, $second, $month, $day, $year);
					$today = time();
					$diff = $countdown_date - $today;
					if ($diff < 0)$diff = 0;
					$dl = floor($diff/60/60/24);
					$hl = floor(($diff - $dl*60*60*24)/60/60);
					$ml = floor(($diff - $dl*60*60*24 - $hl*60*60)/60);
					$sl = floor(($diff - $dl*60*60*24 - $hl*60*60 - $ml*60));

					if($ml > 0)
					{
						echo '<hr />
							<table width="98%" cellspacing="1" cellpadding="6" border="0" bgcolor="#C7C7C7" align="center">
							   <tbody>
							      <tr bgcolor="#F0F0F0">
							         <td align="left" style="border-top: 1px solid #FFFFFF;border-left: 1px solid #FFFFFF;"><strong>Cambiar nombre</strong></td>
							      </tr>
							      <tr>
							         <td valign="middle" bgcolor="#FFFFFF" align="center" height="150"><img src="/imagenes/alerta-grande.png" /><br /><br />A&uacute;n no puedes cambiar el nombre de tu cuenta, tienes que <strong>esperar '.$ml.' minutos</strong> más.</td>
							      </tr>
							   </tbody>
							</table>';
					}
					else
					{
						if($user_date_name_chang == 0)
						{
							$message = 'Te queda 1 cambio de nombre gratuito.';
							$return  = 'Luego si quieres volver a cambiar tu nombre, tendrás que pagar 10'.$db_server_icon.'.';
						}
						else
						{
							$message = 'Costo del cambio de nombre: 10'.$db_server_icon.'';
							$return  = 'Al haber gastado tu cambio de nombre gratuito, ahora tendrás que pagar 10'.$db_server_icon.' para volverlo a cambiar.';
						}

                     echo '<div class="td-img">
                        <div class="icono-td"><img src="imagenes/editar-informacion.png" /></div>
                        <div style=" padding-bottom:160px;height:22px;font-weight:bold; font-size:14px;text-shadow:0 1px 0 #FFFFFF;color:#305B79;padding-top:8px; margin-left:10px; margin-left:34px">Cambio de nombre</div>
                        <div style="padding:5px">
                           <div style="margin-left:20px; color:#006600; font-weight:bold">
                              <hr />
                              * '.UserNoSpace($_SESSION['Account']).' entra a la municipalidad y se acerca a la recepci&oacute;n.
                              <div class="hr"></div>
                           </div>
                           <div style="float:left; margin-left:6px"><img src="/imagenes/dialogo.png" />&nbsp;</div>
                           <div>
                              '.UserNoSpace($_SESSION['Account']).' dice: Hola, vengo a cambiar mi nombre.
                              <div class="hr"></div>
                           </div>
                           <div style="float:left; margin-left:6px"><img src="/imagenes/playerdialogo.png" />&nbsp;</div>
                           <div>
                              <i>Recepcionista: Hola señor, recuerde que este tramite lo puede hacer gratis solamente una vez, luego tendrá que pagar. </i>
                              <div class="hr"></div>
                           </div>
                           <form method="post" action="cn2.php" name="cambiar" id="cambiar">
                              <div style="float:left; margin-left:6px"><img src="/imagenes/dialogo.png" />&nbsp;</div>
                              <div>
                                 '.UserNoSpace($_SESSION['Account']).' dice: Si, no hay problema.
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/playerdialogo.png" />&nbsp;</div>
                              <div>
                                 <i>Recepcionista dice: Muy bien, ¿con qué nombre quiere quedar registrado?</i>
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/agregar_dialogo.png" />&nbsp;</div>
                              <div>
                                 '.UserNoSpace($_SESSION['Account']).' dice: <input name="nombre" type="text" style="border:#D8D8D8 solid 1px; padding:2px" maxlength="15" size="16" />
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/playerdialogo.png" />&nbsp;</div>
                              <div>
                                 <i>Recepcionista dice: ¿Y el apellido? </i>
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/agregar_dialogo.png" />&nbsp;</div>
                              <div>
                                 '.UserNoSpace($_SESSION['Account']).' dice: <input name="apellido" type="text" style="border:#D8D8D8 solid 1px; padding:2px" maxlength="15" size="16" />
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/playerdialogo.png" />&nbsp;</div>
                              <div>
                                 <i>Recepcionista dice: ¿Podría decirme su edad?</i>
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/agregar_dialogo.png" />&nbsp;</div>
                              <div>
                                 '.UserNoSpace($_SESSION['Account']).' dice: Claro, tengo <input name="edad" type="text" style="border:#D8D8D8 solid 1px; padding:2px; width:24px" maxlength="2" /> años.
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/playerdialogo.png" />&nbsp;</div>
                              <div>
                                 <i>Recepcionista dice: Listo, por favor firme aquí para terminar.</i>
                                 <div class="hr"></div>
                              </div>
                              <div style="float:left; margin-left:6px"><img src="/imagenes/editar-informacion.png" />&nbsp;</div>
                              <div> <input name="firmar" onclick="alertar1()" type="button" value="Firmar" /></div>
                           </form>
                        </div>
                        <script>
                           function alertar1(){
                           var x;
                                       var r=confirm("Este es tu último cambio de nombre gratuito, luego tendrás que pagar 10'.$db_server_icon.' para hacerlo nuevamente.");				if (r==true){
                             document.getElementById("cambiar").submit();
                           }else{
                             return false;
                           }
                           }
                        </script>
                        <center>
                           <h2>'.$message.'</h2>
                           '.$return.'
                        </center>
                     </div>';
                 	 }
                     ?>
                  </div>
                  <div id="menu-derecho">
                     <style>
                        .rounded-img {
                        display: inline-block;
                        /*border: solid 1px #000;*/
                        overflow: hidden;
                        -webkit-border-radius: 10px;
                        -moz-border-radius: 10px;
                        border-radius: 10px;
                        -webkit-box-shadow: 0 1px 3px rgba(0, 0, 0, .9);
                        -moz-box-shadow: 0 1px 3px rgba(0, 0, 0, .9);
                        box-shadow: 0 1px 3px rgba(0, 0, 0, .9);
                        } 
                     </style>
                     <?php 

						UserCreatePanel($db_server_icon);
						CreateDownload();
						InviteFriends(); 
						CountPlayersOnline($db_server_status,$db_server_ip,$aInformation['MaxPlayers']); 
						CreatePeriodistTable($db_server_np);
						CreateFbPlugin($db_server_fb,$db_server_icon);
						CreateCarRacePoints($db_server_race);

						?>
                  </div>
               </div>
               <div id="pie">
                  <hr>
                  <?php echo $coppy;?>
               </div>
            </td>
         </tr>
      </table>
   </body>
</html>