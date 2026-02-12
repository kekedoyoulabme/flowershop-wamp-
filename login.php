<?php
$host = 'localhosts'; 
$db   = 'flower_shop';
$user = 'root'; 
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// ... keep your database connection code at the top the same ...

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM customers WHERE username = ?");
    $stmt->execute([$user_input]);
    $user_data = $stmt->fetch();

    // SIMPLE CHECK: Does the typed password match the database text exactly?
    if ($user_data && $pass_input === $user_data['password_hash']) {
        session_start();
        $_SESSION['user_id'] = $user_data['customer_id'];
        
        echo "<h1>Success!</h1>";
        echo "Welcome to the Boutique, " . htmlspecialchars($user_data['full_name']) . "!";
    } else {
        echo "Invalid username or password.";
    }
}
?>