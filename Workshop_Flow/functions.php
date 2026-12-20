<?php
// Shorter name for htmlspecialchars(): use it on every printed value.
function e($value): string {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Turns a number into text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks): string {
  $weeks = (int) $weeks;   // the database may give the number as text
  return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

// Allowed values for the Type column
function resourceTypes(): array {
  return ['Link', 'Video', 'Audio', 'Document'];
}

// A resource URL is either a real http(s) address or a simple relative path
// such as media/mark.mp4. This blocks values like javascript:alert(1).
function isSafeResourceUrl(string $url): bool {
  if (preg_match('#^https?://#i', $url)) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
  }
  return preg_match('#^[A-Za-z0-9_\-./]+$#', $url) === 1
      && $url[0] !== '/'
      && strpos($url, '..') === false;
}

// Server-side validation shared by add.php and edit.php.
// Returns [list of error messages, cleaned values].
function validateResourceInput(PDO $pdo, array $input): array {
  $errors = [];
  $values = [
    'title'       => trim($input['title'] ?? ''),
    'description' => trim($input['description'] ?? ''),
    'url'         => trim($input['url'] ?? ''),
    'type'        => $input['type'] ?? '',
    'courseId'    => filter_var($input['course_id'] ?? '', FILTER_VALIDATE_INT),
  ];

  // Lengths match the VARCHAR sizes in the schema (Title 100, URL 255, Description 255).
  if ($values['title'] === '' || mb_strlen($values['title']) > 100) {
    $errors[] = 'Title is required and must be 100 characters or fewer.';
  }
  if (mb_strlen($values['description']) > 255) {
    $errors[] = 'Description must be 255 characters or fewer.';
  }
  if ($values['url'] === '' || mb_strlen($values['url']) > 255
      || !isSafeResourceUrl($values['url'])) {
    $errors[] = 'Enter a valid http(s) URL or a simple file path (255 characters maximum).';
  }
  if (!in_array($values['type'], resourceTypes(), true)) {
    $errors[] = 'Please choose a valid type.';
  }
  if ($values['courseId'] === false || $values['courseId'] < 1) {
    $errors[] = 'Please choose a valid course.';
  } else {
    $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseID = :id');
    $check->execute(['id' => $values['courseId']]);
    if (!$check->fetchColumn()) {
      $errors[] = 'Please choose an existing course.';
    }
  }
  return [$errors, $values];
}

// Secure image upload (Part 2). Adds messages to $errors.
// Returns [new filename or null, full path of the moved file or null].
function processUpload(?array $file, array &$errors): array {
  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];
  $thumbnailFile = null;
  $uploadedPath  = null;
  $mime          = null;

  // 1. Validate only. Nothing is saved yet.
  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime  = $finfo->file($file['tmp_name']);   // the real type
      if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        $mime = null;
      }
    }
  }

  // 2. Move the file only when every check has passed.
  if (!$errors && $mime !== null) {
    $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
    if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
      $errors[] = 'The image could not be saved.';
      $thumbnailFile = null;
      $uploadedPath  = null;
    }
  }
  return [$thumbnailFile, $uploadedPath];
}

// The courses for the dropdowns (Title is shown as CourseName)
function getCourses(PDO $pdo): array {
  return $pdo->query('SELECT CourseID, Title AS CourseName FROM Course ORDER BY Title')->fetchAll();
}
