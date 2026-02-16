<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

if(empty($_GET['id'])) return 1;

$pid = $_GET['id'];

$stm = $mysql_connect->prepare("SELECT * FROM Propiedades WHERE ID = :id");
$stm->bindParam(':id', $pid, PDO::PARAM_INT);
$stm->execute();

$row = $stm->fetch(PDO::FETCH_ASSOC);

$X = ($row['PosX'] / 15.5) - 150;
$Y = -(($row['PosY'] / 25.5)) -50;

$Z = 20;

?>

<script type="text/javascript">
$(document).ready(function(){
						   
	$(window).resize(function(){

		$('.className').css({
			position:'fixed',
			left: ($(window).width() - $('.className').outerWidth())/2,
			top: ($(window).height() - $('.className').outerHeight())/2
		});
	});
	$(window).resize();
});
</script>
<style>#contenedor {background-image: url("/imagenes/mapa.png");border: 1px solid #000000;display: block;height: 798px;position: relative;width: 798px;}</style>
<table align="center" bgcolor="#000000">
	<tr>
		<td>
			<div id="contenedor" class="className">
				<div style="position:absolute; left:<?php echo $X; ?>%; top:<?php echo $Y; ?>%;z-index:<?php echo $Z; ?>"><a href="#" rel="tooltip" title="Casa <?php echo $row['ID']?> en "><img src="/imagenes/iconos/32.gif" /></a>
				</div>
			</div>
		</td>
	</tr>
</table>