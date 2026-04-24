<?php
session_start();

$conn = mysqli_connect("localhost", "root", "ohfinally2628!", "bclean_db");

if (!$conn) {
    echo "Database connection failed";
}
?>
