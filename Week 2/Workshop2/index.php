<?php
  // load the functions (only once, even if this line is written twice)
  require_once 'functions.php';

  // All the courses are stored in ONE array.
  // Every course is its own array and uses the same names.
  $featuredCourses = [
    [
      "title" => "Intro to HTML",
      "description" => "Learn what tags and elements are and build your first web page.",
      "image" => "images/html-course.png",
      "alt" => "A laptop screen showing HTML code with a red HTML label",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "CSS Basics",
      "description" => "Make your pages look good using colours, fonts and layouts.",
      "image" => "images/css-course.png",
      "alt" => "A laptop with the word CSS on a blue screen",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title" => "Study Skills",
      "description" => "Simple habits that help you remember more and stress less.",
      "image" => "images/study-skills.png",
      "alt" => "A student writing notes in a book next to a laptop in a library",
      "category" => ["Level" => "Beginner", "Length" => "2 weeks"]
    ],
    [
      "title" => "Group Project Skills",
      "description" => "Work in a team, share the tasks and finish a project together.",
      "image" => "images/study-group.png",
      "alt" => "A group of students sitting together in a library, studying and talking",
      "category" => ["Level" => "Intermediate", "Length" => "3 weeks"]
    ],
    [
      "title" => "Responsive Web Design",
      "description" => "Use Flexbox, Grid and media queries so a page fits every screen.",
      "image" => "images/css-course.png",
      "alt" => "A laptop with the word CSS on a blue screen",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
      "title" => "Forms and Tables in HTML",
      "description" => "Build forms, tables and well organised pages with HTML.",
      "image" => "images/html-course.png",
      "alt" => "A laptop screen showing HTML code with a red HTML label",
      "category" => ["Level" => "Intermediate", "Length" => "3 weeks"]
    ]
  ];

  // The built-in array functions are used inside functions.php
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- this line makes the page fit phone screens -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Corner - Student Learning Resources</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header class="site-header">
    <div class="brand">
      <h1>Study Corner</h1>
      <p>Free learning resources for students</p>
    </div>
    <p class="header-note">Semester 1 &ndash; Week 2</p>
  </header>

  <nav class="main-nav">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner</a></li>
      <li><a href="#glance">At a Glance</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#video">Video Lesson</a></li>
      <li><a href="#audio">Audio</a></li>
    </ul>
  </nav>

  <div class="page">

    <main>

      <!-- Home / welcome -->
      <section id="home">
        <h2>Welcome to Study Corner</h2>
        <figure>
          <img src="images/banner.png" alt="A study desk with a laptop, a stack of books, a coffee mug, notebooks and a plant">
          <figcaption>A good study space makes learning easier.</figcaption>
        </figure>
        <p>
          Study Corner is a small website made for students. Here you can find
          beginner courses, useful links, a short video lesson and some audio
          tips to help you study.
        </p>
        <p>
          If you are new to web development, start with the <a href="#courses">Courses</a>
          section and work through them one at a time.
        </p>
      </section>

      <!-- All courses -->
      <section id="courses">
        <h2>Courses</h2>

        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="course">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="course-text">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <p class="course-tags">
                  <span><?= $course["category"]["Level"] ?></span>
                  <span><?= $course["category"]["Length"] ?></span>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Beginner courses (array_filter is inside getCoursesByLevel) -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to this? Start here. These courses are all at Beginner level.</p>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="course-text">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <p class="course-tags">
                  <span><?= $course["category"]["Level"] ?></span>
                  <span><?= $course["category"]["Length"] ?></span>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map and array_reduce are inside the functions) -->
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <!-- Resources -->
      <section id="resources">
        <h2>Useful Resources</h2>
        <p>These websites are free and good for beginners.</p>

        <div class="resource-list">
          <article>
            <h3>Reading and Tutorials</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a> &ndash; guides for HTML, CSS and JavaScript</li>
              <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a> &ndash; short lessons with examples</li>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank">Guide to Flexbox</a> &ndash; a picture guide to every flex property</li>
            </ul>
          </article>

          <article>
            <h3>Practice</h3>
            <ol>
              <li>Write a page about yourself using headings and a list.</li>
              <li>Add an image with alt text.</li>
              <li>Style the page with an external CSS file.</li>
              <li>Make it work on a phone.</li>
            </ol>
          </article>

          <article>
            <h3>Tools</h3>
            <ul>
              <li><a href="https://code.visualstudio.com/" target="_blank">Visual Studio Code</a></li>
              <li><a href="https://git-scm.com/" target="_blank">Git</a></li>
              <li><a href="https://github.com/" target="_blank">GitHub</a></li>
            </ul>
          </article>
        </div>
      </section>

      <!-- Video (YouTube only) -->
      <section id="video">
        <h2>Video Lesson: HTML for Beginners</h2>
        <p>
          This is a free YouTube playlist with 34 lessons that teach HTML from
          the start. Use the playlist button inside the player to pick a lesson.
        </p>

        <figure>
          <iframe
            class="youtube-player"
            src="https://www.youtube.com/embed/videoseries?list=PL724pdDXl9Q1KxL7dQ6HlyjO7tbJzfh5f"
            title="HTML Free Course - HTML Tutorial for Beginners (Hindi)"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            referrerpolicy="strict-origin-when-cross-origin"
            allowfullscreen>
          </iframe>
          <figcaption>HTML Free Course by Programming GuruJi (in Hindi).</figcaption>
        </figure>
      </section>

      <!-- Audio (sound only, the YouTube video stays hidden) -->
      <section id="audio">
        <h2>Audio: Study Music</h2>
        <p>Play this while you read or write code. Only the sound plays, there is no video.</p>

        <!-- the YouTube player is moved off screen, so you only hear the sound -->
        <div class="audio-hidden">
          <div id="audio-player"></div>
        </div>

        <div class="audio-controls">
          <button type="button" id="audio-play">Play</button>
          <button type="button" id="audio-pause">Pause</button>
        </div>

        <script>
          var audioPlayer;

          // load the YouTube player code
          var ytScript = document.createElement("script");
          ytScript.src = "https://www.youtube.com/iframe_api";
          document.head.appendChild(ytScript);

          // YouTube calls this function when it is ready
          function onYouTubeIframeAPIReady() {
            audioPlayer = new YT.Player("audio-player", {
              height: "1",
              width: "1",
              videoId: "0yVQfdUNDDM"
            });
          }

          document.getElementById("audio-play").onclick = function () {
            if (audioPlayer) { audioPlayer.playVideo(); }
          };

          document.getElementById("audio-pause").onclick = function () {
            if (audioPlayer) { audioPlayer.pauseVideo(); }
          };
        </script>
      </section>

    </main>

    <!-- Sidebar -->
    <aside>
      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#beginner">Beginner courses</a></li>
          <li><a href="#resources">Websites to read</a></li>
          <li><a href="#video">Watch the video</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Deadlines</h2>
        <ul>
          <li>Workshop 2 &ndash; end of week 2</li>
          <li>Quiz &ndash; week 3</li>
          <li>Project &ndash; week 6</li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Tip of the Week</h2>
        <p>Study for 25 minutes, then take a 5 minute break. It helps you stay focused.</p>
      </section>

      <section class="side-box">
        <h2>Topics</h2>
        <ul class="tags">
          <li>HTML</li>
          <li>CSS</li>
          <li>Git</li>
          <li>Notes</li>
          <li>Revision</li>
        </ul>
      </section>
    </aside>

  </div>

  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <h3>Study Corner</h3>
        <p>Free learning resources for students.</p>
      </div>
      <div>
        <h3>Pages</h3>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
        </ul>
      </div>
      <div>
        <h3>Contact</h3>
        <p>Email: np03cs4a250129@herald.edu.np</p>
        <p>Herald College Kathmandu</p>
      </div>
    </div>
  </footer>

</body>
</html>
