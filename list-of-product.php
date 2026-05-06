<?php
session_start();
include('DATABASE/update.php');
include('DATABASE/delete.php');
include('DATABASE/showdata.php');
$user = $_SESSION['username'] ?? null;
if (!$user) {
    header('location:LOGIN.php');
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>PRODUCTS LIST</title>
    <link rel="stylesheet" href="CSS/mystyle.CSS">
    <script src="https://kit.fontawesome.com/71d6d8f6e9.js" crossorigin="anonymous"></script>
    <style>
        #modal,
        #modal2 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
            transition: 4.0s all ease-in-out;
        }
    </style>
</head>

<body>
    <div style="display: flex;">
        <div>
            <?php
            include("MenuBar/sidebar.php");
            ?>
        </div>
        <div class="containerDiv">
            <div class="topbar2">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
            <div id="modal">
                <div class="add-product" style="background: #fff; padding: 20px; border: 1px solid black">
                    <h3>Edit products</h3>
                    <form action="" method="POST" class="form-box">
                        <input type="hidden" name="user_id" id="editId">
                        <label>Products Name:<input name="product_name" id="editproductname" required></label><br>
                        <label>description:<input name="description" id="editdescription" required></label><br>
                        <label>Amount:<input name="amount" id="editamount" required></label><br>
                        <label>Stock:<input name="stock" id="editstock" required></label><br>
                        <input class="formBtn" name="update_products" type="submit" value="Update">
                        <input class="formBtn" id="cancelBtn" type="button" value="Cancel">
                    </form>
                </div>
            </div>
            <div>
                <div id="plist">
                    <h2><i class="fa-solid fa-list"></i> List of Products</h2>
                </div>
                <table id="protable">
                    <tr>
                        <th>#</th>
                        <th>PRODUCT NAME</th>
                        <th>DESCRIPTION</th>
                        <th>CREATED BY</th>
                        <th>STOCK</th>
                        <th>AMOUNT</th>
                        <th>IMAGE</th>
                        <th>CREATE AT</th>
                        <th>UPDATED AT</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    if (isset($_SESSION['products'])) {
                        $products = $_SESSION['products'];
                        $count = 0;
                        foreach ($products as $products) {
                            $productsid = $products['id'];
                            echo "<tr>
                                            <td>" . ++$count . "</td>
                                            <td>" . $products['product_name'] . "</td>
                                            <td>" . $products['description'] . "</td>
                                            <td>" . $_SESSION['username'] . "</td>
                                            <td>" . $products['stock'] . "</td>
                                            <td>" . $products['amount'] . "</td>
                                            <td><img src='./public/uploads/" . $products['img'] . "' width='100px' heigth='100px'></td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($products['created_at'])) . "</td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($products['updated_at'])) . "</td>
                                            <td>";

                            echo "<a href='#' class='edit-btn' data-id=" . $products['id'] . " 
                                                data-product-name=" . $products['product_name'] . " 
                                                data-description=" . $products['description'] . " 
                                                data-amount=" . $products['amount'] . "
                                                data-stock=" . $products['stock'] . "><i class='fa fa-pencil'></i>Edit</a>";

                            echo "<a href='?delete_products=$productsid' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete " . $products["product_name"] . ' ' . $products['description'] . '' . $products['amount'] . '' . $products['stock'] . "?');\"><i class='fa fa-trash'></i>Delete</a>
                                            </td>
                                        </tr>";
                        }
                    }

                    ?>
                </table>
            </div>
            <?php
            if (isset($_SESSION['error'])) {
                $error = $_SESSION['error'];
                if ($error != "") {
                    echo "<div id='errMsg' style='color:red'>$error</div>";
                    unset($_SESSION['error']);
                }
            }
            ?>
            <script>
                document.querySelectorAll('.edit-btn').forEach(function (el) {
                    el.addEventListener('click', function (e) {
                        e.preventDefault();

                        document.getElementById('editId').value = this.dataset.id;
                        document.getElementById('editproductname').value = this.dataset.product_name;
                        document.getElementById('editdescription').value = this.dataset.description;
                        document.getElementById('editamount').value = this.dataset.amount;
                        document.getElementById('editstock').value = this.dataset.stock;
                        document.getElementById('modal').style.display = 'flex';
                    });
                });
                document.getElementById('cancelBtn').addEventListener('click', function () {
                    document.getElementById('modal').style.display = 'none';
                });
                // Optional: close modal if clicked outside
                document.getElementById('modal').addEventListener('click', function (e) {
                    if (e.target === this) {
                        this.style.display = 'none';
                    }
                });
            </script>
</body>

</html>