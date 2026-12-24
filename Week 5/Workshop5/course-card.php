<?php
// One course card. Needs the variable $course (one row from the database).
$imageSrc = null;
if (!empty($course['imagefile'])) {
    $imageSrc = 'uploads/' . rawurlencode($course['imagefile']);   // uploaded image
} elseif (!empty($course['imagepath'])) {
    $imageSrc = $course['imagepath'];                              // old image from images/
}
?>
            <article class="course">
              <?php if ($imageSrc): ?>
                <img src="<?= e($imageSrc) ?>" alt="<?= e($course['alt'] ?? '') ?>">
              <?php endif; ?>
              <div class="course-text">
                <h3><?= e($course['title']) ?></h3>
                <p><?= e($course['description'] ?? '') ?></p>
                <p class="course-tags">
                  <span><?= e($course['level']) ?></span>
                  <span><?= e(formatDuration($course['weeks'])) ?></span>
                </p>
                <p class="actions">
                  <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                </p>
              </div>
            </article>
