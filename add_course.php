<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>
<h1>Add Course</h1>
<form method="POST">
    Course Name: <input type="text" name="course_name" required><br><br>
    Credits: <input type="number" name="credits" required><br><br>
    Instructor: <input type="text" name="instructor" required><br><br>
    <input type="submit" value="Add Course">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = $_POST['course_name'];
    $credits = $_POST['credits'];
    $instructor = $_POST['instructor'];

    $sql = "INSERT INTO Courses (course_name, credits, instructor) VALUES ('$course_name', '$credits', '$instructor')";
    if ($conn->query($sql) === TRUE) {
        echo "Course added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
