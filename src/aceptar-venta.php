<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

?>
<!DOCTYPE html>
<html>
<head>
   <meta content="text/html; charset=utf-8" http-equiv="Content-Type">
      <title><?php echo $db_server_name;?> Roleplay - Tu cuenta</title>
      <link rel="stylesheet" type="text/css" href="/estilo<?php echo $db_server_number;?>.css">
      <style>
         input {
         font-family:lucida grande,Tahoma,Verdana,sans-serif;
         font-size:14px
         }
         input[type=text],
         input[type=password] {
         margin:5px;
         padding:0 10px;
         width:200px;
         height:34px;
         color:#404040;
         background:#fff;
         border:1px solid;
         border-color:#c4c4c4 #d1d1d1 #d4d4d4;
         border-radius:2px;
         outline:5px solid #eff4f7;
         -moz-outline-radius:3px;
         -webkit-box-shadow:inset 0 1px 3px rgba(0,0,0,.12);
         box-shadow:inset 0 1px 3px rgba(0,0,0,.12)
         }
         input[type=text]:focus,
         input[type=password]:focus {
         border-color:#7dc9e2;
         outline-color:#dceefc;
         outline-offset:0
         }
         input[type=submit] {
         padding:0 18px;
         height:29px;
         font-size:12px;
         font-weight:700;
         color:#527881;
         text-shadow:0 1px #e3f1f1;
         background:#cde5ef;
         border:1px solid;
         border-color:#b4ccce #b3c0c8 #9eb9c2;
         border-radius:5px;
         outline:0;
         -webkit-box-sizing:content-box;
         -moz-box-sizing:content-box;
         box-sizing:content-box;
         background-image:-webkit-linear-gradient(top,#edf5f8,#cde5ef);
         background-image:-moz-linear-gradient(top,#edf5f8,#cde5ef);
         background-image:-o-linear-gradient(top,#edf5f8,#cde5ef);
         background-image:linear-gradient(to bottom,#edf5f8,#cde5ef);
         -webkit-box-shadow:inset 0 1px #fff,0 1px 2px rgba(0,0,0,.15);
         box-shadow:inset 0 1px #fff,0 1px 2px rgba(0,0,0,.15);
         cursor:pointer
         }
         input[type=submit]:active {
         background:#cde5ef;
         border-color:#9eb9c2 #b3c0c8 #b4ccce;
         -webkit-box-shadow:inset 0 0 3px rgba(0,0,0,.2);
         box-shadow:inset 0 0 3px rgba(0,0,0,.2)
         }
         .lt-ie9 input[type=text],
         .lt-ie9 input[type=password] {
         line-height:34px
         }
      </style>
   </head>
   <body>
      <table width="997" border="0" cellpadding="0" cellspacing="0" bgcolor="#E4E4E4" align="center">
         <tbody>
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
                        <div class="td-gr">
                           <div class="icono-td"><img src="imagenes/auto2.png"></div>
                           <div style="height:22px;font-weight:bold; font-size:14px;text-shadow:0 1px 0 #FFFFFF;color:#305B79;padding-top:8px; margin-left:10px; margin-left:34px">Vender vehículos</div>
                           <div style="padding:10px; float:left; width:610px; margin-left:22px">

                              <?php

                              $stm = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE Codigo = :codigo AND Propietario = :user");
                              $stm->bindParam(':codigo', $_GET['codigo'], PDO::PARAM_INT);
                              $stm->bindParam(':user',$user_date_id, PDO::PARAM_INT);
                              $stm->execute();

                              $row = $stm->fetch();

                              if($stm->rowCount() == 0) return 1;
                              else
                              {
                                 if($row['vMoneda'] == 0) $stm2 = $mysql_connect->prepare("UPDATE usuarios SET Money = Money+:money WHERE Username = :name");
                                 else $stm2 = $mysql_connect->prepare("UPDATE usuarios SET Moneda = Moneda+:money WHERE Username = :name");
                                 $stm2->bindParam(':money', round($row['Precio'] / 2), PDO::PARAM_INT);
                                 $stm2->bindParam(':name',$_SESSION['Account'], PDO::PARAM_STR);
                                 $stm2->execute();

                                 $stm3 = $mysql_connect->prepare("DELETE FROM p_vehicles WHERE Codigo = :codigo AND Propietario = :user");
                                 $stm3->bindParam(':codigo', $_GET['codigo'], PDO::PARAM_INT);
                                 $stm3->bindParam(':user',$user_date_id, PDO::PARAM_INT);
                                 $stm3->execute();
                              }

                              if($row['vMoneda'] == 0) $type = '$'.round($row['Precio'] / 2);
                              else $type = round($row['Precio'] / 2).' '.$db_server_icon;

                              ?>

                              <table width="610" border="0" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
                                 <tbody>
                                    <tr>
                                       <td height="45" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF"><strong style="color: #0E6E00">VENDIDO</strong></td>
                                    </tr>
                                    <tr>
                                       <td height="180" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF">
                                          <div style="border: solid 1px #999999; margin-left:173px; padding:5px;margin-right:173px; background-color:#F5F5F5"><img src="/imagenes/autos-miniatura/<?php echo $row['Modelo'];?>.gif"></div>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td height="44" valign="middle" bgcolor="#FFFFFF">&nbsp;Recibiste: </td>
                                       <td valign="middle" bgcolor="#FFFFFF" style="font-size:18px; color:#FF6600; padding-left:10px"><?php echo $type;?></td>
                                    </tr>
                                    <tr>
                                       <td height="44" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF">
                                          <hr>
                                          <a href="cuenta.php"><input name="enviar" type="submit" value="Regresar a tu cuenta"></a>
                                          <hr>
                                          <hr>
                                       </td>
                                    </tr>
                                 </tbody>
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
                     <?php echo $coppy;?>
                  </div>
               </td>
            </tr>
         </tbody>
      </table>
   </body>
</html>