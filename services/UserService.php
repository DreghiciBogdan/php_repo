<?php
class UserService{
    private $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM User");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM User WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $email) {
        $stmt = $this->pdo->prepare("INSERT INTO User (username, email) VALUES (:username, :email)");
        return $stmt->execute(['username' => $username, 'email' => $email]);
    }

    public function update($id, $username, $email) {
        $stmt = $this->pdo->prepare("UPDATE User SET username = :username, email = :email WHERE id = :id");
        return $stmt->execute(['id' => $id, 'username' => $username, 'email' => $email]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM User WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

}