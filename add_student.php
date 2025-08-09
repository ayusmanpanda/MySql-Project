<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
<h1>Add Student</h1>
<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Department: <input type="text" name="department" required><br><br>
    <input type="submit" value="Add Student">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['department'];

    $sql = "INSERT INTO Students (name, email, department) VALUES ('$name', '$email', '$dept')";
    if ($conn->query($sql) === TRUE) {
        echo "Student added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
