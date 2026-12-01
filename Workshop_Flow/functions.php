<?php

// Turns a number into text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds a list of "Title (Length)" lines
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
    $courses
  );
}

// Adds up the length of all courses
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}