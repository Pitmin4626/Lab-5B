<?php
require 'db.php';
$result = $conn->query('SELECT * FROM students');
?>
<h2>Student Management System</h2>
<a href="add.php">Add Student</a> |
<a href="edit.php">Edit Student</a> |
<a href="delete.php">Delete Student</a>

<table border="1">
    <tr><th>Matric</th><th>Name</th><th>Programme</th><th>Action</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= htmlspecialchars($row['matric']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['programme']) ?></td>
        <td>
            <a href="edit.php?matric=<?= urlencode($row['matric']) ?>">Edit</a> |
            <a href="delete.php?matric=<?= urlencode($row['matric']) ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>