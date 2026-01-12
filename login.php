<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Login</h3>

<form method="post">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

    <div class="input-group mb-2">
        <input type="password" name="password" id="pass" class="form-control" placeholder="Password" required>
        <button type="button" class="btn btn-outline-secondary" onclick="toggle()">👁</button>
    </div>

    <button name="login" class="btn btn-primary">Login</button>
    <a href="signup.php" class="btn btn-link">Signup</a>
</form>

<?php
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($q);

    if($user && password_verify($pass,$user['password'])){
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "<p class='text-danger'>Invalid Login</p>";
    }
}
?>

<script>
function toggle(){
    let p=document.getElementById("pass");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
