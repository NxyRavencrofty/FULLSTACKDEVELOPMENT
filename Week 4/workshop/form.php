<?php
// The form used by add.php and edit.php.
// Variables needed: $errors, $title, $description, $levelInput, $weeksInput,
// $imageAlt, $levels, $buttonText. (edit.php also has $record.)

// Work out the current image (edit page only)
$currentImage = null;
if (isset($record)) {
    if (!empty($record['ImageFile'])) {
        $currentImage = 'uploads/' . rawurlencode($record['ImageFile']);
    } elseif (!empty($record['ImagePath'])) {
        $currentImage = $record['ImagePath'];
    }
}
?>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= e($description) ?></textarea>

    <label for="level_id">Level</label>
    <select id="level_id" name="level_id">
        <option value="">Choose a level</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int) $level['LevelID'] ?>"
                <?= (string) $levelInput === (string) $level['LevelID'] ? 'selected' : '' ?>>
                <?= e($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="weeks">Length (weeks, 1 to 52)</label>
    <input type="number" id="weeks" name="weeks" value="<?= e($weeksInput) ?>">

    <?php if ($currentImage): ?>
        <p class="form-note">Current image:</p>
        <img class="preview" src="<?= e($currentImage) ?>" alt="<?= e($imageAlt) ?>">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <label for="image_alt">Image description (alt text, needed when there is an image)</label>
    <input type="text" id="image_alt" name="image_alt" value="<?= e($imageAlt) ?>">

    <div class="form-buttons">
        <button type="submit"><?= e($buttonText) ?></button>
        <a href="index.php">Cancel</a>
    </div>
</form>
