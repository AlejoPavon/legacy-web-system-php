<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');

$user_id = $_GET['p'];

$userid_query = $mysql_connect->prepare("SELECT * FROM usuarios WHERE Username = :usuario");
$userid_query->bindParam(':usuario', $user_id, PDO::PARAM_STR);
$userid_query->execute();

$userid_row    = $userid_query->fetch();
$userid_count  = $userid_query->rowCount();

if($userid_count == 0) $error_message = 'No hay ninguna cuenta con ese nombre.'.$user_id;

$userid_id        = $userid_row['ID'];
$userid_skin         = $userid_row['Skin'];
$userid_nivel        = $userid_row['Nivel'];
$userid_registro     = $userid_row['Registro'];
$userid_conn         = $userid_row['Online'];
$userid_lastconn     = $userid_row['Conexion'];
$userid_hplayed      = $userid_row['horasjugadas'];
$userid_ban          = $userid_row['Baneado'];
 
unset($userid_row);

$perfil_query = $mysql_connect->prepare("SELECT * FROM perfiles WHERE Nombre = :usuario");
$perfil_query->bindParam(':usuario', $user_id, PDO::PARAM_STR);
$perfil_query->execute();

$perfil_row = $perfil_query->fetch();

$perfil_name         = $perfil_row['Nombre'];
$perfil_message      = $perfil_row['Mensaje_Personal'];
$perfil_country      = $perfil_row['Pais_Actual'];
$perfil_yold         = $perfil_row['Mostrar_Edad'];
$perfil_valorall     = $perfil_row['Valor_Total'];
$perfil_votosall     = $perfil_row['Votos_Totales'];
$perfil_color        = $perfil_row['Color'];

$perfil_date         = $perfil_row['Fecha_Nacimiento'];

unset($perfil_row);

$lastdate = strtotime($userid_lastconn);

$lastdate_y    = date('Y', $lastdate);
$lastdate_m    = date('m', $lastdate);
$lastdate_d    = date('d', $lastdate);

$getlastdate = ''.$lastdate_d.'/'.$lastdate_m.'/'.$lastdate_y.'';

if(strtoupper($user_id) == strtoupper($user_name) || $admin_user == 1) $type_message = 'mensajepublico';
else $type_message = 'mensaje';

function obtenerPorcentaje($cantidad, $total) 
{
   if($cantidad == 0 && $total == 0) return $porcentaje = 1;
   $porcentaje = ((float)$cantidad * 100) / $total;
   $porcentaje = round($porcentaje, 0);  
   return $porcentaje;
}

function GetDay($setdate)
{

   $date_simple   = str_replace("/",".",$setdate);

   $date = strtotime($date_simple);
   switch (date("w", $date)) 
   {
       case 0: return "Domingo"; break;
       case 1: return "Lunes"; break;
       case 2: return "Martes"; break;
       case 3: return "Miercoles"; break;
       case 4: return "Jueves"; break;
       case 5: return "Viernes"; break;
       case 6: return "Sabado"; break;
   }
}

function GetMonth($month)
{
   switch ($month) 
   {
      case 1: return "Enero"; break;
      case 2: return "Febrero"; break;
      case 3: return "Marzo"; break;
      case 4: return "Abril"; break;
      case 5: return "Mayo"; break;
      case 6: return "Junio"; break;
      case 7: return "Julio"; break;
      case 8: return "Agosto"; break;
      case 9: return "Septiembre"; break;
      case 10: return "Octubre"; break;
      case 11: return "Noviembre"; break;
      case 12: return "Diciembre"; break;
   }
}

function GetDateLogro($date)
{
   $int_date_l = strtotime($date);

   $int_year_l   = date('Y', $int_date_l);
   $int_month_l  = date('m', $int_date_l);
   $int_day_l    = intval(date('d', $int_date_l));

   return 'Logro conseguido el '.$int_day_l.' de '.GetMonth($int_month_l).' del '.$int_year_l.'.';
}

function SetPlayerDate($date)
{

   $date_day      = substr($date, 0, 2);
   $date_month    = substr($date, 3, 2);
   $date_year     = substr($date, 6, 4);

   return $result =  ''.GetDay($date).' '.$date_day.' de '.GetMonth($date_month).' del '.$date_year.'.';
}

$int_date = strtotime($perfil_date);

$int_year   = date('Y', $int_date);
$int_month  = date('m', $int_date);
$int_day    = date('d', $int_date);

