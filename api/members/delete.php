<?php

require_once __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => __('Method not allowed.')]);
    exit;
}

$memberId = $_POST['id'] ?? 0;

if (empty($memberId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Member ID is required.')]);
    exit;
}

db_delete('project_members', 'id = ?', [$memberId]);

echo json_encode(['success' => true, 'message' => __('Member removed.')]);
