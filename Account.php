<?php

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Role.php';

abstract class Account
{
    use Database;

    protected int $id;
    protected string $firstname;
    protected string $lastname;
    protected Role $role;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $this->connect();
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    abstract public function getUserId(): ?int;

    abstract public function login(): bool;

    abstract public function signup(): bool;

    public function getUser(): static
    {
        $sql = "SELECT * FROM user WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row) {
            $parts = explode(' ', $row['name'], 2);
            $this->firstname = $parts[0];
            $this->lastname  = $parts[1] ?? '';
            $this->username  = $row['username'];
            $this->password  = $row['password'];
            $this->role      = Role::from($row['role']);
        }
        return $this;
    }

    public function hasUser(): bool
    {
        return $this->getUserId() !== null;
    }

    public function renameBy(string $newName): bool
    {
        try {
            $currentName = $this->firstname . ' ' . $this->lastname;
            if ($currentName === $newName) return false;
            $sql = "UPDATE user SET name = ? WHERE id = ? AND name = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sis", $newName, $this->id, $currentName);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function changeUsername(string $newUsername): bool
    {
        try {
            if ($this->username === $newUsername) return false;
            $old = $this->username;
            $this->username = $newUsername;
            $taken = $this->hasUser();
            $this->username = $old;
            if ($taken) return false;
            $sql = "UPDATE user SET username = ? WHERE id = ? AND username = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sis", $newUsername, $this->id, $this->username);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function changePassword(string $newPassword): bool
    {
        try {
            $sql = "UPDATE user SET password = ? WHERE id = ? AND username = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sis", $newPassword, $this->id, $this->username);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function removeUser(): bool
    {
        try {
            $sql = "DELETE FROM user WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $this->id);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
