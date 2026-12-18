<?php
require 'db.php';
$matric = $_GET['matric'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('UPDATE students SET name=?, programme=? WHERE matric=?');
    $stmt->bind_param('sss', $_POST['name'], $_POST['programme'], $_POST['matric']);
    $stmt->execute();
    header('Location: index.php');
    exit;
}
?>
<h2>Edit Student</h2>
<form method="post">
    Existing matric: <input name="matric" value="<?= htmlspecialchars($matric) ?>" required><br>
    New name: <input name="name" maxlength="100" required><br>
    New programme: <input name="programme" maxlength="30" required><br>
    <button>Update</button>
</form>
<a href="index.php">Cancel</a>