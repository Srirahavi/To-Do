<?php
require_once 'includes/config.php';
require_once 'includes/Task.php';

$taskManager = new Task();
$tasks = $taskManager->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-tasks"></i> To-Do List Manager</h1>
        
        <div class="header-actions">
            <a href="create.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add New Task
            </a>
        </div>
        
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list fa-3x"></i>
                <h3>No tasks found</h3>
                <p>Get started by creating your first task!</p>
            </div>
        <?php else: ?>
            <div class="task-grid">
                <?php foreach ($tasks as $task): ?>
                    <div class="task-card priority-<?php echo $task['priority']; ?>">
                        <div class="task-header">
                            <span class="task-id">#<?php echo $task['id']; ?></span>
                            <span class="task-status status-<?php echo $task['status']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                            </span>
                        </div>
                        
                        <h3 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h3>
                        
                        <?php if (!empty($task['description'])): ?>
                            <p class="task-description"><?php echo nl2br(htmlspecialchars($task['description'])); ?></p>
                        <?php endif; ?>
                        
                        <div class="task-meta">
                            <span class="task-priority">
                                <i class="fas fa-flag"></i>
                                <?php echo ucfirst($task['priority']); ?> priority
                            </span>
                            
                            <?php if ($task['due_date']): ?>
                                <span class="task-due">
                                    <i class="fas fa-calendar-alt"></i>
                                    Due: <?php echo date('M d, Y', strtotime($task['due_date'])); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="task-actions">
                            <a href="edit.php?id=<?php echo $task['id']; ?>" class="btn btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="delete.php?id=<?php echo $task['id']; ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Are you sure you want to delete this task?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>