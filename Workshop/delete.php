<?php
require __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

$stmt = $pdo->prepare('SELECT course_id, title, MainImage FROM Course WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE course_id = :id');
        $del->execute(['id' => $id]);
        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/'
                . basename($record['MainImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Course - The Learning Zone</title>
    <link rel="Stylesheet" href="style.css">
</head>
<body>
    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>