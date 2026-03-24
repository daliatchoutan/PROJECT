<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup</title>
    <link rel="stylesheet" href="../CSS/signup.css">
</head><?php 
include "../Database/Connection.php"
?> 
<body>
<div class ="container">
    <form method="post" action = "../Controller/signupcontroller.php">
    <div class= "login">
    <input type="name" value="username" name="username">
    <input type="email" value="email" name = "email">
    <input type="class" value = "class" name = "class">
    <input type="password" value ="password" name = "password">
    <button>SUBMIT</button>
    <p>Already have an account?</p>
    <a href="login.php"> LOGIN </a>
    </form>
</div>

</body>
</html>