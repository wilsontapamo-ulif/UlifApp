<?php
define('BASEPATH', 'dummy');
// We need to disable direct exit in database.php if any
$active_group = 'default';
$query_builder = TRUE;
// Let's load database config manually
$db = [];
include 'application/config/database.php';
$db_conf = $db['default'];
$dsn = "mysql:host=" . $db_conf['hostname'] . ";dbname=" . $db_conf['database'] . ";charset=" . $db_conf['char_set'];
try {
    $pdo = new PDO($dsn, $db_conf['username'], $db_conf['password']);
    $stmt = $pdo->query("DESCRIBE affiliation");
    echo "COLUMNS OF affiliation:\n";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
