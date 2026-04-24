<?php
session_start();

session_unset();
session_destroy();
?>

<script>
    alert("Logged out successfully");
    window.location.href = "login.php";
</script>