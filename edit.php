delete<?php
include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Edit User</h3>

<form method="post">
    <input type="text" name="first_name" class="form-control mb-2"
           value="<?= $user['first_name']; ?>" required>

    <input type="text" name="last_name" class="form-control mb-2"
           value="<?= $user['last_name']; ?>" required>

    <input type="email" name="email" class="form-control mb-2"
           value="<?= $user['email']; ?>" required>

    <input type="date" name="dob" class="form-control mb-2"
           value="<?= $user['dob']; ?>">

    <button name="update" class="btn btn-success">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE users SET
        first_name='{$_POST['first_name']}',
        last_name='{$_POST['last_name']}',
        email='{$_POST['email']}',
        dob='{$_POST['dob']}'
        WHERE id=$id
    ");
    header("Location: dashboard.php");
}
?>

</body>
</html>
