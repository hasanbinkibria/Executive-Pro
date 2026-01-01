<!DOCTYPE html>
<html>
<head>
    <title>Login | ExecutivePro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f2f5;">
    <div style="background:white; padding:40px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:350px;">
        <h2 style="text-align:center;">ExecutivePro</h2>
        <form action="auth/login_process.php" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
            
            <label>Password</label>
            <input type="password" name="password" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
            
            <button type="submit" name="login" style="width:100%; padding:10px; background:#2c3e50; color:white; border:none; cursor:pointer; margin-top:10px;">Login</button>
        </form>
    </div>
</body>
</html>