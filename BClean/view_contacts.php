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
<title>Contacts</title>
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

<h2>Contact Messages</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM contacts");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['message']}</td>
    </tr>";
}
?>

</table>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>