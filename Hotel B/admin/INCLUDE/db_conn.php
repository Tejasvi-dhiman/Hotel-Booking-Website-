<?php
$server='localhost';
$username='root';
$password='';
$db='hotel';

$con = mysqli_connect($server,$username,$password,$db);
if(!$con){
    die("cannot connect to Database".mysqli_connect_error());

}





?>