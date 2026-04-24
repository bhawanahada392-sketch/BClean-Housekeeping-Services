<?php
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>B-Clean Housekeeping Services Platform</title>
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
<h2>Welcome</h2>

<p>
BClean helps you book cleaning services easily.<br>
Working Hours: 9:00 AM to 6:00 PM<br>
Contact: 7850967371
</p>

<?php
if (isset($_SESSION['user']) && $_SESSION['role'] == "admin") {
    echo '<a href="view_bookings.php">View Bookings</a>';
} else {
    echo '<a href="booking.php">Book a Service</a>';
}
?>
</div>

<div class="section">
<h2>Our Services</h2>

<?php
$result = mysqli_query($conn, "SELECT * FROM services");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><b>".$row['service_name']."</b> - ".$row['price']."</p>";
}
?>
</div>


<div class="section">
<h2>How It Works</h2>

<p>1. Register and login</p>
<p>2. Select service and time</p>
<p>3. Wait for confirmation</p>

</div>

    <div class="section">
        <h2>Clean Space Inspiration</h2>
        <div class="gallery">
            <img src="https://blog.75services.com/wp-content/uploads/2024/01/inst-3.jpg" alt="sofa cleaning">
            <img src="https://www.dirtblastercleaningservices.com/wp-content/uploads/2021/05/Bungalow-Cleaning-Services-Pune.jpg" alt="house cleaning">
            <img src="https://swiftsecuritas.in/wp-content/uploads/2019/10/house_keeping-1.jpg" alt="tidying the room">
        </div>
    </div>

</div>

<div class="footer">
    <p>. ݁₊ ⊹ . ݁˖ . ݁B-Clean Housekeeping Services Platform. ݁₊ ⊹ . ݁˖ . ݁</p>
</div>

</body>
</html>
