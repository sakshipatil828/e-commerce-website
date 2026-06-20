<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Establish database connection
$servername = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbname = "fastion";
$conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);
$conn->set_charset('utf8mb4');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registretion.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $mobile === '' || $email === '' || $password === '') {
    echo "Please fill in all required fields.";
    $conn->close();
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please enter a valid email address.";
    $conn->close();
    exit;
}

$checkStmt = $conn->prepare("SELECT id FROM registration WHERE username = ? OR email = ?");
if (!$checkStmt) {
    echo "Database error. Please try again later.";
    $conn->close();
    exit;
}
$checkStmt->bind_param('ss', $username, $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo "That username or email is already registered.";
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO registration (username, mobile, email, password) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo "Database error. Please try again later.";
    $conn->close();
    exit;
}

$stmt->bind_param('ssss', $username, $mobile, $email, $hashedPassword);

if ($stmt->execute()) {
    echo "Registration successful. You can now log in.";
} else {
    if ($conn->errno === 1062) {
        echo "That username or email is already registered.";
    } else {
        echo "Database error. Please try again later.";
    }
}

$stmt->close();
$conn->close();
?>
