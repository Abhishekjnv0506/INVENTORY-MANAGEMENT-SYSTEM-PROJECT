<?php
include 'connection.php';
       session_start();
        $supplier_name = $_POST["sname"];
        $supplier_location = $_POST["slocation"];
        $email = $_POST["email"];
        $created_at = date("Y-m-d H:i:s");
        $updated_at = date("Y-m-d H:i:s");
        
        //insert into table//
        $sql = "INSERT INTO supplier(supplier_name, supplier_location, email,created_at,updated_at) 
        VALUES ('$supplier_name' , '$supplier_location' , '$email','$created_at','$updated_at')";
        echo $sql;
    
        if($conn->query(query: $sql) === TRUE){
            $_SESSION['error'] ="Record inserted successfully";
        }
        else{
            $_SESSION['error'] = $conn->error;
        }

        header("Location:../supplier-add.php");
        exit();
?>