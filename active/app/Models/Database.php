<?php

namespace Models;

class Database {
    private $connection;
    private $host = DB_HOST;
    private $db = DB_NAME;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $port = DB_PORT;
    private $charset = DB_CHARSET;

    public function connect() {
        try {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $this->host,
                $this->port,
                $this->db,
                $this->charset
            );

            $this->connection = new \PDO($dsn, $this->user, $this->pass, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            return $this->connection;
        } catch (\PDOException $e) {
            die('Erro de conexão MySQL: ' . $e->getMessage());
        }
    }

    public function getConnection() {
        if (!$this->connection) {
            $this->connect();
        }
        return $this->connection;
    }

    public function query($sql) {
        return $this->getConnection()->query($sql);
    }

    public function prepare($sql) {
        return $this->getConnection()->prepare($sql);
    }

    public function close() {
        if ($this->connection) {
            $this->connection = null;
        }
    }
}
