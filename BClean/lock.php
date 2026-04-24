<?php
include "config.php";

if (!isset($_SESSION['user'])) {
    echo "<script>
        alert('Please login first');
        window.location.href = 'login.php';
    </script>";
    exit();
}
?>