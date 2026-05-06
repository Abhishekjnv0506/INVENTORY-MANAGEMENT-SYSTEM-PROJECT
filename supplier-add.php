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
    <title>SUPPLIER ADD</title>
            <link rel="stylesheet" href="CSS/mystyle.CSS">
        <script src="https://kit.fontawesome.com/71d6d8f6e9.js"
            crossorigin="anonymous"></script>
</head>

<body>
    y>
    <div style="display: flex;margin-top: -19px;">
        <div>
            <?php
            include("MenuBar/sidebar.php");
            ?>
        </div>
        <div class="containerDiv">
            <div class="topbar3">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
    <div>
        <div  class="Supplier">
            <div>
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
                <h3>Create Supplier</h3>
            </div>
        </div>
        <div class="addsuppliers">
            <form action="DATABASE/supplier.php" method="POST">
            <table class="table2">
                <tr>
                    <td>
                        <label for="sname">SUPPLIER NAME</label><br>
                        <input type="text" id="sname" name="sname" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="slocation">SUPPLIER LOCATION</label><br>
                        <input type="text" id="slocation" name="slocation" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="email">Email</label><br>
                        <input type="email" id="email" name="email" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                         <input type="submit" id="button2" value="+Add Suppliers">
                    </td>
                </tr>
            </table>
            </form>
           
        </div>
    </div>
    <?php
    if(isset($_SESSION['error'])){
        $error=$_SESSION['error'];
        if($error!=""){
            echo "<div id='errMsg'>$error</div>";
            unset ($_SESSION['error']);
        }
    }
    ?>
</body>

</html>