<body>
<h2>Student List</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['id']) ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td>
                <a href="?edit=<?= $s['id'] ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete?');">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<h2><?= $editStudent ? "Edit Student" : "Add Student" ?></h2>
<form method="post">
    <?php if ($editStudent): ?>
        <input type="hidden" name="id" value="<?= $editStudent['id'] ?>">
    <?php endif; ?>
    <label>Name: <input type="text" name="name" required value="<?= $editStudent ? htmlspecialchars($editStudent['name']) : '' ?>"></label><br><br>
    <label>Email: <input type="email" name="email" required value="<?= $editStudent ? htmlspecialchars($editStudent['email']) : '' ?>"></label><br><br>
    <button type="submit" name="<?= $editStudent ? 'update' : 'create' ?>">
        <?= $editStudent ? 'Update' : 'Create' ?>
    </button>
    <?php if ($editStudent): ?>
        <a href="student_crud.php">Cancel</a>
    <?php endif; ?>
</form>
</body>
</html>