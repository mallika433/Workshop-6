<?php
include 'db.php';

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']]);

    header("Location: index.php");
    exit;
}
?>

<h2>Add Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <button type="submit" name="add">Add Student</button>
</form>

<br>
<a href="index.php">Back to List</a>
