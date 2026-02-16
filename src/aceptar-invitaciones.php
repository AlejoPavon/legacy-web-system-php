<?php


error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

if(empty($_POST['ID'])) return 1;

$max = $mysql_connect->prepare("SELECT * FROM facciones WHERE id = :id");
$max->bindParam(':id', $_POST['ID'], PDO::PARAM_INT);
$max->execute();

$row_max = $max->fetch();

$count = $mysql_connect->prepare("SELECT * FROM usuarios WHERE Faccion = :id");
$count->bindParam(':id', $_POST['ID'], PDO::PARAM_INT);
$count->execute();

$invi = $mysql_connect->prepare("SELECT * FROM invitaciones WHERE ID = :id");
$invi->bindParam(':id', $_POST['ID'], PDO::PARAM_INT);
$invi->execute();

$row_invi = $invi->fetch();

if($user_date_clan != 1)
{
   if($user_date_clan == 0)
   {
      if($count->rowCount() <= $row_max['MaxIntegrantes'])
      {
         $stm = $mysql_connect->prepare("UPDATE usuarios SET Faccion = :faccion, Rango = 1 WHERE ID = :id");
         $stm->bindParam(':faccion', $row_invi['BandaID'], PDO::PARAM_INT);
         $stm->bindParam(':id', $user_date_id, PDO::PARAM_INT);
         $stm->execute();

         unset($stm);

         $stm = $mysql_connect->prepare("DELETE FROM invitaciones WHERE ID = :id");
         $stm->bindParam(':id', $_POST['ID'], PDO::PARAM_INT);
         $stm->execute();

         if($user_date_online == 1)
         {
            unset($stm);

            $stm = $mysql_connect->prepare("INSERT INTO action_queue (faccj, user_ses, type) VALUES (:banda,:user, '1')");
            $stm->bindParam(':banda', $row_invi['BandaID'], PDO::PARAM_INT);
            $stm->bindParam(':user', $user_date_name, PDO::PARAM_INT);
            $stm->execute();
         }
         echo 1;
      }
      else echo 4;
   }
   else echo 2;
}
else echo 3;

unset($stm);
unset($max);
unset($invi);

unset($row_max);
unset($row_invi);