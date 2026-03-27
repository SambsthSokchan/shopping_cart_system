<?php
// Session protection
include('auth/ScrHome.php'); // Updated path

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/cart.css">
</head>
<body class="page-padding">
    <div class="main-container">
        <div class="nav">
            <div>👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</div>
            <div>
                <a href="home.php">Home Dashboard</a>
                <a href="products.php">🛒 Shop More Products</a>
                <a href="auth/signout.php">Sign Out</a>
            </div>
        </div>

        <h2>Your Shopping Cart</h2>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="cart-container empty-cart">
                <div style="font-size: 48px; margin-bottom: 20px;">🛍️</div>
                <p>Your cart is currently empty.</p>
                <br>
                <a href="products.php" style="color: #8b5cf6; text-decoration: none; font-weight: 600;">Browse Products →</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                            <?php 
                                $subtotal = $item['price'] * $item['quantity']; 
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td style="font-weight: 600; color: #f8fafc;"><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <span style="background: rgba(255,255,255,0.1); padding: 4px 12px; border-radius: 6px;">
                                        <?php echo $item['quantity']; ?>
                                    </span>
                                </td>
                                <td style="color: #60a5fa; font-weight: 500;">$<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <form action="actions/remove_from_cart.php" method="POST" style="margin:0;">
                                        <input type="hidden" name="cart_index" value="<?php echo $index; ?>">
                                        <input type="submit" value="Remove" class="remove-btn">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <tr class="total-row">
                            <td colspan="3" style="text-align:right; padding-right: 20px;">Total:</td>
                            <td colspan="2" style="background: linear-gradient(to right, #60a5fa, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                $<?php echo number_format($total, 2); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="cart-actions">
                <form action="actions/clear_cart.php" method="POST">
                    <input type="submit" value="Clear Cart" class="clear-btn" onclick="return confirm('Are you sure you want to empty your cart?');">
                </form>
                <form action="checkout.php" method="POST">
                    <input type="submit" value="Proceed to Secure Checkout →" class="checkout-btn">
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
