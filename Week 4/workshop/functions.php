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
