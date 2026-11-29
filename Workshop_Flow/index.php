<?php
  require_once 'functions.php';

  // All courses are stored in one array. Each course is its own array.
  $featuredCourses = [
    [
      "title"       => "HTML Basics",
      "description" => "Learn how to structure web pages using semantic HTML.",
      "image"       => "image/HTML.jpg",
      "alt"         => "HTML",
      "category"    => ["Level" => "Beginner", "Length" => 4]
    ],
    [
      "title"       => "CSS Styling",
      "description" => "Style pages with colors, Flexbox, Grid and media queries.",
      "image"       => "image/CSS.jpg",
      "alt"         => "CSS",
      "category"    => ["Level" => "Beginner", "Length" => 5]
    ],
    [
      "title"       => "JavaScript",
      "description" => "Add interactivity to your websites with JavaScript.",
      "image"       => "image/java.jpg",
      "alt"         => "JAVA",
      "category"    => ["Level" => "Intermediate", "Length" => 6]
    ]
  ];

  // Use the functions from functions.php
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- 1. Website Structure: header with branding -->
  <header class="site-header">
    <h1>Learning Hub</h1>
    <p>Your free student learning resource platform</p>
  </header>

  <!-- Navigation menu (Flexbox) -->
  <nav class="main-nav">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#announcements">Announcements</a></li>
    </ul>
  </nav>

  <!-- Main layout: main content + sidebar (CSS Grid) -->
  <div class="page-layout">

    <main>
      <!-- Welcome section -->
      <section id="home" class="section">
        <h2>Welcome to LearnHub</h2>
        <p>LearnHub gives students easy access to courses, study materials, tutorials and multimedia content in one place.</p>
        <figure>
         <img src="image/learnAnything.jpg" alt="Students learning online">
          <figcaption>Figure 1: Learn at your own pace, anywhere.</figcaption>
        </figure>
      </section>

      <!-- Courses section (Grid of cards) -->
      <section id="courses" class="section">
        <h2>Popular Courses</h2>
        <div class="card-grid">
<?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
            <a href="#resources">View resources</a>
          </article>
<?php endforeach; ?>
        </div>
      </section>

      <!-- Beginner courses (array_filter) -->
      <section id="beginner" class="section">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
<?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
            <a href="#resources">View resources</a>
          </article>
<?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map) and total (array_reduce) -->
      <section id="glance" class="section">
        <h2>Course at a glance</h2>
        <ul>
<?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
<?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Resources section -->
      <section id="resources" class="section">
        <h2>Study Resources</h2>
        <article>
          <h3>Study Tips</h3>
          <img class="small-img" src="image/tips.png" alt="study tips">
          <ul>
            <li>Make a weekly study timetable.</li>
            <li>Take short breaks every 45 minutes.</li>
            <li>Practice by building small projects.</li>
          </ul>
        </article>
        <article>
          <h3>Useful Links</h3>
          <ol>
            <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
            <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
            <li><a href="https://css-tricks.com" target="_blank">CSS-Tricks</a></li>
          </ol>
        </article>
      </section>

      <!-- Multimedia section -->
      <section id="media" class="section">
        <h2>Videos and Audio</h2>
        <article>
          <h3>Study Video</h3>
          <video controls width="100%">
            <source src="media/mark.mp4" type="video/mp4">
            <source src="media/mark.ogg" type="video/ogg">
            Your browser does not support the video tag.
          </video>
        </article>
        <article>
          <h3>Study Podcast</h3>
          <audio controls>
            <source src="media/markaudio.mp3" type="audio/mpeg">
            <source src="media/markaudio.ogg" type="audio/ogg">
            Your browser does not support the audio tag.
          </audio>
        </article>
      </section>
    </main>

    <!-- Sidebar -->
    <aside id="announcements" class="sidebar">
      <h2>Announcements</h2>
      <ul>
        <li>New CSS module added this week.</li>
        <li>Quiz on HTML basics on Friday.</li>
        <li>Library open until 8 PM.</li>
      </ul>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#courses">All Courses</a></li>
        <li><a href="#resources">Study Tips</a></li>
        <li><a href="#media">Watch and Listen</a></li>
      </ul>
    </aside>

  </div>

  <!-- Footer (Grid) -->
  <footer class="site-footer">
    <div>
      <h3>Learning Hub</h3>
      <p>Helping students learn better.</p>
    </div>
    <div>
      <h3>Contact</h3>
      <p>Email: info@learninghub.com</p>
    </div>
    <p class="copyright">&copy; 2026 LearnHub. All rights reserved.</p>
  </footer>

</body>
</html>