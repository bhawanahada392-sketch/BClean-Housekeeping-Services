<?php
include "config.php";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($name == "" || $email == "" || $password == "") {
        $msg = "Please fill all fields";
    } else {

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $msg = "Email already registered";
        } else {

            $role = "user";

            mysqli_query($conn, "INSERT INTO users (name,email,password,role)
            VALUES ('$name','$email','$password','$role')");

            echo "<script>
            alert('Registered successfully'); 
            window.location.href='login.php';
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="header">
    <h1>۶۟ৎB-Clean Housekeeping Services Platform۶۟ৎ</h1>
    <p>°❀⋆.ೃ࿔*:･°live in a cleaner and more welcoming space❀⋆.ೃ࿔*:･</p>
</div>

<?php include "navbar.php"; ?>

<div class="container">
<div class="section">

<h2>Register</h2>

<?php if(isset($msg)) echo "<p style='color:red;'>$msg</p>"; ?>

<form method="post">
Name:<br>
<input type="text" name="name" required><br>

Email:<br>
<input type="email" name="email" required><br>

Password:<br>
<input type="password" name="password" required><br>

<button type="submit" name="register">Register</button>
</form>

<br>
<p>Already have an account? <a href="login.php">Login here</a></p>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>
