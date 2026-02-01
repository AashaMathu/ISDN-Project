<?php
require_once 'backend/config/db.php';
$stmt = $conn->query("SELECT email, role FROM users");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['email'] . " (" . $row['role'] . ")\n";
}
?>
