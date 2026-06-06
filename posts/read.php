
<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Posts</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<h2>All Blog Posts</h2>

<a href="create.php">Create New Post</a>
<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['title']; ?></td>

    <td><?php echo $row['content']; ?></td>

    <td><?php echo $row['created_at']; ?></td>

    <td>
    <a href="update.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>

       <a
      href="delete.php?id=<?php echo $row['id']; ?>"
      onclick="return confirm('Are you sure you want to delete this post?')"
    >
        Delete
    </a>
    </td>
    
</tr>

<?php } ?>

</table>

<br>

<a href="../dashboard.php">
    Back to Dashboard
</a>
</div>

</body>
</html>