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
  'SELECT ResourceID, Title, ThumbnailFile FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
  exit('Record not found.');
}

$error = '';

// Only a POST request deletes. Opening the page with a link never does.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM Resource WHERE ResourceID = :id');
    $del->execute(['id' => $id]);

    if (!empty($resource['ThumbnailFile'])) {
      $path = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
      if (is_file($path)) {
        unlink($path);
      }
    }
    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'This record could not be deleted. It may still be in use.';
  }
}

$pageTitle = 'Delete resource';
require __DIR__ . '/header.php';
?>

  <div class="page-layout one-col">
    <main>
      <section class="section">
        <h2>Delete resource</h2>
        <?php if ($error): ?>
          <p class="errors"><?= e($error) ?></p>
        <?php endif; ?>
        <p>Are you sure you want to delete
           <strong><?= e($resource['Title']) ?></strong>?</p>
        <form method="post" class="form-actions">
          <button type="submit" class="danger">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
