<?php
require_once 'includes/config.php';
require_once 'includes/Task.php';

$taskManager = new Task();
$message = '';
$error = '';
$task = null;

// Get task ID from URL
$id = $_GET['id'] ?? 0;

if (!$id) {
    header('Location: index.php');
    exit();
}

// Get existing task data
$task = $taskManager->getById($id);

if (!$task) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $priority = $_POST['priority'] ?? 'medium';
    $due_date = $_POST['due_date'] ?? '';
    $status = $_POST['status'] ?? 'pending';
    
    if (empty($title)) {
        $error = "Title is required!";
    } else {
        $result = $taskManager->update($id, $title, $description, $priority, $due_date, $status);
        
        if ($result) {
            $message = "Task updated successfully!";
            // Refresh task data
            $task = $taskManager->getById($id);
        } else {
            $error = "Failed to update task. Please try again.";
        }
    }
}
?>

<!-- Similar HTML structure to create.php but with pre-filled values -->
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-edit"></i> Edit Task</h1>
        
        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Task List</a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($task): ?>
        <form id="taskForm" method="POST" action="edit.php?id=<?php echo $task['id']; ?>" class="task-form">
            <div class="form-group">
                <label for="title"><i class="fas fa-heading"></i> Task Title *</label>
                <input type="text" id="title" name="title" 
                       value="<?php echo htmlspecialchars($task['title']); ?>"
                       placeholder="Enter task title" required>
                <div class="error" id="titleError"></div>
            </div>
            
            <div class="form-group">
                <label for="description"><i class="fas fa-align-left"></i> Description</label>
                <textarea id="description" name="description" rows="4" 
                          placeholder="Enter task description"><?php echo htmlspecialchars($task['description']); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="priority"><i class="fas fa-flag"></i> Priority</label>
                    <select id="priority" name="priority">
                        <option value="low" <?php echo $task['priority'] == 'low' ? 'selected' : ''; ?>>Low</option>
                        <option value="medium" <?php echo $task['priority'] == 'medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="high" <?php echo $task['priority'] == 'high' ? 'selected' : ''; ?>>High</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="due_date"><i class="fas fa-calendar-alt"></i> Due Date</label>
                    <input type="date" id="due_date" name="due_date" 
                           value="<?php echo $task['due_date'] ? htmlspecialchars($task['due_date']) : ''; ?>">
                    <div class="error" id="dateError"></div>
                </div>
                
                <div class="form-group">
                    <label for="status"><i class="fas fa-circle"></i> Status</label>
                    <select id="status" name="status">
                        <option value="pending" <?php echo $task['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="in_progress" <?php echo $task['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="completed" <?php echo $task['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Task
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-error">Task not found!</div>
        <?php endif; ?>
    </div>
    
    <script src="assets/js/validation.js"></script>
</body>
</html>
<!-- Implementation follows similar pattern to create.php -->