<?php 
session_start();
if (isset($_SESSION['user'])) {
    header("Location: Dashboard.php");
    exit();
}
include "../Controller/Homecontroller.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flower Shop</title>
    <link rel="stylesheet" href="../CSS/home.css">
</head>

<body>

<header>
    <h2>🌸 FlowerShop</h2>

    <nav>
        <a href="home.php">Home</a>
        <a href="#about">About</a>

        <?php if(isset($_SESSION['user'])): ?>
            <a href="Dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <h1>Fresh Flowers 💐</h1>
    <p>Beautiful flowers at affordable prices</p>
</section>
<section class="flower-gallery">
    <div class="flower-card">
        <img src="PROJECT/Assets/images/IMG_5304.JPG" alt="Rose">
        <h3>Rose</h3>
        <p>Price: 500 FCFA</p>
        <a href="payment.php?flower=Rose&price=500" class="buy-btn">Buy Now</a>
    </div>

    <div class="flower-card">
        <img src="PROJECT/Assets/images/IMG_5305.JPG" alt="Tulip">
        <h3>Tulip</h3>
        <p>Price: 1000 FCFA</p>
        <a href="payment.php?flower=Tulip&price=1000" class="buy-btn">Buy Now</a>
    </div>

    <div class="flower-card">
        <img src="PROJECT/Assets/images/IMG_5306.JPG" alt="Lily">
        <h3>Lily</h3>
        <p>Price: 600 FCFA</p>
        <a href="payment.php?flower=Lily&price=600" class="buy-btn">Buy Now</a>
    </div>
</section>
<section class="products">

<?php /*while($row = mysqli_fetch_assoc($products)): ?>
    <div class="card">
            
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo number_format($row['price']); ?> FCFA</p>
    </div>
<?php endwhile; ?>
*/ ?>
</section>

<section id="about" class="about">
    <h2>About Us</h2>
    <p>We provide fresh and beautiful flowers for all occasions 🌸</p>
</section>

<footer>
    <p>© FlowerShop 2026</p>
</footer>

</body>
</html>