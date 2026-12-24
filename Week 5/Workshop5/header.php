<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Study Corner - Student Learning Resources') ?></title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header class="site-header">
    <div class="brand">
      <h1>Study Corner</h1>
      <p>Free learning resources for students</p>
    </div>
    <p class="header-note">Semester 1 &ndash; Week 5</p>
  </header>

  <nav class="main-nav">
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#beginner">Beginner</a></li>
      <li><a href="index.php#glance">At a Glance</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#video">Video Lesson</a></li>
      <li><a href="index.php#audio">Audio</a></li>
      <li><a href="add.php">Add Course</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="page">

    <main>
