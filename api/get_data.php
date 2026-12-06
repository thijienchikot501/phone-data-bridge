<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");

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
    sendResponse(false, 'Invalid API key', null, 401);
}

// Get parameters
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

// Validate limit
if ($limit > 100) $limit = 100;

try {
    $userId = getUserIdFromAPIKey($apiKey);
    
    // Build query
    $sql = "SELECT id, fullname, phone, email, location, 
            latitude, longitude, status, created_at 
            FROM phone_data";
    
    $params = [];
    
    if ($userId) {
        $sql .= " WHERE user_id = :user_id";
        $params[':user_id'] = $userId;
    }
    
    if ($search) {
        $searchTerm = "%$search%";
        if ($userId) {
            $sql .= " AND (fullname LIKE :search OR phone LIKE :search OR email LIKE :search)";
        } else {
            $sql .= " WHERE fullname LIKE :search OR phone LIKE :search OR email LIKE :search";
        }
        $params[':search'] = $searchTerm;
    }
    
    $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $data = $stmt->fetchAll();
    
    // Get total count
    $countSql = "SELECT COUNT(*) FROM phone_data";
    if ($userId) {
        $countSql .= " WHERE user_id = :user_id";
    }
    if ($search) {
        $countSql .= ($userId ? " AND" : " WHERE") . " (fullname LIKE :search OR phone LIKE :search OR email LIKE :search)";
    }
    
    $countStmt = $pdo->prepare($countSql);
    if ($userId) {
        $countStmt->bindValue(':user_id', $userId);
    }
    if ($search) {
        $countStmt->bindValue(':search', "%$search%");
    }
    $countStmt->execute();
    $total = $countStmt->fetchColumn();
    
    logAPIRequest('get_data', $_GET, 200);
    
    sendResponse(true, 'Data retrieved successfully', [
        'data' => $data,
        'pagination' => [
            'total' => intval($total),
            'limit' => $limit,
            'offset' => $offset,
            'pages' => ceil($total / $limit)
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    logAPIRequest('get_data', $_GET, 500);
    sendResponse(false, 'Database error occurred', null, 500);
}
?>