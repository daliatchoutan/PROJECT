<!DOCTYPE html>
<html>

<head>
<title>Login</title>
<link rel="stylesheet" href="../css/signup.css">
</head>

<body>

<div class="container">

<form action="../Controller/logincontroller.php" method="POST">

<h2>Login</h2>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

<p>Don't have an account?</p>

<a href="signup.php">Sign Up</a>

</form>

</div>

</body>
</html>