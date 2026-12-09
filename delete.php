<?php
require 'connect.php';
require_once 'functions.php';

// Get the ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Fetch the record so we can show the title on the confirmation page
$stmt = $pdo->prepare(
    'SELECT ResourceID, ResourceTitle FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';
// Only delete if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resources WHERE ResourceID = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Resource - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">StudyHub</div>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <main style="max-width: 600px; margin: 40px auto; padding: 20px; text-align: center;">
        <h2>Delete Resource</h2>

        <?php if ($error): ?>
            <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <p style="font-size: 1.2rem; margin: 20px 0;">
            Are you sure you want to delete <strong><?= htmlspecialchars($resource['ResourceTitle']) ?></strong>?
        </p>

        <form method="post">
            <button type="submit" class="button" style="cursor: pointer; background-color: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin-right: 10px;">
                Yes, delete
            </button>
            <a href="index.php" style="text-decoration: none; color: #666; padding: 10px;">Cancel</a>
        </form>
    </main>
</body>
</html>