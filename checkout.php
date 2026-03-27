<?php
include('auth/ScrHome.php'); // Fixed include path back to auth directory

// Simulate a checkout process by simply clearing the session variable
$order_total = 0;
$items_count = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $order_total += $item['price'] * $item['quantity'];
        $items_count += $item['quantity'];
    }
    // "Store cart items without database until checkout" 
    // Usually here you would loop through $_SESSION['cart'] and INSERT INTO tblOrders / tblOrderDetails
    
    // Clear the cart after checkout
    unset($_SESSION['cart']); 
} else {
    // If cart is empty, redirect back
    header('Location: cart.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout Success</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/checkout.css">
</head>
<body class="page-padding">
    <div class="main-container">
        <div class="nav">
            <div>👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</div>
            <div>
                <a href="home.php">Home Dashboard</a>
                <a href="products.php">🛒 Shop Products</a>
                <a href="auth/signout.php">Sign Out</a>
            </div>
        </div>

        <div class="success-card">
            <div class="success-icon">✅</div>
            <h2>Payment Successful!</h2>
            <p>Thank you for your purchase. Your order has been placed.</p>
            
            <div class="order-summary">
                <p style="margin: 0; color: #94a3b8;">You ordered <strong style="color: #60a5fa;"><?php echo $items_count; ?> item(s)</strong> for a total of</p>
                <div style="font-size: 32px; font-weight: 700; color: #34d399; margin-top: 8px;">
                    $<?php echo number_format($order_total, 2); ?>
                </div>
            </div>
            
            <p style="font-size: 14px; margin-bottom: 30px;">Your session cart has now been safely cleared.</p>
            
            <a href="products.php" class="return-btn">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
