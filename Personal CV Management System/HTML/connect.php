<?php
$servername="localhost";
$username="root";
$password="";
$dbname="20200622project";

$con=new mysqli($servername,$username,$password,$dbname);
if (!$con) {
    die(mysqli_error($con));
}

?>