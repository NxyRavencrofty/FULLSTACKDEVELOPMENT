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
$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImagePath, ImageFile, AltText, DurationWeeks, LevelID
     FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName');
$stmt->execute();
$levels = $stmt->fetchAll();

// Does this course already have an image? (uploaded or from the images folder)
$hasImage = !empty($record['ImageFile']) || !empty($record['ImagePath']);

// Start the form with the current values
$errors      = [];
$title       = $record['Title'];
$description = $record['Description'] ?? '';
$levelInput  = (string) $record['LevelID'];
$weeksInput  = (string) $record['DurationWeeks'];
$imageAlt    = $record['AltText'] ?? '';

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
    if (($hasFile || $hasImage) && $imageAlt == "") {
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

    // save the changes
    if (empty($errors)) {
        // if there is no new picture, COALESCE keeps the old one
        $sql = "UPDATE Courses SET Title = ?, Description = ?, AltText = ?,
                DurationWeeks = ?, LevelID = ?, ImageFile = COALESCE(?, ImageFile)
                WHERE CourseID = ?";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $imageAlt, $weeks, $levelId, $imageFile, $id]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Could not save the course. Please try again.";
        }
    }

    // only continue if the save worked
    if (empty($errors)) {
        // delete the old picture
        if ($imageFile && !empty($record["ImageFile"])) {
            $old = __DIR__ . "/uploads/" . basename($record["ImageFile"]);
            if (is_file($old)) {
                unlink($old);
            }
        }

        header("Location: index.php");
        exit;
    }
}

$pageTitle  = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

      <section>
        <h2>Edit Course</h2>
        <?php require __DIR__ . '/form.php'; ?>
      </section>

<?php require __DIR__ . '/footer.php'; ?>
