<?php
/**
 * Migration: Add journalist role to users table
 * Run this to update existing database
 */

require_once 'DataBase.php';

use Database\DataBase;

class AddJournalistRole extends DataBase
{
    public function up()
    {
        // Modify the enum to include 'journalist'
        $query = "ALTER TABLE `users` 
                  MODIFY COLUMN `permission` 
                  ENUM('user','admin','journalist') 
                  COLLATE utf8_persian_ci NOT NULL DEFAULT 'user'";
        
        try {
            $result = $this->connection()->exec($query);
            echo "✅ Successfully added 'journalist' role to users table.\n";
            return true;
        } catch (PDOException $e) {
            echo "❌ Error adding journalist role: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    public function down()
    {
        // Rollback: Remove journalist role (convert any journalist users to user)
        $updateQuery = "UPDATE `users` SET `permission` = 'user' WHERE `permission` = 'journalist'";
        $alterQuery = "ALTER TABLE `users` 
                       MODIFY COLUMN `permission` 
                       ENUM('user','admin') 
                       COLLATE utf8_persian_ci NOT NULL DEFAULT 'user'";
        
        try {
            $this->connection()->exec($updateQuery);
            $this->connection()->exec($alterQuery);
            echo "✅ Successfully removed 'journalist' role from users table.\n";
            return true;
        } catch (PDOException $e) {
            echo "❌ Error removing journalist role: " . $e->getMessage() . "\n";
            return false;
        }
    }
}

// Run migration
echo "=== Adding Journalist Role Migration ===\n";
$migration = new AddJournalistRole();
$migration->up();
echo "=== Migration completed ===\n";
?>