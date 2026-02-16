<?php


$route = 'compra.php';

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

echo 1;