<?php include('auth/ScrHome.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body class="page-padding">
    <div class="main-container">
        <div class="nav">
        <div>👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</div>
        <div>
            <a href="home.php">Home Dashboard</a>
            <a href="products.php">🛒 Shop Products</a>
            <a href="cart.php">🛒 Cart (<?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>)</a>
            <a href="auth/signout.php">Sign Out</a>
        </div>
    </div>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">
            <h1 class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
            <p style="color: #94a3b8; margin-bottom: 40px;">You are securely signed in.</p>
            
            <a href="products.php" class="action-btn">🛒 Browse Products</a>
            <a href="auth/signout.php" class="action-btn logout-btn">Sign Out</a>
        </div>
    </div>
    </div>
</body>
</html>
