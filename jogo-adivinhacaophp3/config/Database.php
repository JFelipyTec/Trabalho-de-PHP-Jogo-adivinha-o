<?php


class Database {
    
    private $host = "localhost";
    private $db_name = "db_jogo2";
    private $username = "root";
    private $password = "";
    public $conn;

    
    public function getConnection() {
        $this->conn = null;

        try {
            // Tentativa de conexão usando PDO
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Avisa erro de sql
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            
            $this->conn->exec("set names utf8");
            
        } catch(PDOException $exception) {
            // Caso dê erro, avisa o que aconteceu
            echo "Erro de conexão: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>