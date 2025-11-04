<?php
    $firstname=$_POST["firstname"];
    $lastname=$_POST["lastname"];
    $email=$_POST["email"];
    $password=$_POST["password"];
    $phonenumber=$_POST["phonenumber"];
    $conn = new mysqli('localhost', 'root', '', 'php_project');

    if ($conn->connect_error) {
        die('Connection failed: '. $conn->connect_error);
    }
    else{
        $stmt = $conn->prepare("insert into readers(firstname, lastname, email, password, phonenumber) values(?,?,?,?,?)");
        $stmt->bind_param("ssssi",$firstname,$lastname,$email,$password,$phonenumber);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        echo '<script>
            window.location.href="php_project.php"
            </script>';
    }
?>