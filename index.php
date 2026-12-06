<?php
  require_once 'functions.php';
  $featuredCourses = [
    [
      "title" => "HTML Basics",
      "description" => "Learn how to create a basic web page using HTML.",
      "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=600&q=60",
      "alt" => "Code on a computer screen",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "CSS Basics",
      "description" => "Learn how to style a website using colors, fonts, and layout.",
      "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=60",
      "alt" => "Laptop showing website code",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title" => "Python Basics",
      "description" => "Learn basic programming using Python.",
      "image" => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=60",
      "alt" => "Students programming together on laptops",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
      "title" => "Study Skills",
      "description" => "Learn how to manage time and prepare for exams.",
      "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=60",
      "alt" => "Open books and notes on a desk",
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
  <title>StudyHub - Student Learning Resources</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header>
    <h1>StudyHub</h1>
    <p>A simple website for student learning resources</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#news">News</a></li>
    </ul>
  </nav>

  <main>

    <section id="home">
      <h2>Welcome to StudyHub</h2>
      <p>
        StudyHub is a simple learning website for students. Students can find
        courses, notes, videos, audio lessons, and study tips here.
      </p>

      <figure>
        <img
          src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=60"
          alt="Students studying together with books and laptops">
        <figcaption>Students learning together in a classroom.</figcaption>
      </figure>
    </section>

    <section id="courses">
      <h2>Our Courses</h2>
      <p>We offer simple learning modules for students.</p>

      <div class="course-boxes">
        <?php foreach ($featuredCourses as $course): ?>
          <article>
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="beginner">
      <h2>Beginner Courses</h2>
      <p>These courses are best if you are just starting.</p>

      <div class="course-boxes">
        <?php foreach ($beginnerCourses as $course): ?>
          <article>
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="glance">
      <h2>Course at a Glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
    </section>

    <div class="main-sidebar">

      <section id="resources">
        <h2>Study Resources</h2>

        <article>
          <h3>HTML Notes</h3>
          <p>These notes explain basic HTML tags such as headings, paragraphs, lists, and images.</p>
        </article>

        <article>
          <h3>CSS Notes</h3>
          <p>These notes explain CSS colors, fonts, padding, margin, Flexbox, and Grid.</p>
        </article>

        <article>
          <h3>Python Notes</h3>
          <p>These notes explain variables, data types, if statements, loops, and functions.</p>
        </article>
      </section>

      <aside>
        <h2>Student Information</h2>

        <article>
          <h3>Study Tip</h3>
          <p>Study a little every day instead of studying everything at the last minute.</p>
        </article>

        <article>
          <h3>Library Time</h3>
          <p>The library is open from 9 AM to 5 PM, Monday to Friday.</p>
        </article>

        <article>
          <h3>Quick Links</h3>
          <ul>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
          </ul>
        </article>
      </aside>

    </div>

    <section id="media">
      <h2>Learning Videos and Audio</h2>
      <p>Watch the video and listen to the audio to learn more.</p>

      <figure>
        <iframe
          width="560"
          height="315"
          src="https://www.youtube.com/embed/salY_Sm6mv4"
          title="YouTube video player"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          referrerpolicy="strict-origin-when-cross-origin"
          allowfullscreen>
        </iframe>
        <figcaption>Watch this short video to learn HTML basics.</figcaption>
      </figure>

      <figure>
        <video controls>
          <source
            src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
            type="video/mp4">
          Your browser does not support the video tag.
        </video>
        <figcaption>A short sample video.</figcaption>
      </figure>

      <figure>
        <audio controls>
          <source
            src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
            type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
        <figcaption>Listen to this relaxing music while studying.</figcaption>
      </figure>
    </section>

    <section id="news">
      <h2>Latest News</h2>

      <article>
        <h3>New Notes Added</h3>
        <p>New HTML, CSS, and Python notes have been added to the resources section.</p>
      </article>
    </section>

  </main>

  <footer>
    <p>&copy; 2026 StudyHub. All rights reserved.</p>
    <p>Made for a student learning project.</p>
  </footer>

</body>
</html>