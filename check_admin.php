<?php
// Simple database connection to check admin credentials
$host = 'localhost';
$username = 'neel';
$password = '5555';
$database = 'ibh_main';

try {
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<h2>Admin Credentials Check</h2>";
    
    // Check if admin table exists
    $result = $conn->query("SHOW TABLES LIKE 'admin'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>Admin table exists!</p>";
        
        // Get admin users
        $result = $conn->query("SELECT id, username, password FROM admin");
        
        if ($result->num_rows > 0) {
            echo "<h3>Available Admin Credentials:</h3>";
            echo "<table border='1' style='border-collapse: collapse; padding: 10px;'>";
            echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Username</th><th>Password</th></tr>";
            
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td><strong>" . $row['username'] . "</strong></td>";
                echo "<td>" . $row['password'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            echo "<h3>How to Login:</h3>";
            echo "<p>Use any of the above username and password combinations at:</p>";
            echo "<p><code>http://localhost:8888/ibh_main/admin/login</code></p>";
            
        } else {
            echo "<p style='color: orange;'>No admin users found in the table.</p>";
            echo "<p>You need to insert an admin user first:</p>";
            echo "<pre>
INSERT INTO admin (username, password) VALUES 
('admin', 'admin123'),
('test', 'test123');
            </pre>";
        }
        
    } else {
        echo "<p style='color: red;'>Admin table does not exist!</p>";
        echo "<p>Create the admin table first:</p>";
        echo "<pre>
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
        </pre>";
    }
    
    $conn->close();
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Database connection failed: " . $e->getMessage() . "</p>";
}
?>
