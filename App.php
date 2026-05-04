<?php
session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}
if (!isset($_SESSION['next_task_id'])) {
    $_SESSION['next_task_id'] = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        if ($title !== '') {
            $task = [
                'id' => $_SESSION['next_task_id']++,
                'title' => $title,
                'completed' => false,
            ];
            $_SESSION['tasks'][] = $task;
        }
    }

    if ($action === 'toggle') {
        $id = intval($_POST['id'] ?? 0);
        foreach ($_SESSION['tasks'] as &$task) {
            if ($task['id'] === $id) {
                $task['completed'] = !$task['completed'];
                break;
            }
        }
        unset($task);
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        foreach ($_SESSION['tasks'] as $key => $task) {
            if ($task['id'] === $id) {
                unset($_SESSION['tasks'][$key]);
                break;
            }
        }
        $_SESSION['tasks'] = array_values($_SESSION['tasks']);
    }

    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$filter = $_GET['filter'] ?? 'all';
$filteredTasks = array_filter($_SESSION['tasks'], function ($task) use ($filter) {
    if ($filter === 'completed') {
        return $task['completed'];
    }
    if ($filter === 'pending') {
        return !$task['completed'];
    }
    return true;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .task-list { list-style: none; padding: 0; }
        .task-item { margin: 8px 0; display: flex; align-items: center; }
        .task-title { flex: 1; }
        .completed .task-title { text-decoration: line-through; color: #777; }
        .task-actions button { margin-left: 8px; }
        .filters a { margin-right: 12px; text-decoration: none; color: #007bff; }
        .filters a.active { font-weight: bold; }
    </style>
</head>
<body>
    <h1>To-Do List</h1>

    <section>
        <h2>Add Task</h2>
        <form method="post">
            <input type="text" name="title" placeholder="Task title" required>
            <input type="hidden" name="action" value="add">
            <button type="submit">Add</button>
        </form>
    </section>

    <section>
        <h2>Tasks</h2>
        <div class="filters">
            <a href="?filter=all" class="<?= $filter === 'all' ? 'active' : '' ?>">All</a>
            <a href="?filter=pending" class="<?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="?filter=completed" class="<?= $filter === 'completed' ? 'active' : '' ?>">Completed</a>
        </div>

        <?php if (empty($filteredTasks)): ?>
            <p>No tasks found.</p>
        <?php else: ?>
            <ul class="task-list">
                <?php foreach ($filteredTasks as $task): ?>
                    <li class="task-item <?= $task['completed'] ? 'completed' : '' ?>">
                        <span class="task-title"><?= htmlspecialchars($task['title']) ?></span>
                        <div class="task-actions">
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                <button type="submit"><?= $task['completed'] ? 'Mark pending' : 'Mark completed' ?></button>
                            </form>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</body>
</html>
