<?php

error_reporting(0);

include_once('./lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))	header('location:entrar.php');

$CTA = 1600 + $user_date_id;

?>
<br>
<table width="98%" cellspacing="1" cellpadding="6" border="0" bgcolor="#C7C7C7" align="center">
   <tbody>
      <tr bgcolor="#F0F0F0">
         <td align="left" style="border-top: 1px solid #FFFFFF;border-left: 1px solid #FFFFFF;"><strong>Saldo en cuenta bancaria</strong> (<i>CTA 1718-1258-1132234</i>)</td>
      </tr>
      <tr>
         <td valign="middle" bgcolor="#FFFFFF" align="center" colspan="2"><font color="#009900" size="+3">$<?php echo $user_date_bank;?></font></td>
      </tr>
   </tbody>
</table>
<br>
<table width="98%" cellspacing="1" cellpadding="6" border="0" bgcolor="#C7C7C7" align="center">
   <tbody>
      <tr bgcolor="#F0F0F0">
         <td align="left" style="border-top: 1px solid #FFFFFF;border-left: 1px solid #FFFFFF;" colspan="4"><strong>Movimientos de cuenta</strong></td>
      </tr>
      <tr>
         <td valign="middle" bgcolor="#FFFFFF" align="center" width="130">Fecha</td>
         <td valign="middle" bgcolor="#FFFFFF" align="center">DE</td>
         <td valign="middle" bgcolor="#FFFFFF" align="center">A</td>
         <td valign="middle" bgcolor="#FFFFFF" align="center" width="80">Movimiento</td>
      </tr>
      <?php 

      $stm = $mysql_connect->prepare("SELECT * FROM log_transacciones WHERE Receptor = :user");
      $stm->bindParam(':user', $_SESSION['Account'],PDO::PARAM_STR);
      $stm->execute();

      $n = 1;
      $j = '#f4f4f4';

      
      if($stm->rowCount() > 0) 
      {
	      while($row = $stm->fetch(PDO::FETCH_ASSOC)) 
	      {
				if($n > 2) 
				{
					$n = 1;
					$j = '#FFFFFF';
				}
				echo '
				<tr>
		         <td valign="middle" bgcolor="'.$j.'" align="center">'.$row['Fecha'].'</td>
		         <td valign="middle" bgcolor="'.$j.'" align="left"><i>CTA 1718-1258-'.$CTA.'</i></td>
		         <td valign="middle" bgcolor="'.$j.'" align="left">'.$row['Receptor'].'</td>
		         <td valign="middle" bgcolor="'.$j.'" align="right"><font color="#CC0000">-$'.$row['Monto'].'</font></td>
		      </tr>';

				$n++;
				$j = '#f4f4f4';
	      }
	  }
	  else echo '<tr bgcolor="#FFFFFF"><td align="left" colspan="4">No hay registros</td></tr>';

      ?>
   </tbody>
</table>