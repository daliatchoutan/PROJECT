<?php

//session_start();

/*include "../Database/Connection.php";
$email = $_POST["email"];
$password = $_POST["password"];
//$flower = $_POST ["flower"];
$sql = "SELECT * FROM Users WHERE email='$email'";
$result = mysqli_query($connection, $sql);
//if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);
    if(password_verify($password, $user["password"])){

        $_SESSION["user"] = $user["name"];

        header("Location: ../Pages/Dashboard.php");

    }else{
        echo "Wrong password";
    }

//}
/*else{
    echo "Invalid";
}
function login($email,$password){
    $sql="SELECT * FROM Users WHERE email='$email'";
    $user = mysqli_query($connection,$sql);
    if(!user){
        echo "email or password invalid";
    }

    else{
        if (user["password"]==$password){
        echo "login successful";
    }
}
 } else{
    echo "email or password invalid";
}
    
    function login($email,$password){
    if(!email|| $password){
    echo "missing field";
    }
    else{
        $sql="SELECT * FROM Users WHERE email = '$email';
    $result=mysql_query($connection,$sql);
    $data = mysql_fetch_assoc($result); }
    if($data ["password"]==$password){
    echo "login successfull";
    }
    else {
        echo "Invalid email or password";
    }*/



session_start(); 
include '../Database/Connection.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    echo "Email entered: $email<br>";
    echo "Password entered: $password<br>";

    
    if (!empty($email) && !empty($password)) {
        
        
        $sql = "SELECT * FROM Users WHERE email='$email'";
        $result = mysqli_query($connection, $sql);

        if (!$result) {
            die("Query failed: " . mysqli_error($connection));
        }

        $count = mysqli_num_rows($result);
        echo "Number of users found with this email: $count<br>";

        if ($count == 1) {
            $user = mysqli_fetch_assoc($result);
            
            echo "User ID: " . $user['id'] . "<br>";
            echo "Hashed password from DB: " . $user['password'] . "<br>";

            
            if (password_verify($password, $user['password'])) {
                echo "Password verified successfully!<br>";

                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];

                
                header("Location: ../Pages/Dashboard.php");
                exit();
            } else {
                echo "Incorrect password.<br>";
            }

        } else {
            echo "No user found with this email.<br>";
        }

    } else {
        echo "Please fill in both email and password fields.<br>";
    }

} else {
    echo "Form not submitted.<br>";
}
?>
