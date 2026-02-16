<?php 
   
   error_reporting(0);

   $error = $_GET['error'];

   echo '<html>
<head><title>'.$error.' Forbidden</title></head>
<body>
<center><h1>'.$error.' Forbidden</h1></center>
<hr><center>nginx/1.17.9</center>
</body>
</html>
';
?>




