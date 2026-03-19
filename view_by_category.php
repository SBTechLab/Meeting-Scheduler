<?php
include 'auth.php';
include 'db.php';

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View by Category</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1> Meetings by Category</h1>
    <div class="nav-buttons">
        <a href="index.php" class="btn btn-gray">← Back</a>
    </div>

    <?php while ($cat = mysqli_fetch_assoc($categories)):
        $cat_id = intval($cat['id']);
        $result = mysqli_query($conn, "SELECT * FROM meetings WHERE category_id = $cat_id ORDER BY meeting_date ASC, meeting_time ASC");
        $count  = mysqli_num_rows($result);
    ?>
    <h2><?= htmlspecialchars($cat['category_name']) ?> <small style="color:#888;font-size:0.85rem">(<?= $count ?>)</small></h2>

    <?php if ($count === 0): ?>
        <p class="no-data">No meetings in this category.</p>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Participants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['meeting_title']) ?></td>
                    <td><?= date('d M Y', strtotime($row['meeting_date'])) ?></td>
                    <td><?= date('h:i A', strtotime($row['meeting_time'])) ?></td>
                    <td><?= htmlspecialchars($row['participants']) ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-yellow">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-red" onclick="return confirm('Delete this meeting?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php endwhile; ?>
</div>
</body>
</html>
