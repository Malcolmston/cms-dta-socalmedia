<?php

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Role.php';

abstract class Account
{
    use Database;

    protected int $id;
    protected string $firstname;
    protected string $lastname;
    protected ?string $bday    = null;
    protected int $age         = 0;
    protected int $age_type    = 0;
    protected Role $role;
    protected string $username;
    protected string $password;
    protected ?string $deleted_at = null;

    public function __construct()
    {
        $this->connect();
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    abstract public function getUserId(): ?int;

    /**
     * Authenticates the user and establishes a login session.
     *
     * @return bool Returns true if the login is successful, false otherwise.
     */
    abstract public function login(): bool;

    /**
     * Handles the user signup process.
     *
     * @return bool Returns true if the signup operation is successful, otherwise false.
     */
    abstract public function signup(): bool;

    /**
     * Retrieves the user data from the database based on the current user's ID
     * and updates the object's properties with the retrieved values.
     *
     * @return static The current instance with updated user data.
     */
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
            $this->bday       = $row['bday'];
            $this->age        = $row['bday']
                ? (int) date_diff(date_create($row['bday']), date_create('today'))->y
                : 0;
            $this->age_type   = match(true) {
                $this->age <= 10 => 0,
                $this->age < 18  => 1,
                default          => 2,
            };
            $this->role       = Role::from($row['role']);
            $this->deleted_at = $row['deleted_at'];
        }
        return $this;
    }

    public function isDeleted(): bool
    {
        return $this->deleted_at !== null;
    }

    public static function load(int $id): static
    {
        $instance     = new static();
        $instance->id = $id;
        return $instance->getUser();
    }

    public function getId(): int            { return $this->id; }
    public function getFirstname(): string  { return $this->firstname; }
    public function getLastname(): string   { return $this->lastname; }
    public function getBday(): ?string      { return $this->bday; }
    public function getAge(): int           { return $this->age; }
    public function getAgeType(): int       { return $this->age_type; }
    public function getUsername(): string   { return $this->username; }
    public function getRole(): Role         { return $this->role; }

    /**
     * Checks if a user is associated with the current context.
     *
     * @return bool Returns true if a user exists, otherwise false.
     */
    public function hasUser(): bool
    {
        return $this->getUserId() !== null;
    }

    /**
     * Updates the user's name in the database if the new name is different from the current name.
     *
     * @param string $newName The new name to update the user record with.
     * @return bool Returns true if the update was successful, false otherwise.
     */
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

    /**
     * Changes the username of the user if the new username is not already taken.
     *
     * @param string $newUsername The new username to be assigned to the user.
     * @return bool Returns true if the username was successfully changed, false otherwise.
     */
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

    /**
     * Updates the user's password in the database.
     *
     * @param string $newPassword The new password to set for the user.
     * @return bool Returns true if the password was successfully updated, or false on failure.
     */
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

    /**
     * Removes the user associated with the current ID from the database.
     *
     * @return bool Returns true if the user is successfully removed, or false if an exception occurs.
     */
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
