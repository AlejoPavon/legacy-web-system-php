<?php

$route = 'cuenta.php';

$date = true;

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

$old_pass 		= $_POST['vieja'];
$new_pass[0] 	= $_POST['nueva'];
$new_pass[1]	= $_POST['nueva2'];

$color = "F00";

if($old_pass == $user_date_password)
{
	if(strlen($new_pass[0]) >= 6 && strlen($new_pass[1]) >= 6)
	{
		$stm = $mysql_connect->prepare("UPDATE usuarios SET Password = :pass, PasswordDate = :date WHERE Username= :usuario");
		$stm->bindParam(':pass', $new_pass[0], PDO::PARAM_STR);
		$stm->bindParam(':date', date('Y-m-d'), PDO::PARAM_STR);
		$stm->bindParam(':usuario', $user_date_name, PDO::PARAM_STR);
		$stm->execute();

		$smf = $mysql_connect->prepare("UPDATE smf_members SET passwd = :password WHERE member_name = :user");
        $smf->bindParam(':password', sha1(strtolower($_SESSION['Account']) . $_POST['nueva']), PDO::PARAM_STR);
        $smf->bindParam(':user', $_SESSION['Account'], PDO::PARAM_STR);
        $smf->execute();

		session_destroy();

		$color = "069202";

		$message_e = '<strong>La contrase&ntilde;a ha sido cambiada correctamente.</strong>';
	}
	else $message_e = '<strong>La contrase&ntilde;a necesita tener al menos 6 caracteres.</strong>';
}
else $message_e = '<strong>La contrase&ntilde;a actual ingresada no es correcta.</strong>';

if(!$_POST['commit']) $message_e = '<strong>Tu contrase&ntilde;a es muy antigua, cambiala por una nueva.<br>Recomendamos usar una contrase&ntilde;a diferente para cada cuenta.</strong>';

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
      <title>Cambiar datos - <?php echo $db_server_name; ?> Roleplay</title>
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
               <div id="contenido" style="position:relative; z-index:999;">
                  <div id="contenido-izquierdo">
                     <div class="login" style="padding:5px;top:20px;background-color:#<?php echo $color; ?>; color:#FFFFFF; width:560px; text-align:center;"><?php echo $message_e;?></div>

                     <?php 

                     if($color == "069202") return 1;

                     ?>

                     <section class="elcontenedor">
                        <div class="login">
                           <h1>Se requiere cambiar de contrase&ntilde;a</h1>
                           <form method="post" name="cambio">
                              <input name="viejaa" type="password" maxlength="30" placeholder="Contrase&ntilde;a" style="display:none" />
                              <input name="cambiar" type="hidden" value="1" />
                              <p><input name="vieja" type="password" maxlength="30" placeholder="Contrase&ntilde;a" /></p>
                              <p><input name="nueva" type="password" maxlength="30" placeholder="Nueva contrase&ntilde;a" /></p>
                              <p><input name="nueva2" type="password" maxlength="30" placeholder="Repetir nueva contrase&ntilde;a" /></p>
                              <p><input type="submit" name="commit" value="Cambiar contrase&ntilde;a"></p>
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
                  <?php echo $coppy; ?>
               </div>
            </td>
         </tr>
      </table>
   </body>
</html>