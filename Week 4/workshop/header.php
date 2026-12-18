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
    <p class="header-note">Semester 1 &ndash; Week 4</p>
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
    </ul>
  </nav>

  <div class="page">

    <main>
