<div id="cambiar-header">
<h2>Cambiar direcci&oacute;n de correo</h2>
<p>Completa correctamente todos los datos.</p>
<a href="#" class="modal_close" id="ocultarLogin" title="Cerrar"></a>
</div>
<div id="enviandoLOG" style="display:none;"><table width="404" height="175" cellpadding="0" cellspacing="0"><tr><td align="center" valign="middle"><span id="resultadocarga"><img src="/imagenes/cargandox50.gif" /><br><br><strong><font color="#585858">Procesando...</font></strong></span></td></tr></table></div>
<div id="nn" style="">
<form action="" id="ccorreo">
<input type="hidden" id="idoc" value="1219703">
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