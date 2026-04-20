<?php
// Simple test script to check admin table and credentials
require_once 'vendor/autoload.php';

// Initialize CodeIgniter
$app = new CodeIgniter\CodeIgniter();
$app->initialize();
$app->getSharedInstance();

// Connect to database
$db = \Config\Database::connect();

echo "<h2>Admin Table Test</h2>";

// Check if admin table exists
$query = $db->query("SHOW TABLES LIKE 'admin'");
if ($query->getNumRows() > 0) {
    echo "<p style='color: green;'>Admin table exists!</p>";
    
    // Show table structure
    $structure = $db->query("DESCRIBE admin")->getResultArray();
    echo "<h3>Table Structure:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach ($structure as $row) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
    
    // Show existing admin users
    $users = $db->query("SELECT * FROM admin")->getResultArray();
    echo "<h3>Existing Admin Users:</h3>";
    if (count($users) > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Username</th><th>Password</th></tr>";
        foreach ($users as $user) {
            echo "<tr><td>{$user['id']}</td><td>{$user['username']}</td><td>{$user['password']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>No admin users found in table.</p>";
    }
    
} else {
    echo "<p style='color: red;'>Admin table does not exist!</p>";
    echo "<p>Please create the admin table with:</p>";
    echo "<pre>
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
</pre>";
}

echo "<h3>Test Database Connection:</h3>";
try {
    $test = $db->query("SELECT 1")->getResultArray();
    echo "<p style='color: green;'>Database connection successful!</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Database connection failed: " . $e->getMessage() . "</p>";
}
?>
