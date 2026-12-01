<?php
include_once __DIR__ . '/handler.php';

$project_color = htmlspecialchars($project['color']);
$current_user = auth_user();

?>

<script>
    window.currentUserId = <?= $current_user['id'] ?>;
</script>

<div class="page-header">
    <div class="page-header-text">
        <div class="page-header-text-title">
            <?= ts_icon('folder-open'); ?>
            <h1><?= htmlspecialchars($project['name']) ?></h1>
        </div>
        <p class="page-header-text-description">
            <?= htmlspecialchars($project['description'] ?? '') ?>
        </p>
    </div>
    <div class="page-header-actions">
        <button class="add_task_form btn-primary"><?= ts_icon('plus'); ?> <?= __('New task') ?></button>
        <button class="btn-outline"><?= ts_icon('pencil'); ?> <?= __('Settings') ?></button>
    </div>
</div>
<div class="page-main">
    <div class="tab-menu">
        <div class="tab-menu-headers">
            <button class="tab-menu-button" data-tabmenu="Tasks">
                <?= __('Tasks') ?>
            </button>
            <button class="tab-menu-button" data-tabmenu="Members">
                <?= __('Members') ?>
            </button>
            <button class="tab-menu-button" data-tabmenu="Information">
                <?= __('Information') ?>
            </button>
            <button class="tab-menu-button" data-tabmenu="Settings">
                <?= __('Settings') ?>
            </button>
        </div>
        <div class="tab-menu-body">
            <section class="tab-menu-panel" data-tabmenu="Tasks">
                <div class="tasks-panel">
                    <div class="tasks-panel-header">
                        <h2><?= __('Tasks') ?></h2>
                        <div class="tasks-view-toggle btns-connected-wrapper">
                            <button data-view="kanban"<?= (($_COOKIE['taskView-' . $project_id] ?? 'list') === 'kanban') ? ' class="current"' : '' ?>><?= __('Kanban') ?></button>
                            <button data-view="list"<?= (($_COOKIE['taskView-' . $project_id] ?? 'list') === 'list') ? ' class="current"' : '' ?>><?= __('List') ?></button>
                            <button data-view="tabel"<?= (($_COOKIE['taskView-' . $project_id] ?? 'list') === 'tabel') ? ' class="current"' : '' ?>><?= __('Table') ?></button>
                        </div>
                    </div>
                </div>
                <div id="tasksList"></div>
            </section>
            <section class="tab-menu-panel" data-tabmenu="Members">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h2><?= __('Members') ?></h2>
                    <button class="add_member_form btn-primary"><?= ts_icon('plus'); ?> <?= __('Add member') ?></button>
                </div>

                <table class="project-members-table">
                    <thead>
                        <tr>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Member since') ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="project-members-tbody">
                        <tr><td colspan="3" style="text-align: center; color: #999;"><?= __('Loading members...') ?></td></tr>
                    </tbody>
                </table>
                
            </section>
            <section class="tab-menu-panel" data-tabmenu="Information">
                <h2><?= __('Information') ?></h2>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="row">
                            <div class="col-6 mb-30">
                                <div class="details-wrapper card--full">
                                    <div class="detail-with-icon">
                                        <div class="icon-wrapper" style="--color:<?= $project_color; ?>;">
                                            <?= ts_icon('user'); ?>
                                        </div>
                                        <div class="text-wrapper">
                                            <span class="title"><?= __('Created by') ?></span>
                                            <span class="info"><?= $project_owner; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 mb-30">
                                <div class="details-wrapper card--full">
                                    <div class="detail-with-icon">
                                        <div class="icon-wrapper" style="--color:<?= $project_color; ?>;">
                                            <?= ts_icon('user-group'); ?>
                                        </div>
                                        <div class="text-wrapper">
                                            <span class="title"><?= __('Members') ?></span>
                                            <span class="info"><?= $project_member_count; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 mb-30">
                                <div class="details-wrapper card--full">
                                    <div class="detail-with-icon">
                                        <div class="icon-wrapper" style="--color:<?= $project_color; ?>;">
                                            <?= ts_icon('calendar'); ?>
                                        </div>
                                        <div class="text-wrapper">
                                            <span class="title"><?= __('Created at') ?></span>
                                            <span class="info"><?= $project_creation_date; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 mb-30">
                                <div class="details-wrapper card--full">
                                    <div class="detail-with-icon">
                                        <div class="icon-wrapper" style="--color:<?= $project_color; ?>;">
                                            <?= ts_icon('user-group'); ?>
                                        </div>
                                        <div class="text-wrapper">
                                            <span class="title"><?= __('Active tasks') ?></span>
                                            <span class="info"><?= $project_active_task_count; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="card--full" id="project-status-chart">
                                    <h2><?= __('Tasks by status') ?></h2>
                                    <canvas id="project-status-canvas" style="max-height: 300px;"></canvas>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card--full" id="project-priority-chart">
                                    <h2><?= __('Tasks by priority') ?></h2>
                                    <canvas id="project-priority-canvas" style="max-height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="tab-menu-panel" data-tabmenu="Settings">
                <h2><?= __('Settings') ?></h2>
            </section>
        </div>
    </div>
</div>

<div class="form-popup-wrapper" data-ts_popup="add_task_form" style="display:none;">
    <div class="card func-card">
        <div class="card-header">
            <div class="card-title">
                <h2><?= __('New task') ?></h2>
            </div>
        </div>
        <div class="card-main">
            <form id="createTaskForm">
                <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
                
                <div class="form-group">
                    <label for="taskTitle"><?= __('Task title') ?></label>
                    <input type="text" id="taskTitle" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="taskDescription"><?= __('Description') ?></label>
                    <textarea id="taskDescription" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="taskPriority"><?= __('Priority') ?></label>
                    <select id="taskPriority" name="priority"></select>
                </div>

                <div class="form-group">
                    <label for="taskStatus"><?= __('Status') ?></label>
                    <select id="taskStatus" name="status_id"></select>
                </div>

                <div class="form-group">
                    <label for="taskDueDate"><?= __('Due date') ?></label>
                    <input type="date" id="taskDueDate" name="due_date">
                </div>
                
                <input type="submit" value="<?= __('Create') ?>" class="btn-outline">
            </form>
        </div>
    </div>
</div>

<div class="form-popup-wrapper" data-ts_popup="add_member_form" style="display:none;">
    <div class="card func-card">
        <div class="card-header">
            <div class="card-title">
                <h2><?= __('Add member') ?></h2>
            </div>
        </div>
        <div class="card-main">
            <form id="createMemberForm">
                <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
                
                <div class="form-group">
                    <label for="memberUser"><?= __('User') ?></label>
                    <select id="memberUser" name="user_id" required></select>
                </div>
                
                <input type="submit" value="<?= __('Add') ?>" class="btn-outline">
            </form>
        </div>
    </div>
</div>
