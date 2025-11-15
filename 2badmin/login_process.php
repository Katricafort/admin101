<?php
// ...existing code...
session_start();
include 'db/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password_input = $_POST['password'] ?? '';

if ($email === '' || $password_input === '') {
    echo "Email and password required.";
    exit;
}

/* Fetch user by email only */
$stmt = $conn->prepare("SELECT id, firstname, lastname, role, password FROM users WHERE email = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("s", $email);
if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}
$result = $stmt->get_result();

if (!$result || $result->num_rows !== 1) {
    echo "Invalid email or password.";
    exit;
}

$user = $result->fetch_assoc();
$db_password = $user['password'] ?? '';

$authenticated = false;

/* 1) If DB password looks like password_hash() (starts with $2y$ or $2a$) use password_verify */
if (is_string($db_password) && preg_match('/^\$2[ayb]\$/', $db_password)) {
    $authenticated = password_verify($password_input, $db_password);
}
/* 2) If DB password looks like a SHA-256 hex (64 hex chars) compare hashes */
elseif (is_string($db_password) && preg_match('/^[0-9a-f]{64}$/i', $db_password)) {
    $input_hash = hash('sha256', $password_input);
    $authenticated = hash_equals($db_password, $input_hash);
}
/* 3) Fallback: compare plaintext (existing plain passwords in your DB) */
else {
    $authenticated = hash_equals((string)$db_password, (string)$password_input);
}

if (!$authenticated) {
    echo "Invalid email or password.";
    exit;
}

/* Successful login: set session and redirect */
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));

if ($user['role'] === 'admin') {
    header("Location: adminhome.php");
    exit();
} else {
    header("Location: user_home.php");
    exit();
}
?>