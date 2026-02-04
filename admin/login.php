
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <div class="page">
        <div class="login-card">
            <h2>Welcome Back</h2>
            <p class="subtitle">Login to continue</p>
            <form method="post" action="../config/functions.php" >
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </div>
</body>

</html>