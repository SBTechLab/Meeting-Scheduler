<?php
include 'auth.php';
include 'db.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM meetings WHERE id = $id");
    header("Location: index.php?msg=Meeting deleted successfully");
} else {
    header("Location: index.php?msg=Invalid meeting ID");
}
exit;
