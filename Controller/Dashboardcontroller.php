<?php
//session_start();
include "../Database/connection.php";

if (!isset($_SESSION['user'])) {
   // header("Location: ../Pages/login.php");
    exit();
}

$user = $_SESSION['user'];


if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $category_id = $_POST['category_id'];

    $query = "INSERT INTO products (name, price, image, category_id)
              VALUES ('$name', '$price', '$image', '$category_id')";
    mysqli_query($connection, $query);
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM products WHERE id = $id";
    mysqli_query($connection, $query);
}


$query = "SELECT * FROM products";
$products = mysqli_query($connection, $query);
?>