<?php
// Start session if needed
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Heli</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { max-width: 400px; margin: 80px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0 16px 0; border: 1px solid #ccc; border-radius: 4px;}
        button { width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer;}
        button.signup { background: #28a745; margin-top: 10px;}
        .error { color: red; margin-bottom: 10px;}
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php
        // Display error message if set
        if (isset($_SESSION['login_error'])) {
            echo '<div class="error">'.$_SESSION['login_error'].'</div>';
            unset($_SESSION['login_error']);
        }
        ?>
        <form method="post" action="login_process.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <form method="get" action="signup.php">
            <button type="submit" class="signup">Sign Up</button>
        </form>
    </div>
</body>
</html>