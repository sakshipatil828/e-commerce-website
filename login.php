<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database connection
$servername = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbname = "fastion";

// Create connection
$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);
$conn->set_charset('utf8mb4');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "Please enter both username and password.";
    $conn->close();
    exit;
}

$stmt = $conn->prepare("SELECT password FROM registration WHERE username = ?");
if (!$stmt) {
    echo "Database error. Please try again later.";
    $conn->close();
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($hashedPassword);

if ($stmt->fetch()) {
    if (password_verify($password, $hashedPassword)) {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        echo "Login successful. Welcome, " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    } else {
        echo "Invalid username or password.";
    }
} else {
    echo "Invalid username or password.";
}

$stmt->close();
$conn->close();
?>
