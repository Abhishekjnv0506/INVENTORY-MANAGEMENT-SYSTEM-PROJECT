<?php
include('connection.php');
session_start();
$_SESSION['Error']="";

    $username =$_POST['username'];
    $password =$_POST['PWD'];

    $sql = "SELECT * FROM users WHERE email = '$username' and password = '$password'";

    $result = $conn->query($sql);
    
    if($result->num_rows >0){
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['first_name'];
        
        header("location:../dashboard.php");
        exit();
     }

?>