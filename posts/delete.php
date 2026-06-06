<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM posts WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $id
    );

    mysqli_stmt_execute($stmt);
}

header("Location: read.php");
exit();
?>