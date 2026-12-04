<?php
include 'connection.php';
session_start();
$first_name = $_POST["fname"];
$last_name = $_POST["lname"];
$email = $_POST["email"];
$password = $_POST["pass"];
$permissions = '';
$created_at = date("Y-m-d H:i:s");
$updated_at = date("Y-m-d H:i:s");
//Insert into table
$sql = "INSERT INTO users(first_name,last_name,email,password,permissions,created_at,updated_at) VALUES ('$first_name','$last_name','$email','$password','$permissions','$created_at','$updated_at')";
if ($conn->query( $sql)  === TRUE) {
    $_SESSION['error']= "Record inserted successfully";
} else {
    $_SESSION ["error"] =$conn->error;
}
header("Location:../user-add.php");
exit();
?>