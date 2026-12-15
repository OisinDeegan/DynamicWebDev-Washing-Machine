<!DOCTYPE html>
<html>

<head>
    <title>Creating Database Table</title>
</head>

<body>

<?php

include 'db_connect.php';
$conn = new mysqli($servername, $username, $password);

$dbname = "washing_machine_db";

// Drop database if exists
$sql = "DROP DATABASE IF EXISTS $dbname;";
if ($conn->query($sql) === TRUE) {
  echo "Database dropped successfully<br>";
} else {
  echo "Error dropping database: " . $conn->error;
}

// Create database
$sql = "CREATE DATABASE $dbname;";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully<br>";
} else {
  echo "Error creating database: " . $conn->error;
}

$conn->close();

$conn = new mysqli("oisinproject", "root", "", $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// sql to create tables
$sql = "CREATE TABLE washing_machines(
    machine_id INT PRIMARY KEY AUTO_INCREMENT,
    brand VARCHAR(80),
    model VARCHAR(120),
    weight_kg DECIMAL(6,2),
    price DECIMAL (8,2),
    stock INT,
    description TEXT,
    image_url VARCHAR(255),
    is_active TINYINT(1)
);";

if ($conn->query($sql) === TRUE) {
  echo "Table washing machines created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error;
}

// sql to create table
$sql = "CREATE TABLE subjects (
  subject_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  category VARCHAR(60),
  avg_weight_kg DECIMAL (10,2),
  image_url VARCHAR(255)
);";

if ($conn->query($sql) === TRUE) {
  echo "Table subjects created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error;
}

//sql to make users
$sql = "CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  email VARCHAR(255),
  password_hash VARCHAR(255),
  is_admin TINYINT(1),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql) === TRUE) {
  echo "Table created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error;
}

// creating *ANOTHER* database
$sql = "CREATE TABLE saved_comparisons (
  comparison_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  subject_id INT NOT NULL,
  machine_id INT NOT NULL,
  subject_quantity INT,
  result_value DECIMAL(14,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
  FOREIGN KEY (machine_id) REFERENCES washing_machines(machine_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);";

if ($conn->query($sql) === TRUE) {
  echo "Table created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}

// creating *YET ANOTHER* database
$sql = "CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2),
  shipping_address VARCHAR(255),
  ordered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);";

if ($conn->query($sql) === TRUE) {
  echo "Table created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error;
}

// creating *YET ANOTHER another* database
$sql = "CREATE TABLE order_items (
  order_id INT NOT NULL,
  machine_id INT NOT NULL,
  quantity INT,
  unit_price DECIMAL(8,2),
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (machine_id) REFERENCES washing_machines(machine_id) ON DELETE CASCADE
);";

if ($conn->query($sql) === TRUE) {
  echo "Table created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error;
}

$conn->close();
?>

</body>
</html>