
<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and the basics of website development.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500",
        "alt" => "Computer programming on a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Business Studies",
        "description" => "Understand business management, planning and marketing.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=500",
        "alt" => "Business study materials",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Discover programming, computers and digital technology.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",
        "alt" => "Computer and digital technology",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

// Task 5: Test require_once a second time
require_once 'functions.php';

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

    <!-- Header -->
    <header>
        <div class="logo">StudyHub</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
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

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>">

                            <div class="card-content">

                                <h3><?= $course["title"] ?></h3>

                                <p><?= $course["description"] ?></p>

                                <a href="#resources">Learn More →</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section class="content-section">

                <h2>Beginner Courses</h2>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>">

                            <div class="card-content">

                                <h3><?= $course["title"] ?></h3>

                                <p><?= $course["description"] ?></p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="content-section">

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <section class="content-section">

                <h2>Total Study Time</h2>

                <p>
                    Total study time: <?= getTotalWeeks($featuredCourses) ?> weeks
                </p>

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