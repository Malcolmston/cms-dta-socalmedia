<?php

/**
 * Establishes a connection to the MySQL database.
 *
 * @return mysqli The database connection object.
 */
function connect() {
    $conn = new mysqli("127.0.0.1", "app", "app", "social_media", 3307);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

