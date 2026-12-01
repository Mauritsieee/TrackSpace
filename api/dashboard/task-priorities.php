<?php
require __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => __('Method not allowed.')]);
    exit;
}

$projectId = $_GET['project_id'] ?? null;

if ($projectId) {
    // Filter by specific project
    $priorities = db_select(
        "SELECT p.id, p.name, p.slug, p.color, COUNT(t.id) AS task_count
         FROM priority_levels p
         LEFT JOIN (
             SELECT t.id, t.priority
             FROM tasks t
             WHERE t.project_id = ? AND t.parent_id IS NULL
         ) t ON t.priority = p.slug
         GROUP BY p.id, p.name, p.slug, p.color, p.position
         ORDER BY p.position ASC, p.id ASC",
        [$projectId]
    );
} else {
    // Show all tasks for the current user
    $user = auth_user();
    $priorities = db_select(
        "SELECT p.id, p.name, p.slug, p.color, COUNT(t.id) AS task_count
         FROM priority_levels p
         LEFT JOIN (
             SELECT t.id, t.priority
             FROM tasks t
             JOIN projects proj ON t.project_id = proj.id
             WHERE proj.created_by = ? AND t.parent_id IS NULL
         ) t ON t.priority = p.slug
         GROUP BY p.id, p.name, p.slug, p.color, p.position
         ORDER BY p.position ASC, p.id ASC",
        [$user['id']]
    );
}

echo json_encode(['success' => true, 'priorities' => $priorities]);
