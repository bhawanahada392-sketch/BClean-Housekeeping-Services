<div class="navbar">

<a href="index.php">Home</a>

<?php
if (isset($_SESSION['user'])) {

    if ($_SESSION['role'] == "admin") {

        echo '<a href="add_services.php">Add Service</a>';
        echo '<a href="view_services.php">View Services</a>';
        echo '<a href="view_bookings.php">View Bookings</a>';
        echo '<a href="view_contacts.php">View Contacts</a>';
        echo '<a href="view_users.php">View Users</a>';
        echo '<a href="logout.php">Logout</a>';

    } else {

        echo '<a href="bookings.php">Book a Service</a>';
        echo '<a href="contact.php">Contact Us</a>';
        echo '<a href="view_bookings.php">My Bookings</a>';
        echo '<a href="logout.php">Logout</a>';
    }

} else {

    echo '<a href="bookings.php">Book a Service</a>';
    echo '<a href="contact.php">Contact Us</a>';
    echo '<a href="login.php">Login</a>';
    echo '<a href="register.php">Register</a>';
}
?>

</div>