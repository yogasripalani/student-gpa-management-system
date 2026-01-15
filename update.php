<?php
include "db.php";

$id = $_POST['id'];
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

$sql = "UPDATE subjects 
        SET subject_name='$subject',
            credits='$credits',
            grade='$grade',
            grade_point='$grade_point'
        WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: result.php");
?>
