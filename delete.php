<?php
session_start();
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }
require_once 'ketnoi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($con, "DELETE FROM bang_gear WHERE id=$id");
}
header("Location: read.php");
?>