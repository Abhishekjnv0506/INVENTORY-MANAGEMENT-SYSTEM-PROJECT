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
    <title>PRODUCT ADD</title>
    <link rel="stylesheet" href="CSS/mystyle.CSS">
    <script src="https://kit.fontawesome.com/71d6d8f6e9.js" crossorigin="anonymous"></script>
</head>

<body>
    <div style="display: flex;margin-top: -19px;">
        <div>
            <?php
            include("MenuBar/sidebar.php");
            ?>
        </div>
        <div class="containerDiv">
            <div class="topbar1">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
    <div>
        <div class="Supplier">
            <div>
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <h3>Add Product</h3>
            </div>
        </div>
    </div>
    <div class="bgg3">
        <table id="ptable">
            <form action="DATABASE/product.php" method="POST" enctype="multipart/form-data" >
                <tr>
                    <td>
                        <label for="pname">PRODUCT NAME</label><br>
                        <input type="text" id="pname" name="pname" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                         <label for="amount">AMOUNT</label><br>
                        <input type="num" id="amount" name="amount" placeholder=""><br>
                    </td>
                </tr><tr>
                    <td>
                         <label for="stock">STOCK</label><br>
                        <input type="text" id="stock" name="stock" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="email">DESCRIPTION</label><br>
                        <textarea name="description" id="DESCRIPTION"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="Suppliers">SUPPLIERS</label><br>
                        <select id="SupplierS" name="SupplierS" size="3" aria-placeholder="KSCQS">
                            <option value="select Supplier">Select Suppliers</option>
                            <?php
                            include './DATABASE/showdata.php';
                            $suppliers =$_SESSION['supplier'];
                            foreach ($suppliers as $supplier){
                            echo "<option value='".$supplier['id']."'>".$supplier['supplier_name']."</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="file">PRODUCT IMAGE</label>
                        <input type="file" id="img" name="img" accept="image/*" class="form-control mb-4" placeholder=""><br>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" id="button3" value="+Add Product">
                    </td>
                </tr>

            
            </form>
        </table>
    </div>
    <?php
                if (isset($_SESSION['error'])){
                    $error = $_SESSION['error'];
                    if($error != ''){   
                        echo "<div id='errMsg'>$error</div>";
                        unset($_SESSION['error']);        
                    }
                }
                ?>
</body>

</html>