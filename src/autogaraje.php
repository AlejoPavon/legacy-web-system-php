<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');


if(!isset($_SESSION['Account'])) header('location:entrar.php');

$id = $_POST['auto'];
$habilitado = $_POST['hab'];

$ve_query = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE Propietario = :usuario AND Slot = 1 AND Garaje = 0");
$ve_query->bindParam(':usuario', $user_date_id, PDO::PARAM_STR);
$ve_query->execute();

$slot[1] = $ve_query->rowCount();

if($slot[1] > 0) $car_counts++;

$ve_query2 = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE Propietario = :usuario AND Slot = 2 AND Garaje = 0");
$ve_query2->bindParam(':usuario', $user_date_id, PDO::PARAM_STR);
$ve_query2->execute();

$slot[2] = $ve_query2->rowCount();

if($slot[2] > 0) $car_counts++;

$ve_query3 = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE Propietario = :usuario AND Slot = 3 AND Garaje = 0");
$ve_query3->bindParam(':usuario', $user_date_id, PDO::PARAM_STR);
$ve_query3->execute();

$slot[3] = $ve_query3->rowCount();

if($slot[3] > 0) $car_counts++;

$ve_query4 = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE Propietario = :usuario AND Slot = 4 AND Garaje = 0");
$ve_query4->bindParam(':usuario', $user_date_id, PDO::PARAM_STR);
$ve_query4->execute();

$slot[4] = $ve_query4->rowCount();

if($slot[4] > 0) $car_counts++;

if($slot[1] == 0) $user_slot = 1;
else if($slot[2] == 0) $user_slot = 2;
else if($slot[3] == 0) $user_slot = 3;
else if($slot[4] == 0) $user_slot = 4;

$ve_query = $mysql_connect->prepare("SELECT * FROM p_vehicles WHERE id = :id AND Propietario = :user");
$ve_query->bindParam(':id', $id, PDO::PARAM_INT);
$ve_query->bindParam(':user', $user_date_id, PDO::PARAM_STR);
$ve_query->execute();

$ve_row = $ve_query->fetch();
  
$ve_slot       = $ve_row['Slot'];
$ve_garaje     = $ve_row['Garaje'];

unset($user_row);

if($ve_garaje == 0)
{
  $ve_update[0] = $mysql_connect->prepare("UPDATE `p_vehicles` SET `Garaje` = 1 , `Slot` = 0  WHERE `id` = :id AND Propietario = :user");
  $ve_update[0]->bindParam(':id', $id, PDO::PARAM_INT);
  $ve_update[0]->bindParam(':user', $user_date_id, PDO::PARAM_STR);
  $ve_update[0]->execute();
  echo 0;
}
else
{
  if($car_counts >= 2 && $user_date_vip == 0) return 1;
  else if($car_counts >= 3 && $user_date_vip == 1) return 1;
  if($car_counts >= 4 && $user_date_vip == 2) return 1;
  
  $ve_update[1] = $mysql_connect->prepare("UPDATE `p_vehicles` SET `Garaje` = 0 , `Slot` = :slot  WHERE `id` = :id AND Propietario = :user");
  $ve_update[1]->bindParam(':slot', $user_slot, PDO::PARAM_INT);
  $ve_update[1]->bindParam(':id', $id, PDO::PARAM_INT);
  $ve_update[1]->bindParam(':user', $user_date_id, PDO::PARAM_STR);
  $ve_update[1]->execute();
  echo 1;
}

?>