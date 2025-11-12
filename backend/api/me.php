<?php
require 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
  $sql = "SELECT id, name, email FROM users WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $_SESSION['user_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  echo json_encode(['user' => $user]);
} else {
  echo json_encode(['user' => null]);
}
?>
