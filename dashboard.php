<?php
include 'config.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<div class="d-flex justify-content-between">
<h4>Welcome, <?= $_SESSION['user']['first_name']; ?></h4>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<table class="table table-bordered mt-3">
<tr>
<th>First Name</th><th>Last Name</th><th>Email</th><th>DOB</th><th>Action</th>
</tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM users");
while($row = mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $row['first_name']; ?></td>
<td><?= $row['last_name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['dob']; ?></td>
<td>
<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>

</body>
</html>
