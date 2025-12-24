<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit;
}

if(isset($_POST['theme_color']) || isset($_POST['theme_image'])){
    $uid = $_SESSION['user_id'];
    $color = $_POST['theme_color'] ?? '#FFF0F5';
    $image = $_POST['theme_image'] ?? '';

    // Insert new theme for user
    mysqli_query($conn, "INSERT INTO themes(user_id, theme_color, theme_image) VALUES('$uid','$color','$image')");
}

header("Location: dashboard.php");
?>
