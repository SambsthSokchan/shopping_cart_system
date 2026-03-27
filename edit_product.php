<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include ('auth/ScrHome.php');
    include ('config/conDB.php');
    
    // Check if ID is provided
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('Location: products.php');
        exit();
    }
    
    $product_id = intval($_GET['id']);
    
    // Fetch product details
    $query = "SELECT * FROM tblProducts WHERE id = $product_id";
    $result = mysqli_query($dbCon, $query);
    
    if (!$result || mysqli_num_rows($result) == 0) {
        die("<h3>Error!</h3><p>Product not found.</p><a href='products.php'>Go Back</a>");
    }
    
    $product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/signin.css"> <!-- Reusing form styles -->
</head>
<body class="page-center">
    <div class="login-container">
        <div class="login-header">
            <h2>Edit Product</h2>
            <p>Update the details for <strong><?php echo htmlspecialchars($product['name']); ?></strong>.</p>
        </div>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 12px; border-radius: 8px; margin-bottom: 24px; text-align: center; font-weight: 500; font-size: 14px;">
                Product updated successfully!
            </div>
        <?php endif; ?>

        <form name="frmEditProduct" action="actions/update_product.php" method="Post" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">
            
            <div class="input-group">
                <label for="txtName">Product Name</label>
                <input type="text" id="txtName" name="txtName" value="<?php echo htmlspecialchars($product['name']); ?>" required autocomplete="off">
            </div>
            
            <div class="input-group">
                <label for="txtPrice">Price ($)</label>
                <input type="number" step="0.01" id="txtPrice" name="txtPrice" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>

            <div class="input-group">
                <label for="productImage">Replace Image (Optional)</label>
                <?php if (!empty($product['image']) && file_exists("uploads/" . $product['image'])): ?>
                    <div style="margin-bottom: 12px; position: relative; display: inline-block;" id="imagePreviewContainer">
                        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" style="width: 100px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                        <button type="button" onclick="removeImagePreview()" style="position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; font-weight: bold; font-size: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4); transition: transform 0.2s;" title="Remove Image" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">×</button>
                    </div>
                <?php endif; ?>
                <input type="hidden" name="remove_image" id="removeImage" value="0">
                <input type="file" id="productImage" name="productImage" accept="image/*" style="padding: 10px; background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; width: 100%; color: #94a3b8; cursor: pointer;">
                <p style="font-size: 12px; color: #64748b; margin-top: 8px;">Leave this blank to keep the current image.</p>
            </div>
            
            <input type="submit" name="btnSubmit" class="submit-btn" value="Update Product" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);">
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="products.php" class="secondary-btn">← Back to Products</a>
            </div>
        </form>

        <script>
            function removeImagePreview() {
                var container = document.getElementById('imagePreviewContainer');
                if (container) {
                    container.style.display = 'none';
                    document.getElementById('removeImage').value = '1';
                }
            }
        </script>
    </div>
</body>
</html>
