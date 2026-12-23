<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search   = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 6;

$where  = [];
$params = [];

if ($search !== '') {
  $where[] = 'r.Title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
  $where[] = 'r.CourseID = :course';
  $params['course'] = $courseId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Resource r
              INNER JOIN Course c ON r.CourseID = c.CourseID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Description, r.URL, r.Type,
               r.ThumbnailFile, c.Title AS CourseName, c.Level, c.LengthWeeks'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// The courses for the filter dropdown
$courses = getCourses($pdo);

$pageTitle = 'Home';
require __DIR__ . '/header.php';
?>

  <div class="page-layout">
    <main>
      <section id="home" class="section">
        <h2>Welcome to LearnHub</h2>
        <p>LearnHub gives students easy access to courses, study materials, tutorials and multimedia content in one place.</p>
        <figure>
          <img src="image/learnAnything.jpg" alt="Students learning online">
          <figcaption>Figure 1: Learn at your own pace, anywhere.</figcaption>
        </figure>
      </section>

      <section id="resources" class="section">
        <h2>Study Resources</h2>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search resources"
                 value="<?= e($search) ?>">
          <select name="course">
            <option value="">All courses</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int) $c['CourseID'] ?>"
                  <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= e($c['CourseName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <p class="result-count"><?= $totalRecords ?> record(s) found</p>

        <div class="card-grid resource-grid">
          <?php if (!$resources): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($resources as $row): ?>
            <article class="card">
              <?php if (!empty($row['ThumbnailFile'])): ?>
                <img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                     alt="<?= e($row['Title']) ?>">
              <?php else: ?>
                <img src="image/placeholder.png" alt="">
              <?php endif; ?>
              <h3><?= e($row['Title']) ?></h3>
              <p><?= e($row['Description'] ?? '') ?></p>
              <span class="tag"><?= e($row['CourseName']) ?> &middot; <?= e($row['Level']) ?> &middot; <?= e(formatDuration($row['LengthWeeks'])) ?></span>
              <span class="tag"><?= e($row['Type']) ?></span>
              <a class="open-link" href="<?= e($row['URL']) ?>"
                 <?= preg_match('#^https?://#i', $row['URL']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>Open resource</a>
              <div class="card-actions">
                <a class="btn-edit" href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
                <a class="btn-delete" href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pages">
<?php
// Keep the search and filter values in every page link.
for ($i = 1; $i <= $totalPages; $i++) {
  $linkParams = ['page' => $i];
  if ($search !== '') {
    $linkParams['q'] = $search;
  }
  if ($courseId !== false && $courseId > 0) {
    $linkParams['course'] = $courseId;
  }
  $url = 'index.php?' . http_build_query($linkParams);
  $current = $i === $page ? ' class="current" aria-current="page"' : '';
  echo '<a href="' . e($url) . '"' . $current . '>' . $i . '</a> ';
}
?>
        </nav>
        <?php endif; ?>
      </section>
    </main>

<?php require __DIR__ . '/sidebar.php'; ?>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
