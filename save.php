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

$reportName = $_POST['reportName'] ?? '';
$queryText  = $_POST['queryText'] ?? '';
$labelsJson = $_POST['labels'] ?? '{}';

if (!$reportName || !$queryText) {
  http_response_code(400);
  echo json_encode(['error' => 'Report name and query text are required']);
  exit;
}

$mysqli->begin_transaction();

try {
  // save main report
  $stmt = $mysqli->prepare("INSERT INTO saved_reports (report_name, query_text) VALUES (?, ?)");
  $stmt->bind_param("ss", $reportName, $queryText);
  $stmt->execute();
  $reportId = $stmt->insert_id;
  $stmt->close();

  // save column labels
  $labels = json_decode($labelsJson, true);
  if (!empty($labels)) {
    $stmt = $mysqli->prepare("INSERT INTO saved_report_columns (report_id, column_name, column_label) VALUES (?, ?, ?)");
    foreach ($labels as $colName => $colLabel) {
      $stmt->bind_param("iss", $reportId, $colName, $colLabel);
      $stmt->execute();
    }
    $stmt->close();
  }

  $mysqli->commit();
  echo json_encode(['success' => true, 'message' => 'Report and columns saved successfully']);

} catch (Exception $e) {
  $mysqli->rollback();
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}

$mysqli->close();
