<?php
require_once __DIR__ . '/../controllers/UserController.php';

$pdo = require __DIR__ . '/../config/db.php';
$userService = new UserService($pdo);
$controller = new UserController($userService);

if (isset($_POST['getUsers'])) {
    $controller->index();
}

if (isset($_POST['getUser'])) {
    $controller->show($_POST['userId']);
}

if (isset($_POST['createUser'])) {
    $controller->store($_POST['username'], $_POST['email']);
}

if (isset($_POST['updateUser'])) {
    $controller->update($_POST['userId'], $_POST['username'], $_POST['email']);
}

if (isset($_POST['deleteUser'])) {
    $controller->destroy($_POST['userId']);
}
