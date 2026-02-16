<?php

$route = 'cs.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

$get_mail = $_GET['c'];

if($get_mail == md5($user_date_e_temp) && $user_date_e_check == 1)
{
   if($user_date_e_verif == 1) $check = 2;
   else $check = 0;

   $stm = $mysql_connect->prepare("UPDATE usuarios SET EmailCheck = :check WHERE Username = :user");
   $stm->bindParam(':check', $check, PDO::PARAM_INT);
   $stm->bindParam(':user', $_SESSION['Account'], PDO::PARAM_STR);
   $stm->execute();

   $message_text = 'La solicitud de cambio de correo ha sido eliminada, su cuenta seguirá teniendo el correo actual.';
   $message_icon = 'good';
}
else if($get_mail == md5($user_date_e_temp) && $user_date_e_check != 1)
{
   $message_text = 'La solicitud de cambio de correo ya ha sido cancelada.';
   $message_icon = 'modal_close';
}
else
{
   $message_text = 'No hay ninguna solicitud de cambio de correo.';
   $message_icon = 'modal_close';
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
      <title>FenixZone Roleplay - Cancelar cambio de correo</title>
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
                     <br />
                     <table width="98%" cellspacing="1" cellpadding="6" border="0" bgcolor="#C7C7C7" align="center">
                        <tbody>
                           <tr bgcolor="#F0F0F0">
                              <td align="left" style="border-top: 1px solid #FFFFFF;border-left: 1px solid #FFFFFF;"><strong>Cancelar cambio de correo</strong></td>
                           </tr>
                           <tr>
                              <td valign="middle" bgcolor="#FFFFFF" align="left" colspan="2">
                                 <img src="/imagenes/<?php echo $message_icon;?>.png" /> <?php echo $message_text;?>
                              </td>
                           </tr>
                        </tbody>
                     </table>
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