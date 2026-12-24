<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// Get the id from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the record
$stmt = $pdo->prepare('SELECT CourseID, Title, ImageFile FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

// How many resources belong to this course? (Resources.CourseID is a foreign key)
$stmt = $pdo->prepare('SELECT COUNT(*) FROM Resources WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$resourceCount = (int) $stmt->fetchColumn();

$error = '';

// Delete only when the form is sent with POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // The course's resources must go first, then the course (all or nothing)
        $pdo->beginTransaction();

        $delResources = $pdo->prepare('DELETE FROM Resources WHERE CourseID = :id');
        $delResources->execute(['id' => $id]);

        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        $pdo->commit();

        // Remove the image file after the DELETE
        if (!empty($record['ImageFile'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ImageFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>

      <section>
        <h2>Delete Course</h2>

        <?php if ($error): ?>
          <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= e($record['Title']) ?></strong>?</p>

        <?php if ($resourceCount > 0): ?>
          <p>This will also delete its <?= $resourceCount ?> resource(s).</p>
        <?php endif; ?>

        <form method="post">
          <div class="form-buttons">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
          </div>
        </form>
      </section>

<?php require __DIR__ . '/footer.php'; ?>
