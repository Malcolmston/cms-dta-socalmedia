<?php

enum Role: string
{
    case ADMIN = 'admin';
    case USER  = 'user';
}

/**
 * Establishes a connection to the MySQL database.
 *
 * @return mysqli The database connection object.
 */
function connect(): mysqli
{
    $conn = new mysqli("127.0.0.1", "app", "app", "social_media", 3307);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

/**
 * Gets the user ID from the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $username string The username to search for.
 * @return int|null The user ID if found, null otherwise.
 */
function get_user_id($conn, $username): ?int
{
 $sql = "SELECT id FROM user WHERE username = ?";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $username);
 $stmt->execute();
 $result = $stmt->get_result();

 if ($result->num_rows > 0) {
     return $result->fetch_assoc()['id'];
 } else {
     return null;
 }
}

/**
 * Gets the user data from the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to search for.
 * @return array|null The user data if found, null otherwise.
 */
function get_user($conn, $id): ?array
{
    $sql = "SELECT * FROM user WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    if ($row && isset($row['role'])) {
        $row['role'] = Role::from($row['role']);
    }
    return $row;
}

/**
 * Checks if a user exists in the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to check.
 * @return bool True if the user exists, false otherwise.
 */
function has_user($conn, $username): bool
{
    return get_user_id($conn, $username) !== null;
}

/**
 * Renames a user in the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to rename.
 * @param $name string The current user name.
 * @param $newName string The new user name.
 * @return bool True if the rename was successful, false otherwise.
 */
function renameBy($conn, $id, $name, $newName): bool
{
    try {
    if ( get_user($conn, $id) == null ) return false;

    if( $name == $newName) return false;

    $sql = "UPDATE user SET name = ? WHERE id = ? AND name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $newName, $id, $name);
    $stmt->execute();
    return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * Changes a user's username in the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to change the username for.
 * @param $username string The current username.
 * @param $newUsername string The new username.
 * @return bool True if the username change was successful, false otherwise.
 */
function change_username($conn, $id, $username, $newUsername): bool
{
    try {
    if( $username == $newUsername) return false;
    if( has_user($conn, $newUsername)  || !has_user($conn, $username) ) return false;

    $sql = "UPDATE user SET username = ? WHERE id = ? AND username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $newUsername, $id, $username);
    $stmt->execute();
    return true;
    } catch(Exception $e) {
        return false;
    }
}

/**
 * Changes a user's password in the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to change the password for.
 * @param $username string The user's username.
 * @param $password string The new password.
 * @return bool True if the password change was successful, false otherwise.
 */
function change_password($conn, $id, $username, $password): bool
{
    try {
        if (!has_user($conn, $username)) return false;

        $sql = "UPDATE user SET password = ? WHERE id = ? AND username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $password, $id, $username);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Adds a user to the database.
 * @param $conn mysqli The database connection object.
 * @param $name string The user's name.
 * @param $username string The user's username.
 * @param $password string The user's password.
 * @return bool True if the user was added, false otherwise.
 */
function add_user($conn, $name, $username, $password, Role $role = Role::USER): bool
{
    try {
        if (has_user($conn, $username)) return false;
        $sql = "INSERT INTO user (name, username, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $roleValue = $role->value;
        $stmt->bind_param("ssss", $name, $username, $password, $roleValue);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Checks if a user's credentials are valid.
 *
 * @param $conn mysqli The database connection object.
 * @param $username string The user's username.
 * @param $password string The user's password.
 * @return bool True if the credentials are valid, false otherwise.
 */
function login($conn, $username, $password): bool
{
    try {
        $id = get_user_id($conn, $username);
        if ($id === null) return false;
        if (get_user($conn, $id)['password'] != $password) return false;
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Removes a user from the database.
 *
 * @param $conn mysqli The database connection object.
 * @param $id int The user ID to remove.
 * @return bool True if the user was removed, false otherwise.
 */
function remove_user($conn, $id): bool
{
    try {
        $sql = "DELETE FROM user WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Closes the database connection.
 *
 * @param $conn mysqli The database connection object.
 * @return void
 */
function disconnect($conn): void
{
 $conn->close();
}
