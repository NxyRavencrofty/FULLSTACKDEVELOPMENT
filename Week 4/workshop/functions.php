<?php
// This file has only functions. No HTML, no data, no page output.

// Makes a value safe to print inside HTML
function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Takes a number and returns text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
  $weeks = (int) $weeks;
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Takes the list and a level name, returns a shorter list
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["level"] === $level
  );
}

// Takes the list, returns a list of text lines like "Title (4 weeks)"
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["weeks"]) . ")",
    $courses
  );
}

// Takes the list, returns the total number of weeks
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["weeks"],
    0
  );
}

// Checks the picture and saves it in the uploads folder.
// Returns the new file name, or an empty text if there is a problem.
function uploadImage($file, &$errors) {
  if ($file["error"] !== UPLOAD_ERR_OK) {
    $errors[] = "Upload failed. Please try again.";
    return "";
  }
  if ($file["size"] > 2 * 1024 * 1024) {
    $errors[] = "Image must be smaller than 2 MB.";
    return "";
  }

  // check the real type of the file, not only its name
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $type = $finfo->file($file["tmp_name"]);
  $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
  if (!isset($types[$type])) {
    $errors[] = "Only JPG, PNG or WEBP images are allowed.";
    return "";
  }

  $folder = __DIR__ . "/uploads/";
  if (!is_dir($folder)) {
    mkdir($folder, 0755);
  }

  // random name so two pictures never clash
  $name = uniqid() . "." . $types[$type];
  if (!move_uploaded_file($file["tmp_name"], $folder . $name)) {
    $errors[] = "Image could not be saved.";
    return "";
  }
  return $name;
}
