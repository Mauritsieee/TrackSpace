<?php

require_once __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

$projectId = $_GET['project_id'] ?? 0;

if (empty($projectId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Project ID is required.')]);
    exit;
}

$members = db_select(
    "SELECT u.id, u.name, u.email, pm.created_at as member_since
     FROM users u
     INNER JOIN project_members pm ON u.id = pm.user_id
     WHERE pm.project_id = ?
     ORDER BY pm.created_at DESC",
    [$projectId]
);

echo json_encode(['success' => true, 'members' => $members]);
