<?php

   
  $con=mysqli_connect("localhost","root","","Project");
  $qry="CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
";
  $create=mysqli_query($con,$qry);
  if($create){
      echo "Create table successflly.";
  }
?>