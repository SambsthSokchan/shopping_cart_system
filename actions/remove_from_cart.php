<?php
include('../auth/ScrHome.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_index'])) {
    $index = $_POST['cart_index'];
    
    // Remove the item from the session cart
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        // Re-index array so we don't end up with gaps
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
}

header('Location: ../cart.php');
exit();
?>
