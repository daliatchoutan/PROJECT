<?php

$flower = isset($_GET['flower']) ? $_GET['flower'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment - Flower Shop</title>
    <link rel="stylesheet" href="../CSS/payment.css">
</head>
<body>

<header>
    <h1>Flower Shop Payment</h1>
</header>

<section class="payment-form">
    <form action="process_payment.php" method="POST">
        <h2>Complete Your Purchase</h2>

    
        <label for="flower">Flower</label>
        <input type="text" id="flower" name="flower" value="<?php echo htmlspecialchars($flower); ?>" readonly>

        <label for="amount">Amount (FCFA)</label>
        <input type="number" id="amount" name="amount" value="<?php echo htmlspecialchars($price); ?>" readonly>

        
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Your Name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>

    
        <label for="card">Card Number</label>
        <input type="text" id="card" name="card" placeholder="1234 5678 9012 3456" required>

        <label for="expiry">Expiry Date</label>
        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" required>

        <label for="cvv">CVV</label>
        <input type="text" id="cvv" name="cvv" placeholder="123" required>

        <button type="submit">Pay Now</button>
        <a href="home.php" class="back-btn">Back to Home</a>
    </form>
</section>

</body>
</html>