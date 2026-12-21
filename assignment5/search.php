<?php
include 'db.php';
$q = isset($_GET['q']) ? $_GET['q'] : '';
$sort  = isset($_GET['sort'])  ? $_GET['sort']  : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'asc';
$allowed = ['id', 'name', 'course', 'books_read', 'marks', 'status'];
if (!in_array($sort, $allowed)) $sort = 'id';
if ($order != 'asc' && $order != 'desc') $order = 'asc';

$result = mysqli_query($conn, "SELECT * FROM t2024csb089 
    WHERE name LIKE '%$q%' OR course LIKE '%$q%' OR status LIKE '%$q%'
    ORDER BY $sort $order");
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>
