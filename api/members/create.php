<?php

require_once __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => __('Method not allowed.')]);
    exit;
}

$projectId = $_POST['project_id'] ?? 0;
$userId = $_POST['user_id'] ?? 0;

if (empty($projectId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Project ID is required.')]);
    exit;
}

if (empty($userId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('User ID is required.')]);
    exit;
}

// Check if user already a member
$existing = db_select(
    "SELECT id FROM project_members WHERE project_id = ? AND user_id = ?",
    [$projectId, $userId]
);

if (!empty($existing)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('User is already a member of this project.')]);
    exit;
}

db_insert('project_members', [
    'project_id' => $projectId,
    'user_id' => $userId
]);

echo json_encode(['success' => true, 'message' => __('Member added.')]);
