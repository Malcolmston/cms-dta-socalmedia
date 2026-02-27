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
    protected ?string $bio        = null;
    protected ?string $image      = null;

    /**
     * Encrypts the given password using a secure hashing algorithm.
     *
     * @param string $password The plain text password to be encrypted.
     * @return string Returns the hashed password.
     */
    public static function encryptPassword (string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verifies whether the provided password matches the given hash.
     *
     * @param string $password The plain text password to verify.
     * @param string $hash The hashed password to compare against.
     * @return bool Returns true if the password matches the hash, otherwise false.
     */
    public static function verifyPassword (string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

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
     * @param string $username The username of the user attempting to log in.
     * @param string $password The password provided by the user for authentication.
     * @return bool Returns true if the login is successful, false otherwise.
     */
    abstract public function login(string $username, string $password): bool;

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
        $sql  = "SELECT u.*, ud.bio, ud.image FROM user u LEFT JOIN userDetail ud ON u.id = ud.user_id WHERE u.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row    = $result->fetch_assoc();
        if ($row) {
            $this->firstname  = $row['firstname'];
            $this->lastname   = $row['lastname'];
            $this->username   = $row['username'];
            $this->password   = $row['password'];
            $this->bday       = $row['bday'];
            $this->age        = $row['age'];
            $this->age_type   = $row['age_type'];
            $this->role       = Role::from($row['role']);
            $this->deleted_at = $row['deleted_at'];
            $this->bio        = $row['bio']   ?? null;
            $this->image      = $row['image'] ?? null;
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
    public function getBio(): ?string       { return $this->bio; }
    public function getImage(): ?string     { return $this->image; }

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
    public function renameBy(string $newFirstname, string $newLastname): bool
    {
        try {
            if ($this->firstname === $newFirstname && $this->lastname === $newLastname) return false;
            $sql  = "UPDATE user SET firstname = ?, lastname = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssi", $newFirstname, $newLastname, $this->id);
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
     * Updates the user's bio in userDetail, inserting a row if one does not yet exist.
     *
     * @param string $bio The new bio text.
     * @return bool Returns true on success, false on failure.
     */
    public function changeBio(string $bio): bool
    {
        try {
            $sql  = "UPDATE userDetail SET bio = ? WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $bio, $this->id);
            $stmt->execute();
            if ($stmt->affected_rows === 0) {
                $sql  = "INSERT INTO userDetail (user_id, bio, location) VALUES (?, ?, ST_SRID(POINT(0, 0), 4326))";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("is", $this->id, $bio);
                $stmt->execute();
            }
            $this->bio = $bio;
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Updates the user's profile image in userDetail (stored as raw binary BLOB),
     * inserting a row if one does not yet exist.
     *
     * @param string $binary Raw binary image data.
     * @return bool Returns true on success, false on failure.
     */
    public function changeImage(string $binary): bool
    {
        try {
            $null = null;
            $sql  = "UPDATE userDetail SET image = ? WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("bi", $null, $this->id);
            $stmt->send_long_data(0, $binary);
            $stmt->execute();
            if ($stmt->affected_rows === 0) {
                $sql  = "INSERT INTO userDetail (user_id, bio, location, image) VALUES (?, '', ST_SRID(POINT(0, 0), 4326), ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ib", $this->id, $null);
                $stmt->send_long_data(1, $binary);
                $stmt->execute();
            }
            $this->image = $binary;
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
