<?php
session_start();
include "../Controller/Dashboardcontroller.php";
if (!isset($_SESSION['user'])) {
    header("Location: ../Pages/login.php");
    exit();
}
$category_query = "SELECT * FROM categories";
$categories = mysqli_query($connection, $category_query);
$products_query = "SELECT * FROM products";
$products = mysqli_query($connection, $products_query);
$cart_query = "SELECT * FROM cart WHERE user_id = " . $user['id'];
$cart = mysqli_query($connection, $cart_query);
$payment_query = "SELECT * FROM payments WHERE user_id = " . $user['id'];
$payments = mysqli_query($connection, $payment_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../CSS/dashboard.css">
</head>

<body>

<div class="container">


    <h1>Welcome <?php echo $user['name']; ?></h1>


    <?php if($user['role'] == 'admin'): ?>

    <div class="card">
        <h2>Add Product</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price (FCFA)" required>
            <input type="text" name="image" placeholder="Image path PROJECT/Assets/images/IMG_5304.JPG">
            <input type="number" name="category_id" placeholder="Category ID">
            <button name="add">Add Product</button>
        </form>
    </div>

    <div class="card">
        <h2>All Products</h2>

        <?php while($row = mysqli_fetch_assoc($products)): ?>
            <div class="product-line">
                <span>
                    <?php echo $row['name']; ?> - 
                    <?php echo number_format($row['price']); ?> FCFA
                </span>
                <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
            </div>
        <?php endwhile; ?>

    </div>

    <?php else: ?>


    <div class="card">
        <h2>Available Flowers</h2>

        <?php while($row = mysqli_fetch_assoc($products)): ?>
            <p>
                <?php echo $row['name']; ?> - 
                <?php echo number_format($row['price']); ?> FCFA
            </p>
        <?php endwhile; ?>
    </div>

    <?php endif; ?>

    
    <div class="card">
        <h2>Your Cart 🛒</h2>

        <?php if(mysqli_num_rows($cart) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($cart)): ?>
                <div class="product-line">
                    <span>
                        <?php echo $row['name']; ?> - 
                        <?php echo number_format($row['price']); ?> FCFA
                    </span>
                    <a href="?remove_cart=<?php echo $row['id']; ?>">Remove</a>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <p>Your cart is empty</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>