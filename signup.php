<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/signin.css"> <!-- Reusing login form styles -->
</head>
<body class="page-center">
    <div class="login-container">
        <div class="login-header">
            <h2>Create Account</h2>
            <p>Please enter details to set up your new account.</p>
        </div>
        
        <form name="frmSignUp" action="auth/ScrSignUp.php" method="Post">
            <div class="input-group">
                <label for="txtUName">New Username</label>
                <input type="text" id="txtUName" name="txtUName" placeholder="Choose a username" required autocomplete="off">
            </div>
            
            <div class="input-group">
                <label for="txtPw">New Password</label>
                <input type="password" id="txtPw" name="txtPw" placeholder="Choose a secure password" required>
            </div>
            
            <input type="submit" name="btnSubmit" class="submit-btn" value="Register Now" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39);">
            
            <div style="text-align: center; margin-top: 20px;">
                <p style="color: #94a3b8; font-size: 14px;">Already have an account?</p>
            </div>
            <a href="signin.php" class="secondary-btn">Sign In Instead</a>
        </form>
    </div>
</body>
</html>
