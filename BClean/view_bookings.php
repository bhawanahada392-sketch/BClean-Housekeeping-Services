<?php
include "config.php";

if (!isset($_SESSION['user'])) {
    echo "Please login first";
    exit();
}

if ($_SESSION['role'] == "admin" && isset($_POST['confirm_booking'])) {
    $id = $_POST['booking_id'];
    mysqli_query($conn, "UPDATE bookings SET status='Confirmed' WHERE id=$id");
    echo "Booking confirmed";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Bookings</title>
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

<h2>
<?php
if ($_SESSION['role'] == "admin") {
    echo "All Bookings";
} else {
    echo "My Bookings";
}
?>
</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>

<?php
if ($_SESSION['role'] == "admin") {
    echo "<th>Action</th>";
}
?>
</tr>

<?php

if ($_SESSION['role'] == "admin") {
    $result = mysqli_query($conn, "SELECT * FROM bookings");
} else {
    $email = $_SESSION['email'];
    $result = mysqli_query($conn, "SELECT * FROM bookings WHERE user_email='$email'");
}

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['service']; ?></td>
<td><?php echo $row['booking_date']; ?></td>
<td><?php echo $row['booking_time']; ?></td>
<td><?php echo $row['status']; ?></td>

<?php if ($_SESSION['role'] == "admin") { ?>
<td>

<?php if ($row['status'] == "Confirmed") { ?>
Already confirmed
<?php } else { ?>

<form method="post">
<input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
<input type="submit" name="confirm_booking" value="Confirm">
</form>

<?php } ?>

</td>
<?php } ?>

</tr>

<?php } ?>

</table>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>