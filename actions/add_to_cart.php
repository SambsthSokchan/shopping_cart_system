<?php
// Session protection
include('../auth/ScrHome.php');
include('../config/conDB.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Fetch product details from DB
    $query = "SELECT * FROM tblProducts WHERE id = " . $product_id;
    $result = mysqli_query($dbCon, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // Output of Case Study 4: Using $_SESSION directly to store items
        // Check if item already exists in cart, just increase quantity
        $found = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id) {
                $_SESSION['cart'][$key]['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        // If not found, add it as a new array element directly to session
        if (!$found) {
            $_SESSION['cart'][] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'quantity' => $quantity
            );
        }
    }
}

// Redirect back to products page
header('Location: ../products.php');
exit();
?>
