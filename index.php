<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>College Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>College Course Enrollment System</h1>
<a href="add_student.php">Add Student</a> |
<a href="add_course.php">Add Course</a> |
<a href="enroll.php">Enroll Student</a>

<h2>Enrolled Students</h2>
<table border="1" cellpadding="10">
<tr>
    <th>Student Name</th>
    <th>Department</th>
    <th>Course Name</th>
    <th>Instructor</th>
    <th>Enrollment Date</th>
</tr>
<?php
$sql = "SELECT Students.name, Students.department, Courses.course_name, Courses.instructor, Enrollments.enrollment_date
        FROM Students
        INNER JOIN Enrollments ON Students.student_id = Enrollments.student_id
        INNER JOIN Courses ON Enrollments.course_id = Courses.course_id
        ORDER BY Students.name";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['department']}</td>
                <td>{$row['course_name']}</td>
                <td>{$row['instructor']}</td>
                <td>{$row['enrollment_date']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No records found</td></tr>";
}
?>
</table>

</body>
</html>
