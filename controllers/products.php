<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../models/Product.php';
$_SESSION['ajax_token'] ??= bin2hex(random_bytes(32));
try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') { echo json_encode(['products' => products(), 'token' => $_SESSION['ajax_token']], JSON_THROW_ON_ERROR); exit; }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: GET, POST'); echo json_encode(['error' => 'Use GET or POST.']); exit; }
    if (!isset($_POST['token']) || !is_string($_POST['token']) || !hash_equals($_SESSION['ajax_token'], $_POST['token'])) { http_response_code(403); echo json_encode(['error' => 'Reload the catalog before making a change.']); exit; }
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) { http_response_code(422); echo json_encode(['error' => 'Invalid product.']); exit; }
    $action = $_POST['action'] ?? '';
    if ($action === 'update' && $quantity !== null && $quantity !== false && $quantity >= 0 && $quantity <= 10000) { $found = updateProduct($id, $quantity); }
    elseif ($action === 'delete') { $found = deleteProduct($id); }
    else { http_response_code(422); echo json_encode(['error' => 'Invalid action or quantity.']); exit; }
    if (!$found) { http_response_code(404); echo json_encode(['error' => 'Product no longer exists. Reload the catalog.']); exit; }
    echo json_encode(['products' => products(), 'token' => $_SESSION['ajax_token'], 'message' => $action === 'delete' ? 'Product deleted.' : 'Stock updated.'], JSON_THROW_ON_ERROR);
} catch (PDOException $e) { http_response_code(503); echo json_encode(['error' => 'MariaDB is unavailable. Follow the local database setup in README.md.']); }
