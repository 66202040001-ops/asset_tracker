<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit();
}

$sender_id = $_SESSION['user_id'];
$message = $_POST['message'];
$user_id = $_POST['user_id']; // The conversation owner

// If sender is user, user_id must match sender_id
if ($_SESSION['role'] !== 'admin' && $sender_id != $user_id) {
    http_response_code(403);
    exit();
}

$stmt = $conn->prepare("INSERT INTO messages (user_id, sender_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $sender_id, $message);

if ($stmt->execute()) {
    echo "Message sent";
} else {
    http_response_code(500);
    echo "Error";
}
?>
