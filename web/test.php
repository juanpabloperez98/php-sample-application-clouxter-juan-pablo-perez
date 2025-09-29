<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

echo "<h2>🔎 PHP + MySQL Test</h2>";

// 1. Probar autoload
require __DIR__ . "/../autoloader.php";

echo "<p>➡️ Probando autoload de <code>Service\\UsersService</code>...</p>";
if (class_exists("Service\\UsersService")) {
    echo "<p style='color:green'>✅ Autoload funciona</p>";
} else {
    echo "<p style='color:red'>❌ Autoload falló</p>";
}

// 2. Probar conexión a la base de datos
try {
    $pdo = new PDO(
        "mysql:host=db;dbname=sample",
        "sampleuser",
        "samplepass"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p>➡️ Probando conexión a la base de datos...</p>";
    $stmt = $pdo->query("SHOW TABLES;");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<p style='color:green'>✅ Conexión exitosa. Tablas encontradas:</p>";
    echo "<ul>";
    foreach ($tables as $t) {
        echo "<li>$t</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error en conexión DB: " . $e->getMessage() . "</p>";
}
