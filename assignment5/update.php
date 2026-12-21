<?php
include 'db.php';
$id         = $_POST['id'];
$name       = $_POST['name'];
$course     = $_POST['course'];
$books_read = $_POST['books_read'];
$marks      = $_POST['marks'];
$status     = $_POST['status'];

$sql = "UPDATE t2024csb089 SET name='$name', course='$course', books_read='$books_read', marks='$marks', status='$status' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    echo "updated";
} else {
    echo "failed";
}
?>
