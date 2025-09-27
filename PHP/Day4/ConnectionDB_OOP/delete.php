<?php
require 'index.php';
require 'home.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $database->delete("users", $id);
    header("Location: allUsers.php?message=User deleted successfully");
    exit();
} else {
    echo "No user id provided";
}
