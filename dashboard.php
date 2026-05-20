<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<?php
include 'auth.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ?");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="container">
        <h2>Todo Dashboard</h2>
        <a href="logout.php" class="link-text" style="margin-bottom: 20px; display: inline-block;">Logout</a>

        <form action="add_task.php" method="POST">
            <div class="form-group">
                <input type="text" name="task" placeholder="New task..." required>
            </div>
            <button class="btn">Add Task</button>
        </form>

        <ul class="task-list">
        <?php foreach ($tasks as $task): ?>
            <li class="task-item">
                <span><?= htmlspecialchars($task['task']) ?></span>
                <div class="task-actions">
                    <a href="edit_task.php?id=<?= $task['id'] ?>">✏️</a>
                    <a href="delete_task.php?id=<?= $task['id'] ?>">❌</a>
                </div>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>