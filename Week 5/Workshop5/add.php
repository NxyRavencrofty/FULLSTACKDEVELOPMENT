<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName');
$stmt->execute();
$levels = $stmt->fetchAll();

$errors      = [];
$title       = '';
$description = '';
$levelInput  = '';
$weeksInput  = '';
$imageAlt    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelInput  = trim($_POST['level_id'] ?? '');
    $weeksInput  = trim($_POST['weeks'] ?? '');
    $imageAlt    = trim($_POST['image_alt'] ?? '');

    // check the form
    if ($title == "" || mb_strlen($title) > 100) {
        $errors[] = "Please enter a title (max 100 letters).";
    }
    if ($description == "" || mb_strlen($description) > 255) {
        $errors[] = "Please enter a description (max 255 letters).";
    }
    if (mb_strlen($imageAlt) > 255) {
        $errors[] = "Image description is too long.";
    }

    $weeks = (int) $weeksInput;
    if ($weeks < 1 || $weeks > 52) {
        $errors[] = "Weeks must be between 1 and 52.";
    }

    // make sure the level is really in the table
    $levelId = (int) $levelInput;
    $check = $pdo->prepare("SELECT LevelID FROM Levels WHERE LevelID = ?");
    $check->execute([$levelId]);
    if (!$check->fetch()) {
        $errors[] = "Please choose a level.";
    }

    // was a picture chosen?
    $hasFile = isset($_FILES["file"]) && $_FILES["file"]["error"] != UPLOAD_ERR_NO_FILE;
    if ($hasFile && $imageAlt == "") {
        $errors[] = "Please describe the image.";
    }

    // a very big file makes the whole form arrive empty
    if (empty($_POST)) {
        $errors = ["The file is too large."];
    }

    $imageFile = null;
    if (empty($errors) && $hasFile) {
        $imageFile = uploadImage($_FILES["file"], $errors);
    }

    // save the course
    if (empty($errors)) {
        $sql = "INSERT INTO Courses (Title, Description, AltText, DurationWeeks, LevelID, ImageFile)
                VALUES (?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $imageAlt, $weeks, $levelId, $imageFile]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Could not save the course. Please try again.";
        }
    }

    // only continue if the save worked
    if (empty($errors)) {
        header("Location: index.php");
        exit;
    }
}

$pageTitle  = 'Add Course';
$buttonText = 'Add';
require __DIR__ . '/header.php';
?>

      <section>
        <h2>Add Course</h2>
        <?php require __DIR__ . '/form.php'; ?>
      </section>

<?php require __DIR__ . '/footer.php'; ?>
