<!DOCTYPE html>
<html>
<head>
    <title>Student GPA System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Enter Subject Details</h2>

<form action="process.php" method="post">
    <label>Subject Name:</label><br>
    <input type="text" name="subject_name" required><br><br>

    <label>Credits:</label><br>
    <input type="number" name="credits" min="1" required><br><br>

    <label>Grade:</label><br>
    <select name="grade" required>
        <option value="O">O</option>
        <option value="A+">A+</option>
        <option value="A">A</option>
        <option value="B+">B+</option>
        <option value="B">B</option>
    </select><br><br>

    <button type="submit">Add Subject</button>
</form>

<br>

<div class="center">
    <a href="result.php">View GPA</a>
</div>

</body>
</html>

