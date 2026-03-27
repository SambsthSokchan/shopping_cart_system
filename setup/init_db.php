<?php
$conn = mysqli_connect('localhost', 'root', '');
if (!$conn) {
    die('Could not connect: ' . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS testdb";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully\n";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "\n";
}

mysqli_select_db($conn, 'testdb');

// Create tblUsers
$sql = "CREATE TABLE IF NOT EXISTS tblUsers (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uName VARCHAR(50) NOT NULL,
    pWord VARCHAR(255) NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Table tblUsers created successfully\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}

// Insert test user (admin / admin)
$sql = "INSERT INTO tblUsers (uName, pWord) VALUES ('admin', 'admin')";
mysqli_query($conn, $sql);

// Create tblProducts for the Shopping Cart Case Study
$sql = "CREATE TABLE IF NOT EXISTS tblProducts (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
)";
if (mysqli_query($conn, $sql)) {
    echo "Table tblProducts created successfully\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}

// Insert some products
$sql = "INSERT INTO tblProducts (name, price, image) VALUES 
('Laptop', 999.99, 'laptop.jpg'),
('Smartphone', 499.50, 'phone.jpg'),
('Headphones', 89.99, 'headphones.jpg')";
mysqli_query($conn, $sql);

echo "Database initialization complete.\n";
mysqli_close($conn);
?>
