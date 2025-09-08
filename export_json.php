<?php
include 'config.php';

header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="data_izin.json"');

$result = $conn->query("SELECT * FROM guru_izin");
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_PRETTY_PRINT);
?>
