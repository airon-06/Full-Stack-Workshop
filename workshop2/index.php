
<?php
require_once 'functions.php';

$courses = [
    [
        "title" => "AI/ML",
        "description" => "Learn about Artificial Intelligence and Machine Learning.",
        "image" => "istockphoto-2207141986-612x612.jpg",
        "alt" => "Artificial Intelligence",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn how to create and maintain websites.",
        "image" => "is_web_development_good_career.avif",
        "alt" => "Web Development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming languages and coding skills.",
        "image" => "images.jpg",
        "alt" => "Programming",
        "category" => [
            "Level" => "Advanced",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Airon Pandey</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <nav>
    <a href="#" class="logo">Learning <span>Platform</span></a>
    <div class="nav-links">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#courses">Courses</a>
      <a href="#contact">Contact</a>
    </div>
  </nav>
</header>

<main>
  <div class="content">
    <section class="hero" id="home">
      <video controls width="400">
        <source src="empty-classroom-free-stock-video-footage-download-clips-education-ytmp4.savetube.vip.mp4" type="video/mp4">
      </video>
      <div>
        <p class="eyebrow">Workshop / Kathmandu</p>
        <h1>Courses</h1>
        <p>There are a variety of courses available on our website.</p>
        <a href="#courses" class="button">Explore Courses</a>
      </div>
    </section>

    <section class="gallery-section" id="courses">
      <h2>Available Courses</h2>
      <div class="gallery">
        <?php foreach ($courses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p><?= $course["category"]["Level"] ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="#">Read more</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2>Beginner Courses</h2>
      <div class="gallery">
        <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2>Course at a Glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>

      <p>Total study time: <?= $totalWeeks ?> weeks</p>
    </section>

    <section id="about">
      <h2>Learning Resources</h2>
      <p>Explore educational videos and audio resources.</p>
      <audio controls>
        <source src="classtimer.mp3" type="audio/mpeg">
      </audio>
      <figure>
        <img src="image.jpg" alt="Online learning">
        <figcaption>Online learning resources.</figcaption>
      </figure>
    </section>
  </div>

  <aside>
    <h2>About Us</h2>
    <p>Our platform provides useful educational materials for students.</p>
    <h3>Categories</h3>
    <ul>
      <li>AI/ML</li>
      <li>Web Development</li>
      <li>Programming</li>
    </ul>
  </aside>
</main>

<footer id="contact">
  <p>Learning Platform | Contact: airon@example.com</p>
  <small>© 2026 All Rights Reserved.</small>
</footer>

</body>
</html>
