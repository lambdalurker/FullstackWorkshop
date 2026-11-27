
<?php
require_once 'functions.php';


$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, JavaScript and modern web technologies.",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Develop problem-solving skills and learn programming.",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Explore databases, SQL and data management.",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical and analytical skills.",
        "category" => [
            "Level" => "Advanced",
            "Length" => "5 weeks"
        ]
    ]

];


require_once 'functions.php';


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>LearnHub - Learn Together</title>
</head>

<body>

    <header>
        <h1>LearnHub</h1>
        <p>Your Gateway to Knowledge</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#companion">Learning Tools</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main>

        <!-- Home Section -->
        <section id="home">

            <h2>Learning is Better When We Learn Together.</h2>

            <p>
                Discover new skills, explore educational resources
                and improve your knowledge with LearnHub.
            </p>

            <a href="#courses">Explore Courses</a>

            <figure>
                <img src="image1.jpg"
                    alt="Students collaborating and learning together">
                <figcaption>Learn, Explore and Grow Together</figcaption>
            </figure>

        </section>


        <!-- Courses Section -->
        <section id="courses">

            <h2>Explore Learning Categories</h2>

            <p>Discover different subjects and expand your knowledge.</p>


            <!-- All Courses -->

            <h2>All Featured Courses</h2>

            <?php foreach ($featuredCourses as $course): ?>

                <article>

                    <h3><?= $course["title"] ?></h3>

                    <p><?= $course["description"] ?></p>

                    <p>
                        Level: <?= $course["category"]["Level"] ?>
                    </p>

                    <p>
                        Duration: <?= formatDuration((int) $course["category"]["Length"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>


            <!-- 3.1 ARRAY_FILTER / GET COURSES BY LEVEL -->

            <h2>Beginner Courses</h2>

            <p>Explore courses suitable for beginners.</p>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>

                    <h3><?= $course["title"] ?></h3>

                    <p><?= $course["description"] ?></p>

                    <p>
                        Level: <?= $course["category"]["Level"] ?>
                    </p>

                    <p>
                        Duration: <?= formatDuration((int) $course["category"]["Length"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>


            <!-- 3.2-->

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= $summary ?></li>

                <?php endforeach; ?>

            </ul>


            <!-- 3.3 ARRAY_REDUCE / GET TOTAL WEEKS -->

            <h2>Total Study Time</h2>

            <p>Total study time: <?= $totalWeeks ?> weeks</p>

        </section>


        <!-- Resources Section -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <p>Everything you need to support your learning journey.</p>

            <article>
                <h3>Study Materials</h3>
                <p>Access notes, documents and useful study guides.</p>
                <a href="https://www.w3schools.com/">Explore Materials</a>
            </article>

            <article>
                <h3>Video Tutorials</h3>
                <p>Learn through educational videos and demonstrations.</p>
                <a href="https://www.youtube.com/">Watch Tutorials</a>
            </article>

            <article>
                <h3>Online Documentation</h3>
                <p>Explore documentation and references for different technologies.</p>
                <a href="https://developer.mozilla.org/">Explore Documentation</a>
            </article>

        </section>


        <!-- Learning Companion Section -->
        <section id="companion">

            <h2>Your Personal Learning Companion</h2>

            <p>
                Improve your learning experience with useful
                study tools and educational resources.
            </p>

            <article>
                <h3>Study Planner</h3>
                <p>Organize your study schedule and manage your time.</p>
            </article>

            <article>
                <h3>Practice Exercises</h3>
                <p>Test your knowledge with practice questions.</p>
            </article>

            <article>
                <h3>Learning Goals</h3>
                <p>Set learning goals and track your progress.</p>
            </article>

        </section>


        <!-- Multimedia Section -->
        <section id="media">

            <h2>Learn Through Multimedia</h2>

            <article>
                <h3>Featured Video Lesson</h3>

                <video controls width="400">
                    <source src="video.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>
            </article>

            <article>
                <h3>Educational Audio</h3>

                <audio controls>
                    <source src="audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </article>

        </section>


        <!-- Announcements -->
        <aside>

            <h2>Latest Announcements</h2>

            <ul>
                <li>Welcome to the new academic session!</li>
                <li>New programming resources are available.</li>
                <li>Explore our latest web development tutorials.</li>
            </ul>

        </aside>


        <!-- About Section -->
        <section id="about">

            <h2>About LearnHub</h2>

            <p>
                LearnHub is a student learning platform designed
                to make educational resources accessible to everyone.
                Our goal is to encourage students to explore,
                collaborate and learn new skills.
            </p>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <h2>LearnHub</h2>

        <p>Your journey towards better learning starts here.</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#about">About</a>
        </nav>
        
    </footer>

</body>
</html>
