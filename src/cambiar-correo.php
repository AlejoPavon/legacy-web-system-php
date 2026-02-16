<?php

$route = 'cambiar-correo.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

function CheckString($cadena)
{ 
    $permitidos = "abcdefghijklmnopqrstuvwxyzñABCDEFGHIJKLMNOPQRSTUVWXYZÑ0123456789@_.-"; 
    for ($i=0; $i<strlen($cadena); $i++)
	{
		if (strpos($permitidos, substr($cadena,$i,1))===false)
		{
			return false; 
		}
    }
    return true; 
}

$message = 'IMPORTANTE: El cambio de correo demora 30 días por motivos de seguridad.';
$color = '';

if(!empty($_POST['commit']))
{
	if(!empty($_POST['correo']))
	{
		if($_POST['correo'] == $_POST['correo2'])
		{	
			if(CheckString($_POST['correo']) == true)
			{
				if($user_date_e_check != 1)
				{
					$getDate 	= date('d/m/Y',strtotime('+ 1 month')); 

					$email_query = $mysql_connect->prepare("UPDATE usuarios SET EmailCheck = 1, EmailDate = :EmailDate, EmailTemp = :EmailTemp WHERE Username= :usuario");
					$email_query->bindParam(':EmailDate', $getDate, PDO::PARAM_INT);
					$email_query->bindParam(':EmailTemp', $_POST['correo'], PDO::PARAM_STR);
					$email_query->bindParam(':usuario', $_SESSION['Account'], PDO::PARAM_STR);
					$email_query->execute();

					$return = true;
				}
				else $message = 'Ya hay un cambio de correo pendiente, espera a que se cambie o cancélalo para solicitar un nuevo cambio.';
			}
			else $message = 'El correo ingresado no es válido.';
		}
		else $message = 'Los correos ingresados no son iguales, ingresa nuevamente todos los datos.';
	}
	else $message = 'El correo ingresado no es válido.';
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
      <title>Cambiar correo - <?php echo $db_server_name;?> Roleplay</title>
      <link rel="stylesheet" type="text/css" href="/estilo<?php echo $db_server_number;?>.css" />
      <link rel="stylesheet" href="css/style.css">
      <!--[if lt IE 9]><script src="//html5shim.googlecode.com/svn/trunk/html5.js"></script><![endif]-->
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
               <?php if($return == true) return true;?>
               <div id="contenido" style="position:relative; z-index:999;">
                  <div id="contenido-izquierdo">
                     <div class="login" style="padding:5px;top:20px;background-color:#F00; color:#FFFFFF; width:560px; text-align:center;"><strong><?php echo $message;?>
                     </strong></div>
                     <section class="elcontenedor">
                        <div class="login">
                           <h1>Cambiar dirección de correo</h1>
                           <form method="post" name="cambio">
                              <input name="cambiar" type="hidden" value="1" />
                              <input name="1h" type="text" maxlength="1" style="display:none" />
                              <input name="1v" type="password" maxlength="1" style="display:none" />
                              <p><input name="correo" type="text" maxlength="90" placeholder="Nueva dirección de correo" /></p>
                              <p><input name="correo2" type="text" maxlength="90" placeholder="Repetir dirección de correo" /></p>
                              <p><input name="pass" type="password" maxlength="30" placeholder="Contraseña de <?php echo $user_date_name;?>" /></p>
                              <p><input type="submit" name="commit" value="Cambiar correo"></p>
                           </form>
                        </div>
                     </section>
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