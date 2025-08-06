<?php
session_start();
require_once 'classes/UserController.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$controller = new UserController();
$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'add':
        $controller->add();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'list':
        $controller->listUsers();
        break;
    default:
        $controller->list();
        break;
}
