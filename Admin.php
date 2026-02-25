<?php

require_once __DIR__ . '/Account.php';
require_once __DIR__ . '/Basic.php';

class Admin extends Account
{
    public function __construct(string $firstname = '', string $lastname = '', string $username = '', string $password = '')
    {
        $this->firstname = $firstname;
        $this->lastname  = $lastname;
        $this->username  = $username;
        $this->password  = $password;
        $this->role      = Role::ADMIN;
        parent::__construct();
    }

    public function getUserId(): ?int
    {
        $sql = "SELECT id FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $this->username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return $result->fetch_assoc()['id'];
        }
        return null;
    }

    public function login(string $username, string $password): bool
    {
        try {
            $id = $this->getUserId();
            if ($id === null) return false;
            $this->id = $id;
            $this->getUser();

            if ($this->role !== Role::ADMIN) return false;
            if ($this->username !== $username) return false;
            if ($this->isDeleted()) return false;

            return Account::verifyPassword($password, $this->password);
        } catch (Exception $e) {
            return false;
        }
    }

    public function signup(): bool
    {
        try {
            if ($this->hasUser()) return false;
            $roleValue = Role::ADMIN->value;
            $sql       = "INSERT INTO user (firstname, lastname, username, password, role, bday) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt      = $this->conn->prepare($sql);
            $stmt->bind_param("ssssss", $this->firstname, $this->lastname, $this->username, $this->password, $roleValue, $this->bday);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $sql  = "DELETE FROM user WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            return $stmt->affected_rows > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAll(): array
    {
        $sql    = "SELECT * FROM user";
        $result = $this->conn->query($sql);
        $users  = [];
        while ($row = $result->fetch_assoc()) {
            $parts = explode(' ', $row['name'], 2);
            $firstname = $parts[0];
            $lastname  = $parts[1] ?? '';
            $role = Role::from($row['role']);
            $users[] = $role === Role::ADMIN
                ? new Admin($firstname, $lastname, $row['username'], $row['password'])
                : new Basic($firstname, $lastname, $row['username'], $row['password']);
        }
        return $users;
    }
}
