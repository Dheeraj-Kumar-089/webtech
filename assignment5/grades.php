<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM t2024csb089");
$rows  = [];
$marks = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[]  = $row;
    $marks[] = (float)$row['marks'];
}
function calcStats($marksArray) {
    $total = array_sum($marksArray);
    $count = count($marksArray);
    $avg   = $count > 0 ? $total / $count : 0;
    return ['total' => $total, 'avg' => round($avg, 2)];
}
function getGrade($mark) {
    if ($mark >= 80) return 'A';
    if ($mark >= 60) return 'B';
    return 'C';
}
$stats = calcStats($marks);
$output = [];
foreach ($rows as $row) {
    $row['grade'] = getGrade((float)$row['marks']);
    $output[] = $row;
}
echo json_encode([
    'total'   => $stats['total'],
    'avg'     => $stats['avg'],
    'records' => $output
]);
?>
