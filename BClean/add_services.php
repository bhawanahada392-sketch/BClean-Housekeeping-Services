<?php
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['role'] != "admin") {
    echo "Access Denied";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Service</title>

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

<h2>Add Service</h2>

<form method="post">
Service Name:<br>
<input type="text" name="service_name" required><br><br>
Price of Service:<br>
<input type="text" name="price" required><br><br>
<input type="submit" name="add" value="Add Service">
</form>

<?php
if(isset($_POST['add'])){
    $service = $_POST['service_name'];
    $price = $_POST['price'];

    if ($service == "" || $price == "") {
        echo "Please fill all fields";
    } else {
        mysqli_query($conn, "INSERT INTO services (service_name, price) VALUES ('$service', '$price')");
        echo "Service Added";
    }
}
?>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>
