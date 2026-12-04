<?php
session_start();
include('DATABASE/connection.php');
$user = $_SESSION['username'] ?? null;
if (!$user) {
    header('location:LOGIN.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>DASHBOARD</title>
    <link rel="stylesheet" href="CSS/mystyle.CSS">
    <script src="https://kit.fontawesome.com/71d6d8f6e9.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="main">
        <?php
        include('MenuBar/sidebar.php');
        ?>
        <?php
        include('MenuBar/topbar.php');
        ?>
    </div>

</body>

</html>