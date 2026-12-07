<?php
require 'connect.php';
$db=mysqli_query($conn,"create database project");
if($db){
    echo "succs";
}
?>