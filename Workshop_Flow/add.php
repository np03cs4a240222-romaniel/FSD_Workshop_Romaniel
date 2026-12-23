<?php
require 'auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$values = [
  'title' => '', 'description' => '', 'url' => '',
  'type' => 'Link', 'courseId' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  [$errors, $values] = validateResourceInput($pdo, $_POST);
  [$thumbnailFile, $uploadedPath] = processUpload($_FILES['file'] ?? null, $errors);

  // 3. Save to the database.
  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'INSERT INTO Resource (Title, Description, URL, Type, CourseID, ThumbnailFile)
         VALUES (:title, :description, :url, :type, :course, :thumbnail)'
      );
      $stmt->execute([
        'title'       => $values['title'],
        'description' => $values['description'] === '' ? null : $values['description'],
        'url'         => $values['url'],
        'type'        => $values['type'],
        'course'      => $values['courseId'],
        'thumbnail'   => $thumbnailFile,   // NULL when no file was chosen
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($uploadedPath !== null && is_file($uploadedPath)) {
        unlink($uploadedPath);             // remove the unused new upload
      }
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$courses     = getCourses($pdo);
$pageTitle   = 'Add resource';
$submitLabel = 'Add resource';
require __DIR__ . '/header.php';
?>

  <div class="page-layout one-col">
    <main>
      <section class="section">
        <h2>Add resource</h2>
<?php require __DIR__ . '/resource-form.php'; ?>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
