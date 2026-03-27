<?php
// Must protect the page by checking session first 
include('auth/ScrHome.php');
include('config/conDB.php');

$query = "SELECT * FROM tblProducts";
$result = mysqli_query($dbCon, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products List</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/products.css">
</head>
<body class="page-padding">
    <div class="main-container">
        <div class="nav">
            <div>👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</div>
            <div>
                <a href="home.php">Home Dashboard</a>
                <a href="cart.php">🛒 Cart (<?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>)</a>
                <a href="auth/signout.php">Sign Out</a>
            </div>
        </div>

        <div style="position: relative; text-align: center; margin-bottom: 40px;">
            <h2 style="margin-bottom: 0;">Available Products</h2>
            <a href="add_product.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39); transition: all 0.3s;">+ Add New Product</a>
        </div>
        
        <?php if($result && mysqli_num_rows($result) > 0): ?>
        <div class="products-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="product">
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="edit-btn" title="Edit Product">✏️</a>
                    <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                        <div class="product-img-wrapper">
                            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-img">
                        </div>
                    <?php else: ?>
                        <div class="product-img-wrapper product-placeholder">
                            <span style="font-size: 32px; margin-bottom: 8px;">📷</span>
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p>$<?php echo htmlspecialchars($row['price']); ?></p>
                    <form action="actions/add_to_cart.php" method="POST" style="display: flex; align-items: center;">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        
                        <div class="qty-wrapper">
                            <button type="button" class="qty-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                            <input type="number" name="quantity" value="1" min="1">
                            <button type="button" class="qty-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                        </div>

                        <input type="submit" value="Add to Cart">
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
            <p style="text-align: center; color: #94a3b8; font-size: 18px; padding: 40px;">No products found in the database. Add items to the <code>tblProducts</code> table.</p>
        <?php endif; ?>
    </div>
</body>
</html>
