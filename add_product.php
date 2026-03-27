<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/signin.css"> <!-- Reusing form styles -->
</head>
<body class="page-center">
    <div class="login-container">
        <div class="login-header">
            <h2>Add New Product</h2>
            <p>Enter the details for the new product.</p>
        </div>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 24px; text-align: center; font-weight: 500; font-size: 14px;">
                Product added successfully!
            </div>
        <?php endif; ?>

        <form name="frmAddProduct" action="actions/insert_product.php" method="Post" enctype="multipart/form-data">
            <div class="input-group">
                <label for="txtName">Product Name</label>
                <input type="text" id="txtName" name="txtName" placeholder="e.g. Mechanical Keyboard" required autocomplete="off">
            </div>
            
            <div class="input-group">
                <label for="txtPrice">Price ($)</label>
                <input type="number" step="0.01" id="txtPrice" name="txtPrice" placeholder="e.g. 149.99" required>
            </div>

            <div class="input-group">
                <label for="productImage">Product Image (Optional)</label>
                <input type="file" id="productImage" name="productImage" accept="image/*" style="padding: 10px; background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; width: 100%; color: #94a3b8; cursor: pointer;">
            </div>
            
            <input type="submit" name="btnSubmit" class="submit-btn" value="Save Product" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.39);">
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="products.php" class="secondary-btn">← Back to Products</a>
            </div>
        </form>
    </div>
</body>
</html>
