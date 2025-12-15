<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /project1/login.php");
    exit();
}
?>