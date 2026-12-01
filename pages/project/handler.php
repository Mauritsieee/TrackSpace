<?php

auth_required();

if (isset($_GET['id'])) {
    $project_id = (int) $_GET['id'];
} else {
    header('Location: ' . ts_url('/projects'));
    exit;
}

$user = auth_user();
$projects = db_select(
    "SELECT * FROM projects WHERE id = ? AND created_by = ?",
    [$project_id, $user['id']]
);

if (empty($projects)) {
    header('Location: ' . ts_url('/projects'));
    exit;
}

$project = $projects[0];

// Get project owner name
$owners = db_select("SELECT name FROM users WHERE id = ?", [$project['created_by']]);
$project_owner = $owners[0]['name'] ?? 'Unknown';

// Get project creation date
$project_creation_date = date('d-m-Y', strtotime($project['created_at']));

// Get member count
$members = db_select("SELECT COUNT(*) as count FROM project_members WHERE project_id = ?", [$project_id]);
$project_member_count = $members[0]['count']+1 ?? 1;

// Get active task count
$tasks = db_select("SELECT COUNT(*) as count FROM tasks WHERE project_id = ? AND status_id NOT IN (4, 6)", [$project_id]);
$project_active_task_count = $tasks[0]['count'] ?? 0;
