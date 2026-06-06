<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

$message = "";

if(isset($_POST['create'])){

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $sql = "INSERT INTO posts(title, content) VALUES(?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if($stmt){

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $title,
            $content
        );

        if(mysqli_stmt_execute($stmt)){
            $message = "Post created successfully!";
        }else{
            $message = "Error creating post.";
        }
    }else{
        die("Prepare Failed: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>Create New Post</h2>

<?php
if(!empty($message)){
    echo "<p>$message</p>";
}
?>

<form method="POST">

    <label>Title</label>
    <br>
    <input
        type="text"
        name="title"
        required
    >

    <br><br>

    <label>Content</label>
    <br>
    <textarea
        name="content"
        rows="6"
        cols="40"
        required
    ></textarea>

    <br><br>

    <button
        type="submit"
        name="create"
    >
        Create Post
    </button>

</form>

<br>

<a href="../dashboard.php">
    Back to Dashboard
</a>
</div>
</body>
</html>
