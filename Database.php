<?php

trait Database
{
    protected mysqli $conn;
    public function connect(): void
    {
        $this->conn = new mysqli("127.0.0.1", "app", "app", "social_media", 3307);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function disconnect(): void
    {
        $this->conn->close();
    }
}
