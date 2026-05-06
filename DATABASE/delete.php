<?php
include 'connection.php';
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    if ($id != "1") {
        $sql = "DELETE FROM users WHERE id='$id'";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['error'] = "Record deleted successfully";
            header("Location: ./view-user.php");
            exit();
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
    }
    else{
      echo "<script>alert('Can not delete this user!')</script>";
    }
}
if (isset($_GET['delete_supplier'])) {
    $id = $_GET['delete_supplier'];
    $sql = "DELETE FROM supplier WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['error'] = "Record deleted successfully";
        $_SESSION['supplier'] = [];
        header("Location: ./list-of-suppliers.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
}
if (isset($_GET['delete_products'])) {
    $id = $_GET['delete_products'];
    $sql = "DELETE FROM products WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['error'] = "Record deleted successfully";
        $_SESSION['products'] = [];
        header("Location: ./list-of-product.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
}
?>