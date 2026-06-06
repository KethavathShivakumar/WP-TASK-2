<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome <?php echo $_SESSION['username']; ?></h1>

    <p>Blog Management System</p>

    <a href="posts/create.php">
        <button>Create Post</button>
    </a>

    <br><br>

    <a href="posts/read.php">
        <button>View Posts</button>
    </a>

    <br><br>

    <a href="auth/logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>