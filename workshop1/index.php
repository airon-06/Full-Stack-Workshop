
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
      <?php
        $resources = [
        [
          "title" => "Workshop"
        ]]
      <div>
        <p class="eyebrow">Workshop</p>
        <h1>Courses</h1>
        <p>There are a variety of courses available on our website.</p>
        <a href="#courses" class="button">Explore Courses</a>
      </div>
    </section>
    <section class="gallery-section" id="courses">
      <h2>Available Courses</h2>
      <div class="gallery">
        <article class="card feature">
          <img src="istockphoto-2207141986-612x612.jpg" alt="AI and ML">
          <div class="card-body">
            <p>01 | AI/ML</p>
            <h3>About AI/ML</h3>
            <p>Learn about Artificial Intelligence and Machine Learning.</p>
            <a href="#">Read more</a>
          </div>
        </article>
        <article class="card">
          <img src="is_web_development_good_career.avif" alt="Web Development">
          <div class="card-body">
            <p>02 | Web Development</p>
            <h3>About Web Development</h3>
            <p>Learn how to create and maintain websites.</p>
            <a href="#">Read more</a>
          </div>
        </article>
        <article class="card">
          <img src="images.jpg" alt="Programming">
          <div class="card-body">
            <p>03 | Programming</p>
            <h3>Programming</h3>
            <p>Learn programming languages and coding skills.</p>
            <a href="#">Read more</a>
          </div>
        </article>
      </div>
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
