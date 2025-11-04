<?php
    $username=$_POST["username"];
    $password=$_POST["password"];
    $query = "SELECT *FROM login WHERE username='$username' AND password='$password'";

    $result = $conn->query($query);
    if($result->num_rows != 1){
        echo '<script>
            window.location.href = "login.php";
            alert("Login failed. Invalid username or password");
        </script>';
    }
?>