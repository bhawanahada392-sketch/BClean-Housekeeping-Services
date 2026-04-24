<?php
include "config.php";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "admin@gmail.com" && $password == "12345") {
        $_SESSION['user'] = "Admin";
        $_SESSION['role'] = "admin";
        $_SESSION['email'] = $email;

        echo "<script>window.location.href='index.php';</script>";
    } 
    else {

        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            $_SESSION['user'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['email'] = $row['email'];

            echo "<script>window.location.href='index.php';</script>";

        } else {
            $msg = "Invalid login";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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

<h2>Login</h2>

<?php if(isset($msg)) echo "<p style='color:red;'>$msg</p>"; ?>

<form method="post">

Email:<br>
<input type="text" name="email" required><br>

Password:<br>
<input type="password" name="password" required><br>

<button type="submit" name="login">Login</button>

</form>

<br>
<p>Do not have an account? <a href="register.php">Register here</a></p>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>
