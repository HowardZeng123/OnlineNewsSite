<?php
/**
 * Simple database update to add journalist role
 */

// Database configuration
$host = 'localhost';
$dbname = 'news-project';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connecting to database...\n";
    
    // Check current table structure
    $checkQuery = "SHOW COLUMNS FROM users WHERE Field = 'permission'";
    $result = $pdo->query($checkQuery);
    $column = $result->fetch(PDO::FETCH_ASSOC);
    
    echo "Current permission column: " . $column['Type'] . "\n";
    
    // Update table structure
    $updateQuery = "ALTER TABLE `users` 
                    MODIFY COLUMN `permission` 
                    ENUM('user','admin','journalist') 
                    COLLATE utf8_persian_ci NOT NULL DEFAULT 'user'";
    
    $pdo->exec($updateQuery);
    
    echo "✅ Successfully added 'journalist' role to users table!\n";
    
    // Verify the change
    $verifyResult = $pdo->query($checkQuery);
    $newColumn = $verifyResult->fetch(PDO::FETCH_ASSOC);
    echo "New permission column: " . $newColumn['Type'] . "\n";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}
?>