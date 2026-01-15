<?php
include "db.php";

$subject = $_POST['subject_name'];
$credits = $_POST['credits'];
$grade = $_POST['grade'];

$grade_point = 0;

switch ($grade) {
    case "O": $grade_point = 10; break;
    case "A+": $grade_point = 9; break;
    case "A": $grade_point = 8; break;
    case "B+": $grade_point = 7; break;
    case "B": $grade_point = 6; break;
}

$sql = "INSERT INTO subjects (subject_name, credits, grade, grade_point)
        VALUES ('$subject', '$credits', '$grade', '$grade_point')";

mysqli_query($conn, $sql);

header("Location: index.php");
?>

