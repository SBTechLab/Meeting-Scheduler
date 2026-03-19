<?php
include 'auth.php';
include 'db.php';

$id = intval($_GET['id'] ?? 0);
$meeting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM meetings WHERE id = $id"));

if (!$meeting) {
    header("Location: index.php?msg=Meeting not found");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = mysqli_real_escape_string($conn, trim($_POST['meeting_title']));
    $date         = $_POST['meeting_date'];
    $time         = $_POST['meeting_time'];
    $participants = mysqli_real_escape_string($conn, trim($_POST['participants']));
    $category_id  = intval($_POST['category_id']);

    if ($title && $date && $time && $participants) {
        mysqli_query($conn, "UPDATE meetings SET
            meeting_title='$title', meeting_date='$date', meeting_time='$time',
            participants='$participants', category_id=$category_id
            WHERE id=$id");
        header("Location: index.php?msg=Meeting updated successfully");
        exit;
    }
    $error = "All fields are required.";
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Meeting</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1> Edit Meeting</h1>
    <?php if (!empty($error)): ?>
        <p class="msg error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Meeting Title</label>
        <input type="text" name="meeting_title" value="<?= htmlspecialchars($meeting['meeting_title']) ?>" required>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $meeting['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Date</label>
        <input type="date" name="meeting_date" value="<?= $meeting['meeting_date'] ?>" required>

        <label>Time</label>
        <input type="time" name="meeting_time" value="<?= $meeting['meeting_time'] ?>" required>

        <label>Participants</label>
        <input type="text" name="participants" value="<?= htmlspecialchars($meeting['participants']) ?>" required>

        <div class="form-actions">
            <button type="submit" class="btn btn-yellow">Update Meeting</button>
            <a href="index.php" class="btn btn-gray">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
