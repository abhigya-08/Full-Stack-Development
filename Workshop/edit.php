<?php
require __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

$stmt = $pdo->prepare(
    'SELECT course_id, title, description, alt_text, level, length, MainImage
     FROM Course WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];
$allowedLevels = ['Beginner', 'Intermediate', 'Expert'];

$title       = $record['title'];
$description = $record['description'] ?? '';
$alt_text    = $record['alt_text'] ?? '';
$level       = $record['level'];
$weeks       = (string) (int) $record['length'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt_text    = trim($_POST['alt_text'] ?? '');
    $level       = trim($_POST['level'] ?? '');
    $weeks       = trim($_POST['weeks'] ?? '');

    $weeksInt = filter_var($weeks, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 100]
    ]);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    elseif ($description === '') {
        $errors[] = 'Description is required.';
    }

    elseif ($alt_text === '' || mb_strlen($alt_text) > 255) {
        $errors[] = 'Alt text is required.';
    }

    elseif (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    elseif ($weeksInt === false) {
        $errors[] = 'Length must be a whole number of weeks (1 to 100).';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET title = :title, description = :description,
                     alt_text = :alt_text, level = :level, length = :length,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'alt_text'    => $alt_text,
                'level'       => $level,
                'length'      => $weeksInt . ' weeks',
                'image'       => $imageFile, // NULL keeps the current image
                'id'          => $id,
            ]);
            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['MainImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course - The Learning Zone</title>
    <link rel="Stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Course</h2>
    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label for="course_id">Course_id</label>
        <input type="text" id="course_id" value="<?= htmlspecialchars($record['course_id']) ?>" disabled>
        <br><br>

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
        <br><br>

        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
        <br><br>

        <label for="alt_text">Alt text</label>
        <input type="text" id="alt_text" name="alt_text" value="<?= htmlspecialchars($alt_text) ?>">
        <br><br>

        <label for="level">Level</label>
        <select id="level" name="level">
            <option value="">-- Choose level --</option>
            <?php foreach ($allowedLevels as $l): ?>
                <option value="<?= htmlspecialchars($l) ?>" <?= $level === $l ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label for="weeks">Length (weeks)</label>
        <input type="number" id="weeks" name="weeks" value="<?= htmlspecialchars($weeks) ?>">
        <br><br>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
            accept="image/jpeg,image/png,image/webp">
        <br><br>

        <button type="submit">Save changes</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>