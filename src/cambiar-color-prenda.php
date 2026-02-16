<?php 

include_once('lib/api/data_for_user.php');
include_once('lib/api/vehicles.php');
include_once('pinturas.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

error_reporting(1);

$_color1 = $_POST['color1'];
$_color2 = $_POST['color2'];

$price = 25;

if(empty($_GET['i']))
{ 
   $id = $_POST['veh']; 
   $detect = true;
}
else if(empty($_POST['veh'])) 
{
   $id = $_GET['i']; 
   $detect = false;
}

if($detect == true)
{
   if($user_date_coin >= $price)
   {
      $stm = $mysql_connect->prepare("UPDATE `usuarios` SET `Moneda` =`Moneda`-:price WHERE `Username` = :user");
      $stm->bindParam(':price',$price, PDO::PARAM_STR);
      $stm->bindParam(':user',$_SESSION['Account'], PDO::PARAM_STR);
      $stm->execute();

      $stmm = $mysql_connect->prepare("UPDATE `prendas` SET `Color` =:color WHERE `id` = :id AND `Propietario` = :user");
      $stmm->bindParam(':color',$_color1, PDO::PARAM_INT);
      $stmm->bindParam(':id',$id, PDO::PARAM_INT);
      $stmm->bindParam(':user',$_SESSION['Account'], PDO::PARAM_INT);
      $stmm->execute();

      $success = true;
   }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
      <title><?php echo $db_server_name;?> Roleplay - Tu cuenta</title>
      <link rel="stylesheet" type="text/css" href="/estilo<?php echo $db_server_number;?>.css" />
      <script src="https://code.jquery.com/jquery-latest.js"></script>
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

                     if($user_date_coin < 3)
                     {
                        echo ' 
                        <h2 style=" background-color:#FFFFFF; margin:20px; padding:20px;">
                           <center><font color="red">Necesitas tener 3Fz en tu cuenta para cambiar el color de tu vehículo.</center>
                           </font>
                        </h2>';
                     }
                     else if($success == true)
                     {
                        echo ' 
                        <h2 style=" background-color:#FFFFFF; margin:20px; padding:20px;">
                           <center><font color="green">Color cambiado correctamente.</center>
                           </font>
                        </h2>';
                     }
                     ?>
                     <div class="td-gr">
                        <div class="icono-td"><img src="imagenes/guardar.png" /></div>
                        <div style="height:22px;font-weight:bold; font-size:14px;text-shadow:0 1px 0 #FFFFFF;color:#305B79;padding-top:8px; margin-left:10px; margin-left:34px">Prendas</div>
                        <?php 

                        $pr_query = $mysql_connect->prepare("SELECT * FROM prendas WHERE Propietario = :usuario AND ID = :id");
      						$pr_query->bindParam(':usuario', $_SESSION['Account'], PDO::PARAM_INT);
      						$pr_query->bindParam(':id', $id, PDO::PARAM_INT);
      						$pr_query->execute();

      						if($pr_query->rowCount() == 0) return 1;

                        $pr_row = $pr_query->fetch();
   
                        $pr_modelid          = $pr_row['Objeto'];
                        $pr_color[1]         = $pr_row['Color'];

                        unset($pr_row);

                        ?>
                        <div style="padding:10px; float:left; width:610px; margin-left:22px">
                           <table width="610" border="0" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
                              <tr>
                                 <td height="22" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF"><strong><?php echo GetVehicleName($pr_modelid);?></strong></td>
                              </tr>
                              <tr>
                                 <td height="180" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF">
                                    <br><br>
                                    <div style="border: solid 1px #999999; margin-left:173px; padding:5px;margin-right:173px; background-color:#F5F5F5"><img src="/imagenes/prendas/<?php echo $pr_modelid;?>.png" /></div>
                                    <br><br>
                                 </td>
                              </tr>
                              <form method="post" action="cambiar-color-prenda.php">
                              <input name="veh" type="hidden" value="<?php echo $id;?>" />
                              <tr>
                                 <td height="44" valign="middle" bgcolor="#FFFFFF" width="250">&nbsp;<font size="2px">Color de banda: </td>
                                 <td align="center" valign="middle" bgcolor="#FFFFFF">
                                 <input style="float:left; margin-left:5px;" name="colorhex" value="#ff9900" type="color"></input>
                                 </td>
                                 </tr>
                              <tr>
                                 <td height="44" valign="middle" bgcolor="#FFFFFF">&nbsp;Costo: </td>
                                 <td valign="middle" bgcolor="#FFFFFF" style="font-size:18px; color:#FF6600; padding-left:60px"><?php echo $price.$db_server_icon;?></td>
                              </tr>
                              <tr>
                                 <td height="44" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF">
                                    <hr />
                                    <input name="enviar" type="submit" value="Cambiar color" />
                                    <hr />
                                    <hr />
                                 </td>
                              </tr>
                           </table>
                        </div>
                     </div>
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
      <script>
         function PonerColor(imp,color,rg){
         	if(imp == 1){
         		document.getElementById("color1").value = color;
         		$('#boxcolor1').css("background-color",rg);
         	}else{
         		document.getElementById("color2").value = color;
         		$('#boxcolor2').css("background-color",rg);
         	}
         }
            $(document).ready(function() {
              $('#cambiar-color1').click(function() {
         	$('#slickbox2').fadeOut(100);
                $('#slickbox').toggle(400);
                return false;
              });
           $('#cambiar-color2').click(function() {
         	$('#slickbox').fadeOut(100);
                $('#slickbox2').toggle(400);
                return false;
              });
           $('html').click(function() {
            $('#slickbox').fadeOut(1000);
             $('#slickbox2').fadeOut(1000);
          	});
         
            });
      </script>
   </body>
</html>