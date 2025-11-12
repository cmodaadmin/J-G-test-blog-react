<?php
require 'db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'];
$password = $data['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
  if (password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    echo json_encode(['message' => 'Login successful', 'user' => ['name' => $user['name'], 'email' => $user['email']]]);
  } else {
    echo json_encode(['error' => 'Invalid password']);
  }
} else {
  echo json_encode(['error' => 'User not found']);
}

$stmt->close();
$conn->close();
?>
