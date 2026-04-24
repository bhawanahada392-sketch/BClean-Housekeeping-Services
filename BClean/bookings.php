<?php
include "lock.php";

if (isset($_POST['submit_booking'])) {

    $booking_name = $_SESSION['user'];
    $booking_user_email = isset($_SESSION['email']) ? $_SESSION['email'] : "";
    $booking_phone = $_POST['booking_phone'];
    $booking_address = $_POST['booking_address'];
    $booking_service = $_POST['booking_service'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    if ($booking_phone == "" || $booking_address == "" || $booking_service == "" || $booking_date == "" || $booking_time == "") {
        $booking_error = "Please fill all fields";
    } 
    else if ($booking_date < date("Y-m-d")) {
        $booking_error = "You cannot book for a past date";
    } 
    else if ($booking_time < "09:00" || $booking_time > "18:00") {
        $booking_error = "Booking time must be between 09:00 and 18:00";
    } 
    else {

        $sql = "INSERT INTO bookings (name, user_email, phone, address, service, booking_date, booking_time)
                VALUES ('$booking_name', '$booking_user_email', '$booking_phone', '$booking_address', '$booking_service', '$booking_date', '$booking_time')";

        if (mysqli_query($conn, $sql)) {
            $booking_success = "Booking successful! Waiting for admin confirmation.";
        } else {
            $booking_error = "Error in booking";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book a Service</title>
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

<h2>Book a Service</h2>

<?php
if (isset($booking_error)) {
    echo "<div class='error-box'>$booking_error</div>";
}

if (isset($booking_success)) {
    echo "<div class='success-box'>$booking_success</div>";
}
?>

<form method="post">

Full Name:<br>
<input type="text" name="booking_name" required><br><br>
Phone:<br>
<input type="text" name="booking_phone" required><br><br>

Address:<br>
<input type="text" name="booking_address" required><br><br>

Service:<br>
<select name="booking_service" required>
<option value="">Select Service</option>

<?php
$result = mysqli_query($conn, "SELECT * FROM services");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value='".$row['service_name']."'>".$row['service_name']."</option>";
}
?>

</select><br><br>

Date:<br>
<input type="date" name="booking_date" required><br><br>

Time:<br>
<input type="time" name="booking_time" required><br><br>

<input type="submit" name="submit_booking" value="Book Service">

</form>

<br>
<a href="index.php">Back to Home</a>

</div>
</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>


</body>
</html>