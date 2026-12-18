<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// 1. Read search, filter and page from the URL
$search = trim($_GET['q'] ?? '');
$filter = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
if ($filter === false || $filter < 1) {
    $filter = '';
}
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3; // change to 10 when you have more courses

// 2. Build the WHERE part
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c INNER JOIN Levels l ON c.LevelID = l.LevelID';

// The same columns are used for every list of courses
$columns = 'c.CourseID, c.Title AS title, c.Description AS description,
            c.ImagePath AS imagepath, c.ImageFile AS imagefile, c.AltText AS alt,
            c.DurationWeeks AS weeks, l.LevelName AS level';

// 3. Count the records and work out the pages
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// 4. Get the courses for this page
$sql = 'SELECT ' . $columns . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// 5. All courses (for the Week 2 sections) and levels (for the filter)
$stmt = $pdo->prepare('SELECT ' . $columns . $fromSql . ' ORDER BY c.CourseID');
$stmt->execute();
$allCourses = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName');
$stmt->execute();
$levels = $stmt->fetchAll();

// 6. The Week 2 functions now use the database data
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$pageTitle = 'Study Corner - Student Learning Resources';
require __DIR__ . '/header.php';
?>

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

      <section id="courses">
        <h2>Courses</h2>

        <form method="get" action="index.php#courses" class="search-form">
          <input type="search" name="q" placeholder="Search by title"
                 value="<?= e($search) ?>">

          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['LevelID'] ?>"
                <?= (string) $filter === (string) $level['LevelID'] ? 'selected' : '' ?>>
                <?= e($level['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <p><?= $totalRecords ?> course(s) found</p>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-grid">
          <?php foreach ($rows as $course): ?>
            <?php require __DIR__ . '/course-card.php'; ?>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="pagination">
            <?php
            for ($i = 1; $i <= $totalPages; $i++) {
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }
                $url = 'index.php?' . http_build_query($linkParams) . '#courses';

                if ($i === $page) {
                    echo '<span class="current">' . $i . '</span> ';
                } else {
                    echo '<a href="' . e($url) . '">' . $i . '</a> ';
                }
            }
            ?>
          </div>
        <?php endif; ?>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to this? Start here. These courses are all at Beginner level.</p>

        <?php if (!$beginnerCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <?php require __DIR__ . '/course-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= e($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>
      </section>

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

          var ytScript = document.createElement("script");
          ytScript.src = "https://www.youtube.com/iframe_api";
          document.head.appendChild(ytScript);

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

<?php require __DIR__ . '/footer.php'; ?>
