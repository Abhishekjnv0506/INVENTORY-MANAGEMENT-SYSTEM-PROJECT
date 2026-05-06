<?php
session_start();
include('DATABASE/connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <title>LOGIN</title>
        <link rel="stylesheet" href="CSS/mystyle.CSS">
        <script src="https://kit.fontawesome.com/71d6d8f6e9.js"
            crossorigin="anonymous"></script>
</head>
<body>
    <div class="backgroundimage">
         <img src="../IMSProject/IMG/background.jpeg" height="100%px"  width="100%">
         <div class="layer2">

         </div>
         <div class="INVENTORY">
            <h1>IMS</h1>
            <h2>INVENTORY MANAGEMENT SYSTEM</h2>
         </div>
         <div class="layer3"></div>
         <form class="Login" action="database/login.php" method="post">
            <label for="username">USERNAME</label><br><br>
            <input type="email" id="username" name="username" placeholder="username"><br><br><br>
            <label for="password">PASSWORD</label><br><br>
            <input type="password" id="password"  name="PWD" placeholder="password"><br><br>
            <input id="Login2" type="submit" value="Submit">
         </form>
         
    </div>
</body>
</html>