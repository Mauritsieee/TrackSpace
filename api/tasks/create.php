<?php
require __DIR__ . '/../../core/bootstrap.php';
auth_required();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => __('Method not allowed.')]);
    exit;
}

$user = auth_user();
$projectId = (int) ($_POST['project_id'] ?? 0);
$parentId = (int) ($_POST['parent_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$description = $_POST['description'] ?? null;
$priority = $_POST['priority'] ?? 'normal';
$statusId = (int) ($_POST['status_id'] ?? 1);
$dueDate = $_POST['due_date'] ?? null;

if (!$title) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Task title is required.')]);
    exit;
}

if (strlen($title) > 200) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Task title cannot exceed 200 characters.')]);
    exit;
}

if ($description && strlen($description) > 10000) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Task description cannot exceed 10000 characters.')]);
    exit;
}

$project = db_select("SELECT id FROM projects WHERE id = ? AND (created_by = ? OR id IN (SELECT project_id FROM project_members WHERE user_id = ?))", [$projectId, $user['id'], $user['id']]);

if (empty($project)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => __('Project not found.')]);
    exit;
}

// If parent_id is provided, validate that it exists and belongs to the same project
if ($parentId > 0) {
    $parentTask = db_select("SELECT id FROM tasks WHERE id = ? AND project_id = ?", [$parentId, $projectId]);
    if (empty($parentTask)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => __('Parent task not found.')]);
        exit;
    }
}

$status = db_select("SELECT is_completed FROM task_statuses WHERE id = ?", [$statusId]);
if (empty($status)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => __('Invalid task status.')]);
    exit;
}

$taskData = [
    'project_id' => $projectId,
    'title' => $title,
    'description' => $description ?: null,
    'priority' => $priority,
    'status_id' => $statusId,
    'due_date' => $dueDate ?: null,
    'created_by' => $user['id']
];

if ($parentId > 0) {
    $taskData['parent_id'] = $parentId;
}

if ((bool) $status[0]['is_completed']) {
    $taskData['completed_at'] = db_select("SELECT NOW() AS completed_at")[0]['completed_at'];
}
$taskId = db_insert('tasks', $taskData);

// Fetch the created task with priority color
$task = db_select("
    SELECT 
        t.*,
        pl.color as priority_color
    FROM tasks t
    JOIN priority_levels pl ON t.priority = pl.slug
    WHERE t.id = ?
", [$taskId]);

echo json_encode(['success' => true, 'task_id' => $taskId, 'task' => $task[0] ?? null, 'message' => __('Task created.')]);
