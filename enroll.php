<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Enroll Student</title>
</head>
<body>
<h1>Enroll Student</h1>
<form method="POST">
    Student:
    <select name="student_id" required>
        <?php
        $students = $conn->query("SELECT * FROM Students");
        while ($s = $students->fetch_assoc()) {
            echo "<option value='{$s['student_id']}'>{$s['name']}</option>";
        }
        ?>
    </select><br><br>

    Course:
    <select name="course_id" required>
        <?php
        $courses = $conn->query("SELECT * FROM Courses");
        while ($c = $courses->fetch_assoc()) {
            echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
        }
        ?>
    </select><br><br>

    Enrollment Date: <input type="date" name="enrollment_date" required><br><br>
    <input type="submit" value="Enroll Student">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $date = $_POST['enrollment_date'];

    $sql = "INSERT INTO Enrollments (student_id, course_id, enrollment_date) VALUES ('$student_id', '$course_id', '$date')";
    if ($conn->query($sql) === TRUE) {
        echo "Student enrolled successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
