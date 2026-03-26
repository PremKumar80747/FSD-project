<?php
require_once 'config/db.php';
$pdo = getDBConnection();

try {
    // Attempt to add the price column to the courses table
    $pdo->exec("ALTER TABLE courses ADD COLUMN price DECIMAL(10,2) DEFAULT 0.00 AFTER description");
    $pdo->exec("ALTER TABLE courses ADD COLUMN status ENUM('active', 'opening_soon') DEFAULT 'active' AFTER price");
    echo "<h2>Success! ✅</h2>";
    echo "<p>The 'price' and 'status' columns have been added to your database.</p>";
    echo "<a href='frontend/admin_dashboard.html'>Go back to Admin Dashboard</a>";
} catch (PDOException $e) {
    // If the column already exists or another error occurs
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        // Try adding just status if price existed
        try {
            $pdo->exec("ALTER TABLE courses ADD COLUMN status ENUM('active', 'opening_soon') DEFAULT 'active' AFTER price");
            echo "<h2>Partial Success! ✅</h2>";
            echo "<p>The 'status' column has been added to your database.</p>";
            echo "<a href='frontend/admin_dashboard.html'>Go back to Admin Dashboard</a>";
        } catch (PDOException $e2) {
            echo "<h2>Already Updated! ✅</h2>";
            echo "<p>The columns already exist in your database.</p>";
            echo "<a href='frontend/admin_dashboard.html'>Go back to Admin Dashboard</a>";
        }
    } else {
        echo "<h2>Error</h2>";
        echo "<p>Failed to update database: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>
