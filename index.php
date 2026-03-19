<?php include 'auth.php'; include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Meeting Scheduler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1> Meeting Scheduler</h1>

    <div class="nav-buttons">
        <a href="add.php" class="btn btn-green">+ Add Meeting</a>
        <a href="view_by_category.php" class="btn btn-blue"> View by Category</a>
        <a href="logout.php" class="btn btn-red" style="margin-left:auto">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <p class="msg success"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <h2>All Meetings</h2>

    <?php
    $result = mysqli_query($conn, "
        SELECT m.*, c.category_name 
        FROM meetings m 
        LEFT JOIN categories c ON m.category_id = c.id 
        ORDER BY m.meeting_date ASC, m.meeting_time ASC
    ");
    ?>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <p class="no-data">No meetings scheduled yet.</p>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Category</th>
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
                    <td><span class="badge"><?= htmlspecialchars($row['category_name'] ?? 'N/A') ?></span></td>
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
</div>

</body>
</html>
