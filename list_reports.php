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

$sql = "
  SELECT DISTINCT r.report_id, r.report_name, r.created_at
  FROM saved_reports r
  LEFT JOIN saved_report_columns c ON r.report_id = c.report_id
  ORDER BY r.created_at DESC, r.report_id
";

$result = $mysqli->query($sql);
if (!$result) {
  http_response_code(500);
  echo json_encode(['error' => $mysqli->error]);
  exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}
$result->free();

echo json_encode($rows);
$mysqli->close();
