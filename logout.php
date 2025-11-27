<?php
session_start();
unset($_SESSION['email']);
unset($_SESSION['user']);
unset($_SESSION['name']);
echo "<script>window.location.assign('user_login.php?msg=logout successfully')</script>";
?>