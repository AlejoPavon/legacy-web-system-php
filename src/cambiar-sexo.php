<?php

$route = 'cc.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))
{
   echo 1;
   return 1;
}

if($user_date_sex == 1) 
{
   $user_date_sex = 2;
   $skin = 11;
}
else 
{
   $user_date_sex = 1;
   $skin = 250; 
}

if($user_date_coin >= 10)
{
   if($user_date_online == 0)
   {
      if($_POST['ps'] == $user_date_password)
      {
         $stm = $mysql_connect->prepare("UPDATE usuarios SET Sexo = :sexo, Skin = :skin, Moneda = Moneda-10 WHERE Username = :user");
         $stm->bindParam(':sexo', $user_date_sex, PDO::PARAM_INT);
         $stm->bindParam(':skin', $skin, PDO::PARAM_INT);
         $stm->bindParam(':user', $_SESSION['Account'], PDO::PARAM_STR);
         $stm->execute();

         echo 3;
      }
      else echo 5;
   }
   else echo 4;
}
else echo 2;