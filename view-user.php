<?php
session_start();
include ("DATABASE/showdata.php");
include('DATABASE/update.php');
include('DATABASE/delete.php');
$user = $_SESSION['username'] ?? null;
if (!$user) {
    header('location:LOGIN.php');
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>VIEW USER</title>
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
            <div class="topbar5">
                <?php
                include("MenuBar/topbar.php");
                ?>
            </div>
            <div id="modal">
                <div class="add-user" style="background: #fff; padding: 20px; border: 1px solid black">
                    <h3>Edit User</h3>
                    <form action="" method="POST" class="form-box">
                        <input type="hidden" name="user_id" id="editId">
                        <label>First Name:<input name="first_name" id="editFirst" required></label><br>
                        <label>Last Name:<input name="last_name" id="editLast" required></label><br>
                        <label>Email:<input name="email" id="editEmail" type="email" required></label><br>
                        <input class="formBtn" name="update_user" type="submit" value="Update">
                        <input class="formBtn" id="cancelBtn" type="button" value="Cancel">
                    </form>
                </div>
                
            </div>
            <div>
                <div id="listuser">
                    <h2 id="list"><i class="fa-solid fa-list"></i> List Of User</h2>
                </div>
                <table id="viewuser">
                    <tr>
                        <th>#</th>
                        <th>FIRST NAME</th>
                        <th>LAST NAME</th>
                        <th>EMAIL</th>
                        <th>CREATE AT</th>
                        <th>UPDATE AT</th>
                        <th>ACTION</th>
                    </tr>
                    <?php
                    if(isset($_SESSION['users']))
                    {
                    $users1 = $_SESSION['users'];
                    $count = 0;
                   
                    foreach ($users1 as $user1) {
                        $userid = $user1['id'];
                        echo "<tr>
                                            <td>" . ++$count . "</td>
                                            <td>" . $user1['first_name'] . "</td>
                                            <td>" . $user1['last_name'] . "</td>
                                            <td>" . $user1['email'] . "</td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($user1['created_at'])) . "</td>
                                            <td>" . date('m, d, y @ h:i:s A', strtotime($user1['updated_at'])) . "</td>
                                            <td>";

                        echo "<a href='#' class='edit-btn' data-id=" . $user1['id'] . " 
                                                data-first-name=" . $user1['first_name'] . " 
                                                data-last-name=" . $user1['last_name'] . " 
                                                data-email=" . $user1['email'] . "><i class='fa fa-pencil'></i>Edit</a>";

                        echo "<a href='?delete_user=$userid' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete " . $user1["first_name"] . ' ' . $user1['last_name'] . "?');\"><i class='fa fa-trash'></i>Delete</a>
                                            </td>
                                        </tr>";
                    }
                }

                    ?>
                </table>
                <div id="USERS">
                    <h3><?php echo $count?> USERS</h3>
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
    <script>
        document.querySelectorAll('.edit-btn').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();

                document.getElementById('editId').value = this.dataset.id;
                document.getElementById('editFirst').value = this.dataset.firstName;
                document.getElementById('editLast').value = this.dataset.lastName;
                document.getElementById('editEmail').value = this.dataset.email;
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