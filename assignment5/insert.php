<?php
include 'db.php';
$name       = $_POST['name'];
$course     = $_POST['course'];
$books_read = $_POST['books_read'];
$marks      = $_POST['marks'];
$status     = $_POST['status'];
$added_by   = $_POST['added_by'];

$sql = "INSERT INTO t2024csb089 (name, course, books_read, marks, status)
        VALUES ('$name', '$course', '$books_read', '$marks', '$status')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['result' => 'success', 'added_by' => $added_by]);
} else {
    echo json_encode(['result' => 'failed']);
}
?>
