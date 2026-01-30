<?php

require __DIR__ . '/../src/core/Database.php';

use core\Database;

echo "<pre>";

try {
    $db = Database::pdo();
    echo "✅ Connexion à la base OK !\n";

    $stmt = $db->query("SHOW TABLES;");
    print_r($stmt->fetchAll());

} catch (Exception $e) {
    echo "❌ Erreur de connexion : " . $e->getMessage();
}
