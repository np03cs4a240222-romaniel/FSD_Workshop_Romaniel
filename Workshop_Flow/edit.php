<?php
require 'auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT ResourceID, Title, Description, URL, Type, CourseID, ThumbnailFile
   FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
  exit('Record not found.');
}

$errors = [];
$values = [
  'title'       => $resource['Title'],
  'description' => $resource['Description'] ?? '',
  'url'         => $resource['URL'],
  'type'        => $resource['Type'],
  'courseId'    => (int) $resource['CourseID'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  [$errors, $values] = validateResourceInput($pdo, $_POST);
  [$thumbnailFile, $uploadedPath] = processUpload($_FILES['file'] ?? null, $errors);

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'UPDATE Resource
         SET Title = :title, Description = :description, URL = :url,
             Type = :type, CourseID = :course,
             ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
         WHERE ResourceID = :id'
      );
      $stmt->execute([
        'title'       => $values['title'],
        'description' => $values['description'] === '' ? null : $values['description'],
        'url'         => $values['url'],
        'type'        => $values['type'],
        'course'      => $values['courseId'],
        'thumbnail'   => $thumbnailFile,   // NULL = keep the current image
        'id'          => $id,
      ]);

      // The update worked: now remove the old image, if a new one was saved.
      if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
        $oldPath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
        if (is_file($oldPath)) {
          unlink($oldPath);
        }
      }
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

$courses      = getCourses($pdo);
$currentImage = $resource['ThumbnailFile'];
$pageTitle    = 'Edit resource';
$submitLabel  = 'Save changes';
require __DIR__ . '/header.php';
?>

  <div class="page-layout one-col">
    <main>
      <section class="section">
        <h2>Edit resource</h2>
<?php require __DIR__ . '/resource-form.php'; ?>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
