<?php
session_start();
include "php/db.php";

// Handle login form submission
if(isset($_POST['username']) && isset($_POST['password'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>LOOM Login</title>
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
        .login-box {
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
        .signup-link {
            margin-top: 10px;
            display: block;
            color: #FF1493;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>LOOM Login</h2>
        <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="signup.php" class="signup-link">Don't have an account? Sign Up</a>
    </div>
</body>
</html>
