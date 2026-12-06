<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-API-Key");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Check API key
$headers = getallheaders();
$apiKey = $headers['X-API-Key'] ?? null;

if (!$apiKey || !validateAPIKey($apiKey)) {
    logAPIRequest('delete', $_GET, 401);
    sendResponse(false, 'Invalid API key', null, 401);
}

// Only accept DELETE requests
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    sendResponse(false, 'Method not allowed', null, 405);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id) {
    sendResponse(false, 'Missing record ID', null, 400);
}

$userId = getUserIdFromAPIKey($apiKey);

try {
    // Check if record exists and belongs to this user
    $checkSql = "SELECT id FROM phone_data WHERE id = :id";
    $params = [':id' => $id];
    
    if ($userId) {
        $checkSql .= " AND user_id = :user_id";
        $params[':user_id'] = $userId;
    }
    
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute($params);
    
    if (!$checkStmt->fetch()) {
        sendResponse(false, 'Record not found or access denied', null, 404);
    }
    
    // Delete the record
    $deleteSql = "DELETE FROM phone_data WHERE id = :id";
    $deleteParams = [':id' => $id];
    
    if ($userId) {
        $deleteSql .= " AND user_id = :user_id";
        $deleteParams[':user_id'] = $userId;
    }
    
    $stmt = $pdo->prepare($deleteSql);
    $stmt->execute($deleteParams);
    
    logAPIRequest('delete', ['id' => $id], 200);
    
    sendResponse(true, 'Record deleted successfully', ['id' => $id]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    logAPIRequest('delete', ['id' => $id], 500);
    sendResponse(false, 'Database error occurred', null, 500);
}
?>