<?php
require 'index.php';
require 'home.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user = $database->show("users", $id);
}

if (isset($_POST['btn-update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $database->update("users", ["name" => $name, "email" => $email], $id);
    header("Location:allUsers.php?message=User updated successfully");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Edit User</h2>
    <div class="card p-4 shadow w-50 m-auto">
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= $user['id']; ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="<?= $user['name']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="<?= $user['email']; ?>" class="form-control" required>
            </div>
            <button type="submit" name="btn-update" class="btn btn-primary">Update</button>
            <a href="users.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>
