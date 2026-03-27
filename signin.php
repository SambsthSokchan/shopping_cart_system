<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/signin.css">
</head>
<body class="page-center">
    <div class="login-container">
        <div class="login-header">
            <h2>Welcome Back</h2>
            <p>Please enter your details to sign in.</p>
        </div>

        <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 24px; text-align: center; font-weight: 500; font-size: 14px;">
                Account created successfully! Please sign in.
            </div>
        <?php endif; ?>
        
        <form name="frmSignIn" action="auth/ScrSignIn.php" method="Post">
            <div class="input-group">
                <label for="txtUName">Username</label>
                <input type="text" id="txtUName" name="txtUName" placeholder="Enter your username" required autocomplete="off">
            </div>
            
            <div class="input-group">
                <label for="txtPw">Password</label>
                <!-- Changed type to "password" for better security display while maintaining the same name -->
                <input type="password" id="txtPw" name="txtPw" placeholder="Enter your password" required>
            </div>
            
            <input type="submit" name="btnSubmit" class="submit-btn" value="Sign In">
            
            <div style="text-align: center; margin-top: 24px;">
                <p style="color: #94a3b8; font-size: 14px; margin-bottom: 12px;">Don't have an account?</p>
                <a href="signup.php" class="secondary-btn" style="margin-top: 0;">Create an Account</a>
            </div>
        </form>
    </div>
</body>
</html>
