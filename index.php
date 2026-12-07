<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Web Development",
    "description" => "Learn HTML, CSS, Flexbox and Grid.",
    "image" => "pic.jpg",
    "alt" => "Web development course",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Java",
    "description" => "Learn classes, objects and inheritance.",
    "image" => "pic.jpg",
    "alt" => "Java programming course",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
  ],
  [
    "title" => "Python",
    "description" => "Learn variables, loops and functions.",
    "image" => "pic.jpg",
    "alt" => "Python programming course",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ],
  [
    "title" => "Unity Game Development",
    "description" => "Build 3D scenes, scripts and a small game.",
    "image" => "pic.jpg",
    "alt" => "Unity game development course",
    "category" => ["Level" => "Intermediate", "Length" => "7 weeks"]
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
  <title>Learning Platform | Binay</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Learning Platform</h1>
    <p>Created by Binay | Computing Student, Herald College</p>
  </header>

  <nav>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner Courses</a></li>
      <li><a href="#tutorials">Tutorials</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#about">About Me</a></li>
    </ul>
  </nav>

  <div class="layout">

    <main>

      <section id="courses">
        <h2>Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> | <?= formatDuration((int) $course["category"]["Length"]) ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> | <?= formatDuration((int) $course["category"]["Length"]) ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="tutorials">
        <h2>Tutorials</h2>
        <article>
          <h3>How to build a web page</h3>
          <ol>
            <li>Write the HTML structure.</li>
            <li>Style it with CSS.</li>
            <li>Use Flexbox and Grid for layout.</li>
            <li>Add media queries.</li>
          </ol>
        </article>
      </section>

      <section id="media">
        <h2>Media</h2>
        <figure>
          <img src="pic2.jpg" alt="Students learning in a class">
          <figcaption>Students learning together</figcaption>
        </figure>
        <video controls>
          <source src="vid.mp4" type="video/mp4">
        </video>
        <audio controls>
          <source src="aud.mp3" type="audio/mpeg">
        </audio>
      </section>

      <section id="about">
        <h2>About Me</h2>
        <p>Hi, I am Binay, a computing student at Herald College. I made this Learning Platform to share the resources I use while studying Java, Python and web development.</p>
        <ul>
          <li>Name: Binay</li>
          <li>College: Herald College</li>
          <li>Student ID: 2644553</li>
          <li>Module: 5CS045 Full Stack Web Development</li>
          <li>Tools: Eclipse, Sublime Text, Unity</li>
        </ul>
      </section>

    </main>

    <aside>
      <h2>Student Details</h2>
      <p>Binay Dangol<br>Herald College<br>ID: 2644553</p>

      <h2>Course at a glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $line): ?>
          <li><?= $line ?></li>
        <?php endforeach; ?>
      </ul>

      <p>Total study time: <?= formatDuration($totalWeeks) ?></p>

      <h2>Announcements</h2>
      <ul>
        <li>33% Off In HTML Course</li>
        <li>23% Off In Python Course</li>
        <li>13% Off In JAVA Course</li>
      </ul>
    </aside>

  </div>

  <footer>
    <p>&copy; 2026 Learning Platform | Made by Binay, Herald College (2644553)</p>
  </footer>

</body>
</html>