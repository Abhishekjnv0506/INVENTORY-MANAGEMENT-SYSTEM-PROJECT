<?php
include 'connection.php';
// session_start();

$_SESSION['error'] = "";

if (isset($_POST['update_user'])) {
    $id = (int) $_POST['user_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $query = "UPDATE users SET first_name='$first_name', last_name='$last_name', email='$email', updated_at=NOW() WHERE id='$id'";
    //  echo $query;

    if ($conn->query($query) === TRUE) {

        header("Location: ./view-user.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
}
$_SESSION['error'] = "";
if (isset($_POST['update_supplier'])) {
    $id = $_POST['user_id'];
    $supplier_name = $_POST['supplier_name'];
    $supplier_location = $_POST['supplier_location'];
    $email = $_POST['email'];

    $query = "UPDATE supplier SET supplier_name='$supplier_name',supplier_location='$supplier_location',email='$email',updated_at=NOW() WHERE id='$id'";
    if ($conn->query($query) === TRUE) {
        $_SESSION['supplier'] = "record update";
        header('Location: ./list-of-suppliers.php');
        exit();

    } else {
        $_SESSION['error'] = $conn->error;
    }
}
$_SESSION['error'] = "";
if (isset($_POST['update_products'])) {
    $id = $_POST['user_id'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $stock =$_POST['stock'];
    // var_dump($stock);
    $query1 = "UPDATE products SET product_name='$product_name',description='$description',amount='$amount',stock='$stock',updated_at=NOW() WHERE id='$id'";
    // print_r($query1);
    if ($conn->query($query1) === TRUE) {
        $_SESSION['products'] = "record update";
        header('Location: ./list-of-product.php');
        exit();

    } else {
        $_SESSION['error'] = $conn->error;
    }
}
?>