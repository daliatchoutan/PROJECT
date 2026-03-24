<?php
    $Servername = "root";
    $Password= "";
    $host="localhost";
    $db_name = "flower_shop";
    $connection =mysqli_connect( $host,$Servername, $Password, $db_name);
    if (!$connection){
        echo "failed to connect to database";
    }
    else {
        echo "connected successfully";
    }

?>