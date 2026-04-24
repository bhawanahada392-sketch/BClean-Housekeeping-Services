<?php
include "lock.php";


if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if ($name == "" || $email == "" || $message == "") {
        $msg = "Fill all fields";
    } else {
        mysqli_query($conn, "INSERT INTO contacts (name,email,message)
        VALUES ('$name','$email','$message')");
        $msg = "Message sent";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>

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

<h2>Contact Us</h2>

<?php if(isset($msg)) echo $msg; ?>

<form method="post">
Name:<br><input type="text" name="name"><br><br>
Email:<br><input type="text" name="email"><br><br>
Message:<br><textarea name="message"></textarea><br><br>
<input type="submit" name="submit" value="Send">
</form>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>
