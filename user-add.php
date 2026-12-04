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
    <title>ADD USER</title>
    <link rel="stylesheet" href="CSS/mystyle.CSS">
    <script src="https://kit.fontawesome.com/71d6d8f6e9.js" crossorigin="anonymous"></script>
</head>

<body>
    <div style="display: flex;">
        <div>
            <?php
            include("MenuBar/sidebar.php");
            ?>
        </div>
        <div class="containerDiv">
            <div class="topbar4">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
            <div >
                <div id="create">
                    <div>
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3>Create User</h3>
                    </div>
                </div>
                <div class="adduser">
                    <form action="DATABASE/add.php" method="POST">
                        <table>
                            <tr>
                                <td>
                                    <label for="fname">First Name</label><br>
                                    <input type="text" id="fname" name="fname" placeholder=""><br>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label for="lname">Last Name</label><br>
                                    <input type="text" id="lname" name="lname" placeholder=""><br>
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
                                    <label for="pass">Password</label><br>
                                    <input type="password" id="pass" name="pass" placeholder=""><br>
                                </td>
                            </tr>
                        </table>
                        <div class="PERMISSIONS">
                            <table>
                                <tr>
                                    <td>
                                        <p>PERMISSIONS</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">DASHBOARD</td>
                                    <td id="View">View</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">REPORTS</td>
                                    <td id="View">View</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">PURCHASE <br>ORDER</td>
                                    <td id="View">View</td>
                                    <td id="View">Create</td>
                                    <td id="View">Edit</td>

                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">PRODUCT</td>
                                    <td id="View">View</td>
                                    <td id="View">Create</td>
                                    <td id="View">Edit</td>
                                    <td id="View">Delete</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">SUPPLIER</td>
                                    <td id="View">View</td>
                                    <td id="View">Create</td>
                                    <td id="View">Edit</td>
                                    <td id="View">Delete</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">USER</td>
                                    <td id="View">View</td>
                                    <td id="View" style="margin: left 10%;">Create</td>
                                    <td id="View">Edit</td>
                                    <td id="View">Delete</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                                <tr>
                                    <td id="PERMISSIONS1">POINT OF <br>SALE</td>
                                    <td id="View">Payment</td>
                                </tr>
                                <tr>
                                    <td><span>
                                            <hr>
                                        </span></td>
                                </tr>
                            </table>
                    </form>
                    <input type="submit" id="button1" value="+Add User">
                </div>
            </div>
        </div>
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
</body>

</html>