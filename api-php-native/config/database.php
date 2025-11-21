<?php
namespace Config;

use PDO;
use PDOException;

class Database {
    private $host = "localhost";
    private $db_name = "api-php-native"; // nama database kamu
    private $username = "root";
    private $password = "";

    public function connect() {
        try {
            $dbh = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $dbh;
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => '❌ Gagal koneksi DB: ' . $e->getMessage()
            ]);
            exit;
        }
    }
}