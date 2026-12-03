<?php
class Database {
    private $host = 'localhost';

    // Gunakan nama database yang sudah ada di phpMyAdmin
    private $db_name = 'iventaris_barang';

    private $username = 'root';
    private $password = '';
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->db_name .
                ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            die("Koneksi database gagal. Periksa nama database dan pengaturan MySQL.");
        }

        return $this->conn;
    }
}
?>
```