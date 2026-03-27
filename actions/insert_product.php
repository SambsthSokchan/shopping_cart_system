<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include ('../auth/ScrHome.php'); // Protect action route
    include ('../config/conDB.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pName = isset($_POST["txtName"]) ? $_POST["txtName"] : '';
        $pPrice = isset($_POST["txtPrice"]) ? $_POST["txtPrice"] : '';
     } else {
         header('Location: ../products.php');
         exit();
     }

     if(trim($pName) == "" || trim($pPrice) == "") {
         die("<h3>Error!</h3><p>Product Name and Price cannot be empty.</p><a href='../add_product.php'>Go Back</a>");
     }

     // Handle the image upload if provided
     $imageName = "";
     if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
         $imageTmpPath = $_FILES['productImage']['tmp_name'];
         $imageOriginalName = basename($_FILES['productImage']['name']);
         
         // Generate a unique filename to prevent overwriting
         $imageExtension = pathinfo($imageOriginalName, PATHINFO_EXTENSION);
         $imageName = uniqid('prod_') . '.' . $imageExtension;
         
         // Move to uploads folder
         $dest_path = '../uploads/' . $imageName;
         if(!move_uploaded_file($imageTmpPath, $dest_path)) {
             $imageName = ""; // reset if upload failed
         }
     }

    // Insert product into database
    $queryInsert = "INSERT INTO tblProducts (name, price, image) VALUES ('$pName', '$pPrice', '$imageName')";
    
    $rw = mysqli_query($dbCon, $queryInsert);

    if (!$rw) {
        die("<h3>Database Error!</h3><p>" . mysqli_error($dbCon) . "</p><a href='../add_product.php'>Go Back</a>");
    }

    $dbCon->close();  

    // Redirect to add_product with success switch so they can add another
    header('location:../add_product.php?success=1');
    exit();
?>
