<?php
require 'connect.php';
if(mysqli_select_db($conn,'project')){
    $tabble='create table doctor(id varchar(255) primary key,doctor_name varchar(255),department varchar(255),Degree varchar(255),gender varchar(255),duty_time varchar(255),profile_picture varchar(255));';
    $result=mysqli_query($conn,$tabble);
    if($result){
        echo "successful";
    }
}

?>