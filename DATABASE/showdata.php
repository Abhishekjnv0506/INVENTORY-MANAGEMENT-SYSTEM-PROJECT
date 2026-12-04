<?php
include 'connection.php';
// session_start();
$sql = "SELECT * FROM supplier";
$result = $conn->query($sql);
$_SESSION["supplier"]=[];
if ($result->num_rows > 0) {
    $supplier = [];
    while ($row = $result->fetch_assoc()) {
        $supplier[] = $row;
    }
    $_SESSION['supplier'] = $supplier;
}

//user fetching code 


$sql1 = "SELECT * FROM users";
$result1 = $conn->query($sql1);
$users = [];
if ($result1->num_rows > 0) {
    while ($row = $result1->fetch_assoc()) {
        $users[] = $row;
    }

    $_SESSION['users'] = $users;

}
$sql2 = "SELECT * FROM products";
$result2 = $conn->query($sql2);
$products = [];
$_SESSION['products']=[];
if ($result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $products[] = $row;
    }

    $_SESSION['products'] = $products;
}
?>