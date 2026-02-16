<?php

include_once('lib/api/data_for_user.php');

$email  = $_GET['sel'][0];
$pass  = $_GET['sel'][1];

if(stristr($email, '@', true) == true && stristr($email, '.', true) == true)
{
	if($pass == $user_date_password && $user_date_banned == 0)
	{ 
		if($user_date_e_check != 1)
		{
			$getDate 	= date('d-m-Y',strtotime('+ 1 month')); 

			$email_query = $mysql_connect->prepare("UPDATE usuarios SET EmailCheck = 1, EmailDate = :EmailDate, EmailTemp = :EmailTemp WHERE Username= :usuario");
			$email_query->bindParam(':EmailDate', $getDate, PDO::PARAM_INT);
			$email_query->bindParam(':EmailTemp', $email, PDO::PARAM_STR);
			$email_query->bindParam(':usuario', $_SESSION['Account'], PDO::PARAM_STR);
			$email_query->execute();

			echo '
			<div class="resultadocarga">
			  <center>
			  <img src="/imagenes/correcto2-32.png" >
			  <br><hr>
			  <b>Acabas de solicitar un cambio de correo.</b>
			  <br>
			  El cambio se completará transcurridos los 30 días a partir de ahora, esta demora es por la seguridad de su cuenta.
			  <br><hr>
			  <a href="/cuenta.php"><div style="height:10px"></div><button class="verde-btn btn" type="button">Aceptar</button></a>
			  <br><hr>
			  </center>
			</div>';
		}
		else echo '
			<div class="resultadocarga">
			  <center>
			  <img src="/imagenes/dialog-error.png" >
			  <br><hr>
			  Ya hay un cambio de correo pendiente, espera a que se cambie o cancélalo para solicitar un nuevo cambio.
			  <br><hr>
			  </center>
			</div>';
	}
	else echo '
	<div id="error">
	<img src="imagenes/dialog-error.png">
	<br>
	<br>
	La contraseña ingresada no es correcta.
	<br>
	<br>
	<a href="#" id="corregir">Corregir</a></div>';
}
else echo '
	<div id="error">
	<img src="imagenes/dialog-error.png">
	<br>
	<br>
	El correo ingresado no es válido.
	<br>
	<br>
	<a href="#" id="corregir">Corregir</a></div>';

?>

<div id="nn" style="display:none">
<form action="" id="ccorreo">
<input type="hidden" id="idoc" value="1132234">
<div class="txt-fld">
<label for="">Nuevo correo:</label>
<input type="text" name="cemail" id="cemail" value="Tu E-Mail." style="color:#979797">
<input type="text" name="cemail99" id="cemail99" value="" style="display:none">
</div>
<div class="txt-fld">
<label for="">Repetir correo:</label>
<input type="text" name="cemail2" id="cemail2" value="Repetir E-Mail." style="color:#979797">
<input type="text" name="cemail299" id="cemail299" value="" style="display:none">
</div>
<div class="txt-fld">
<label for="">Contraseña:</label>
<input type="text" name="cpass" id="cpass" value="Contraseña de tu cuenta." style="color:#979797">
<input type="password" name="cpass99" id="cpass99" value="" style="display:none">
</div>
<div class="btn-fld">
<button class="verde-btn btn" type="button" id="btncambiar">Cambiar correo</button>
<div id="resultadoLOG" style="display:none; padding:9px;"></div>
</div>
</form>
</div>

<script>
$(function() {
	$(document).keypress(function(e) {
		if(e.which == 13) {
			if($("#cemail299").val() != $("#cemail99").val()){
				alert("Error: Los correos ingresados no son iguales.");	
			}else if($("#cemail299").val() == ""){
				alert("Error: No ingresaste la nueva direcciÃ³n de correo.");	
				$("#cemail299").focus();
			}else if($("#cemail99").val() == ""){
				alert("Error: No ingresaste la nueva direcciÃ³n de correo.");	
				$("#cemail99").focus();
			}else if($("#cpass99").val() == ""){
				alert("Error: No ingresaste la contraseÃ±a de tu cuenta.");	
				$("#cpass99").focus();
			}else{
				$("#btncambiar").hide();
				$("#ccorreo").hide();
				$("#enviandoLOG").show();
				$.get("cambiarcorreoget.php", { 'sel[]': [$("#cemail99").val(), $("#cpass99").val(), $("#idoc").val()] } , function(data) {
					$("#resultadocarga").html(data);
				});
			}
		}
	});
	$("#corregir").click(function() 
	{
		 $( "#error" ).fadeOut( "slow", function() 
		 {
			$("#nn").fadeIn();
		});
	});
	$("#cemail").focus(function() {
			$("#cemail").hide();
			$("#cemail99").show();
			$("#cemail99").focus();
	});
	$("#cemail2").focus(function() {
			$("#cemail2").hide();
			$("#cemail299").show();
			$("#cemail299").focus();
	});
	$("#cpass").focus(function() {
		$("#cpass").hide();
		$("#cpass99").show();
		$("#cpass99").focus();
	});
	$("#ocultarLogin").click(function() {
		$("#lean_overlay").fadeOut();
		$("#cambiarcorreo").fadeOut();
	});
	$("#btncambiar").click(function() {
		if($("#cemail299").val() != $("#cemail99").val()){
			alert("Error: Los correos ingresados no son iguales.");	
		}else if($("#cemail299").val() == ""){
			alert("Error: No ingresaste la nueva dirección de correo.");	
			$("#cemail299").focus();
		}else if($("#cemail99").val() == ""){
			alert("Error: No ingresaste la nueva dirección de correo.");	
			$("#cemail99").focus();
		}else if($("#cpass99").val() == ""){
			alert("Error: No ingresaste la contraseña de tu cuenta.");	
			$("#cpass99").focus();
		}else{
		$("#btncambiar").hide();
		$("#ccorreo").hide();
		$("#enviandoLOG").show();
		$.get("cambiarcorreoget.php", { 'sel[]': [$("#cemail99").val(), $("#cpass99").val(), $("#idoc").val()] } , function(data) {
			$("#resultadocarga").html(data);
		});
		}
	});
});
</script>