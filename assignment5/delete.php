<?php


include 'db.php';

$id = $_POST['id'];

if (mysqli_query($conn, "DELETE FROM t2024csb089 WHERE id = $id")) {
    echo "deleted";
} else {
    echo "failed";
}
?>
