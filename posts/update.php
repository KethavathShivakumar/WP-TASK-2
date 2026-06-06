<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

$message = "";

if(isset($_POST['update'])){

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $update_sql =
        "UPDATE posts
         SET title = ?, content = ?
         WHERE id = ?";

    $update_stmt =
        mysqli_prepare($conn, $update_sql);

    mysqli_stmt_bind_param(
        $update_stmt,
        "ssi",
        $title,
        $content,
        $id
    );

    if(mysqli_stmt_execute($update_stmt)){
        $message = "Post Updated Successfully!";
    }else{
        $message = "Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">

<h2>Edit Post</h2>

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
        value="<?php echo $post['title']; ?>"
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
    ><?php echo $post['content']; ?></textarea>

    <br><br>

    <button
        type="submit"
        name="update"
    >
        Update Post
    </button>

</form>

<br>

<a href="read.php">
    Back to Posts
</a>
</div>
</body>
</html>