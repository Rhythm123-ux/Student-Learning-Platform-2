<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML Foundations",
        "description" => "Learn semantic tags, links, lists, images and forms.",
        "image" => "images/course-html.jpg",
        "alt" => "Lines of HTML code on a dark computer screen",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "CSS Styling & Layout",
        "description" => "Style pages with Flexbox, Grid and media queries.",
        "image" => "images/course-css.avif",
        "alt" => "Purple web page design with colourful 3D spheres",
        "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
        "title" => "Programming Logic",
        "description" => "Think like a developer: variables, conditions and loops.",
        "image" => "images/course-programming.avif",
        "alt" => "Program code displayed on a dark background",
        "category" => ["Level" => "Intermediate", "Length" => "7 weeks"]
    ],
    [
        "title" => "Study Skills",
        "description" => "Plan your time, take notes and prepare for exams.",
        "image" => "images/library.jpeg",
        "alt" => "Books in a library",
        "category" => ["Level" => "Beginner", "Length" => "1 week"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="images/logo.webp" alt="StudyNest logo" class="logo">
      <div>
        <h1>StudyNest</h1>
        <p class="tagline">Learn. Practice. Grow.</p>
      </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#media">Videos &amp; Audio</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page-layout">

    <main>

      <section id="home" class="hero">
        <figure>
          <img src="images/welcome.webp" alt="Welcome picture for the StudyNest learning platform">
          <figcaption>Figure 1: StudyNest helps students learn at their own pace.</figcaption>
        </figure>
        <div class="hero-text">
          <h2>Welcome to the Student Learning Resource Platform</h2>
          <p>StudyNest brings courses, notes, videos and practice material into one place so every student can find
             what they need quickly. Whether you are starting web development or revising for an exam, begin here.</p>
          <p><a class="btn" href="#courses">Explore Courses</a>
             <a class="btn btn-outline" href="#tutorials">Start a Tutorial</a></p>
        </div>
      </section>

      <section id="courses">
        <h2>Popular Courses</h2>
        <p>Pick a course and follow the modules in order. Every course is free for enrolled students.</p>
        <div class="card-row">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <ul>
              <li>Level: <?= $course["category"]["Level"] ?></li>
              <li>Length: <?= $course["category"]["Length"] ?></li>
            </ul>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-row">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <ul>
              <li>Level: <?= $course["category"]["Level"] ?></li>
              <li>Length: <?= $course["category"]["Length"] ?></li>
            </ul>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="materials">
        <h2>Study Materials</h2>
        <p>Download notes and cheat sheets, grouped by category.</p>
        <div class="resource-grid">
          <article class="resource featured">
            <h3>Complete Web Development Roadmap</h3>
            <p>A step-by-step plan from HTML to deployment. This featured guide spans two grid columns.</p>
            <ol>
              <li>Learn HTML and CSS</li>
              <li>Add JavaScript</li>
              <li>Learn PHP and databases</li>
              <li>Deploy your project</li>
            </ol>
          </article>
          <article class="resource">
            <h3>HTML Cheat Sheet</h3>
            <p>Common tags on one page.</p>
            <a href="#materials">Download PDF</a>
          </article>
          <article class="resource">
            <h3>CSS Flexbox Guide</h3>
            <p>Every flex property explained.</p>
            <a href="#materials">Download PDF</a>
          </article>
          <article class="resource">
            <h3>CSS Grid Guide</h3>
            <p>Build layouts with rows and columns.</p>
            <a href="#materials">Download PDF</a>
          </article>
          <article class="resource">
            <h3>Git &amp; GitHub Notes</h3>
            <p>Commit, branch and push your code.</p>
            <a href="#materials">Download PDF</a>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Videos &amp; Audio</h2>
        <p>Watch the introduction and listen to focus music while you study.</p>
        <div class="media-row">
          <figure class="media-box">
            <video controls poster="images/video-poster.png" preload="metadata">
              <source src="media/intro.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <figcaption>Video: Short welcome to StudyNest.</figcaption>
          </figure>

          <figure class="media-box">
            <img src="images/library.jpeg" alt="Books in a library">
            <audio controls preload="metadata">
              <source src="media/music.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <figcaption>Audio: Calm focus music for study sessions.</figcaption>
          </figure>
        </div>
      </section>

      <section id="tutorials">
        <h2>Featured Tutorials</h2>
        <article class="tutorial">
          <h3>Build Your First Web Page</h3>
          <p>Follow these steps to publish a simple page:</p>
          <ul>
            <li>Create a folder and an <code>index.html</code> file.</li>
            <li>Add a header, navigation, main content and footer.</li>
            <li>Link a CSS file and style your layout.</li>
            <li>Upload it to your student server.</li>
          </ul>
        </article>
        <article class="tutorial">
          <h3>Make Any Page Responsive</h3>
          <p>Add the viewport meta tag, use flexible units, and write media queries for tablet (768px) and desktop
             (1024px) screens. Test by resizing your browser window.</p>
        </article>
      </section>

    </main>

    <aside class="sidebar">
      <section class="side-box">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 1:</strong> Workshop submission is due this week.</li>
          <li><strong>New:</strong> Git and GitHub guide added.</li>
          <li><strong>Reminder:</strong> Upload your project to the server.</li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
          <li><a href="https://fullstack.bicnepal.edu.np/guide" target="_blank" rel="noopener">Student Server Guide</a></li>
        </ul>
      </section>

      <section class="side-box">
        <figure>
          <img src="images/students.jpeg" alt="Students studying together">
          <figcaption>Join a study group today.</figcaption>
        </figure>
      </section>
    </aside>

  </div>

  <footer id="contact" class="site-footer">
    <div>
      <h2>StudyNest</h2>
      <p>A free learning resource platform for students.</p>
    </div>
    <div>
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
      </ul>
    </div>
    <div>
      <h2>Contact</h2>
      <p>Email: <a href="mailto:hello@studynest.example">hello@studynest.example</a></p>
      <p>Kathmandu, Nepal</p>
    </div>
    <p class="copyright">&copy; 2026 StudyNest. Week 2 Workshop project.</p>
  </footer>

</body>
</html>