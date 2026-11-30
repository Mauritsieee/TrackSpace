<?php
require __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

$user = auth_user();

// Only return users who are assigned to or created tasks in projects of the current user
$users = db_select("
    SELECT DISTINCT u.id, u.name 
    FROM users u
    WHERE u.id = ? OR u.id IN (
        SELECT DISTINCT COALESCE(t.created_by, t.assigned_to)
        FROM tasks t
        JOIN projects p ON t.project_id = p.id
        WHERE p.created_by = ?
    )
    ORDER BY u.name ASC
", [$user['id'], $user['id']]);

echo json_encode(['success' => true, 'users' => $users]);
?>
