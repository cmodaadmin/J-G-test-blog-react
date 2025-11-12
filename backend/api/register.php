<?php
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);

$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $password);

if ($stmt->execute()) {
  echo json_encode(['message' => 'User registered successfully']);
} else {
  echo json_encode(['error' => 'Error: ' . $sql . '<br>' . $conn->error]);
}

$stmt->close();
$conn->close();
?>
