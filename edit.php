<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM subjects WHERE id = $id");
$row = mysqli_fetch_assoc($result);
?>
<head>
    <link rel="stylesheet" href="css/style.css">

</head>
<h2>Edit Subject</h2>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Subject Name:<br>
    <input type="text" name="subject_name"
           value="<?php echo $row['subject_name']; ?>" required><br><br>

    Credits:<br>
    <input type="number" name="credits"
           value="<?php echo $row['credits']; ?>" required><br><br>

    Grade:<br>
    <select name="grade">
        <option <?php if($row['grade']=="O") echo "selected"; ?>>O</option>
        <option <?php if($row['grade']=="A+") echo "selected"; ?>>A+</option>
        <option <?php if($row['grade']=="A") echo "selected"; ?>>A</option>
        <option <?php if($row['grade']=="B+") echo "selected"; ?>>B+</option>
        <option <?php if($row['grade']=="B") echo "selected"; ?>>B</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
