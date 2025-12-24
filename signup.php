<?php
session_start();
include "php/db.php";

// Handle signup form submission
if(isset($_POST['username']) && isset($_POST['password'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $error = "Username already taken!";
    } else {
        mysqli_query($conn, "INSERT INTO users(username, password) VALUES('$username', '$password')");
        $success = "Sign up successful! You can now log in.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>LOOM Sign Up</title>
    <style>
        body {
            background: linear-gradient(135deg, #FFB6C1, #FF69B4);
            font-family: 'Comic Sans MS', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signup-box {
            background: #FFF0F5;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 3px 3px 15px #FFC0CB;
            width: 300px;
            text-align: center;
        }
        h2 {
            color: #FF1493;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #FFB6C1;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #FF1493;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            margin-bottom: 10px;
        }
        .login-link {
            margin-top: 10px;
            display: block;
            color: #FF1493;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>LOOM Sign Up</h2>
        <?php 
        if(isset($error)) { echo "<div class='error'>$error</div>"; }
        if(isset($success)) { echo "<div class='success'>$success</div>"; }
        ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
        <a href="index.php" class="login-link">Already have an account? Login</a>
    </div>
</body>
</html>
