<?php
session_start();
require_once 'classes/Helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        header("Location: index.php");
        exit;
    }

    $error = "Invalid credentials.";
}

include 'views/login_form.php';
