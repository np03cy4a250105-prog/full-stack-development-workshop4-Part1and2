<?php
require 'connect.php';
require_once 'functions.php';

$search = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.ResourceTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resources r INNER JOIN Courses c ON r.CourseID = c.CourseID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.ResourceTitle AS Title, r.Description, c.CourseName, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

$courses = $pdo->query('SELECT CourseID, CourseName FROM Courses ORDER BY CourseName')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">StudyHub</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="add.php">Add Resource</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <!-- Main Page -->
    <div class="page-layout">

        <main>

            <section class="hero" id="home">

                <div class="hero-text">
                    <h1>Learn Better. Achieve More.</h1>

                    <p>
                        Welcome to StudyHub! Explore learning materials,
                        discover new courses and improve your knowledge
                        with useful educational resources.
                    </p>

                    <a href="#courses" class="button">Explore Courses</a>
                </div>

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700"
                        alt="Students studying together">
                    <figcaption>Learning together for a brighter future.</figcaption>
                </figure>

            </section>

            <section class="content-section" id="courses">

                <h2>Popular Courses</h2>

                <p class="section-description">
                    Explore our popular learning subjects.
                </p>

                <form method="get" action="index.php" style="margin-bottom: 20px; display: flex; gap: 10px;">
                    <input type="search" name="q" placeholder="Search resources" 
                           value="<?= htmlspecialchars($search) ?>" style="padding: 8px; flex: 1; border: 1px solid #ccc; border-radius: 4px;">
                           
                    <select name="course" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['CourseID'] ?>"
                                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['CourseName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="button" style="cursor: pointer; padding: 8px 15px;">Search</button>
                    <a href="index.php" style="padding: 8px; text-decoration: none; color: #333; display: flex; align-items: center;">Reset</a>
                </form>

                <div class="course-grid">

                    <?php if (!$resources): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($resources as $row): ?>

                        <article class="course-card">

                            <!-- SECURE IMAGE UPLOAD DISPLAY -->
                            <?php if (!empty($row['ThumbnailFile'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                                    alt="<?= htmlspecialchars($row['Title']) ?>">
                            <?php else: ?>
                                <img
                                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500"
                                    alt="Course placeholder">
                            <?php endif; ?>

                            <div class="card-content">

                                <h3><?= htmlspecialchars($row['Title']) ?></h3>

                                <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
                                
                                <p><strong><?= htmlspecialchars($row['CourseName']) ?></strong></p>

                                <div style="margin-top: 10px;">
                                    <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a> | 
                                    <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <div class="pagination" style="margin-top: 30px; text-align: center;">
                    <?php

                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($courseId !== false && $courseId > 0) {
                            $linkParams['course'] = $courseId;
                        }
                        $url = 'index.php?' . http_build_query($linkParams);
                        
                        $style = ($i === $page) ? 'font-weight: bold; color: #000; font-size: 1.2rem;' : 'color: #6c5ce7; font-size: 1.2rem;';
                        
                        echo '<a href="' . htmlspecialchars($url) . '" style="margin: 0 8px; text-decoration: none; ' . $style . '">' . $i . '</a> ';
                    }
                    ?>
                </div>
            </section>

            <section class="content-section" id="resources">

                <h2>Learning Resources</h2>

                <p class="section-description">
                    Find useful materials to support your studies.
                </p>

                <div class="resource-grid">

                    <article class="resource-card">
                        <h3>📚 Study Notes</h3>
                        <p>Access organised notes for different subjects.</p>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Explore Notes →</a>
                    </article>

                    <article class="resource-card">
                        <h3>📖 Online Books</h3>
                        <p>Read free educational books and textbooks.</p>
                        <a href="https://openstax.org/" target="_blank" rel="noopener noreferrer">Read Books →</a>
                    </article>

                    <article class="resource-card">
                        <h3>💻 Practice Exercises</h3>
                        <p>Improve your skills with practical exercises.</p>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">Start Practising →</a>
                    </article>

                    <article class="resource-card">
                        <h3>📝 Revision Guides</h3>
                        <p>Prepare for examinations using revision materials.</p>
                        <a href="https://www.bbc.co.uk/bitesize" target="_blank" rel="noopener noreferrer">View Guides →</a>
                    </article>

                </div>
            </section>

            <section class="content-section" id="tutorials">

                <h2>Video and Audio Learning</h2>

                <p class="section-description">
                    Learn through multimedia educational content.
                </p>

                <div class="media-grid">

                    <article class="media-card">
                        <h3>Educational Video</h3>

                        <video controls>
                            <source
                                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">
                            Your browser does not support video.
                        </video>

                        <p>Watch educational multimedia content.</p>
                    </article>

                    <article class="media-card">
                        <h3>Audio Learning</h3>

                        <div class="audio-box">
                            <span>🎧</span>
                            <p>Study Focus Audio</p>
                        </div>

                        <audio controls>
                            <source
                                src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>

                        <p>Listen to audio while studying.</p>
                    </article>

                </div>
            </section>

        </main>

        <aside>

            <section class="sidebar-card">
                <h3>📢 Announcements</h3>

                <article>
                    <h4>Welcome to StudyHub!</h4>
                    <p>Explore our learning resources and start your learning journey.</p>
                </article>

                <article>
                    <h4>New Study Materials</h4>
                    <p>New educational resources are available for students.</p>
                </article>
            </section>

            <section class="sidebar-card">
                <h3>💡 Study Tips</h3>

                <ul>
                    <li>Set daily study goals.</li>
                    <li>Take regular breaks.</li>
                    <li>Make organised notes.</li>
                    <li>Practise regularly.</li>
                    <li>Stay motivated.</li>
                </ul>
            </section>

            <section class="sidebar-card">
                <h3>Useful Websites</h3>

                <ul>
                    <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a></li>
                    <li><a href="https://www.coursera.org/" target="_blank" rel="noopener noreferrer">Coursera</a></li>
                    <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a></li>
                    <li><a href="https://www.edx.org/" target="_blank" rel="noopener noreferrer">edX</a></li>
                </ul>
            </section>

            <figure class="sidebar-image">
                <img
                    src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=500"
                    alt="A comfortable study workspace">
                <figcaption>A good environment helps you learn.</figcaption>
            </figure>

        </aside>

    </div>

    <footer id="about">

        <div class="footer-content">

            <div>
                <h2>StudyHub</h2>
                <p>
                    Your learning companion for knowledge,
                    education and academic success.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#tutorials">Tutorials</a>
            </div>

            <div>
                <h3>Contact</h3>
                <p>Email: support@studyhub.com</p>
                <p>Learn something new every day!</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 StudyHub. All Rights Reserved.</p>
        </div>

    </footer>

</body>
</html>