<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM subjects");

$totalCredits = 0;
$totalPoints = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>GPA Result</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>GPA Result</h2>

<table border="1">
<tr>
    <th>Subject</th>
    <th>Credits</th>
    <th>Grade</th>
    <th>Action</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['subject_name']}</td>
    <td>{$row['credits']}</td>
    <td>{$row['grade']}</td>
    <td>{$row['grade_point']}</td>
    <td>
         <a href='edit.php?id={$row['id']}'>Edit</a> |
    <a href='delete.php?id={$row['id']}'
       onclick=\"return confirm('Are you sure?')\">Delete</a>
    </td>
</tr>";


    $totalCredits += $row['credits'];
    $totalPoints += $row['credits'] * $row['grade_point'];
}

$gpa = ($totalCredits > 0) ? ($totalPoints / $totalCredits) : 0;
?>

</table>

<h3>Your GPA: <?php echo number_format($gpa, 2); ?></h3>
</body>
</html>

