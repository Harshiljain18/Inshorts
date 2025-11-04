<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'php_project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM readers WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

$stmt2 = $conn->prepare("SELECT * FROM writers WHERE email = ? AND password = ?");
$stmt2->bind_param("ss", $email, $password);
$stmt2->execute();
$result2 = $stmt2->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user'] = $user['email'];
    $_SESSION['name'] = trim($user['firstname']);
    header("Location: readers.php");
}
else if($result2->num_rows === 1) {
    $user = $result2->fetch_assoc();
    $_SESSION['user'] = $user['email'];
    $_SESSION['name'] = trim($user['firstname']);
    header("Location: writers.php");
}
else{
    echo "<script>alert('Invalid email or password'); window.location.href='login.php';</script>";
}

$stmt->close();
$conn->close();
?>
