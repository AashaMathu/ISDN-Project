<?php
require_once 'backend/config/db.php';
$stmt = $conn->query("SELECT email, role FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($users, JSON_PRETTY_PRINT);
?>
