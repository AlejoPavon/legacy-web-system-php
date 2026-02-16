<?php

	$count_im = count(glob('imagenes/captcha/{*.jpg,*.gif,*.png}',GLOB_BRACE));

	$rand_im = rand(1,$count_im);

	$im = @imagecreatefrompng('./imagenes/captcha/'.$rand_im.'.png');

	header('Content-Type: image/png;');
	imagepng($im);
	imagedestroy($im);
?>
