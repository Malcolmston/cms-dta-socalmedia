<?php

require_once __DIR__ . '/Account.php';

class Basic extends Account
{
    public function __construct(string $firstname = '', string $lastname = '', string $username = '', string $password = '', ?string $bday = null)
    {
        $this->firstname = $firstname;
        $this->lastname  = $lastname;
        $this->username  = $username;
        $this->password  = $password;
        $this->bday      = $bday;
        $this->role      = Role::USER;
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
            $user = $this->getUser();

            if ($user->role !== Role::USER) return false;
            if ($user->username !== $username) return false;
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
            $roleValue = Role::USER->value;
            $sql       = "INSERT INTO user (firstname, lastname, username, password, role, bday) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt      = $this->conn->prepare($sql);
            $stmt->bind_param("ssssss", $this->firstname, $this->lastname, $this->username, $this->password, $roleValue, $this->bday);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function delete(): bool
    {
        try {
            $sql  = "UPDATE user SET deleted_at = NOW() WHERE id = ? AND deleted_at IS NULL";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $this->id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $this->deleted_at = date('Y-m-d H:i:s');
                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function recover(): bool
    {
        try {
            $sql  = "UPDATE user SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $this->id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $this->deleted_at = null;
                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
}
