<?php
require 'index.php';

$user_id = $_SESSION['login_id'];

if (isset($_POST['btn-update'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $encryptedPassword = md5($password);
        $updateQuery = "update users set name='$name', email='$email', password='$encryptedPassword' where id=$user_id";
    } else {
        $updateQuery = "update users set name='$name', email='$email' where id=$user_id";
    }

    $user = $connection->query($updateQuery);

    if ($user) {
        header("location:profile.php?message=user updated successfully");
        exit();
    } else {
        header("location:profile.php?error=failed to update user");
        exit();
    }
}

$query = "SELECT * FROM users WHERE id = $user_id";
$usr = $connection->query($query);
$user = $usr->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Update Profile</h2>
        <div class="card p-4 shadow w-50 m-auto">
            <form method="POST" action="update.php">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="<?= $user['name']; ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?= $user['email']; ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" name="btn-update" class="btn btn-primary">Update</button>
                <a href="profile.php" class="btn btn-danger">Cancel</a>
            </form>
        </div>
    </div>
</body>

</html>

