<?php

require_once __DIR__ . '/Account.php';

class Admin extends Account
{
    public function __construct(string $firstname, string $lastname, string $username, string $password)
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

    public function login(): bool
    {
        try {
            $id = $this->getUserId();
            if ($id === null) return false;
            $this->id = $id;
            $entered  = $this->password;
            $this->getUser();
            // Admin must also match role in DB
            return $this->password === $entered && $this->role === Role::ADMIN;
        } catch (Exception $e) {
            return false;
        }
    }

    public function signup(): bool
    {
        try {
            if ($this->hasUser()) return false;
            $name      = $this->firstname . ' ' . $this->lastname;
            $roleValue = Role::ADMIN->value;
            $sql       = "INSERT INTO user (name, username, password, role) VALUES (?, ?, ?, ?)";
            $stmt      = $this->conn->prepare($sql);
            $stmt->bind_param("ssss", $name, $this->username, $this->password, $roleValue);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
