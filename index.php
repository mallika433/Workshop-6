<?php
    include 'db.php';
    $stmt = $conn->prepare("SELECT * FROM students");
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Student List</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <h2>Student List</h2>
        <a href="create.php">Add New Student</a>
        <br><br>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= $s['name'] ?></td>
                <td><?= $s['email'] ?></td>
                <td><?= $s['course'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $s['id'] ?>" class="edit">Edit</a> |
                    <a href="delete.php?id=<?= $s['id'] ?>" class="delete" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

    </body>
</html>
