<?php
require_once 'backend/config/db.php';

try {
    $stmt = $conn->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Users table structure:\n";
    foreach ($columns as $column) {
        echo $column['Field'] . " - " . $column['Type'] . " - " . ($column['Null'] == 'NO' ? 'NOT NULL' : 'NULL') . "\n";
    }
    
    $stmt = $conn->query("SELECT COUNT(*) FROM users");
    echo "\nTotal users: " . $stmt->fetchColumn() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
