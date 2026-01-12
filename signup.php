<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Signup</h3>

<form method="post">
    <input name="first_name" class="form-control mb-2" placeholder="First Name" required>
    <input name="last_name" class="form-control mb-2" placeholder="Last Name" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="date" name="dob" class="form-control mb-2">

    <div class="input-group mb-2">
        <input type="password" name="password" id="p1" class="form-control" placeholder="Password" required>
        <button type="button" class="btn btn-outline-secondary" onclick="toggle1()">👁</button>
    </div>

    <div class="input-group mb-2">
        <input type="password" name="cpassword" id="p2" class="form-control" placeholder="Confirm Password" required>
        <button type="button" class="btn btn-outline-secondary" onclick="toggle2()">👁</button>
    </div>

    <button name="signup" class="btn btn-success">Signup</button>
    <a href="login.php" class="btn btn-danger">Cancel</a>
</form>

<?php
if(isset($_POST['signup'])){
    if($_POST['password'] != $_POST['cpassword']){
        echo "<p class='text-danger'>Password mismatch</p>";
    } else {
        $email = $_POST['email'];
        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check)>0){
            echo "<p class='text-danger'>Email already exists</p>";
        } else {
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            mysqli_query($conn,"INSERT INTO users(first_name,last_name,email,dob,password)
            VALUES('{$_POST['first_name']}','{$_POST['last_name']}','$email','{$_POST['dob']}','$pass')");
            header("Location: login.php");
        }
    }
}
?>

<script>
function toggle1(){ document.getElementById("p1").type = 
document.getElementById("p1").type === "password" ? "text" : "password"; }
function toggle2(){ document.getElementById("p2").type = 
document.getElementById("p2").type === "password" ? "text" : "password"; }
</script>

</body>
</html>
