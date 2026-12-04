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
    <title>REPORT</title>
            <link rel="stylesheet" href="CSS/mystyle.CSS">
        <script src="https://kit.fontawesome.com/71d6d8f6e9.js"
            crossorigin="anonymous"></script>
</head>

<body>
    
    <div style="display: flex;">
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
        
          <div style="display:flex;justify-content:space-around;width:100%;margin-top: 30px;">
                <div style="border:2px solid lightgrey;margin-left:20px;width: 240px;">
                    <h2>Export Products</h2>
                    <div style="display:flex;margin-left: 150px;">
                        <a href="DATABASE/excelReport.php?report=product"><input type="button" value="Excel"
                                style="background-color:pink"></a>
                        <a href="DATABASE/pdfReport.php?report=product"><input type="button" value="PDF"
                                style="background-color:pink"></a>
                    </div>
                </div>
                <div style="border:2px solid lightgrey;margin-left:20px;width: 240px;">
                    <h2>Export Suppliers</h2>
                    <div style="display:flex;margin-left:150px">
                        <a href="DATABASE/excelReport.php?report=supplier"><input type="button" value="Excel"
                                style="background-color:pink"></a>
                        <a href="DATABASE/pdfReport.php?report=supplier"><input type="button" value="PDF"
                                style="background-color:pink"></a>
                    </div>
                </div>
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