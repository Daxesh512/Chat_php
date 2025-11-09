<?php
$db_host='localhost';
$db_user='root';
$db_pwd='';
$database='mychat';
$connect=mysqli_connect($db_host,$db_user,$db_pwd);

if(!mysqli_connect($db_host,$db_user,$db_pwd))
die("can't Connect to Database");

if(!mysqli_select_db($connect,$database))
die("can't Select Database");
?>