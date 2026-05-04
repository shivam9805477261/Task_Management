<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "Shivam";
$pass = "Shivam@2001";
$db   = "my_app"; // 👉 change to your database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
   echo "<script>console.log('Users table ready ✅');</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Create tasks table
$createTable = "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status VARCHAR(50),
    priority VARCHAR(50),
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $createTable)) {
  echo "<script>console.log(' table ready ✅');</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>