<?php
require 'connect.php';
require_once 'functions.php';

$errors = [];
$title = '';
$courseId = false;
$thumbnailFile = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    // Check title length (matching your ResourceTitle column)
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
        // Insert into YOUR table (ResourceTitle, Description, CourseID, ResourceType)
        // Note: For now, we are putting a placeholder for Description and ResourceType 
        // because we only have a title field in the form. You can add more inputs later!
        $stmt = $pdo->prepare(
            'INSERT INTO Resources (ResourceTitle, Description, CourseID, ResourceType, ThumbnailFile)
             VALUES (:title, :description, :course, :type, :thumbnail)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => 'Added from the website', // Default description
            'course' => $courseId,
            'type' => 'Study Notes', // Default type
            'thumbnail' => $thumbnailFile,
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
    <title>Add Resource - StudyHub</title>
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
        <h2>Add New Resource</h2>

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

            <button type="submit" class="button" style="cursor: pointer;">Add Resource</button>
            <a href="index.php" style="text-align: center;">Cancel</a>
        </form>
    </main>
</body>
</html>