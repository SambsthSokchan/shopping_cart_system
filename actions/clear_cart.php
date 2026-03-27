<?php
include('../auth/ScrHome.php');

// Unset the entire cart array
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

// Redirect back to the cart page
header('Location: ../cart.php');
exit();
?>
