<?php
require 'connect.php';
require_once 'functions.php';

// Get the ID from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Fetch the existing record
$stmt = $pdo->prepare(
    'SELECT ResourceID, ResourceTitle, CourseID, ThumbnailFile
     FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['ResourceTitle'];
$courseId = (int) $resource['CourseID'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Courses WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    if (!$errors) {
        // Update the database
        $stmt = $pdo->prepare(
            'UPDATE Resources SET ResourceTitle = :title, CourseID = :course
             WHERE ResourceID = :id'
        );
        $stmt->execute([
            'title' => $title,
            'course' => $courseId,
            'id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

// Fetch courses for the dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Resource - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">StudyHub</div>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <main style="max-width: 600px; margin: 40px auto; padding: 20px;">
        <h2>Edit Resource</h2>

        <?php if ($errors): ?>
            <ul class="errors" style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" style="display: flex; flex-direction: column; gap: 15px;">
            <div>
                <label for="title">Resource Title</label><br>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" style="width: 100%; padding: 8px;">
            </div>

            <div>
                <label for="course_id">Course</label><br>
                <select id="course_id" name="course_id" style="width: 100%; padding: 8px;">
                    <option value="">-- Choose a course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= (int) $c['CourseID'] ?>" <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['CourseName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="button" style="cursor: pointer;">Save Changes</button>
            <a href="index.php" style="text-align: center;">Cancel</a>
        </form>
    </main>
</body>
</html>