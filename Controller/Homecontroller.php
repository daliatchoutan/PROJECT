<?php
include "../database/connection.php";

$query = "SELECT * FROM products";
$products = mysqli_query($connection, $query);
?>