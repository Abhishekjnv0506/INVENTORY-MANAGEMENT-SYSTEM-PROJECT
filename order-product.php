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
    <title>PRODUCT ORDER</title>
    <link rel="stylesheet" href="CSS/mystyle.CSS">
    <script src="https://kit.fontawesome.com/71d6d8f6e9.js" crossorigin="anonymous"></script>
    <style>
        .orderproductmain {
            color: #f88eb0;
        }

        .orderproductmain i {
            font-size: 25px;
            margin-top: 16px;
            border-left: 2px solid #f88eb0;
            padding-left: 10px;
            color: #f88eb0;
        }

        .orderproductmain h3 {
            color: #f88eb0;
            font-size: 20px;
        }

        .orderproduct {
            border: 2px solid #f5f6f8;
            background-color: #f5f6f8;
            padding: 20px;
            width: 550px;
            border-radius: 6px;
        }

        #AddAnotherProduct {
            background-color: #db4066;
            color: white;
            width: 145px;
            padding: 10px;
            border-radius: 4px;
            float: right;
        }

        #proname {
            margin-top: 60px;
        }

        #sellproduct {
            width: 160px;
            height: 30px;
            border-radius: 4px;
            border: 2px solid;
            border: 2px solid #aad8f1;
            margin-left: 30px;
        }

        #removebutton {
            width: 100px;
            color: white;
            border: 2px solid #fe5756;
            background-color: #fe5756;
            margin-left: 118px;
        }

        .totalamount {
            display: flex;
            width: 600px;
        }

        #submitorder {
            width: 120px;
            color: white;
            border: 2px solid black;
            background-color: black;
            margin-left: 228px;
            margin-top: 40px;
        }

        #paynow {
            width: 120px;
            color: white;
            border: 2px solid #fe5756;
            background-color: #fe5756;
            margin-left: 10px;
            margin-top: 40px;
        }
    </style>
</head>

<body>
    <div style="display: flex;margin-top: -19px;">
        <div>
            <?php
            include("MenuBar/sidebar.php");
            ?>
        </div>
        <div class="containerDiv">
            <div class="topbar6" style="margin-top:20px;">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
            <div style="margin-left:250px;">
                <div class="orderproductmain">
                    <h3><i class="fa-solid fa-user-plus"></i>
                        Order Product</h3>
                </div>
                <div class="orderproduct">
                    <div>
                        <p id="AddAnotherProduct">Add Another Product</p>
                    </div>
                    <div id="proname">
                        <label for="products">PRODUCT NAME</label>
                        <select id="sellproduct" name="products"aria-placeholder="KSCQS">
                            <option value="select product">Select Products</option>
                            <?php
                            include './DATABASE/showdata.php';
                            $products = $_SESSION['products'];
                            foreach ($products as $products) {
                                echo "<option value='" . $products['id'] . "'>" . $products['product_name'] . "</option>";
                            }
                            ?>
                        </select>
                        <input type="button" name="" id="removebutton" value="Remove">
                    </div>
                </div>
                <div class="totalamount">
                    <h3 style="margin-left:5px;">Total Amount:</h3>
                    <input type="button" name="" id="submitorder" value="Submit Order">
                    <input type="button" name="" id="paynow" value="Pay Now">
                </div>
            </div>
            <?php
            if (isset($_SESSION['error'])) {
                $error = $_SESSION['error'];
                if ($error != '') {
                    echo "<div id='errMsg'>$error</div>";
                    unset($_SESSION['error']);
                }
            }
            ?>
</body>

</html>