switch($perfil_color) 
{
   case 2:
   {
      $color_c[0] = '#856363';
      $color_c[1] = '#520000';
      break;
   }
   case 3:
   {
      $color_c[0] = '#fcb593';
      $color_c[1] = '#de4700';
      break;
   }
   case 4:
   {
      $color_c[0] = '#549654';
      $color_c[1] = '#004300';
      break;
   }
   case 5:
   {
      $color_c[0] = '#929ba0';
      $color_c[1] = '#595959';
      break;
   }
   case 6:
   {
      $color_c[0] = '#7b5d89';
      $color_c[1] = '#3d005a';
      break;
   }
   case 7:
   {
      $color_c[0] = '#d18cdf';
      $color_c[1] = '#c300ea';
      break;
   }
   default:
   {
      $color_c[0] = '#5b7696';
      $color_c[1] = '#060d15';
      break;
   }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <title><?php echo $db_server_name; ?> Roleplay - Perfil de usuario ( <?php echo UserNoSpace($user_id);?> )</title>
      <link rel="stylesheet" href="/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="/css/font-awesome.min.css">
      <link rel="stylesheet" href="/css/star-rating.css" media="all" rel="stylesheet" type="text/css" />
      <link rel="stylesheet" href="/css/magnific-popup.css">
      <link rel="stylesheet" href="/css/style.css">
      <link rel="stylesheet" href="/css/perfil<?php echo $perfil_color;?>.css">
      <link href="/css/pie-chart.css" rel="stylesheet" media="screen">
      <link href="https://fonts.googleapis.com/css?family=Bangers" rel='stylesheet' type='text/css'>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
      <script src="/js/star-rating.js" type="text/javascript"></script>
      <script src="/js/jquery.magnific-popup.js"></script>
      <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
      <script type="text/javascript" charset="utf-8" src="/js/jquery.simplyCountable.js"></script>
      <link rel="stylesheet" type="text/css" href="/estilo<?php echo $db_server_number;?>.css?a=asd" />
   </head>
   <body>
      <div style="width:0;height:0; overflow:hidden"><img src="/imagenes/descarga_load.gif"></div>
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
                     <div class="contenido-perfil">
                        <?php 

                        if($userid_count == 0)
                        {
                           echo $error_message; 
                           return 0;
                        }

                        ?>
                        <table width="98%" cellspacing="0" cellpadding="0" border="0" bgcolor="#C7C7C7" align="center">
                           <tbody>
                              <tr class="bgtd">
                                 <td align="center" height="6"></td>
                              </tr>
                              <tr>
                                 <td valign="middle" bgcolor="#FFFFFF" align="left" colspan="2" background="/imagenes/fondos/8.png">
                                    <div class="pdiv">
                                       <div class="sdiv" style="background-image:url(/imagenes/personajes-237/<?php echo $userid_skin; ?>.png);"><img style="margin-top:-30px; margin-left:-265px;" src="../imagenes/personajes-237/00.png"></div>
                                       <div class="fondonombre"><?php echo UserNoSpace($perfil_name);?></div>
                                       <div class="fondonivel"><?php echo $userid_nivel; ?></div>
                                       <div class="mensajepublico">
                                          <div class="mpflecha"></div>
                                          <div class="mpdialogo">
                                             <span id="<?php echo $type_message; ?>"><?php echo $perfil_message;?></span>
                                             <textarea style="height:120px;max-height:120px;max-width:250px;min-width:250px;width:250px; display:none" id="textarea"><?php echo $perfil_message;?></textarea>
                                             <div style="float:left; margin-top:6px;text-align: center;width: 280px;display:none; font-size:12px" id="tx2">Puedes usar <strong><span id="contador"></span></strong> caracteres más.</div>
                                             <div style="float:left; margin-top:10px; clear:both;text-align: center;width: 280px;display:none" id="tx3"><input type="submit" value="Guardar" name="commit" id="gtex"></div>
                                             <div style="float:left; clear:both;text-align: center;width: 280px;display:none" id="tx4"><img src="/imagenes/descarga_load.gif"></div>
                                          </div>
                                       </div>
                                       <div class="datosfp">
                                          <div class="fdr_img">&nbsp;</div>
                                          <div class="datosfp_iz">Fecha de registro:</div>
                                          <div class="datosfp_der"><?php echo SetPlayerDate($userid_registro);?></div>
                                          <div class="hr"></div>
                                          <div class="vpuv_img">&nbsp;</div>
                                          <div class="datosfp_iz">Visto por última vez:</div>
                                          <div class="datosfp_der"><?php echo SetPlayerDate($getlastdate);?></div>
                                          <div class="hr"></div>
                                          <div class="tdj_img">&nbsp;</div>
                                          <div class="datosfp_iz">Tiempo de juego:</div>
                                          <div class="datosfp_der"><?php echo $userid_hplayed; ?> horas.</div>
                                          <div class="hr"></div>
                                          <div class="pais_img">&nbsp;</div>
                                          <div class="datosfp_iz">País:</div>
                                          <div class="datosfp_der"><img title="<?php if($perfil_country == 'Spain') echo 'España'; else if($perfil_country == 'France') echo 'Francia'; else if($perfil_country == 'Dominican Republic') echo 'República Dominicana'; else echo $perfil_country;?>" src="/imagenes/banderas/16/<?php echo $perfil_country;?>.png" align="top"> <?php if($perfil_country == 'Spain') echo 'España'; else if($perfil_country == 'France') echo 'Francia'; else if($perfil_country == 'Dominican Republic') echo 'República Dominicana'; else echo $perfil_country;?></div>
                                          <div class="hr"></div>
                                          <div class="edad_img">&nbsp;</div>
                                          <div class="datosfp_iz">Edad:</div>
                                          <div class="datosfp_der">
                                          <?php

                                             if($perfil_yold == 0) echo 'No disponible';
                                             else echo intval(date("Y")) - intval($int_year).' años.';
                                          
                                          ?>
                                          </div>
                                          <div class="hr"></div>
                                       </div>
                                       <div class="cdiv">
                                          <?php

                                          $updatevoll = $perfil_valorall / $perfil_votosall;

                                          if($perfil_votosall == 0) $mss = 'Este jugador aún no fue calificado.';
                                          else if($perfil_votosall == 1) $mss = 'El jugador tiene '.$perfil_valorall.' puntos de calificación.';
                                          else $mss = 'Promedio de '.round($updatevoll, 2).' puntos en '.$perfil_votosall.' calificaciones.';

                                          echo '<center id="calificaciones">'.$mss.'</center>
                                          <input id="rating-input" type="number" value="'.$updatevoll.'" style="margin-left:65px;" data-show-clear="false" />';

                                          ?>
                                       </div>
                                       <div class="ediv">Estado</div>
                                       <?php

                                       if($userid_conn == 0) echo '<div class="udc">Desconectado</div>';
                                       else echo '<div class="uc">Conectado</div>';

                                       if($admin_user == 1 && $userid_ban == 1) echo '<div class="ub">Baneado</div>';
                                       

                                       if(UserStartSession() == true && strtoupper($user_id) == strtoupper($user_date_name)) echo '<div class="cfig"><a class="ajaxpopup" href="/configurar-perfil.php" title="Configurar perfil"><img src="/imagenes/config60.png" border="0" /></a></div>';

                                       ?>
                                    </div>
                                 </td>
                              </tr>
                              <tr class="bgtd">
                                 <td align="center" height="6"></td>
                              </tr>
                           </tbody>
                        </table>
                        <div style="float:left; width:991px; margin-top:10px;">
                           <table width="98%" cellspacing="1" cellpadding="0" border="0" bgcolor="#C7C7C7" align="center">
                              <tbody>
                                 <tr bgcolor="#e1e1e1">
                                 <td align="left" style="border-top: 1px solid #FFFFFF;border-left: 1px solid #FFFFFF;" id="logrosta">
                                    <h6>Logros</h6>
                                 </td>
                              </tr>
                              <tr>
                                 <td valign="middle" bgcolor="#FFFFFF" colspan="2" id="tablalogros2" height="200" align="center" valign="middle">
                                    <img src="/imagenes/descarga_load.gif">
                                    <br />
                                    Cargando...
                                 </td>
                                 <td valign="middle" bgcolor="#FFFFFF" align="left" colspan="2" id="tablalogros" style="display:none">
                                    
                                    <?php 

                                    
                                    $archive = $mysql_connect->prepare("SELECT * FROM achievements WHERE Nombre_Jugador = :user AND Completado = 1 ORDER BY Fecha DESC LIMIT 20");
                                    $archive->bindParam(':user', $user_id, PDO::PARAM_STR);
                                    $archive->execute();

                                    $archive2 = $mysql_connect->prepare("SELECT * FROM achievements WHERE Nombre_Jugador = :user AND Completado = 0 ORDER BY ID");
                                    $archive2->bindParam(':user', $user_id, PDO::PARAM_STR);
                                    $archive2->execute();

                                    $n = 1;
                                    $j = 'logrotd2';
                                    while($row = $archive->fetch(PDO::FETCH_ASSOC)) 
                                    {
                                       
                                       $random_img = random_int(1, 17);

                                       if($row['MaxProgreso'] == 0) $percent = 100;
                                       else $percent = obtenerPorcentaje($row['Progreso'], $row['MaxProgreso']);

                                       if($n > 2) 
                                       {
                                          $n = 1;
                                          $j = 'logrotd2';
                                       }
                                       if($row['Completado'] == 1)
                                       {
                                          $c[0] = $color_c[1];
                                          $c[1] = $color_c[1];

                                          if($row['Etapa'] > 1)
                                          {
                                             $fecha = '<div style="width: 290px; float:left; border-left:1px solid #d6d6d6; height:84px; position:relative">
                                                <div style="position:absolute; bottom:0">
                                                   <div class="logrofecha"><img src="/imagenes/flecha16.png" align="top" />Etapa: '.$row['Etapa'].'/'.$row['MaxEtapa'].'</div>
                                                   <div class="logrofecha"><img src="/imagenes/flecha16.png" align="top" />Progreso de etapa actual: '.$row['Progreso'].'/'.$row['MaxProgreso'].'</div>
                                                   <div class="hr"></div>
                                                   <div class="logrofecha"><img src="/imagenes/circulo-verde.png" align="top" /> <i>'.GetDateLogro($row['Fecha']).'</i></div>
                                                </div>';
                                          }
                                          else 
                                          {
                                             $fecha = '<div style="width: 290px; float:left; border-left:1px solid #d6d6d6; height:84px; position:relative">
                                                         <div style="position:absolute; bottom:0">
                                                         <div class="logrofecha completado completado'.$random_img.'">Completado</div>
                                                         <div class="logrofecha"><img src="/imagenes/circulo-verde.png" align="top" /> <i>'.GetDateLogro($row['Fecha']).'</i></div>
                                                         </div>';
                                          }
                                       }

                                       echo '
                                                <div class="'.$j.'">
                                                   <div data-percent="'.$percent.'" class="chart easyPieChart" style="background-image:url(/imagenes/logros/'.($row['Tipo'] - 1).'.png);">
                                                      '.$k.' <span style="background-color:'.$color_c[1].'">&nbsp;'.$row['Valor'].'&nbsp;&nbsp;</span>
                                                      <canvas height="84" width="84"></canvas></div>
                                                      <div class="logroiz">
                                                      <div style="float:left; width: 550px;"><span style="background-color:'.$c[0].';" class="logrotit"> '.$row['Titulo'].'</span></div>
                                                      <div class="logrodesc"'.$d.'>'.$row['Descripcion'].'</div>
                                                      </div>
                                                      '.$fecha.'
                                                   </div>
                                                </div>
                                                <div class="hrl"></div>
                                                ';
                                                $n++;
                                                $j = 'logrotd';
                                                $d =  '';
                                                $k = '';
                                                $m = '';
                                    }

                                    while($row = $archive2->fetch(PDO::FETCH_ASSOC)) 
                                    {
                                       
                                       $random_img = random_int(1, 17);

                                       if($n > 2) 
                                       {
                                          $n = 1;
                                          $j = 'logrotd2';
                                       }
                                    
                                       if($row['Completado'] == 0)
                                       {
                                          $fecha = '<div style="width: 290px; float:left; height:84px; position:relative">';
                                          $c[0] = '#cacaca';
                                          $c[1] = '#727272';
                                          $d =  'style="color:#727272"';
                                          $k =  '<div class="logroni"></div>';

                                          if($row['Progreso'] > 0)
                                          {
                                             $fecha = '<div style="width: 290px; float:left; border-left:1px solid #d6d6d6; height:84px; position:relative">
                                                      <div style="position:absolute; bottom:0">
                                                      <div class="logrofecha"><img src="/imagenes/flecha16.png" align="top" />Etapa: '.$row['Etapa'].'/'.$row['MaxEtapa'].'</div>
                                                      <div class="logrofecha"><img src="/imagenes/flecha16.png" align="top" />Progreso de etapa actual: '.$row['Progreso'].'/'.$row['MaxProgreso'].'</div>
                                                      </div>';
                                          }
                                       }

                                       echo '
                                                <div class="'.$j.'">
                                                   <div data-percent="'.obtenerPorcentaje($row['Progreso'], $row['MaxProgreso']).'" class="chart easyPieChart" style="background-image:url(/imagenes/logros/'.($row['Tipo'] - 1).'.png);">
                                                      '.$k.' <span style="background-color:'.$color_c[1].'">&nbsp;'.$row['Valor'].'&nbsp;&nbsp;</span>
                                                      <canvas height="84" width="84"></canvas></div>
                                                      <div class="logroiz">
                                                      <div style="float:left; width: 550px;"><span style="background-color:'.$c[0].';" class="logrotit"> '.$row['Titulo'].'</span></div>
                                                      <div class="logrodesc"'.$d.'>'.$row['Descripcion'].'</div>
                                                      </div>
                                                      '.$fecha.'
                                                   </div>
                                                </div>
                                                <div class="hrl"></div>
                                                ';
                                                $n++;
                                                $j = 'logrotd';
                                                $d =  '';
                                                $k = '';
                                                $m = '';
                                    }
                                 ?>
                                 </td>
                                 </tr>
                                 </tbody>
                                 </table>
                                 </div>
               <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="/js/pie-chart.js"></script>
               <script>
                  jQuery(document).ready(function() 
                  {
                     $('#rating-input').rating({
                        starCaptions: 
                        {
                           1: "Muy malo", <?php if($updatevoll > 1 && $updatevoll < 2) echo ''.$updatevoll.': "Muy malo",'; ?>
                           2: "Malo", <?php if($updatevoll > 2 && $updatevoll < 3) echo ''.$updatevoll.': "Malo",'; ?>
                           3: "Bueno", <?php if($updatevoll > 3 && $updatevoll < 4) echo ''.$updatevoll.': "Bueno",'; ?>
                           4: "Muy bueno", <?php if($updatevoll > 4 && $updatevoll < 5) echo ''.$updatevoll.': "Muy bueno",'; ?>
                           5: "Excelente", <?php if($updatevoll > 5) echo ''.$updatevoll.': "Excelente",'; ?>
                        },
                        min: 0,
                        max: 5,
                        step: 1,
                        size: 'xs'
                     });
                     $("#rating-input").on("rating.change", function(event, value, caption) 
                     {
                        <?php

                        if(UserStartSession() == true)
                        {

                        echo '
                        $.ajax({
                              type: "POST",
                              url: "/agregarvoto.php",
                              data: 
                              {
                                 a: "'.$userid_id.'",
                                 v: value
                              }
                           })
                           .done(function(msg) 
                           {
                              if (msg == 2) 
                              {
                                 alert("Necesitas nivel 5 como mínimo para calificar.");
                              } 
                              else 
                              {
                                 $("#calificaciones").html(msg);
                              }
                           });';
                        }
                        else echo 'alert("Ingresa con tu cuenta para calificar.");';
                        ?>
                     });
                     $('.ajaxpopup').magnificPopup({
                        type: 'ajax',
                        closeBtnInside: true,
                        preloader: false,
                        midClick: true,
                        removalDelay: 300,
                        mainClass: 'my-mfp-zoom-in',
                        tClose: 'Cerrar (Esc)',
                     });
                     setTimeout(function() {
                        $("#tablalogros2").hide();
                        $("#tablalogros").fadeIn();
                        $('.chart').easyPieChart({
                           animate: 2000,
                           lineWidth: 6,
                           size: 84,
                           trackColor: '<?php echo $color_c[0]; ?>', //#b1eaff
                           barColor: '<?php echo $color_c[1]; ?>', //#40cbff
                           scaleColor: '<?php echo $color_c[1]; ?>', //#0090c5
                           lineCap: 'round'
                        });
                     }, 1000);
                     <?php if(UserStartSession() == true) {?>
                     $('#mensajepublico').click(function() {
                        $('#mensajepublico').hide();
                        $('#tx2').show();
                        $('#tx3').show();
                        $('#textarea').show();
                        $('#textarea').focus();
                     });
                     $('#gtex').click(function() {
                        $('#tx2').hide();
                        $('#tx3').hide();
                        $('#textarea').hide();
                        $('#tx4').show();
                        $.ajax({
                              type: "POST",
                              url: "/guardarmensaje.php",
                              data: {
                                 a: "<?php echo $userid_id;?>",
                                 v: $('#textarea').val()
                              }
                           })
                           .done(function(msg) {
                              $('#tx4').hide();
                              $("#mensajepublico").text(msg);
                              $('#mensajepublico').fadeIn();
                           });
                     });
                     $('#textarea').simplyCountable({
                        counter: '#contador',
                     });
                  <?php }?>
                  }); 
               </script>
               <script>
                  $(function() {
                  		
                   });
               </script>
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