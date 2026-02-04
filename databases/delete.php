<?php
require 'db.php'; // your PDO connection

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // cast to int for safety

    // Prepare DELETE query
    $stmt = $pdo->prepare("DELETE FROM personinfo WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Redirect back to index.php after deletion
    header("Location: index.php");
    exit;
} else {
    echo "❌ No ID specified.";
}


?>