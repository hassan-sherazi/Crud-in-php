<?php
include "config.php";

if(isset($_REQUEST['btn'])){
    $name = $_REQUEST['name'];
    $email = $_REQUEST['email'];
    $password = $_REQUEST['password'];
    $hash_pass = password_hash($password , PASSWORD_BCRYPT);
    $gender = $_REQUEST['gender'];

    $query = "INSERT INTO `signup`(`name`, `email`, `password`, `gen`) 
    VALUES ('$name','$email','$hash_pass','$gender')";

    $run = mysqli_query($connect , $query);
    header("Location: main.php");
    exit;

 }



?>