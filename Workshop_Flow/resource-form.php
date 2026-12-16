<?php
// Shared form for add.php and edit.php.
// Needs: $values, $errors, $courses, $submitLabel. Optional: $currentImage.
?>
<?php if ($errors): ?>
  <ul class="errors">
  <?php foreach ($errors as $error): ?>
    <li><?= e($error) ?></li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="resource-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100"
         value="<?= e($values['title']) ?>">

  <label for="description">Description (optional)</label>
  <textarea id="description" name="description" rows="3"
            maxlength="255"><?= e($values['description']) ?></textarea>

  <label for="url">URL or file path</label>
  <input type="text" id="url" name="url" maxlength="255"
         placeholder="https://example.com or media/video.mp4"
         value="<?= e($values['url']) ?>">

  <label for="type">Type</label>
  <select id="type" name="type">
    <?php foreach (resourceTypes() as $t): ?>
      <option value="<?= e($t) ?>" <?= $t === $values['type'] ? 'selected' : '' ?>>
        <?= e($t) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id">
    <option value="">-- Choose a course --</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['CourseID'] ?>"
          <?= (int) $c['CourseID'] === $values['courseId'] ? 'selected' : '' ?>>
        <?= e($c['CourseName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <?php if (!empty($currentImage)): ?>
    <p>Current image (kept if you do not choose a new one):</p>
    <img class="small-img" src="uploads/<?= rawurlencode($currentImage) ?>" alt="Current image">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit"><?= e($submitLabel) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>
