<?php
require_once __DIR__ . '/../config/db.php';

if(isset($_POST['register'])){

    if(!isset($conn) || !$conn){
        die("Database connection failed.");
    }

    $username = trim($_POST['username']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users(username,password)
            VALUES(?,?)";

    $stmt = mysqli_prepare($conn, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    }

    if($stmt && mysqli_stmt_execute($stmt)){
        echo "Registration Successful!";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
    <title>Login</title>
</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

    <input type="text"
           name="username"
           placeholder="Username"
           required>

    <input type="password"
           name="password"
           placeholder="Password"
           required>

    <button type="submit" name="login">
        Login
    </button>

</form>

</div>
</body>
