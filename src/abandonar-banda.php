<?php

include_once('./lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))	header('location:entrar.php');

if($_GET['JUGADOR'] == $user_date_id)
{
   if($user_date_online == 1)
   {
      $stm = $mysql_connect->prepare("INSERT INTO action_queue (faccj,user_ses, type) VALUES (:facc,:user_exp, '4')");
      $stm->bindParam(':facc', $user_date_clan, PDO::PARAM_INT);
      $stm->bindParam(':user_exp', $user_date_name, PDO::PARAM_STR);
      $stm->execute();
   }

   unset($sql);

   $stm = $mysql_connect->prepare("UPDATE usuarios SET Faccion = 0, Rango = 1 WHERE ID = :id");
   $stm->bindParam(':id', $user_date_id, PDO::PARAM_INT);
   $stm->execute();

   header('location:cuenta.php');
}
else return 1;
