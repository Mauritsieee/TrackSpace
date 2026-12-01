<?php

require_once __DIR__ . '/../../core/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => __('Method not allowed.')]);
    exit;
}

$user = auth_user();

$projects = db_select("
    SELECT p.id, p.name, p.description, p.color, p.priority, p.due_date, 
           COUNT(t.id) as task_count
    FROM projects p
    LEFT JOIN tasks t ON p.id = t.project_id AND t.parent_id IS NULL
    WHERE p.created_by = ? OR p.id IN (
        SELECT project_id FROM project_members WHERE user_id = ?
    )
    GROUP BY p.id
    ORDER BY p.created_at DESC
", [$user['id'], $user['id']]);

echo json_encode(['success' => true, 'projects' => $projects]);

