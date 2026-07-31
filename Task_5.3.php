<?php
$host     = '127.0.0.1';
$port     = '3306'; // Try changing to '3307' if 3306 fails
$db       = 'PHP';
$user     = 'root';
$password = '';
$charset  = 'utf8mb4';

// Added port=$port into the DSN string
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    $sql = "INSERT INTO users (Name, Email) VALUES (:name, :email)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name'  => 'Fiqa',
        ':email' => 'Fiqa@gmail.com',
    ]);

    echo "Record inserted successfully! User ID: " . $pdo->lastInsertId();

} catch (PDOException $e) {
    exit("Database Connection Error: " . $e->getMessage());
}
?>