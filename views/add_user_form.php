<h2><?= $isEdit ? 'Edit' : 'Add New' ?> User</h2>

<form method="post">
    Name: <input type="text" name="name" value="<?= $user['name'] ?? '' ?>"><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?? '' ?>"><br>
    Password: <input type="password" name="password" value="<?= $user['password'] ?? '' ?>"><br>
    <button type="submit"><?= $isEdit ? 'Update' : 'Create' ?></button>
</form>
<a href="index.php">Back to list</a> |
<a href="logout.php">Logout</a><br><br>

