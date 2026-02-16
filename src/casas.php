<?php


$route = 'vip.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

?>
<title>OmegaZone RP</title>
<table align="center" bgcolor="#000000">
<tr>
<td>
<div id="contenedor" class="className">
<?php

function NombrePropiedad($tipopropiedad)
{
	if($tipopropiedad == 1){ return "Casa"; }
	else if($tipopropiedad == 2){ return "Oficina"; }
	else if($tipopropiedad == 3){ return "Restaurante"; }
	else { return "Unknow"; }
}

$stm = $mysql_connect->prepare("SELECT ID,Localizacion,PosX,PosY,EnVenta,Tipo FROM `propiedades` WHERE EnVenta='1'");
$stm->execute();


$num_row = $stm->rowCount();
		
if($num_row > 0)
{
	while($dato = $stm->fetch())
	{
?>
			
<?php
                $x = $dato["PosX"]/7.5;
                $y = $dato["PosY"]/7.5;
				$venta = $dato["EnVenta"];
				$tipo = $dato["Tipo"];
                $x =   $x + 393;
                $y = -($y - 393);
				
				if($venta == 1)
				{
					echo '<div style="position:absolute; left:'.$x.'px; top:'.$y.'px;z-index:20"><a href="#" rel="tooltip" title="'.NombrePropiedad($tipo).' - '.$dato['ID'].' en '.$dato['Localizacion'].'"><img src="./imagenes/iconos/31.gif"/></a></div>';
				}
?>

<?php
	}
}
?>
</div>
</td>
</tr>
</table>
<style>
#contenedor
{
	background-image:url("./imagenes/map.jpg");
	border:1px solid #000000;
	display:block;
	height:798px;position:relative;
	width:798px;
}
</style>