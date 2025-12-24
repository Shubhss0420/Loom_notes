<?php
session_start();
include "php/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit;
}

if(isset($_POST['task'])){
    $task = mysqli_real_escape_string($conn, $_POST['task']);
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO tasks(user_id, task_name) VALUES('$uid','$task')");
}

header("Location: dashboard.php");
?>

