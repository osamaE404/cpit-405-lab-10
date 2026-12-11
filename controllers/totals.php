<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/../models/totals.php';
$format = $_GET['format'] ?? 'json';
if ($format === 'json') { header('Content-Type: application/json; charset=utf-8'); echo json_encode(studentTotals(), JSON_THROW_ON_ERROR); }
elseif ($format === 'xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><students>';
    foreach (studentTotals() as $student) { echo '<student><name>' . htmlspecialchars($student['Name'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</name><total>' . $student['Total'] . '</total></student>'; }
    echo '</students>';
} else { http_response_code(422); header('Content-Type: application/json'); echo json_encode(['error' => 'Choose json or xml.']); }
