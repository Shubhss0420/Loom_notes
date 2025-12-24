<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit;
}

if(isset($_POST['title']) && isset($_POST['content'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO notes(user_id, note_title, note_content) VALUES('$uid','$title','$content')");
}

header("Location: dashboard.php");
?>
