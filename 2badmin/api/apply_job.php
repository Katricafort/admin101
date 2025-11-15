<?php
session_start();
header("Content-Type: application/json");
include("../db/db_connect.php");

// NOT LOGGED IN
if (!isset($_SESSION['email'])) {
    echo json_encode(["status" => "not_logged_in"]);
    exit;
}

$email = $_SESSION['email'];
$job_id = intval($_POST['job_id'] ?? 0);

// GET USER INFO
$stmt = $conn->prepare("SELECT firstname, lastname, email FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["status" => "user_not_found"]);
    exit;
}

$firstname = $user['firstname'];
$lastname  = $user['lastname'];
$email     = $user['email'];

// GET JOB NAME
$stmt2 = $conn->prepare("SELECT title FROM jobs WHERE id = ?");
$stmt2->bind_param("i", $job_id);
$stmt2->execute();
$job = $stmt2->get_result()->fetch_assoc();

if (!$job) {
    echo json_encode(["status" => "job_not_found"]);
    exit;
}

$job_title = $job['title'];

// CHECK IF ALREADY APPLIED
$stmt3 = $conn->prepare("SELECT id FROM applicants WHERE email = ? AND applied_job = ?");
$stmt3->bind_param("ss", $email, $job_title);
$stmt3->execute();
$already = $stmt3->get_result()->fetch_assoc();

if ($already) {
    echo json_encode(["status" => "exists"]);
    exit;
}

// INSERT INTO APPLICANTS
$stmt4 = $conn->prepare("
    INSERT INTO applicants (firstname, lastname, email, applied_job)
    VALUES (?, ?, ?, ?)
");

$stmt4->bind_param("ssss", $firstname, $lastname, $email, $job_title);

if ($stmt4->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode([
        "status" => "error",
        "error_sql" => $stmt4->error
    ])
    }

?>
