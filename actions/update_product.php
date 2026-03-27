<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include ('../auth/ScrHome.php'); // Protect action route
    include ('../config/conDB.php');
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pId = isset($_POST["product_id"]) ? intval($_POST["product_id"]) : 0;
        $pName = isset($_POST["txtName"]) ? $_POST["txtName"] : '';
        $pPrice = isset($_POST["txtPrice"]) ? $_POST["txtPrice"] : '';
        $existingImage = isset($_POST["existing_image"]) ? $_POST["existing_image"] : '';
        $removeImage = isset($_POST["remove_image"]) ? intval($_POST["remove_image"]) : 0;
     } else {
         header('Location: ../products.php');
         exit();
     }

     if($pId <= 0 || trim($pName) == "" || trim($pPrice) == "") {
         die("<h3>Error!</h3><p>Invalid data submitted.</p><a href='../edit_product.php?id=$pId'>Go Back</a>");
     }

     $finalImageName = $existingImage;

     // Process removal of existing image if requested
     if ($removeImage === 1 && !empty($existingImage)) {
         if (file_exists('../uploads/' . $existingImage)) {
             unlink('../uploads/' . $existingImage);
         }
         $finalImageName = ""; // Wipes the image from the product in DB
     }
     
     // Handle new image upload if provided
     if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
         $imageTmpPath = $_FILES['productImage']['tmp_name'];
         $imageOriginalName = basename($_FILES['productImage']['name']);
         
         $imageExtension = pathinfo($imageOriginalName, PATHINFO_EXTENSION);
         $newImageName = uniqid('prod_') . '.' . $imageExtension;
         
         $dest_path = '../uploads/' . $newImageName;
         if(move_uploaded_file($imageTmpPath, $dest_path)) {
             $finalImageName = $newImageName;
             
             // Optional: delete old image from server if it exists to cleanly save space
             if (!empty($existingImage) && file_exists('../uploads/' . $existingImage)) {
                 unlink('../uploads/' . $existingImage);
             }
         }
     }

    // Update database
    $queryUpdate = "UPDATE tblProducts SET name = '$pName', price = '$pPrice', image = '$finalImageName' WHERE id = $pId";
    
    $rw = mysqli_query($dbCon, $queryUpdate);

    if (!$rw) {
        die("<h3>Database Error!</h3><p>" . mysqli_error($dbCon) . "</p><a href='../edit_product.php?id=$pId'>Go Back</a>");
    }

    $dbCon->close();  

    // Redirect to edit_product with success switch so they know it worked
    header("location:../edit_product.php?id=$pId&success=1");
    exit();
?>
