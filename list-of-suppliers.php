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
    <title>SUPPLIERS LIST</title>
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
            <div>
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
            <div>
                <div id="modal">
                    <div class="add-supplier" style="background: #fff; padding: 20px; border: 1px solid black">
                        <h3>Edit Suppliers</h3>
                        <form action="" method="POST" class="form-box">
                            <input type="hidden" name="user_id" id="editId">
                            <label>supplier Name:<input name="supplier_name" id="editsuppliername" required></label><br>
                            <label>supplier location:<input name="supplier_location" id="editsupplierlocation" required></label><br>
                            <label>Email:<input name="email" id="editsupplieremail" type="email" required></label><br>
                            <input class="formBtn" name="update_supplier" type="submit" value="Update">
                            <input class="formBtn" id="cancelBtn" type="button" value="Cancel">
                        </form>
                    </div>
                </div>
                <div>
                    <div id="lsuppliers">
                        <h2 id="list2"><i class="fa-solid fa-list"></i> List of Suppliers</h2>
                    </div>
                    <table id="ltable">
                        <tr>
                            <th>#</th>
                            <th>SUPPLIER NAME</th>
                            <th>SUPPLIER LOCATION</th>
                            <th>EMAIL</th>
                            <th>CREATE AT</th>
                            <th>UPDATE AT</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        if (isset($_SESSION['supplier'])) {
                            $suppliers = $_SESSION['supplier'];
                            $count = 0;
                            foreach ($suppliers as $supplier) {
                                $supplierid = $supplier['id'];
                                echo "<tr>
                                            <td>" . ++$count . "</td>
                                            <td>" . $supplier['supplier_name'] . "</td>
                                            <td>" . $supplier['supplier_location'] . "</td>
                                            <td>" . $supplier['email'] . "</td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($supplier['created_at'])) . "</td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($supplier['updated_at'])) . "</td>
                                            <td>";

                                echo "<a href='#' class='edit-btn' data-id=" . $supplier['id'] . " 
                                                data-supplier-name=" . $supplier['supplier_name'] . " 
                                                data-supplier-location=" . $supplier['supplier_location'] . " 
                                                data-email=" . $supplier['email'] . "><i class='fa fa-pencil'></i>Edit</a>";

                                echo "<a href='?delete_supplier=$supplierid' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete " . $supplier["supplier_name"] . ' ' . $supplier['supplier_location'] . "?');\"><i class='fa fa-trash'></i>Delete</a>
                                            </td>
                                        </tr>";
                            }
                        }

                        ?>
                    </table>
                    <div id="lsuppliers2">
                        <h3><?php echo $count ?> suppliers</h3>
                    </div>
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
                            document.getElementById('editsuppliername').value = this.dataset.supplier_name;
                            document.getElementById('editsupplierlocation').value = this.dataset.supplier_location;
                            document.getElementById('editsupplieremail').value = this.dataset.email;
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