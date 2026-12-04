<?php
include 'connection.php';
session_start();
$product_name = $_POST["pname"];
$description = $_POST["description"];
$amount = floatval($_POST["amount"]);
$stock = floatval($_POST["stock"]);
$created_by = intval($_SESSION['user_id']);
$img = "";
if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {
     $img = time() . "_" . basename($_FILES['img']['name']);
     move_uploaded_file($_FILES['img']['tmp_name'], "../public/uploads/" . $img);
} else {
     $img  = '';
}
$created_at = date("Y-m-d H:i:s");
$updated_at = date("Y-m-d H:i:s");
//insert into table
$sql = "INSERT INTO products (product_name,description,amount,stock,created_by,img,created_at,updated_at)
 VALUES('$product_name','$description',$amount,'$stock','$created_by','$img','$created_at','$updated_at')";
if ($conn->query($sql) === TRUE) {
     $_SESSION['error'] = "Record insert succesfully";
} else {
     $_SESSION['error'] = $conn->error;
}

header("Location: ../product-add.php");
exit();

?>