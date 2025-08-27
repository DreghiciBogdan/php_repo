<?php
require_once __DIR__ . "/../services/UserService.php";

class UserController {
    private $service;
    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function index() {
        $users = $this->service->getAll();
        foreach ($users as $user) {
            echo "id: {$user['id']} - Name: {$user['username']} - Email: {$user['email']}<br>";
        }
    }

    public function show($id) {
        $user = $this->service->getById($id);
        if ($user) {
            echo "id: {$user['id']} - Name: {$user['username']} - Email: {$user['email']}<br>";
        } else {
            echo "User not found";
        }
    }

    public function store($username, $email) {
        $this->service->create($username, $email);
        echo "User created";
    }

    public function update($id, $username, $email) {
        $this->service->update($id, $username, $email);
        echo "User updated";
    }

    public function destroy($id) {
        $this->service->delete($id);
        echo "User deleted";
    }

}