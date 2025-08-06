<h2>User List</h2>

<form method="GET" action="index.php">
    <input type="hidden" name="action" value="list">
    <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit">Search</button>
</form>

<a href="index.php?action=add">Add New User</a> | 
<a href="logout.php">Logout</a><br><br>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Created At</th><th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= $user['created_at'] ?></td>
        <td>
            <a href="index.php?action=edit&id=<?= $user['id'] ?>">Edit</a> |
            <a href="index.php?action=delete&id=<?= $user['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
