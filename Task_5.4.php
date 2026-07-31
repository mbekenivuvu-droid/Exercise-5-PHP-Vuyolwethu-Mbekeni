<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host    = '127.0.0.1';
$db      = 'PHP';
$user    = 'root'; 
$pass    = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "<p style='color: green;'>Successfully connected to the database!</p>";
} catch (\PDOException $e) {
    exit("<p style='color: red;'>Connection failed: " . $e->getMessage() . "</p>");
}

$name  = 'Stephan Johnson';
$email = 'stephan@example.com';

$sql  = "INSERT INTO users (Name, Email) VALUES (:name, :email)";
$stmt = $pdo->prepare($sql);
$stmt->execute(['name' => $name, 'email' => $email]);

$newUserId = $pdo->lastInsertId();
echo "Inserted new record with ID: " . $newUserId . "<br>";

$stmt  = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();

echo "<h3>Current Users List:</h3>";
foreach ($users as $u) {
  
    $id = $u['User_ID'] ?? $u['id'] ?? 'N/A';
    echo "ID: {$id} | Name: {$u['Name']} | Email: {$u['Email']}<br>";
}
$updatedEmail = 'stephan.updated@example.com';
$sql  = "UPDATE users SET Email = :email WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $updatedEmail, 'id' => $newUserId]);

echo "<br>Updated email for User ID: " . $newUserId . "<br>";

$sql  = "DELETE FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $newUserId]);

echo "Deleted User ID: " . $newUserId . "<br>";
?>