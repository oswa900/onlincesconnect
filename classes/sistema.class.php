<?php
require_once __DIR__ . '/../config/config.php';

class Sistema {
    private $db;

    protected function getDb(): PDO {
        if ($this->db === null) {
            $dsn = DBDRIVER . ":host=" . DBHOST . ";dbname=" . DBNAME;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->db = new PDO($dsn, DBUSER, DBPASSWORD, $options);
        }
        return $this->db;
    }

    // Alias público para controladores que no extienden la clase
    public function getDbPublic(): PDO {
        return $this->getDb();
    }
}
