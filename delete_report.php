<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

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

$reportId = $_POST['report_id'] ?? null;

if (!$reportId) {
  http_response_code(400);
  echo json_encode(['error' => 'Missing report_id']);
  exit;
}

$stmt = $mysqli->prepare("DELETE FROM saved_reports WHERE report_id = ?");
$stmt->bind_param("i", $reportId);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'Report deleted successfully']);
} else {
  http_response_code(500);
  echo json_encode(['error' => 'Delete failed: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
