<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(['error' => 'Unauthorized']);
  exit();
}

$sql = "SELECT * FROM articles";
$result = $conn->query($sql);

$articles = [];
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $articles[] = $row;
  }
}

echo json_encode($articles);

$conn->close();
?>
