<?php

require_once __DIR__ . '/../config/database.php';

class User
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll()
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM users
            ORDER BY id DESC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO users
            (
                nama,
                email,
                password,
                role
            )
            VALUES
            (
                :nama,
                :email,
                :password,
                :role
            )
        ");

        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':email'    => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role'     => $data['role']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE users
            SET
                nama = :nama,
                email = :email,
                role = :role
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'    => $id,
            ':nama'  => $data['nama'],
            ':email' => $data['email'],
            ':role'  => $data['role']
        ]);
    }

    public function updatePassword($id, $password)
    {
        $stmt = $this->conn->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'       => $id,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM users
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }

    public function count()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM users
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}