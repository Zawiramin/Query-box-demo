<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);   // don’t show warnings in response
ini_set('log_errors', 1);       // log them instead

$config = include __DIR__ . '/config.php';

$mysqli = new mysqli(
  $config['host'],
  $config['user'],
  $config['pass'],
  $config['db'],
  $config['port']
);

if ($mysqli->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connect failed: ' . $mysqli->connect_error]);
  exit;
}

$q = $_POST['query'] ?? '';

if (!$q) {
  http_response_code(400);
  echo json_encode(['error' => 'No query provided']);
  exit;
}

// Only allow SELECT queries
if (!preg_match('/^\s*select/i', $q)) {
  http_response_code(403);
  echo json_encode(['error' => 'Only SELECT queries are allowed']);
  exit;
}

$result = $mysqli->query($q);

if (!$result) {
  http_response_code(400);
  echo json_encode(['error' => $mysqli->error]);
  exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}
$result->free();

echo json_encode(['rows' => $rows]);
