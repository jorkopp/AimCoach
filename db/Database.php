<?php

class Database {
    private $host = "127.0.0.1";
    private $port = "8889";
    private $dbname = "aimcoach";
    private $username = "root";
    private $password = "root";

    public function connect() {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";

        $conn = new PDO($dsn, $this->username, $this->password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;
    }
}
