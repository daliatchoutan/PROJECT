<?php
include "../Database/Connection.php";
//$name = $_POST ["name"];
$email = $_POST["email"];
$class = $_POST["class"];
$password = $_POST['password'];
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$sql= "CREATE TABLE IF NOT EXISTS Users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50), email VARCHAR(50), password VARCHAR(255))";

if (mysqli_query ($connection,$sql)){
    echo "table created successfully"; 
}
else {
    echo "table already exists";
}
/*
$sql = "INSERT INTO Users(name,email,class,password)
VALUES ('$name','$email','$class','$hashed_password')";

if(mysqli_query($connection,$sql)){
    echo "User created successfully";
}
else{
    echo "Error creating user";
}
header("Location: ../Pages/Dashboard.php");*/
?>