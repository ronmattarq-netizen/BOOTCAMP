<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Not allowed!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_task = $_POST['task'];

    $stmt = $db->prepare("UPDATE tasks SET task = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$new_task, $id, $user_id]);

    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Task</title>
</head>
<body>
    <div class="container">
        <h2>Edit Task</h2>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="task" value="<?= htmlspecialchars($task['task']) ?>" required>
            </div>
            <button class="btn">Update Task</button>
        </form>
        <a href="dashboard.php" class="link-text">Back to Dashboard</a>
    </div>
</body>
</html>