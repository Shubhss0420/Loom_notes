<?php
session_start();
include "db.php";

if(isset($_POST['signup'])){
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  mysqli_query($conn,
  "INSERT INTO users(username,email,password)
  VALUES('$_POST[username]','$_POST[email]','$pass')");
  header("Location: ../index.php");
}

if(isset($_POST['login'])){
  $res = mysqli_query($conn,
  "SELECT * FROM users WHERE email='$_POST[email]'");
  $row = mysqli_fetch_assoc($res);

  if(password_verify($_POST['password'],$row['password'])){
    $_SESSION['user']=$row['id'];
    header("Location: ../dashboard.php");
  }
}
?>
